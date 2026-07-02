<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EvenementController extends Controller
{

    public function index()
    {
        $evenements = Evenement::with('createur')
            ->orderBy('date_debut', 'desc')
            ->paginate(10);

        return view('evenements.index', compact('evenements'));
    }

    public function create()
    {
        $this->authorize('create', Evenement::class);
        return view('evenements.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'date_debut' => 'required|date_format:Y-m-d H:i',
            'date_fin' => 'required|date_format:Y-m-d H:i|after:date_debut',
            'lieu' => 'required|string|max:255',
            'capacite_max' => 'required|integer|min:1',
        ]);

        $validated['createur_id'] = Auth::id();
        $validated['etat'] = 'ouvert';
        $validated['nombre_participants'] = 0;

        $evenement = Evenement::create($validated);

        return redirect("/evenements/{$evenement->id}")
            ->with('success', 'Event created successfully!');
    }

    public function show(Evenement $evenement)
    {
        $evenement->load('createur', 'participants', 'evaluations');
        $isParticipating = Auth::check() && 
            $evenement->participants()->where('utilisateur_id', Auth::id())->exists();
        $userEvaluation = Auth::check() ? 
            $evenement->evaluations()->where('utilisateur_id', Auth::id())->first() : null;

        return view('evenements.show', compact('evenement', 'isParticipating', 'userEvaluation'));
    }

    public function edit(Evenement $evenement)
    {
        $this->authorize('update', $evenement);
        return view('evenements.edit', compact('evenement'));
    }

    public function update(Request $request, Evenement $evenement)
    {
        $this->authorize('update', $evenement);

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'required|string',
            'date_debut' => 'required|date_format:Y-m-d H:i',
            'date_fin' => 'required|date_format:Y-m-d H:i|after:date_debut',
            'lieu' => 'required|string|max:255',
            'capacite_max' => 'required|integer|min:1',
            'etat' => 'required|in:ouvert,complet,annule',
        ]);

        $evenement->update($validated);

        return redirect("/evenements/{$evenement->id}")
            ->with('success', 'Event updated successfully!');
    }

    public function destroy(Evenement $evenement)
    {
        $this->authorize('delete', $evenement);

        $evenement->update(['etat' => 'annule']);

        return redirect('/evenements')->with('success', 'Event cancelled successfully!');
    }

    public function myEvents()
    {
        $evenements = Auth::user()->evenementsCreated()
            ->orderBy('date_debut', 'desc')
            ->paginate(10);

        return view('evenements.my-events', compact('evenements'));
    }

    public function search(Request $request)
    {
        $query = $request->input('q');

        $evenements = Evenement::where('titre', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->orWhere('lieu', 'like', "%{$query}%")
            ->with('createur')
            ->paginate(10);

        return view('evenements.index', compact('evenements'));
    }
}

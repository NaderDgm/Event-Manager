<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use App\Models\Evaluation;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EvaluationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function create(Evenement $evenement)
    {
        
        $hasParticipated = $evenement->participants()
            ->where('utilisateur_id', Auth::id())
            ->exists();

        if (!$hasParticipated) {
            return back()->withErrors(['evaluation' => 'You must be registered for this event to evaluate it.']);
        }

        
        $existingEvaluation = $evenement->evaluations()
            ->where('utilisateur_id', Auth::id())
            ->first();

        if ($existingEvaluation) {
            return view('evaluations.edit', ['evenement' => $evenement, 'evaluation' => $existingEvaluation]);
        }

        return view('evaluations.create', compact('evenement'));
    }

    public function store(Request $request, Evenement $evenement)
    {
        
        $hasParticipated = $evenement->participants()
            ->where('utilisateur_id', Auth::id())
            ->exists();

        if (!$hasParticipated) {
            return back()->withErrors(['evaluation' => 'You must be registered for this event to evaluate it.']);
        }

        $validated = $request->validate([
            'note' => 'required|integer|between:1,5',
            'commentaire' => 'nullable|string|max:1000',
        ]);

        
        $evaluation = Evaluation::where('utilisateur_id', Auth::id())
            ->where('evenement_id', $evenement->id)
            ->first();

        if ($evaluation) {
            $evaluation->update([
                'note' => $validated['note'],
                'commentaire' => $validated['commentaire'],
                'date_evaluation' => now(),
            ]);
            $message = 'Evaluation updated successfully!';
        } else {
            Evaluation::create([
                'utilisateur_id' => Auth::id(),
                'evenement_id' => $evenement->id,
                'note' => $validated['note'],
                'commentaire' => $validated['commentaire'],
                'date_evaluation' => now(),
            ]);
            $message = 'Evaluation created successfully!';
        }

        return redirect("/evenements/{$evenement->id}")
            ->with('success', $message);
    }

    public function eventEvaluations(Evenement $evenement)
    {
        $this->authorize('view', $evenement);

        $evaluations = $evenement->evaluations()
            ->with('utilisateur')
            ->paginate(10);

        return view('evaluations.event-evaluations', compact('evenement', 'evaluations'));
    }
}

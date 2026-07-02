<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use App\Models\Participation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ParticipationController extends Controller
{
    public function register(Request $request, Evenement $evenement)
    {
        $userId = Auth::id();

        
        $result = DB::select('CALL sp_register_user_to_event(?, ?, @success, @message)', [
            $userId,
            $evenement->id,
        ]);

        
        $success = DB::select('SELECT @success as success, @message as message')[0];

        if ($success->success) {
            return back()->with('success', $success->message);
        } else {
            return back()->withErrors(['registration' => $success->message]);
        }
    }

    public function cancel(Request $request, Participation $participation)
    {
        
        if ($participation->utilisateur_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return back()->withErrors(['unauthorized' => 'You are not authorized to cancel this registration.']);
        }

        
        $result = DB::select('CALL sp_cancel_registration(?, ?, @success, @message)', [
            $participation->utilisateur_id,
            $participation->evenement_id,
        ]);

        $success = DB::select('SELECT @success as success, @message as message')[0];

        if ($success->success) {
            return back()->with('success', $success->message);
        } else {
            return back()->withErrors(['cancellation' => $success->message]);
        }
    }

    public function myParticipations()
    {
        $participations = Auth::user()->participations()
            ->with('evenement')
            ->where('statut', 'inscrit')
            ->paginate(10);

        return view('participations.my-participations', compact('participations'));
    }

    public function eventParticipants(Evenement $evenement)
    {
        $this->authorize('view', $evenement);

        $participants = $evenement->participants()
            ->with('pivot')
            ->paginate(15);

        return view('participations.event-participants', compact('evenement', 'participants'));
    }

    public function statistics(Evenement $evenement)
    {
        $this->authorize('view', $evenement);

        $totalParticipants = $evenement->nombre_participants;
        $placesLeft = $evenement->places_left;
        $avgRating = $evenement->note_moyenne;
        $evaluationCount = $evenement->evaluations()->count();

        return view('participations.statistics', compact(
            'evenement',
            'totalParticipants',
            'placesLeft',
            'avgRating',
            'evaluationCount'
        ));
    }
}

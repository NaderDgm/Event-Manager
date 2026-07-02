@extends('app')

@section('title', $evenement->titre)

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h1>{{ $evenement->titre }}</h1>
        <p class="text-muted">Created by: {{ $evenement->createur->full_name }}</p>
    </div>
    <div class="col-md-4 text-end">
        <span class="badge badge-{{ $evenement->etat }} fs-6">{{ ucfirst($evenement->etat) }}</span>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Event Details</h5>
                <p><strong>📍 Location:</strong> {{ $evenement->lieu }}</p>
                <p><strong>📅 Start:</strong> {{ $evenement->date_debut->format('F d, Y \a\t H:i') }}</p>
                <p><strong>🕐 End:</strong> {{ $evenement->date_fin->format('F d, Y \a\t H:i') }}</p>
                <p><strong>👥 Participants:</strong> {{ $evenement->nombre_participants }}/{{ $evenement->capacite_max }}</p>
                @if ($evenement->note_moyenne > 0)
                    <p><strong>⭐ Average Rating:</strong> {{ $evenement->note_moyenne }}/5</p>
                @endif
                <hr>
                <h6>Description</h6>
                <p>{{ $evenement->description }}</p>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Evaluations</h5>
                @if ($evenement->evaluations->isEmpty())
                    <p class="text-muted">No evaluations yet.</p>
                @else
                    <div class="list-group list-group-flush">
                        @foreach ($evenement->evaluations as $eval)
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1">{{ $eval->utilisateur->full_name }}</h6>
                                        <div class="mb-2">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= $eval->note)
                                                    <span class="text-warning">⭐</span>
                                                @else
                                                    <span class="text-muted">☆</span>
                                                @endif
                                            @endfor
                                        </div>
                                    </div>
                                    <small class="text-muted">{{ $eval->date_evaluation->diffForHumans() }}</small>
                                </div>
                                @if ($eval->commentaire)
                                    <p class="mb-0 text-muted small">{{ $eval->commentaire }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card sticky-top" style="top: 20px;">
            <div class="card-body">
                <h5 class="card-title">Actions</h5>

                @auth
                    @if (!$isParticipating)
                        @if (!$evenement->isFull() && $evenement->etat === 'ouvert')
                            <form method="POST" action="/participations/{{ $evenement->id }}/register">
                                @csrf
                                <button type="submit" class="btn btn-success w-100 mb-2">
                                    Register for Event
                                </button>
                            </form>
                        @elseif ($evenement->isFull())
                            <div class="alert alert-warning">Event is full</div>
                        @else
                            <div class="alert alert-danger">Event is cancelled</div>
                        @endif
                    @else
                        <div class="alert alert-info mb-2">You are registered for this event</div>
                        @if (!$userEvaluation)
                            <a href="/evaluations/{{ $evenement->id }}/create" class="btn btn-primary w-100 mb-2">
                                Evaluate Event
                            </a>
                        @else
                            <a href="/evaluations/{{ $evenement->id }}/edit" class="btn btn-warning w-100 mb-2">
                                Edit Evaluation
                            </a>
                        @endif
                        <form method="POST" action="/participations/cancel" style="display: inline-block; width: 100%;">
                            @csrf
                            <input type="hidden" name="participation_id" value="{{ $evenement->participations->where('utilisateur_id', Auth::id())->first()->id ?? '' }}">
                            <button type="submit" class="btn btn-danger w-100">
                                Cancel Registration
                            </button>
                        </form>
                    @endif

                    @if (Auth::user()->id === $evenement->createur_id)
                        <hr>
                        <a href="/evenements/{{ $evenement->id }}/edit" class="btn btn-warning w-100 mb-2">
                            Edit Event
                        </a>
                        <a href="/evenements/{{ $evenement->id }}/participants" class="btn btn-info w-100 mb-2">
                            View Participants
                        </a>
                        <form method="POST" action="/evenements/{{ $evenement->id }}" style="display: inline-block; width: 100%;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Are you sure?')">
                                Cancel Event
                            </button>
                        </form>
                    @endif
                @else
                    <div class="alert alert-info">
                        <a href="/login">Login</a> to register for this event
                    </div>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection

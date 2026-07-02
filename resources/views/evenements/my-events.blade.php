@extends('app')

@section('title', 'My Events')

@section('content')
<div class="row align-items-center mb-4">
    <div class="col-md-6">
        <h1>My Events</h1>
    </div>
    <div class="col-md-6 text-end">
        <a href="/evenements/create" class="btn btn-primary">+ Create Event</a>
    </div>
</div>

@if (Auth::user()->evenementsCreated->isEmpty())
    <div class="alert alert-info">
        You haven't created any events yet. <a href="/evenements/create">Create your first event!</a>
    </div>
@else
    <div class="row">
        @foreach ($evenements as $event)
            <div class="col-md-6 mb-4">
                <div class="card event-card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title">{{ $event->titre }}</h5>
                            <span class="badge badge-{{ $event->etat }}">{{ ucfirst($event->etat) }}</span>
                        </div>

                        <p class="text-muted small mb-2">
                            <strong>📍 Venue:</strong> {{ $event->lieu }}
                        </p>

                        <p class="text-muted small mb-2">
                            <strong>📅 Start:</strong> {{ $event->date_debut->format('M d, Y H:i') }}
                        </p>

                        <p class="text-muted small mb-3">
                            <strong>👥 Capacity:</strong> {{ $event->nombre_participants }}/{{ $event->capacite_max }} participants
                        </p>

                        @if ($event->note_moyenne > 0)
                            <p class="text-muted small mb-3">
                                <strong>⭐ Rating:</strong> {{ $event->note_moyenne }}/5
                            </p>
                        @endif

                        <p class="card-text text-truncate">{{ $event->description }}</p>

                        <div class="d-grid gap-2">
                            <a href="/evenements/{{ $event->id }}" class="btn btn-outline-primary btn-sm">
                                View
                            </a>
                            <a href="/evenements/{{ $event->id }}/edit" class="btn btn-warning btn-sm">
                                Edit
                            </a>
                            <a href="/evenements/{{ $event->id }}/participants" class="btn btn-info btn-sm">
                                Participants
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <nav aria-label="Page navigation">
        {{ $evenements->links('pagination::bootstrap-5') }}
    </nav>
@endif
@endsection

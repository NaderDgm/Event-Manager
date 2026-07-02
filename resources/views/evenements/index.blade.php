@extends('app')

@section('title', 'All Events')

@section('content')
<div class="mb-4">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1>Events</h1>
        </div>
        <div class="col-md-6 text-end">
            @auth
                <a href="/evenements/create" class="btn btn-primary">+ Create Event</a>
            @endauth
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-12">
        <form method="GET" action="/evenements/search" class="input-group">
            <input type="text" name="q" class="form-control" placeholder="Search events..." value="{{ request('q') }}">
            <button class="btn btn-primary" type="submit">Search</button>
        </form>
    </div>
</div>

@if ($evenements->isEmpty())
    <div class="alert alert-info">
        No events found. @auth<a href="/evenements/create">Create one now!</a>@endauth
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
                                View Details
                            </a>
                            @if (auth()->check() && auth()->user()->id === $event->createur_id)
                                <a href="/evenements/{{ $event->id }}/edit" class="btn btn-warning btn-sm">
                                    Edit
                                </a>
                            @endif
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

@extends('app')

@section('title', 'Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h1>Welcome, {{ Auth::user()->full_name }}!</h1>
        <p class="text-muted">Event Management Platform</p>
    </div>
</div>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card text-center">
            <div class="card-body">
                <div style="font-size: 2.5rem; color: #667eea;">📅</div>
                <h5 class="card-title mt-3">Total Events</h5>
                <p class="card-text display-4">{{ Auth::user()->evenementsCreated->count() }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-center">
            <div class="card-body">
                <div style="font-size: 2.5rem; color: #764ba2;">✋</div>
                <h5 class="card-title mt-3">My Participations</h5>
                <p class="card-text display-4">{{ Auth::user()->participations->count() }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-center">
            <div class="card-body">
                <div style="font-size: 2.5rem; color: #f093fb;">⭐</div>
                <h5 class="card-title mt-3">My Evaluations</h5>
                <p class="card-text display-4">{{ Auth::user()->evaluations->count() }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-center">
            <div class="card-body">
                <div style="font-size: 2.5rem; color: #4facfe;">📊</div>
                <h5 class="card-title mt-3">Total Participants</h5>
                <p class="card-text display-4">
                    {{ Auth::user()->evenementsCreated->sum('nombre_participants') }}
                </p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-6">
        <h3>My Recent Events</h3>
        @if (Auth::user()->evenementsCreated->isEmpty())
            <p class="text-muted">You haven't created any events yet.</p>
        @else
            <div class="list-group">
                @foreach (Auth::user()->evenementsCreated->take(5) as $event)
                    <a href="/evenements/{{ $event->id }}" class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between">
                            <h6 class="mb-1">{{ $event->titre }}</h6>
                            <small class="text-muted">{{ $event->date_debut->format('M d') }}</small>
                        </div>
                        <small class="text-muted">{{ $event->nombre_participants }}/{{ $event->capacite_max }} participants</small>
                    </a>
                @endforeach
            </div>
        @endif
        <a href="/my-events" class="btn btn-primary btn-sm mt-3">View All Events</a>
    </div>

    <div class="col-md-6">
        <h3>My Recent Participations</h3>
        @if (Auth::user()->participations->isEmpty())
            <p class="text-muted">You haven't registered for any events yet.</p>
        @else
            <div class="list-group">
                @foreach (Auth::user()->participations->take(5) as $participation)
                    <a href="/evenements/{{ $participation->evenement->id }}" class="list-group-item list-group-item-action">
                        <div class="d-flex justify-content-between">
                            <h6 class="mb-1">{{ $participation->evenement->titre }}</h6>
                            <small class="text-muted">{{ $participation->date_inscription->format('M d') }}</small>
                        </div>
                        <small class="text-muted">{{ $participation->evenement->lieu }}</small>
                    </a>
                @endforeach
            </div>
        @endif
        <a href="/my-participations" class="btn btn-primary btn-sm mt-3">View All Participations</a>
    </div>
</div>
@endsection

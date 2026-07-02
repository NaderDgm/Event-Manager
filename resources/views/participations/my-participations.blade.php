@extends('app')

@section('title', 'My Participations')

@section('content')
<h1 class="mb-4">My Event Registrations</h1>

@if ($participations->isEmpty())
    <div class="alert alert-info">
        You haven't registered for any events yet. <a href="/evenements">Browse events</a>
    </div>
@else
    <div class="row">
        @foreach ($participations as $participation)
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title">{{ $participation->evenement->titre }}</h5>
                            <span class="badge badge-{{ $participation->evenement->etat }}">
                                {{ ucfirst($participation->evenement->etat) }}
                            </span>
                        </div>

                        <p class="text-muted small mb-2">
                            <strong>📍 Location:</strong> {{ $participation->evenement->lieu }}
                        </p>

                        <p class="text-muted small mb-2">
                            <strong>📅 Date:</strong> {{ $participation->evenement->date_debut->format('M d, Y H:i') }}
                        </p>

                        <p class="text-muted small mb-3">
                            <strong>📝 Registered:</strong> {{ $participation->date_inscription->diffForHumans() }}
                        </p>

                        @if ($participation->evaluation)
                            <div class="alert alert-success small mb-2">
                                <strong>✓ Evaluated:</strong> 
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $participation->evaluation->note)
                                        <span class="text-warning">⭐</span>
                                    @else
                                        <span class="text-muted">☆</span>
                                    @endif
                                @endfor
                            </div>
                        @endif

                        <div class="d-grid gap-2">
                            <a href="/evenements/{{ $participation->evenement->id }}" class="btn btn-outline-primary btn-sm">
                                View Event
                            </a>
                            @if (!$participation->evaluation)
                                <a href="/evaluations/{{ $participation->evenement->id }}/create" class="btn btn-success btn-sm">
                                    Evaluate
                                </a>
                            @else
                                <a href="/evaluations/{{ $participation->evenement->id }}/edit" class="btn btn-warning btn-sm">
                                    Edit Evaluation
                                </a>
                            @endif
                            <form method="POST" action="/participations/{{ $participation->id }}/cancel" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm w-100" onclick="return confirm('Cancel registration?')">
                                    Cancel Registration
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <nav aria-label="Page navigation">
        {{ $participations->links('pagination::bootstrap-5') }}
    </nav>
@endif
@endsection

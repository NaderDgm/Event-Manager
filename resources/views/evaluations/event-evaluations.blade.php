@extends('app')

@section('title', 'Event Evaluations - ' . $evenement->titre)

@section('content')
<div class="row align-items-center mb-4">
    <div class="col-md-8">
        <h1>Evaluations - {{ $evenement->titre }}</h1>
    </div>
    <div class="col-md-4 text-end">
        <a href="/evenements/{{ $evenement->id }}" class="btn btn-secondary">Back to Event</a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title">Rating Summary</h5>
        <div class="row">
            <div class="col-md-6">
                <p><strong>Average Rating:</strong></p>
                <div>
                    @for ($i = 1; $i <= 5; $i++)
                        @if ($i <= $evenement->note_moyenne)
                            <span class="text-warning" style="font-size: 1.5rem;">⭐</span>
                        @else
                            <span class="text-muted" style="font-size: 1.5rem;">☆</span>
                        @endif
                    @endfor
                    <span class="ms-2">{{ $evenement->note_moyenne }}/5</span>
                </div>
            </div>
            <div class="col-md-6">
                <p><strong>Total Evaluations:</strong> {{ $evaluations->total() }}</p>
            </div>
        </div>
    </div>
</div>

@if ($evaluations->isEmpty())
    <div class="alert alert-info">
        No evaluations yet.
    </div>
@else
    <div class="row">
        @foreach ($evaluations as $evaluation)
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h6 class="card-title mb-0">{{ $evaluation->utilisateur->full_name }}</h6>
                            <small class="text-muted">{{ $evaluation->date_evaluation->diffForHumans() }}</small>
                        </div>
                        
                        <div class="mb-3">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $evaluation->note)
                                    <span class="text-warning">⭐</span>
                                @else
                                    <span class="text-muted">☆</span>
                                @endif
                            @endfor
                            <span class="ms-2"><strong>{{ $evaluation->note }}/5</strong></span>
                        </div>

                        @if ($evaluation->commentaire)
                            <p class="card-text text-muted">{{ $evaluation->commentaire }}</p>
                        @else
                            <p class="card-text text-muted"><em>No comment provided</em></p>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if ($evaluations->hasPages())
        <nav aria-label="Page navigation">
            {{ $evaluations->links('pagination::bootstrap-5') }}
        </nav>
    @endif
@endif
@endsection

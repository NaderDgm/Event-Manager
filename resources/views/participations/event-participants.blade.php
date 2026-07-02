@extends('app')

@section('title', 'Event Participants - ' . $evenement->titre)

@section('content')
<div class="row align-items-center mb-4">
    <div class="col-md-8">
        <h1>Participants - {{ $evenement->titre }}</h1>
    </div>
    <div class="col-md-4 text-end">
        <a href="/evenements/{{ $evenement->id }}" class="btn btn-secondary">Back to Event</a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title">Statistics</h5>
        <div class="row">
            <div class="col-md-4">
                <p><strong>Total Participants:</strong> {{ $evenement->nombre_participants }}</p>
            </div>
            <div class="col-md-4">
                <p><strong>Capacity:</strong> {{ $evenement->capacite_max }}</p>
            </div>
            <div class="col-md-4">
                <p><strong>Places Left:</strong> {{ max(0, $evenement->capacite_max - $evenement->nombre_participants) }}</p>
            </div>
        </div>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead class="table-light">
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Registered</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($participants as $participant)
                <tr>
                    <td>{{ $participant->full_name }}</td>
                    <td>{{ $participant->email }}</td>
                    <td>{{ $participant->telephone ?? '-' }}</td>
                    <td>{{ $participant->pivot->date_inscription->format('M d, Y H:i') }}</td>
                    <td>
                        <span class="badge bg-success">
                            {{ ucfirst($participant->pivot->statut) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">No participants yet</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($participants->hasPages())
    <nav aria-label="Page navigation">
        {{ $participants->links('pagination::bootstrap-5') }}
    </nav>
@endif
@endsection

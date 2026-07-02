@extends('app')

@section('title', 'Create Event')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body p-5">
                <h2 class="card-title mb-4">Create New Event</h2>

                <form method="POST" action="/evenements">
                    @csrf

                    <div class="mb-3">
                        <label for="titre" class="form-label">Event Title</label>
                        <input type="text" class="form-control @error('titre') is-invalid @enderror" 
                               id="titre" name="titre" value="{{ old('titre') }}" required>
                        @error('titre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="date_debut" class="form-label">Start Date & Time</label>
                            <input type="datetime-local" class="form-control @error('date_debut') is-invalid @enderror" 
                                   id="date_debut" name="date_debut" value="{{ old('date_debut') }}" required>
                            @error('date_debut')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="date_fin" class="form-label">End Date & Time</label>
                            <input type="datetime-local" class="form-control @error('date_fin') is-invalid @enderror" 
                                   id="date_fin" name="date_fin" value="{{ old('date_fin') }}" required>
                            @error('date_fin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="lieu" class="form-label">Location/Venue</label>
                        <input type="text" class="form-control @error('lieu') is-invalid @enderror" 
                               id="lieu" name="lieu" value="{{ old('lieu') }}" required>
                        @error('lieu')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="capacite_max" class="form-label">Maximum Capacity</label>
                        <input type="number" class="form-control @error('capacite_max') is-invalid @enderror" 
                               id="capacite_max" name="capacite_max" value="{{ old('capacite_max') }}" 
                               min="1" required>
                        @error('capacite_max')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">Create Event</button>
                        <a href="/evenements" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

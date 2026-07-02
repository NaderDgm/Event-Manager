@extends('app')

@section('title', 'Edit Event')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body p-5">
                <h2 class="card-title mb-4">Edit Event</h2>

                <form method="POST" action="/evenements/{{ $evenement->id }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="titre" class="form-label">Event Title</label>
                        <input type="text" class="form-control @error('titre') is-invalid @enderror" 
                               id="titre" name="titre" value="{{ old('titre', $evenement->titre) }}" required>
                        @error('titre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="5" required>{{ old('description', $evenement->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="date_debut" class="form-label">Start Date & Time</label>
                            <input type="datetime-local" class="form-control @error('date_debut') is-invalid @enderror" 
                                   id="date_debut" name="date_debut" 
                                   value="{{ old('date_debut', $evenement->date_debut->format('Y-m-d\TH:i')) }}" required>
                            @error('date_debut')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="date_fin" class="form-label">End Date & Time</label>
                            <input type="datetime-local" class="form-control @error('date_fin') is-invalid @enderror" 
                                   id="date_fin" name="date_fin" 
                                   value="{{ old('date_fin', $evenement->date_fin->format('Y-m-d\TH:i')) }}" required>
                            @error('date_fin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="lieu" class="form-label">Location/Venue</label>
                        <input type="text" class="form-control @error('lieu') is-invalid @enderror" 
                               id="lieu" name="lieu" value="{{ old('lieu', $evenement->lieu) }}" required>
                        @error('lieu')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="capacite_max" class="form-label">Maximum Capacity</label>
                        <input type="number" class="form-control @error('capacite_max') is-invalid @enderror" 
                               id="capacite_max" name="capacite_max" value="{{ old('capacite_max', $evenement->capacite_max) }}" 
                               min="1" required>
                        @error('capacite_max')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="etat" class="form-label">Status</label>
                        <select class="form-control @error('etat') is-invalid @enderror" id="etat" name="etat" required>
                            <option value="ouvert" {{ old('etat', $evenement->etat) === 'ouvert' ? 'selected' : '' }}>Open</option>
                            <option value="complet" {{ old('etat', $evenement->etat) === 'complet' ? 'selected' : '' }}>Full</option>
                            <option value="annule" {{ old('etat', $evenement->etat) === 'annule' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                        @error('etat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">Update Event</button>
                        <a href="/evenements/{{ $evenement->id }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

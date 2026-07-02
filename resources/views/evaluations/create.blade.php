@extends('app')

@section('title', 'Evaluate Event - ' . $evenement->titre)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body p-5">
                <h2 class="card-title mb-2">Evaluate Event</h2>
                <p class="text-muted mb-4">{{ $evenement->titre }}</p>

                <form method="POST" action="/evaluations/{{ $evenement->id }}">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label">Rating (1-5 stars)</label>
                        <div class="d-flex gap-3">
                            @for ($i = 1; $i <= 5; $i++)
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="note" id="star{{ $i }}" 
                                           value="{{ $i }}" @if(old('note') == $i) checked @endif required>
                                    <label class="form-check-label" for="star{{ $i }}">
                                        @for ($j = 1; $j <= $i; $j++)
                                            <span class="text-warning">⭐</span>
                                        @endfor
                                    </label>
                                </div>
                            @endfor
                        </div>
                        @error('note')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="commentaire" class="form-label">Comment (Optional)</label>
                        <textarea class="form-control @error('commentaire') is-invalid @enderror" 
                                  id="commentaire" name="commentaire" rows="5" 
                                  placeholder="Share your experience at this event...">{{ old('commentaire') }}</textarea>
                        @error('commentaire')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">Submit Evaluation</button>
                        <a href="/evenements/{{ $evenement->id }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

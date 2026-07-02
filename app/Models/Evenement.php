<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Evenement extends Model
{
    use HasFactory;

    protected $table = 'evenements';

    protected $fillable = [
        'titre',
        'description',
        'date_debut',
        'date_fin',
        'lieu',
        'capacite_max',
        'nombre_participants',
        'etat',
        'createur_id',
        'note_moyenne',
    ];

    protected $casts = [
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function createur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'createur_id');
    }

    public function participations(): HasMany
    {
        return $this->hasMany(Participation::class, 'evenement_id');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'evenement_id');
    }

    public function participants()
    {
        return $this->belongsToMany(
            User::class,
            'participations',
            'evenement_id',
            'utilisateur_id'
        )->withPivot('date_inscription', 'statut');
    }

    public function isFull(): bool
    {
        return $this->nombre_participants >= $this->capacite_max;
    }

    public function getPlacesLeftAttribute(): int
    {
        return max(0, $this->capacite_max - $this->nombre_participants);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Participation extends Model
{
    use HasFactory;

    protected $table = 'participations';

    protected $fillable = [
        'utilisateur_id',
        'evenement_id',
        'date_inscription',
        'statut',
    ];

    protected $casts = [
        'date_inscription' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'utilisateur_id');
    }

    public function evenement(): BelongsTo
    {
        return $this->belongsTo(Evenement::class, 'evenement_id');
    }

    public function evaluation()
    {
        return $this->hasOne(Evaluation::class, 'utilisateur_id', 'utilisateur_id')
                    ->where('evenement_id', $this->evenement_id);
    }
}

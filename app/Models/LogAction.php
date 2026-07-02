<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogAction extends Model
{
    use HasFactory;

    protected $table = 'logs_actions';

    protected $fillable = [
        'utilisateur_id',
        'action',
        'table_affectee',
        'id_enregistrement',
        'details',
        'date_action',
    ];

    protected $casts = [
        'date_action' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'utilisateur_id');
    }
}

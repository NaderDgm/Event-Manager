<?php

namespace App\Models;


use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    
    use HasFactory, Notifiable;

    protected $table = 'utilisateurs';

    
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'telephone',
        'password',
        'role',
        'actif',
    ];

    
    protected $hidden = [
        'password',
        'remember_token',
    ];

    
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function evenementsCreated(): HasMany
    {
        return $this->hasMany(Evenement::class, 'createur_id');
    }

    public function participations(): HasMany
    {
        return $this->hasMany(Participation::class, 'utilisateur_id');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'utilisateur_id');
    }

    public function logActions(): HasMany
    {
        return $this->hasMany(LogAction::class, 'utilisateur_id');
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->prenom} {$this->nom}";
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * ROLE sengaja TIDAK masuk $fillable: tidak bisa diisi lewat form/mass assignment.
     * Penyelenggara dibuat via artisan/seeder; register publik selalu memaksa role=peserta.
     */
    protected $fillable = [
        'name', 'email', 'npm', 'password', 'must_change_password',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'must_change_password' => 'bool',
    ];

    public function registrations(): HasMany
    {
        return $this->hasMany(EventRegistration::class);
    }

    public function organizedEvents(): HasMany
    {
        return $this->hasMany(Event::class, 'penyelenggara_id');
    }

    public function isPenyelenggara(): bool
    {
        return $this->role === 'penyelenggara';
    }

    public function isPeserta(): bool
    {
        return $this->role === 'peserta';
    }
}

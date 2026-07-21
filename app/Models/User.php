<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;


    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'division_id',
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

    
    public function division()
    {
        return $this->belongsTo(Division::class, 'division_id');
    }

    /**
     * Relasi: Karyawan dapat membuat BANYAK Tiket (hasMany)
     */
    public function tickets()
    {
        return $this->hasMany(Ticket::class, 'user_id');
    }

    
    public function handledTickets()
    {
        return $this->hasMany(Ticket::class, 'technician_id');
    }

    

    public function isAdmin(): bool
    {
        return $this->role === 'Administrator';
    }

    public function isTeknisi(): bool
    {
        return $this->role === 'Teknisi';
    }

    public function isKaryawan(): bool
    {
        return $this->role === 'Karyawan';
    }
}
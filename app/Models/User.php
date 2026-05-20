<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens; // <-- Tambahkan ini

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles; // <-- Tambahkan HasRoles di sini

 protected $fillable = [
        'name',
        'email',
        'password',
        'nomor_wa',       // <- Tambahkan ini
        'nama_travel',    // <- Tambahkan ini
        'alamat_travel',  // <- Tambahkan ini
        'is_active',      // <- Tambahkan ini (yang kita buat sebelumnya)
        'is_banned',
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
    // Relasi: Satu Mitra punya banyak Rute
    public function travelRoutes()
    {
        return $this->hasMany(TravelRoute::class, 'mitra_id');
    }
}
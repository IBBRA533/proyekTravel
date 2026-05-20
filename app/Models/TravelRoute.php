<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TravelRoute extends Model
{
    use HasFactory;

    protected $fillable = ['mitra_id', 'titik_asal', 'titik_tujuan'];

    // Relasi balik ke Mitra (User)
    public function mitra()
    {
        return $this->belongsTo(User::class, 'mitra_id');
    }

    // Relasi: Satu Rute punya banyak Jadwal
    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}
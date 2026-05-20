<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    // Pastikan semua kolom yang diisi lewat form masuk ke sini
    protected $fillable = [
        'travel_route_id', 
        'user_id',          // ID Mitra/Supir pembuat jadwal
        'jam_berangkat', 
        'harga', 
        'kapasitas_kursi',
        'nama_supir',       // Detail supir
        'nomor_wa_supir',
        'jenis_mobil',      // Detail armada
        'plat_nomor',
        'is_active'         // Status aktif jadwal
    ];

    // Relasi balik ke Rute
    public function travelRoute()
    {
        return $this->belongsTo(TravelRoute::class);
    }

    // Relasi balik ke User (Mitra yang membuat jadwal)
    public function mitra()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // ==========================================
    // TAMBAHAN BARU: Relasi ke tabel bookings
    // ==========================================
    public function bookings()
    {
        // Mendefinisikan bahwa 1 jadwal (Schedule) memiliki banyak penumpang (Booking)
        return $this->hasMany(Booking::class, 'schedule_id', 'id');
    }
}
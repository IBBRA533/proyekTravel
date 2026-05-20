<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'schedule_id', 'titik_jemput', 'titik_turun', 'status'];

    // Relasi ke Penumpang
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Jadwal
    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }
}
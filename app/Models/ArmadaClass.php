<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArmadaClass extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_armada', 
        'kapasitas_maksimal', 
        'is_active'
    ];
}
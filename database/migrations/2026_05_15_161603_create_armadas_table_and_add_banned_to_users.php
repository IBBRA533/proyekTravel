<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Buat Tabel Master Armada (Untuk Fitur No 3)
        Schema::create('armada_classes', function (Blueprint $table) {
            $table->id();
            $table->string('nama_armada'); // Contoh: Toyota Hiace
            $table->integer('kapasitas_maksimal'); // Contoh: 14
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Tambah kolom Banned di Tabel Users (Untuk Fitur No 4 - Blacklist Penumpang nakal)
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_banned')->default(false)->after('nomor_wa');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('armada_classes');
        
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_banned');
        });
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('bookings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); // Penumpang yang pesan
        $table->foreignId('schedule_id')->constrained('schedules')->onDelete('cascade'); // Jadwal yang dipesan
        $table->string('titik_jemput'); // Harus spesifik
        $table->string('titik_turun');  // Harus spesifik
        $table->enum('status', ['menunggu', 'berangkat', 'selesai', 'batal'])->default('menunggu');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};

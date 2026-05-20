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
    Schema::create('schedules', function (Blueprint $table) {
        $table->id();
        $table->foreignId('travel_route_id')->constrained('travel_routes')->onDelete('cascade'); // Relasi ke rute
        $table->time('jam_berangkat');
        $table->decimal('harga', 10, 2);
        $table->integer('kapasitas_kursi'); // Ini sebagai informasi saja sesuai konsep kita
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};

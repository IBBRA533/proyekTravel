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
    Schema::create('withdrawals', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id'); // ID dari PT Travel (Mitra)
        $table->bigInteger('jumlah'); // Jumlah uang yang ditarik
        $table->string('info_rekening'); // Contoh: Mandiri - 1234567 - a.n PT Travel
        $table->string('status')->default('pending'); // Status: pending, disetujui, ditolak
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('withdrawals');
    }
};

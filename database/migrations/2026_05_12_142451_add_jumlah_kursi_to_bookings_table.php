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
    Schema::table('bookings', function (Blueprint $table) {
        // Menambahkan kolom jumlah_kursi setelah schedule_id
        $table->integer('jumlah_kursi')->after('schedule_id')->default(1);
        // Tambahkan juga kolom bukti_transfer untuk fitur verifikasi nanti
        $table->string('bukti_transfer')->nullable()->after('status');
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            //
        });
    }
};

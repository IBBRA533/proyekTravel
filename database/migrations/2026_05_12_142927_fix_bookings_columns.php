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
        // Cek dulu apakah kolom sudah ada, kalau belum baru tambah
        if (!Schema::hasColumn('bookings', 'jumlah_kursi')) {
            $table->integer('jumlah_kursi')->after('schedule_id')->default(1);
        }
        if (!Schema::hasColumn('bookings', 'bukti_transfer')) {
            $table->string('bukti_transfer')->nullable()->after('status');
        }
    });
}

public function down(): void
{
    Schema::table('bookings', function (Blueprint $table) {
        $table->dropColumn(['jumlah_kursi', 'bukti_transfer']);
    });
}
};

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
    Schema::table('schedules', function (Blueprint $table) {
        // Menambahkan kolom user_id setelah kolom id
        // Kita buat nullable() dulu agar tidak error dengan 1 data jadwal yang sudah telanjur ada di databasemu
        $table->unsignedBigInteger('user_id')->nullable()->after('id');
    });
}

public function down(): void
{
    Schema::table('schedules', function (Blueprint $table) {
        $table->dropColumn('user_id');
    });
}
};

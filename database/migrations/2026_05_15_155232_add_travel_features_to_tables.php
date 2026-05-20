<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambah Info Supir & Armada di tabel Jadwal (schedules)
        Schema::table('schedules', function (Blueprint $table) {
            $table->string('nama_supir')->nullable()->after('harga');
            $table->string('nomor_wa_supir')->nullable()->after('nama_supir');
            $table->string('jenis_mobil')->nullable()->after('nomor_wa_supir'); // Contoh: Innova Reborn
            $table->string('plat_nomor')->nullable()->after('jenis_mobil');    // Contoh: BK 1234 AB
        });

        // 2. Tambah Alamat Jemput & Sistem DP di tabel Pemesanan (bookings)
        Schema::table('bookings', function (Blueprint $table) {
            $table->text('alamat_jemput')->nullable()->after('jumlah_kursi');
            $table->text('alamat_tujuan')->nullable()->after('alamat_jemput');
            $table->enum('jenis_pembayaran', ['lunas', 'dp'])->default('lunas')->after('alamat_tujuan');
            $table->integer('total_harga')->default(0)->after('jenis_pembayaran');
            $table->integer('jumlah_dibayar')->default(0)->after('total_harga'); // Uang muka / bayar full
            $table->integer('sisa_tagihan')->default(0)->after('jumlah_dibayar'); // Yang harus ditagih supir
        });
    }

    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->dropColumn(['nama_supir', 'nomor_wa_supir', 'jenis_mobil', 'plat_nomor']);
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['alamat_jemput', 'alamat_tujuan', 'jenis_pembayaran', 'total_harga', 'jumlah_dibayar', 'sisa_tagihan']);
        });
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_sistem', 100)->default('CCTV SYSTEM');
            $table->text('deskripsi_sistem')->nullable();
            $table->string('lokasi', 100)->nullable();
            $table->string('timezone', 50)->default('Asia/Jakarta');
            $table->string('logo')->nullable();
            $table->timestamps();
        });

        // Tambahkan data default biar form nggak kosong saat pertama dibuka
        DB::table('settings')->insert([
            'nama_sistem' => 'CCTV SYSTEM',
            'deskripsi_sistem' => 'Sistem keamanan berbasis CCTV dengan deteksi wajah',
            'lokasi' => 'Gedung Utama',
            'timezone' => 'Asia/Jakarta',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};

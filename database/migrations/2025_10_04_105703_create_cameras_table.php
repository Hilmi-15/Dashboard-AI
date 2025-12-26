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
        Schema::create('cameras', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kamera', 255);
            $table->string('lokasi')->nullable();
            $table->string('url_stream', 500);
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->string('username')->nullable();
            $table->string('password')->nullable();
            $table->integer('port')->default(554);
            $table->string('protokol')->default('rtsp');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cameras');
    }
};

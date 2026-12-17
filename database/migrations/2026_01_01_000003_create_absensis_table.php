<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_id')->constrained('kegiatans')->cascadeOnDelete();
            $table->foreignId('pegawai_id')->constrained('pegawais')->cascadeOnDelete();
            $table->dateTime('waktu_absen');
            $table->unsignedInteger('jarak_meter')->default(0);
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->boolean('dalam_radius')->default(true);
            $table->enum('metode_foto', ['Selfie GPS', 'Upload Foto', 'Tanpa Foto'])->default('Selfie GPS');
            $table->string('foto_path')->nullable();
            $table->string('ttd_path');
            $table->timestamps();

            // Mencegah pegawai absen ganda pada kegiatan yang sama
            $table->unique(['kegiatan_id', 'pegawai_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};
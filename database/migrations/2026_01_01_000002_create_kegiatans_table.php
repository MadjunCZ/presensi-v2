<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kegiatans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kegiatan', 30)->unique();
            $table->string('nama');
            $table->string('keterangan')->nullable();
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('lokasi');
            $table->decimal('lat', 10, 7)->default(-7.6051000);
            $table->decimal('lng', 10, 7)->default(111.9035000);
            $table->unsignedInteger('radius')->default(100);
            $table->enum('status', ['Aktif', 'Terjadwal', 'Selesai'])->default('Aktif');
            $table->boolean('aktif_foto')->default(true);
            $table->boolean('validasi_gps')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kegiatans');
    }
};
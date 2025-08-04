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
        Schema::create('janji_temu', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->date('tanggal');
            $table->string('keterangan');
            $table->enum('status_verif', ['Sudah Verifikasi', 'Belum Verifikasi', 'Ditolak'])->default('Belum Verifikasi');
            $table->foreignUuid('id_pasien')->constrained('pasien')->restrictOnDelete();
            $table->foreignUuid('id_jadwal_dokter')->constrained('jadwal_dokter')->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('janji_temu');
    }
};

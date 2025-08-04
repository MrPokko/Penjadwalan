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
        Schema::create('dokter', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama_dokter');
            $table->string('deskripsi')->nullable();
            $table->foreignUuid('id_kategori_dokter')->constrained('kategori_dokter')->restrictOnDelete();
            $table->foreignUuid('id_user')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokter');
    }
};
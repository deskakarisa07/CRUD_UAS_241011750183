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
        Schema::create('alat_kebersihans', function (Blueprint $table) {
        $table->id();
        $table->string('id_alat')->unique();
        $table->string('gambar');
        $table->string('nama_alat');
        $table->string('jenis');
        $table->string('kondisi');
        $table->string('lokasi_penyimpanan');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alat_kebersihans');
    }
};

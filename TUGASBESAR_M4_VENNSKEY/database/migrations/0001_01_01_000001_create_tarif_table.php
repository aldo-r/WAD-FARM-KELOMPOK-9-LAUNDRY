<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tarif', function (Blueprint $table) {
            $table->increments('id_tarif');
            $table->unsignedInteger('id_layanan');
            $table->string('nama_paket', 50);
            $table->unsignedInteger('harga');
            $table->string('estimasi_waktu', 20);

            // Hapus layanan -> tarifnya ikut terhapus
            $table->foreign('id_layanan')->references('id_layanan')->on('layanan')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tarif');
    }
};

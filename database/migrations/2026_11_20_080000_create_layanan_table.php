<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan', function (Blueprint $table) {
            $table->increments('id_layanan');
            $table->enum('kategori', ['kiloan', 'self service'])->default('kiloan');
            $table->string('nama_layanan', 30);
            $table->decimal('minimal_kg', 8, 2);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan');
    }
};

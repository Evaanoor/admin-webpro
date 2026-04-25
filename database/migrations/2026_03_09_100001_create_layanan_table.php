<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('layanan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_layanan');
            $table->string('slug')->unique();
            $table->string('ikon')->nullable()->comment('Nama ikon atau path gambar');
            $table->string('deskripsi_singkat')->nullable();
            $table->text('deskripsi')->nullable();
            $table->json('fitur_layanan')->nullable()->comment('Array daftar ceklis fitur');
            $table->boolean('is_active')->default(true);
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('layanan');
    }
};

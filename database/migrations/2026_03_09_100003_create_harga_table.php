<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('harga', function (Blueprint $table) {
            $table->id();
            $table->string('nama_paket');
            $table->string('slug')->unique();
            $table->string('deskripsi')->nullable();
            $table->integer('harga')->comment('Harga dalam Rupiah');
            $table->string('durasi_pengerjaan')->nullable()->comment('Misal: 3-5 hari');
            $table->integer('jumlah_revisi')->default(0);
            $table->json('fitur_detail')->nullable()->comment('Array daftar fitur paket');
            $table->boolean('is_populer')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('harga');
    }
};

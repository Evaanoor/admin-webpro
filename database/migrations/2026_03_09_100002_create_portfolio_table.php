<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolio', function (Blueprint $table) {
            $table->id();
            $table->string('judul_proyek');
            $table->string('slug')->unique();
            $table->string('kategori')->comment('Pendidikan, Ecommerce, Jasa, dll');
            $table->text('deskripsi')->nullable();
            $table->string('gambar_thumbnail')->nullable();
            $table->string('url_link')->nullable()->comment('Link ke website klien');
            $table->string('gradient_from')->default('#06b6d4');
            $table->string('gradient_to')->default('#3b82f6');
            $table->boolean('is_active')->default(true);
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('berita', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained('kategori_berita')->cascadeOnDelete();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('gambar')->nullable(); // upload gambar
            $table->text('konten');
            $table->enum('status_publish', ['draft', 'publish'])->default('draft');
             $table->enum('status_headline', ['ya', 'tidak'])->default('tidak');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('berita');
    }
};

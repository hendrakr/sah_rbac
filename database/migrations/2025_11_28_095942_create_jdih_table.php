<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('jdih', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_produk_hukum', 150);
            $table->string('nomor_peraturan', 150);
            $table->year('tahun');
            $table->string('tentang', 150);
            $table->string('file'); // nama file PDF atau dokumen
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('jdih');
    }
};

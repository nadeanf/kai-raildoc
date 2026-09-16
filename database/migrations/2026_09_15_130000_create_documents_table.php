<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('nomor')->unique();
            $table->string('nama');
            $table->string('lingkup');
            $table->string('kategori');
            $table->string('jenis');
            $table->string('klasifikasi');
            $table->string('versi')->default('1.0');
            $table->date('tanggal_rilis');
            $table->string('status')->default('Aktif');
            $table->string('masa_retensi');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['lingkup', 'klasifikasi', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distributions', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->foreignId('document_id')->constrained('documents')->restrictOnDelete();
            $table->string('jenis');
            $table->string('pelaksana');
            $table->string('penerima');
            $table->string('sarana');
            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index(['tanggal', 'jenis', 'sarana']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distributions');
    }
};

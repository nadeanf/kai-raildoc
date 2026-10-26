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
        Schema::table('retention_settings', function (Blueprint $table) {
            $table->unsignedInteger('tahun_inaktif')->default(2)->after('tahun');
        });

        Schema::table('documents', function (Blueprint $table) {
            $table->string('masa_retensi_inaktif', 50)->nullable()->after('tanggal_akhir_retensi');
            $table->dateTime('tanggal_akhir_inaktif')->nullable()->after('masa_retensi_inaktif');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn(['masa_retensi_inaktif', 'tanggal_akhir_inaktif']);
        });

        Schema::table('retention_settings', function (Blueprint $table) {
            $table->dropColumn('tahun_inaktif');
        });
    }
};

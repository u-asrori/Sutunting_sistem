<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengukurans', function (Blueprint $table) {
            $table->id();

            // relasi ke anak
            $table->foreignId('anak_id')
                ->constrained('anaks')
                ->cascadeOnDelete();

            // data pengukuran
            $table->date('tanggal_ukur');
            $table->integer('usia_saat_ukur'); // dalam bulan

            $table->float('berat_badan');
            $table->float('tinggi_badan');

            // Z-Score
            $table->float('zscore_tb_u')->nullable();
            $table->float('zscore_bb_u')->nullable();
            $table->float('zscore_bb_tb')->nullable();

            // status gizi
            $table->string('status_tb_u')->nullable();
            $table->string('status_bb_u')->nullable();
            $table->string('status_bb_tb')->nullable();

            // hasil akhir sistem
            $table->string('status_stunting')->nullable();

            // rekomendasi
            $table->text('rekomendasi')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengukurans');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('anaks', function (Blueprint $table) {
            $table->dropColumn([
                'berat_badan',
                'tinggi_badan'
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('anaks', function (Blueprint $table) {
            $table->float('berat_badan')->nullable();
            $table->float('tinggi_badan')->nullable();
        });
    }
};
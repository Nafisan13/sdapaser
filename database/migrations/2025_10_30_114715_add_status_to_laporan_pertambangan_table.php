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
        Schema::table('laporan_pertambangan', function (Blueprint $table) {
            $table->string('status')->default('Menunggu');
        });

        Schema::table('laporan_pertanian', function (Blueprint $table) {
            $table->string('status')->default('Menunggu');
        });

        Schema::table('laporan_energi', function (Blueprint $table) {
            $table->string('status')->default('Menunggu');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('laporan_pertambangan', function (Blueprint $table) {
            //
        });
    }
};

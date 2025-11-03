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
        Schema::create('laporan_pertambangan', function (Blueprint $table) {
            $table->id();
            $table->string('no_laporan')->unique();
            $table->string('nama');
            $table->string('desa');
            $table->string('nomor_hp');
            $table->text('isi_laporan');
            $table->string('lampiran_foto')->nullable();
            $table->string('lampiran_dokumen')->nullable();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_pertambangan');
    }
};

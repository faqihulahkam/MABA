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
        Schema::create('surah', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('referensi')->nullable();
            $table->unsignedInteger('jumlah_ayat')->nullable();
            $table->timestamps();
        });

        Schema::create('tahfidz', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->constrained('santri')->cascadeOnDelete();
            $table->foreignId('ustaz_id')->constrained('ustaz')->cascadeOnDelete();
            $table->foreignId('surah_id')->constrained('surah')->cascadeOnDelete();
            $table->unsignedInteger('ayat_mulai');
            $table->unsignedInteger('ayat_selesai');
            $table->date('tanggal');
            $table->string('status');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tahfidz');
        Schema::dropIfExists('surah');
    }
};


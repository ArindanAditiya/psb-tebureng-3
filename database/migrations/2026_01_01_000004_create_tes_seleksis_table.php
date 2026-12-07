<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tes_seleksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_awal_id')->constrained('pendaftaran_awals')->cascadeOnDelete();
            $table->unsignedTinyInteger('membaca')->nullable();
            $table->unsignedTinyInteger('hafalan')->nullable();
            $table->unsignedTinyInteger('menulis')->nullable();
            $table->unsignedTinyInteger('pengetahuan')->nullable();
            $table->string('status')->default('Belum dinilai');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tes_seleksis');
    }
};

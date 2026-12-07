<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran_awals', function (Blueprint $table) {
            $table->id();
            $table->string('nama_wali');
            $table->string('no_whatsapp');
            $table->string('nama_santri');
            $table->date('tanggal_lahir')->nullable();
            $table->string('unit_pendidikan')->default('SMP');
            $table->string('pas_foto_path')->nullable();
            $table->string('pas_foto_name')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_awals');
    }
};

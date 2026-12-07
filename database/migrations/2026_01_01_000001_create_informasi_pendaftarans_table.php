<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('informasi_pendaftarans', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('periode')->default('2025/2026');
            $table->string('jenis')->default('Panduan pendaftaran');
            $table->longText('isi_html');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('informasi_pendaftarans');
    }
};

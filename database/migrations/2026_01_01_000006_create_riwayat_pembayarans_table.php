<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_ulang_id')->constrained('pendaftaran_ulangs')->cascadeOnDelete();
            $table->unsignedBigInteger('nominal');
            $table->unsignedBigInteger('tunggakan')->default(0);
            $table->string('tanggal_pembayaran');
            $table->string('status_konfirmasi')->default('Menunggak');
            $table->string('bukti_path')->nullable();
            $table->string('bukti_name')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_pembayarans');
    }
};

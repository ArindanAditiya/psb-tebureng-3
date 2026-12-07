<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran_ulangs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_awal_id')->nullable()->constrained('pendaftaran_awals')->nullOnDelete();
            $table->string('nama_wali');
            $table->string('no_whatsapp');
            $table->string('nama_santri');
            $table->date('tanggal_lahir')->nullable();
            $table->string('unit_pendidikan')->default('SMP');
            $table->string('ktp_path')->nullable();
            $table->string('ktp_name')->nullable();
            $table->string('kk_path')->nullable();
            $table->string('kk_name')->nullable();
            $table->string('pas_foto_path')->nullable();
            $table->string('pas_foto_name')->nullable();
            $table->string('akta_path')->nullable();
            $table->string('akta_name')->nullable();
            $table->string('ijazah_path')->nullable();
            $table->string('ijazah_name')->nullable();
            $table->string('bukti_pembayaran_path')->nullable();
            $table->string('bukti_pembayaran_name')->nullable();
            $table->string('status_konfirmasi')->default('Menunggu konfirmasi');
            $table->string('status_pembayaran')->default('Baru submit');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_ulangs');
    }
};

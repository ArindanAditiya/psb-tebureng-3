<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biaya_pendaftarans', function (Blueprint $table) {
            $table->id();
            $table->string('periode');
            $table->string('untuk');
            $table->unsignedBigInteger('nominal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('biaya_pendaftarans');
    }
};

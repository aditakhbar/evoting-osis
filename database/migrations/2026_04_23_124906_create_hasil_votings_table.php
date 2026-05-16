<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hasil_votings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('siswa_id');
            $table->unsignedBigInteger('kandidat_id');
            $table->unsignedBigInteger('pemilihan_id');
            $table->timestamp('voted_at');
            $table->timestamps();

            $table->foreign('siswa_id')->references('id')->on('siswas')->cascadeOnDelete();
            $table->foreign('kandidat_id')->references('id')->on('kandidats')->cascadeOnDelete();
            $table->foreign('pemilihan_id')->references('id')->on('pemilihans')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hasil_votings');
    }
};
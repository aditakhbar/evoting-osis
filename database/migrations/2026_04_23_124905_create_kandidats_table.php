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
        Schema::create('kandidats', function (Blueprint $table) {
$table->id();
$table->foreignId('pemilihan_id')->constrained()->cascadeOnDelete();
$table->string('nama');
$table->string('kelas');
$table->string('foto')->nullable();
$table->text('visi');
$table->text('misi');
$table->integer('nomor_urut');
$table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kandidats');
    }
};

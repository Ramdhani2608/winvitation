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
        Schema::create('guests', function (Blueprint $table) {
            $table->id('id_tamu');
            $table->string('nama_tamu');
            $table->string('no_hp');
            $table->text('alamat');
            $table->text('ucapan')->nullable();
            $table->enum('keterangan', ['hadir', 'tidak_hadir', 'belum_konfirmasi'])->default('belum_konfirmasi');
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guests');
    }
};

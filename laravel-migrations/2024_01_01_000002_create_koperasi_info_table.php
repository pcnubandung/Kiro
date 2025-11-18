<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('koperasi_info', function (Blueprint $table) {
            $table->id();
            $table->string('nama_koperasi');
            $table->text('alamat')->nullable();
            $table->string('nomor_telpon')->nullable();
            $table->string('email')->nullable();
            $table->string('nomor_induk_koperasi')->nullable();
            $table->string('nomor_induk_berusaha')->nullable();
            $table->string('nomor_badan_hukum')->nullable();
            $table->date('tanggal_berdiri')->nullable();
            $table->string('logo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('koperasi_info');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('nomor')->unique();
            $table->string('modul', 100);
            $table->string('halaman_menu');
            $table->string('judul');
            $table->longText('penjelasan')->nullable();
            $table->string('prioritas', 20)->default('Sedang');
            $table->string('status', 20)->default('Belum');
            $table->string('pic')->nullable();
            $table->date('tanggal_diminta')->nullable();
            $table->string('catatan_diminta')->nullable();
            $table->date('selesai_dikerjakan')->nullable();
            $table->date('diverifikasi_tanggal')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('prioritas');
            $table->index('selesai_dikerjakan');
            $table->index('modul');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->unique()->constrained()->cascadeOnDelete();
            $table->date('tanggal_cek')->nullable();
            $table->string('dicek_oleh')->nullable();
            $table->text('langkah_uji')->nullable();
            $table->text('hasil')->nullable();
            $table->string('tautan_bukti')->nullable();
            $table->boolean('ada_bukti')->default(false);
            $table->string('status_bukti', 20)->default('BUKTI KURANG');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_verifications');
    }
};

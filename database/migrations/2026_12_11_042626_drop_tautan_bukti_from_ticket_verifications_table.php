<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ticket_verifications', function (Blueprint $table) {
            $table->dropColumn('tautan_bukti');
        });
    }

    public function down(): void
    {
        Schema::table('ticket_verifications', function (Blueprint $table) {
            $table->string('tautan_bukti')->nullable()->after('hasil');
        });
    }
};

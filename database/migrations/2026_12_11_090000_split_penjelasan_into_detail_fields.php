<?php

use App\Services\PenjelasanDetail;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tickets', function (Blueprint $table): void {
            $table->longText('kondisi_sekarang')->nullable()->after('judul');
            $table->longText('hasil_diharapkan')->nullable()->after('kondisi_sekarang');
            $table->longText('hasil_validasi')->nullable()->after('hasil_diharapkan');
        });

        DB::table('tickets')
            ->select(['id', 'penjelasan'])
            ->orderBy('id')
            ->chunkById(100, function ($tickets): void {
                foreach ($tickets as $ticket) {
                    DB::table('tickets')
                        ->where('id', $ticket->id)
                        ->update(PenjelasanDetail::parse($ticket->penjelasan));
                }
            });

        Schema::table('tickets', function (Blueprint $table): void {
            $table->dropColumn('penjelasan');
        });
    }

    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table): void {
            $table->longText('penjelasan')->nullable()->after('judul');
        });

        DB::table('tickets')
            ->select(['id', 'kondisi_sekarang', 'hasil_diharapkan', 'hasil_validasi'])
            ->orderBy('id')
            ->chunkById(100, function ($tickets): void {
                foreach ($tickets as $ticket) {
                    DB::table('tickets')
                        ->where('id', $ticket->id)
                        ->update([
                            'penjelasan' => PenjelasanDetail::compose(
                                $ticket->kondisi_sekarang,
                                $ticket->hasil_diharapkan,
                                $ticket->hasil_validasi,
                            ),
                        ]);
                }
            });

        Schema::table('tickets', function (Blueprint $table): void {
            $table->dropColumn(['kondisi_sekarang', 'hasil_diharapkan', 'hasil_validasi']);
        });
    }
};

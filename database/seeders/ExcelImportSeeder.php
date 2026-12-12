<?php

namespace Database\Seeders;

use App\Models\Ticket;
use App\Models\TicketVerification;
use App\Services\PenjelasanDetail;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class ExcelImportSeeder extends Seeder
{
    /**
     * Ticket numbers kept from the reference workbook
     * "Ticket Perbaikan with detail — Neo Dexter (QA).xlsx".
     *
     * @var array<int, int>
     */
    public const SELECTED_NOMOR = [1, 10, 13, 16, 20, 23, 25];

    /**
     * Seed the tickets table with the selected rows of the reference Excel file.
     * Use `php artisan tickets:import {file}` to load the whole workbook.
     */
    public function run(): void
    {
        $path = database_path('seeders/data/tickets.json');

        if (! is_file($path)) {
            return;
        }

        /** @var array<int, array<string, mixed>> $rows */
        $rows = json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);

        foreach ($rows as $row) {
            if (! in_array((int) $row['nomor'], self::SELECTED_NOMOR, true)) {
                continue;
            }

            $sections = PenjelasanDetail::parse($row['penjelasan'] ?? null);

            $ticket = Ticket::updateOrCreate(
                ['nomor' => (int) $row['nomor']],
                [
                    'modul' => $row['modul'],
                    'halaman_menu' => $row['halaman_menu'],
                    'judul' => $row['judul'],
                    'kondisi_sekarang' => $sections['kondisi_sekarang'],
                    'hasil_diharapkan' => $sections['hasil_diharapkan'],
                    'hasil_validasi' => $sections['hasil_validasi'],
                    'prioritas' => $row['prioritas'],
                    'status' => $row['status'],
                    'pic' => $row['pic'],
                    'tanggal_diminta' => $row['tanggal_diminta'] !== null ? Carbon::parse($row['tanggal_diminta']) : null,
                    'catatan_diminta' => $row['catatan_diminta'],
                    'selesai_dikerjakan' => $row['selesai_dikerjakan'] !== null ? Carbon::parse($row['selesai_dikerjakan']) : null,
                    'diverifikasi_tanggal' => $row['diverifikasi_tanggal'] !== null ? Carbon::parse($row['diverifikasi_tanggal']) : null,
                ],
            );

            TicketVerification::updateOrCreate(
                ['ticket_id' => $ticket->id],
                [
                    'tanggal_cek' => null,
                    'dicek_oleh' => null,
                    'langkah_uji' => null,
                    'hasil' => null,
                    'ada_bukti' => false,
                    'status_bukti' => 'BUKTI KURANG',
                ],
            );
        }
    }
}

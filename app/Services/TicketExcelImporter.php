<?php

namespace App\Services;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\TicketVerification;
use Illuminate\Support\Carbon;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Throwable;

class TicketExcelImporter
{
    /**
     * Import tickets from the reference workbook and return the imported count.
     */
    public function import(string $path): int
    {
        $reader = IOFactory::createReaderForFile($path);
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($path);

        $daftar = $spreadsheet->getSheetByName('Daftar Ticket') ?? $spreadsheet->getActiveSheet();
        $bukti = $spreadsheet->getSheetByName('Bukti Pengecekan');

        $headerRow = $this->findHeaderRow($daftar);
        $imported = 0;

        for ($row = $headerRow + 1; $row <= $daftar->getHighestRow(); $row++) {
            $nomor = $daftar->getCell("A{$row}")->getValue();

            if ($nomor === null || $nomor === '') {
                continue;
            }

            $status = $this->normalizeStatus((string) $daftar->getCell("H{$row}")->getValue());
            $target = $this->parseRequestedDate((string) $daftar->getCell("J{$row}")->getValue());

            $sections = PenjelasanDetail::parse($this->nullableString($daftar->getCell("E{$row}")->getValue()));

            $ticket = Ticket::updateOrCreate(
                ['nomor' => (int) $nomor],
                [
                    'modul' => (string) $daftar->getCell("B{$row}")->getValue(),
                    'halaman_menu' => (string) $daftar->getCell("C{$row}")->getValue(),
                    'judul' => (string) $daftar->getCell("D{$row}")->getValue(),
                    'kondisi_sekarang' => $sections['kondisi_sekarang'],
                    'hasil_diharapkan' => $sections['hasil_diharapkan'],
                    'hasil_validasi' => $sections['hasil_validasi'],
                    'prioritas' => $this->normalizePriority((string) $daftar->getCell("F{$row}")->getValue()),
                    'status' => $status,
                    'pic' => $this->nullableString($daftar->getCell("I{$row}")->getValue()),
                    'tanggal_diminta' => $target['date'],
                    'catatan_diminta' => $target['note'],
                    'selesai_dikerjakan' => $this->parseDate($daftar->getCell("K{$row}")->getValue()),
                    'diverifikasi_tanggal' => $this->parseDate($daftar->getCell("L{$row}")->getValue()),
                ],
            );

            if ($bukti instanceof Worksheet) {
                $this->syncVerification($ticket, $bukti, $row);
            }

            $imported++;
        }

        $spreadsheet->disconnectWorksheets();

        return $imported;
    }

    private function syncVerification(Ticket $ticket, Worksheet $sheet, int $row): void
    {
        if ((int) $sheet->getCell("A{$row}")->getValue() !== $ticket->nomor) {
            return;
        }

        TicketVerification::updateOrCreate(
            ['ticket_id' => $ticket->id],
            [
                'tanggal_cek' => $this->parseDate($sheet->getCell("F{$row}")->getValue()),
                'dicek_oleh' => $this->nullableString($sheet->getCell("G{$row}")->getValue()),
                'langkah_uji' => $this->nullableString($sheet->getCell("H{$row}")->getValue()),
                'hasil' => $this->nullableString($sheet->getCell("I{$row}")->getValue()),
                'ada_bukti' => (bool) $sheet->getCell("J{$row}")->getValue(),
                'status_bukti' => $this->nullableString($sheet->getCell("K{$row}")->getValue()) ?? 'BUKTI KURANG',
            ],
        );
    }

    private function findHeaderRow(Worksheet $sheet): int
    {
        for ($row = 1; $row <= 20; $row++) {
            if (mb_strtolower(trim((string) $sheet->getCell("A{$row}")->getValue())) === 'no') {
                return $row;
            }
        }

        return 6;
    }

    private function normalizePriority(string $value): string
    {
        $priority = TicketPriority::tryFrom(trim($value));

        return $priority?->value ?? TicketPriority::Sedang->value;
    }

    private function normalizeStatus(string $value): string
    {
        return match (mb_strtolower(trim($value))) {
            'selesai' => TicketStatus::Selesai->value,
            'progress' => TicketStatus::Progress->value,
            default => TicketStatus::Belum->value,
        };
    }

    /**
     * @return array{date: string|null, note: string|null}
     */
    private function parseRequestedDate(string $value): array
    {
        $value = trim($value);

        if ($value === '') {
            return ['date' => null, 'note' => null];
        }

        $note = null;
        if (preg_match('/\((.*)\)/', $value, $matches) === 1) {
            $note = trim($matches[1]);
        }

        $date = null;
        if (preg_match('/(\d{1,2}\s+[A-Za-z]{3,}\s+\d{4})/', $value, $matches) === 1) {
            try {
                $date = Carbon::createFromLocaleFormat('d M Y', 'id', $matches[1])->toDateString();
            } catch (Throwable) {
                $date = null;
            }
        }

        return ['date' => $date, 'note' => $note];
    }

    private function parseDate(mixed $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_numeric($value)) {
            return Carbon::instance(Date::excelToDateTimeObject((float) $value))->toDateString();
        }

        try {
            return Carbon::parse((string) $value)->toDateString();
        } catch (Throwable) {
            return null;
        }
    }

    private function nullableString(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }
}

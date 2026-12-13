<?php

namespace App\Services;

use App\Models\Ticket;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Menyusun file .txt satu ticket dengan format laporan investigasi:
 * kop (judul + Modul + Metode), isi "Kondisi sekarang" apa adanya, lalu
 * bagian "Yang diharapkan" bila diisi.
 *
 * Isi field ditulis apa adanya — bullet dan nomor mengikuti yang diketik
 * di field detail ticket, tidak ditambah atau dihapus oleh exporter.
 *
 * "Hasil validasi" sengaja tidak ikut: file ini dibaca sebagai laporan
 * masalah, sedangkan catatan validasi tetap tersimpan di aplikasi.
 */
class TicketTextExporter
{
    private const WIDTH = 80;

    private const RULE = '--------------------------------------------------------------------------------';

    private const BAR = '================================================================================';

    public function download(Ticket $ticket): StreamedResponse
    {
        $filename = 'Ticket-'.$ticket->nomor.'-'.now()->format('Ymd').'.txt';

        return response()->streamDownload(function () use ($ticket): void {
            echo $this->render($ticket);
        }, $filename, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function render(Ticket $ticket): string
    {
        $blocks = [];
        $blocks[] = $this->header($ticket);

        $blocks[] = $this->verbatim($ticket->kondisi_sekarang);

        $harapan = $this->verbatim($ticket->hasil_diharapkan);
        if ($harapan !== '') {
            $blocks[] = $this->titled('YANG DIHARAPKAN / RENCANA PERBAIKAN', $harapan);
        }

        $blocks[] = $this->footer($ticket);

        return implode("\r\n\r\n\r\n", array_filter($blocks, fn (string $block): bool => trim($block) !== ''))."\r\n";
    }

    private function header(Ticket $ticket): string
    {
        $module = collect([$ticket->modul, $ticket->halaman_menu])
            ->filter(fn (?string $part): bool => filled($part))
            ->implode(' / ');

        $lines = [
            self::BAR,
            $this->centre('LAPORAN INVESTIGASI MASALAH TAMBAHAN (KELUHAN PAK ANTONY)'),
            'Modul : '.($module !== '' ? $module : '-'),
            'Metode: '.($ticket->metode ?: '-'),
            self::BAR,
        ];

        return implode("\r\n", $lines);
    }

    private function footer(Ticket $ticket): string
    {
        $lines = [self::BAR];

        if ($ticket->status->isFinished()) {
            $closing = 'Status : Selesai diperbaiki';

            if ($ticket->selesai_dikerjakan !== null) {
                $closing .= ' dan selesai dikerjakan '.$ticket->selesai_dikerjakan->locale('id')->translatedFormat('d F Y');
            }

            $lines[] = $closing.'.';
        } else {
            $lines[] = 'Status : Belum diperbaiki, menunggu pengerjaan.';
        }

        $lines[] = 'Dibuat: '.Carbon::now()->locale('id')->translatedFormat('d F Y').' (ticket #'.$ticket->nomor.')';
        $lines[] = self::BAR;

        return implode("\r\n", $lines);
    }

    private function titled(string $title, string $body): string
    {
        return $title."\r\n".self::RULE."\r\n".$body;
    }

    /**
     * Tulis isi field apa adanya: bullet, nomor, dan urutan baris tidak
     * ditambah atau diubah oleh exporter. Hanya dibungkus pada kolom 80,
     * dan baris yang menjorok tetap menjorok.
     */
    private function verbatim(?string $text): string
    {
        $text = trim(str_replace(["\r\n", "\r"], "\n", (string) $text));

        if ($text === '') {
            return '';
        }

        $out = [];

        foreach (explode("\n", $text) as $line) {
            $line = rtrim($line);

            if ($line === '') {
                $out[] = '';

                continue;
            }

            $indent = mb_substr($line, 0, mb_strlen($line) - mb_strlen(ltrim($line)));
            $line = ltrim($line);

            if ($indent === '' && mb_strlen($line) <= self::WIDTH) {
                $out[] = $line;

                continue;
            }

            $wrapped = $this->wrap($line, $indent, $indent.'  ');

            // Baris pendek yang menjorok: pertahankan indent aslinya.
            if ($indent !== '' && mb_strlen($line) + mb_strlen($indent) <= self::WIDTH) {
                $wrapped = $indent.$line;
            }

            $out[] = $wrapped;
        }

        return implode("\r\n", $out);
    }

    /**
     * Bungkus baris pada kolom 80; lanjutan menjorok tiga spasi.
     */
    private function wrap(string $line, string $firstPrefix, string $continuation = '  '): string
    {
        $width = self::WIDTH - mb_strlen($continuation);

        $words = preg_split('/\s+/', $line) ?: [];
        $lines = [];
        $current = $firstPrefix;

        foreach ($words as $word) {
            if ($word === '') {
                continue;
            }

            $candidate = rtrim($current).' '.$word;

            if (mb_strlen($candidate) > $width && rtrim($current) !== rtrim($firstPrefix)) {
                $lines[] = $current;
                $current = $continuation.$word;

                continue;
            }

            $current = $candidate;
        }

        $lines[] = $current;

        return implode("\r\n", $lines);
    }

    private function centre(string $text): string
    {
        $padding = max(0, (int) floor((self::WIDTH - mb_strlen($text)) / 2));

        return str_repeat(' ', $padding).$text;
    }
}

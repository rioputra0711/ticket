<?php

namespace App\Services;

use App\Models\Ticket;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Menyusun file .txt satu ticket dengan format laporan investigasi:
 * kop (judul + Modul + Metode), bagian masalah bernomor A/B/C, lalu
 * bagian "Yang diharapkan" dan "Hasil validasi" bila diisi.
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

        $blocks[] = $this->sections($ticket->kondisi_sekarang);

        $harapan = $this->orderedList($ticket->hasil_diharapkan);
        if ($harapan !== '') {
            $blocks[] = $this->titled('YANG DIHARAPKAN / RENCANA PERBAIKAN', $harapan);
        }

        $validasi = $this->sections($ticket->hasil_validasi);
        if ($validasi !== '') {
            $blocks[] = $this->titled('HASIL VALIDASI', $validasi);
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
     * Susun bagian A, B, C, ... Satu baris "Label: isi" dianggap awal bagian
     * baru; baris lain digabung ke bagian yang sedang berjalan.
     */
    private function sections(?string $text): string
    {
        $sections = $this->parse($text);

        if ($sections === []) {
            return '';
        }

        $letters = range('A', 'Z');
        $blocks = [];

        foreach ($sections as $index => $section) {
            $heading = ($letters[$index] ?? (string) ($index + 1)).'. '.$section['title'];
            $body = $this->bulletList($section['body']);

            $blocks[] = $heading.($body !== '' ? "\r\n".$body : '');
        }

        return implode("\r\n\r\n", $blocks);
    }

    private function orderedList(?string $text): string
    {
        $items = $this->parseOrdered($text);

        if ($items === []) {
            return '';
        }

        $out = [];

        foreach ($items as $index => $item) {
            $out[] = $this->wrap($item, ($index + 1).'. ');
        }

        return implode("\r\n", $out);
    }

    /**
     * @return array<int, string>
     */
    private function parseOrdered(?string $text): array
    {
        $items = [];

        foreach (explode("\n", str_replace(["\r\n", "\r"], "\n", (string) $text)) as $line) {
            $line = trim($line);

            if ($line === '') {
                continue;
            }

            $clean = $this->stripMarker($line);

            if ($clean !== '') {
                $items[] = $clean;
            }
        }

        return $items;
    }

    /**
     * @return array<int, array{title: string, body: array<int, string>}>
     */
    private function parse(?string $text): array
    {
        $text = trim(str_replace(["\r\n", "\r"], "\n", (string) $text));

        if ($text === '') {
            return [];
        }

        $sections = [];

        foreach (explode("\n", $text) as $line) {
            $line = trim($line);

            if ($line === '') {
                continue;
            }

            $clean = $this->stripMarker($line);
            $isLabel = $this->isLabel($line);
            $isNumbered = preg_match('/^\d+[.)]\s*/', $line) === 1;

            if ($isLabel) {
                $colon = mb_strpos($clean, ':');

                $sections[] = [
                    'title' => $this->titleCase(rtrim(mb_substr($clean, 0, $colon), ' .')),
                    'body' => [],
                ];

                $rest = trim(mb_substr($clean, $colon + 1));

                if ($rest !== '') {
                    $sections[count($sections) - 1]['body'][] = $rest;
                }

                continue;
            }

            if ($sections === []) {
                $sections[] = $isNumbered
                    ? ['title' => $this->titleCase($this->leadSentence($clean)), 'body' => []]
                    : ['title' => $this->titleCase($clean), 'body' => []];

                if ($isNumbered && $this->tailSentence($clean) !== '') {
                    $sections[0]['body'][] = $this->tailSentence($clean);
                }

                continue;
            }

            $sections[count($sections) - 1]['body'][] = $clean;
        }

        return $sections;
    }

    private function leadSentence(string $text): string
    {
        $position = mb_strpos($text, '. ');

        return $position === false ? $text : mb_substr($text, 0, $position);
    }

    private function tailSentence(string $text): string
    {
        $position = mb_strpos($text, '. ');

        return $position === false ? '' : trim(mb_substr($text, $position + 2));
    }

    /**
     * @param  array<int, string>  $lines
     */
    private function bulletList(array $lines): string
    {
        $out = [];

        foreach ($lines as $line) {
            $out[] = $this->wrap($line, '- ');
        }

        return implode("\r\n", $out);
    }

    /**
     * Bungkus baris pada kolom 80; lanjutan menjorok tiga spasi.
     */
    private function wrap(string $line, string $firstPrefix): string
    {
        $continuation = '  ';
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

    private function stripMarker(string $line): string
    {
        $line = (string) preg_replace('/^\d+[.)]\s*/', '', $line);
        $line = (string) preg_replace('/^[-*\x{2022}]\s*/u', '', $line);

        return trim($line);
    }

    /**
     * Baris "Label: isi" jadi judul bagian. Baris yang sudah bernomor
     * ("1. ...") tetap dianggap isi.
     */
    private function isLabel(string $line): bool
    {
        $line = trim($line);

        if (preg_match('/^\d+[.)]\s*/', $line) === 1) {
            return false;
        }

        $position = mb_strpos($line, ':');

        return $position !== false && $position > 0 && $position <= 80;
    }

    private function titleCase(string $title): string
    {
        $title = (string) preg_replace('/\s+/', ' ', $title);

        return mb_strtoupper($title);
    }

    private function centre(string $text): string
    {
        $padding = max(0, (int) floor((self::WIDTH - mb_strlen($text)) / 2));

        return str_repeat(' ', $padding).$text;
    }
}

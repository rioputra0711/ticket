<?php

namespace App\Services;

/**
 * Memecah kolom "Penjelasan Detail" dari workbook Excel jadi tiga field
 * ticket: kondisi sekarang, hasil yang diharapkan, dan hasil validasi.
 */
class PenjelasanDetail
{
    /**
     * Judul bagian yang dikenali beserta field tujuannya.
     *
     * @var array<string, string>
     */
    private const SECTIONS = [
        'KONDISI SEKARANG' => 'kondisi_sekarang',
        'YANG DIHARAPKAN' => 'hasil_diharapkan',
        'HASIL VALIDASI' => 'hasil_validasi',
        'HASIL VERIFIKASI' => 'hasil_validasi',
        'VERIFIKASI' => 'hasil_validasi',
        'CATATAN TEKNIS' => 'hasil_validasi',
        'BUKTI' => 'hasil_validasi',
        'CATATAN' => 'hasil_validasi',
    ];

    /**
     * @return array{kondisi_sekarang: string|null, hasil_diharapkan: string|null, hasil_validasi: string|null}
     */
    public static function parse(?string $text): array
    {
        $result = [
            'kondisi_sekarang' => null,
            'hasil_diharapkan' => null,
            'hasil_validasi' => null,
        ];

        $text = self::normalize($text);

        if ($text === null) {
            return $result;
        }

        if (preg_match_all(self::pattern(), $text, $matches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE) === 0) {
            $result['kondisi_sekarang'] = $text;

            return $result;
        }

        $buckets = [];

        $preamble = trim(substr($text, 0, $matches[0][0][1]));

        if ($preamble !== '') {
            $buckets['kondisi_sekarang'][] = $preamble;
        }

        foreach ($matches as $index => $match) {
            $title = strtoupper($match[1][0]);
            $field = self::SECTIONS[$title] ?? 'hasil_validasi';

            $start = $match[0][1] + strlen($match[0][0]);
            $end = $matches[$index + 1][0][1] ?? strlen($text);
            $body = trim(substr($text, $start, $end - $start));

            if ($body !== '') {
                $buckets[$field][] = $body;
            }
        }

        foreach ($buckets as $field => $parts) {
            $result[$field] = implode("\n\n", $parts);
        }

        return $result;
    }

    /**
     * Susun ulang ketiga field jadi satu kolom "Penjelasan Detail".
     */
    public static function compose(?string $kondisiSekarang, ?string $hasilDiharapkan, ?string $hasilValidasi): ?string
    {
        $parts = [];

        if (filled($kondisiSekarang)) {
            $parts[] = 'KONDISI SEKARANG: '.trim((string) $kondisiSekarang);
        }

        if (filled($hasilDiharapkan)) {
            $parts[] = 'YANG DIHARAPKAN: '.trim((string) $hasilDiharapkan);
        }

        if (filled($hasilValidasi)) {
            $parts[] = 'HASIL VALIDASI: '.trim((string) $hasilValidasi);
        }

        return $parts === [] ? null : implode("\n\n", $parts);
    }

    private static function pattern(): string
    {
        $titles = array_keys(self::SECTIONS);

        usort($titles, fn (string $a, string $b): int => mb_strlen($b) <=> mb_strlen($a));

        $alternation = implode('|', array_map(
            fn (string $title): string => preg_quote($title, '/'),
            $titles,
        ));

        return '/(?:^|(?<=[\s.!?:]))('.$alternation.')\s*(?:\([^)]*\))?\s*[:.]\s*/iu';
    }

    private static function normalize(?string $text): ?string
    {
        if ($text === null) {
            return null;
        }

        $text = str_replace(["\r\n", "\r"], "\n", $text);
        $text = (string) preg_replace('/\n{3,}/', "\n\n", $text);
        $text = trim($text);

        return $text === '' ? null : $text;
    }
}

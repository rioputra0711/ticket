<?php

namespace Tests\Unit;

use App\Services\PenjelasanDetail;
use PHPUnit\Framework\TestCase;

class PenjelasanDetailTest extends TestCase
{
    public function test_it_splits_sections_into_the_three_fields(): void
    {
        $sections = PenjelasanDetail::parse(
            "KONDISI SEKARANG: Preview menumpang di layout aplikasi.\n"
            ."YANG DIHARAPKAN:\n"
            ."1. Dokumen terbuka di tab baru.\n"
            .'2. Lebar penuh layar.'
        );

        $this->assertSame('Preview menumpang di layout aplikasi.', $sections['kondisi_sekarang']);
        $this->assertSame("1. Dokumen terbuka di tab baru.\n2. Lebar penuh layar.", $sections['hasil_diharapkan']);
        $this->assertNull($sections['hasil_validasi']);
    }

    public function test_it_handles_headers_without_newlines_and_a_dot_separator(): void
    {
        $sections = PenjelasanDetail::parse(
            'KONDISI SEKARANG: Data customer langsung masuk master.YANG DIHARAPKAN. Data masuk tabel temporary.'
        );

        $this->assertSame('Data customer langsung masuk master.', $sections['kondisi_sekarang']);
        $this->assertSame('Data masuk tabel temporary.', $sections['hasil_diharapkan']);
    }

    public function test_it_keeps_extra_sections_in_hasil_validasi(): void
    {
        $sections = PenjelasanDetail::parse(
            "KONDISI SEKARANG: Tombol print kecil.\n"
            ."YANG DIHARAPKAN: Tombol print besar.\n"
            ."CATATAN TEKNIS:\n"
            .'1. Pakai cara yang sama seperti halaman lain.'
        );

        $this->assertSame('Tombol print kecil.', $sections['kondisi_sekarang']);
        $this->assertSame('Tombol print besar.', $sections['hasil_diharapkan']);
        $this->assertSame('1. Pakai cara yang sama seperti halaman lain.', $sections['hasil_validasi']);
    }

    public function test_text_without_headers_becomes_kondisi_sekarang(): void
    {
        $sections = PenjelasanDetail::parse('Error saat ekspor ke excel.');

        $this->assertSame('Error saat ekspor ke excel.', $sections['kondisi_sekarang']);
        $this->assertNull($sections['hasil_diharapkan']);
        $this->assertNull($sections['hasil_validasi']);
    }

    public function test_blank_text_returns_empty_fields(): void
    {
        $sections = PenjelasanDetail::parse("  \n\n  ");

        $this->assertSame(
            ['kondisi_sekarang' => null, 'hasil_diharapkan' => null, 'hasil_validasi' => null],
            $sections,
        );
    }

    public function test_it_composes_the_fields_back_into_one_column(): void
    {
        $text = PenjelasanDetail::compose('Masalah A.', 'Harapan B.', null);

        $this->assertSame("KONDISI SEKARANG: Masalah A.\n\nYANG DIHARAPKAN: Harapan B.", $text);
        $this->assertNull(PenjelasanDetail::compose(null, null, null));
    }
}

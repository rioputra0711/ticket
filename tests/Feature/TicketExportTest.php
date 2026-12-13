<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\TicketVerification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Tests\TestCase;

class TicketExportTest extends TestCase
{
    use RefreshDatabase;

    private const REFERENCE_COLUMNS = [
        'No',
        'Modul',
        'Halaman / Menu',
        'Judul Ticket',
        'Penjelasan Detail',
        'Prioritas',
        'Selesai',
        'Status',
        'PIC',
        'minta dikerjakan pak webster (Tanggal)',
        'SELESAI DIKERJAKAN',
        'DIVERIFIKASI TANGGAL',
        'BUKTI VERIFIKASI QA',
    ];

    public function test_daftar_ticket_export_uses_reference_columns(): void
    {
        $ticket = Ticket::factory()->create([
            'nomor' => 1,
            'modul' => 'Ops / Job Order',
            'halaman_menu' => 'Print Dokumen',
            'judul' => 'Print Job Order tab baru',
            'prioritas' => 'Tinggi',
            'pic' => 'RIO, WEBSTER',
        ]);
        TicketVerification::factory()->create([
            'ticket_id' => $ticket->id,
            'hasil' => 'Sudah diperbaiki, tombol Action berfungsi.',
        ]);
        Ticket::factory()->selesai('2026-12-10')->create(['nomor' => 2]);

        $response = $this->get(route('exports.tickets'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        $this->assertStringContainsString('Ticket-Perbaikan-Neo-Dexter', (string) $response->headers->get('content-disposition'));

        $sheet = $this->sheetFromResponse($response->getFile()->getPathname());

        $this->assertSame('TICKET PERBAIKAN — NEO DEXTER', $sheet->getCell('A1')->getValue());
        $this->assertSame('Daftar Perbaikan dari modul Neo Dexter', $sheet->getCell('A2')->getValue());
        $this->assertStringStartsWith('Dibuat: ', (string) $sheet->getCell('A3')->getValue());

        $headers = [];
        for ($column = 1; $column <= 13; $column++) {
            $headers[] = $sheet->getCell([$column, 6])->getValue();
        }

        $this->assertSame(self::REFERENCE_COLUMNS, $headers);

        $this->assertSame('=COUNTA($D$7:$D$8)', $sheet->getCell('B4')->getValue());
        $this->assertSame('=COUNTIF($G$7:$G$8,"Selesai")', $sheet->getCell('D4')->getValue());
        $this->assertSame('=COUNTA($D$7:$D$8)-COUNTIF($G$7:$G$8,"Selesai")', $sheet->getCell('F4')->getValue());
        $this->assertSame('TOTAL TICKET', $sheet->getCell('A4')->getValue());
        $this->assertSame('SELESAI', $sheet->getCell('C4')->getValue());
        $this->assertSame('BELUM SELESAI', $sheet->getCell('E4')->getValue());
        $this->assertArrayHasKey('A1:I1', $sheet->getMergeCells());
        $this->assertSame(118.5, $sheet->getRowDimension(7)->getRowHeight());
        $this->assertSame('FF77909C', $sheet->getStyle('M6')->getFill()->getStartColor()->getARGB());

        $this->assertSame(1, (int) $sheet->getCell('A7')->getValue());
        $this->assertSame('Ops / Job Order', $sheet->getCell('B7')->getValue());
        $this->assertSame('Print Job Order tab baru', $sheet->getCell('D7')->getValue());
        $this->assertSame('Hasil: Sudah diperbaiki, tombol Action berfungsi.', $sheet->getCell('E7')->getValue());
        $this->assertSame('Tinggi', $sheet->getCell('F7')->getValue());
        $this->assertSame('Belum', $sheet->getCell('G7')->getValue());
        $this->assertSame('BELUM', $sheet->getCell('H7')->getValue());
        $this->assertSame('RIO, WEBSTER', $sheet->getCell('I7')->getValue());
        $this->assertSame('Sudah diperbaiki, tombol Action berfungsi.', $sheet->getCell('M7')->getValue());
        $this->assertSame('Selesai', $sheet->getCell('G8')->getValue());
        $this->assertSame('SELESAI', $sheet->getCell('H8')->getValue());
        $this->assertSame('dd mmm yyyy', $sheet->getStyle('K8')->getNumberFormat()->getFormatCode());

        $this->assertNull($sheet->getFreezePane());
    }

    public function test_long_content_is_split_across_extra_rows_without_clipping(): void
    {
        $ticket = Ticket::factory()->create(['nomor' => 1, 'judul' => 'Ticket dengan hasil sangat panjang']);
        $hasil = implode("\n", array_map(
            fn (int $i): string => 'Langkah '.$i.': '.str_repeat('hasil pengujian detail ', 12),
            range(1, 60),
        ));

        TicketVerification::factory()->create([
            'ticket_id' => $ticket->id,
            'langkah_uji' => $hasil,
            'hasil' => $hasil,
        ]);

        $sheet = $this->sheetFromResponse($this->get(route('exports.tickets'))->getFile()->getPathname());

        $highestRow = $sheet->getHighestRow();
        $this->assertGreaterThan(7, $highestRow);

        for ($row = 7; $row <= $highestRow; $row++) {
            $this->assertLessThanOrEqual(409.0, $sheet->getRowDimension($row)->getRowHeight());
        }

        $this->assertArrayHasKey('A7:A'.$highestRow, $sheet->getMergeCells());
        $this->assertSame('=COUNTA($D$7:$D$'.$highestRow.')', $sheet->getCell('B4')->getValue());

        $rebuilt = '';
        for ($row = 7; $row <= $highestRow; $row++) {
            $rebuilt .= (string) $sheet->getCell("M{$row}")->getValue()."\n";
        }

        $this->assertSame(
            preg_replace('/\s+/', ' ', trim($hasil)),
            preg_replace('/\s+/', ' ', trim($rebuilt)),
        );
    }

    public function test_bukti_pengecekan_splits_long_verification_text_without_clipping(): void
    {
        $ticket = Ticket::factory()->create(['nomor' => 1, 'judul' => 'Bukti panjang']);
        $hasil = implode("\n", array_map(
            fn (int $i): string => 'Langkah '.$i.': '.str_repeat('catatan verifikasi panjang ', 10),
            range(1, 50),
        ));

        TicketVerification::factory()->create([
            'ticket_id' => $ticket->id,
            'langkah_uji' => $hasil,
            'hasil' => $hasil,
        ]);

        $sheet = $this->sheetFromResponse($this->get(route('exports.verifications'))->getFile()->getPathname());

        $highestRow = $sheet->getHighestRow();
        $this->assertGreaterThan(7, $highestRow);

        for ($row = 7; $row <= $highestRow; $row++) {
            $this->assertLessThanOrEqual(409.0, $sheet->getRowDimension($row)->getRowHeight());
        }

        $this->assertArrayHasKey('A7:A'.$highestRow, $sheet->getMergeCells());
        $this->assertSame('=COUNTIF($K$7:$K$'.$highestRow.',"LENGKAP")', $sheet->getCell('D4')->getValue());
    }

    public function test_daftar_ticket_export_also_fills_penjelasan_detail_from_verification(): void
    {
        $ticket = Ticket::factory()->create(['nomor' => 1]);
        TicketVerification::factory()->create([
            'ticket_id' => $ticket->id,
            'masalah' => 'Filter assignee tidak bisa dipakai.',
            'hasil' => 'Filter sudah aktif.',
        ]);

        $sheet = $this->sheetFromResponse($this->get(route('exports.tickets'))->getFile()->getPathname());

        $this->assertSame(
            "Masalah: Filter assignee tidak bisa dipakai.\n\nHasil: Filter sudah aktif.",
            $sheet->getCell('E7')->getValue()
        );
    }

    public function test_bukti_pengecekan_export_uses_reference_columns(): void
    {
        Ticket::factory()->create(['nomor' => 1, 'judul' => 'Print Job Order']);

        $response = $this->get(route('exports.verifications'));

        $response->assertOk();

        $sheet = $this->sheetFromResponse($response->getFile()->getPathname());

        $this->assertSame('BUKTI PENGECEKAN — NEO DEXTER', $sheet->getCell('A1')->getValue());

        $headers = [];
        for ($column = 1; $column <= 11; $column++) {
            $headers[] = $sheet->getCell([$column, 6])->getValue();
        }

        $this->assertSame([
            'No', 'Modul', 'Halaman / Menu', 'Judul Ticket', 'Prioritas', 'Tanggal Cek',
            'Dicek Oleh', 'Langkah / Skenario Uji', 'Hasil', 'Ada Bukti?', 'Status Bukti',
        ], $headers);

        $this->assertSame('Print Job Order', $sheet->getCell('D7')->getValue());
        $this->assertSame('BUKTI KURANG', $sheet->getCell('K7')->getValue());
        $this->assertSame('=COUNTIF($K$7:$K$7,"LENGKAP")', $sheet->getCell('D4')->getValue());
        $this->assertSame('SUDAH LENGKAP', $sheet->getCell('C4')->getValue());
        $this->assertSame('BUKTI KURANG', $sheet->getCell('E4')->getValue());
        $this->assertSame('SUDAH DICEK', $sheet->getCell('G4')->getValue());
        $this->assertArrayHasKey('A1:K1', $sheet->getMergeCells());
        $this->assertNull($sheet->getFreezePane());
    }

    public function test_finished_tickets_can_be_exported_for_a_specific_date(): void
    {
        $ticket = Ticket::factory()->selesai('2026-12-10')->create(['nomor' => 1, 'judul' => 'Selesai 10 Des']);
        TicketVerification::factory()->create([
            'ticket_id' => $ticket->id,
            'masalah' => 'Tombol print tidak membuka tab baru.',
            'hasil' => 'Print sudah membuka tab baru.',
            'langkah_uji' => 'Klik print lalu cek tab baru.',
        ]);
        Ticket::factory()->selesai('2026-12-11')->create(['nomor' => 2, 'judul' => 'Selesai 11 Des']);
        Ticket::factory()->create(['nomor' => 3, 'judul' => 'Belum selesai']);

        $response = $this->get(route('exports.finished', ['tanggal' => '2026-12-10']));

        $response->assertOk();
        $this->assertStringContainsString('Ticket-Selesai-2026-12-10', (string) $response->headers->get('content-disposition'));

        $sheet = $this->sheetFromResponse($response->getFile()->getPathname());

        $this->assertSame('Selesai 10 Des', $sheet->getCell('D7')->getValue());
        $this->assertNull($sheet->getCell('D8')->getValue());
        $this->assertSame('SELESAI', $sheet->getCell('H7')->getValue());
        $this->assertSame(
            "Masalah: Tombol print tidak membuka tab baru.\n\nHasil: Print sudah membuka tab baru.",
            $sheet->getCell('E7')->getValue()
        );
    }

    public function test_finished_export_penjelasan_detail_uses_masalah_and_hasil_without_langkah(): void
    {
        $ticket = Ticket::factory()->selesai('2026-12-10')->create(['nomor' => 1]);
        TicketVerification::factory()->create([
            'ticket_id' => $ticket->id,
            'masalah' => 'Filter assignee kosong.',
            'hasil' => 'Filter sudah terisi.',
            'langkah_uji' => 'Buka Ops Activities, pilih assignee.',
        ]);

        $sheet = $this->sheetFromResponse(
            $this->get(route('exports.finished', ['tanggal' => '2026-12-10']))->getFile()->getPathname()
        );

        $penjelasan = (string) $sheet->getCell('E7')->getValue();

        $this->assertStringContainsString('Filter assignee kosong.', $penjelasan);
        $this->assertStringContainsString('Filter sudah terisi.', $penjelasan);
        $this->assertStringNotContainsString('Buka Ops Activities', $penjelasan);
    }

    public function test_finished_tickets_can_be_exported_for_a_date_range(): void
    {
        Ticket::factory()->selesai('2026-12-09')->create(['nomor' => 1, 'judul' => 'Selesai 9 Des']);
        Ticket::factory()->selesai('2026-12-10')->create(['nomor' => 2, 'judul' => 'Selesai 10 Des']);
        Ticket::factory()->selesai('2026-12-20')->create(['nomor' => 3, 'judul' => 'Selesai 20 Des']);

        $response = $this->get(route('exports.finished', ['dari' => '2026-12-09', 'sampai' => '2026-12-10']));

        $response->assertOk();

        $sheet = $this->sheetFromResponse($response->getFile()->getPathname());

        $this->assertSame('Selesai 9 Des', $sheet->getCell('D7')->getValue());
        $this->assertSame('Selesai 10 Des', $sheet->getCell('D8')->getValue());
        $this->assertNull($sheet->getCell('D9')->getValue());
    }

    public function test_ticket_can_be_exported_as_text_following_the_report_template(): void
    {
        $ticket = Ticket::factory()->create([
            'nomor' => 16,
            'modul' => 'Laporan',
            'halaman_menu' => 'Laporan performance outbound',
            'metode' => 'Verifikasi read-only (GET API + inspeksi bundle JS)',
            'judul' => 'Kolom "Gudang asal" tidak boleh muncul',
            'kondisi_sekarang' => "Kolom gudang asal masih muncul:\n- Di laporan performance masih muncul kolom \"Gudang asal\".",
            'hasil_diharapkan' => "1. Hapus kolom \"Gudang asal\" dari laporan.\n2. Susunan kolom mengikuti template.",
            'status' => 'Belum',
        ]);

        TicketVerification::factory()->create([
            'ticket_id' => $ticket->id,
            'langkah_uji' => "1. Buka halaman job order.\n2. Klik Calculate Invoice.",
            'hasil' => '1. Kolom sudah hilang dari layar.',
            'dicek_oleh' => 'RIO',
            'tanggal_cek' => '2026-12-11',
        ]);

        $response = $this->get(route('exports.ticket-text', $ticket));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/plain; charset=UTF-8');
        $this->assertStringContainsString('Ticket-16-', (string) $response->headers->get('content-disposition'));

        $text = (string) $response->streamedContent();

        $this->assertStringStartsWith(str_repeat('=', 80), $text);
        $this->assertStringContainsString('LAPORAN INVESTIGASI MASALAH TAMBAHAN (KELUHAN PAK ANTONY)', $text);
        $this->assertStringContainsString("Modul : Laporan / Laporan performance outbound\r\n", $text);
        $this->assertStringContainsString("Metode: Verifikasi read-only (GET API + inspeksi bundle JS)\r\n", $text);

        $this->assertStringContainsString("- Di laporan performance masih muncul kolom \"Gudang asal\".", $text);
        $this->assertStringNotContainsString('A. KOLOM GUDANG ASAL MASIH MUNCUL', $text);

        $this->assertStringContainsString("YANG DIHARAPKAN / RENCANA PERBAIKAN\r\n".str_repeat('-', 80), $text);
        $this->assertStringContainsString("1. Hapus kolom \"Gudang asal\" dari laporan.\r\n2. Susunan kolom mengikuti template.", $text);
        $this->assertStringNotContainsString("- Hapus kolom \"Gudang asal\" dari laporan.", $text);

        $this->assertStringNotContainsString('*Bukti*', $text);
        $this->assertStringNotContainsString('Buka halaman job order', $text);
        $this->assertStringNotContainsString('Hasil pengecekan', $text);
        $this->assertStringNotContainsString('Kolom sudah hilang dari layar', $text);
    }

    public function test_text_export_does_not_include_the_validation_result(): void
    {
        $ticket = Ticket::factory()->create([
            'nomor' => 21,
            'kondisi_sekarang' => 'Kolom gudang asal masih muncul.',
            'hasil_diharapkan' => 'Kolom gudang asal dihapus.',
            'hasil_validasi' => 'Sudah divalidasi ulang oleh QA pada 10 Desember.',
        ]);

        $text = (string) $this->get(route('exports.ticket-text', $ticket))->streamedContent();

        $this->assertStringContainsString('Kolom gudang asal masih muncul.', $text);
        $this->assertStringContainsString('YANG DIHARAPKAN / RENCANA PERBAIKAN', $text);
        $this->assertStringContainsString('Kolom gudang asal dihapus.', $text);
        $this->assertStringNotContainsString('- Kolom gudang asal dihapus.', $text);
        $this->assertStringNotContainsString('1. Kolom gudang asal dihapus.', $text);
        $this->assertStringNotContainsString('HASIL VALIDASI', $text);
        $this->assertStringNotContainsString('Sudah divalidasi ulang oleh QA', $text);
    }

    public function test_text_export_marks_finished_ticket_and_leaves_out_validation_section(): void
    {
        $ticket = Ticket::factory()->selesai('2026-12-10')->create([
            'nomor' => 5,
            'judul' => 'Print Job Order tab baru',
            'metode' => 'Uji manual di browser',
            'kondisi_sekarang' => 'Preview menumpang di layout aplikasi.',
            'hasil_diharapkan' => null,
            'hasil_validasi' => 'Preview sudah tampil di tab baru.',
        ]);

        TicketVerification::factory()->lengkap()->create([
            'ticket_id' => $ticket->id,
            'dicek_oleh' => 'QA Neo Dexter',
            'tanggal_cek' => '2026-12-11',
        ]);

        $text = (string) $this->get(route('exports.ticket-text', $ticket))->streamedContent();

        $this->assertStringContainsString('Status : Selesai diperbaiki dan selesai dikerjakan 10 Desember 2026.', $text);
        $this->assertStringNotContainsString('HASIL VALIDASI', $text);
        $this->assertStringNotContainsString('PREVIEW SUDAH TAMPIL DI TAB BARU.', $text);
        $this->assertStringNotContainsString('Preview sudah tampil di tab baru.', $text);
        $this->assertStringNotContainsString('YANG DIHARAPKAN', $text);
        $this->assertStringNotContainsString('diverifikasi', $text);
    }

    public function test_text_export_writes_detail_fields_verbatim_without_adding_bullets_or_numbers(): void
    {
        $kondisi = "Masalah muncul di dua tempat:\n"
            ."- Laporan performance masih menampilkan kolom \"Gudang asal\".\n"
            ."- Export Excel ikut membawa kolom tersebut.\n"
            ."\n"
            ."Catatan: hanya di lingkungan produksi.";

        $harapan = "- Hapus kolom \"Gudang asal\".\n"
            ."  Lanjut cek template export.\n"
            ."- Susunan kolom mengikuti template.";

        $ticket = Ticket::factory()->create([
            'nomor' => 31,
            'kondisi_sekarang' => $kondisi,
            'hasil_diharapkan' => $harapan,
        ]);

        $text = (string) $this->get(route('exports.ticket-text', $ticket))->streamedContent();

        $this->assertStringContainsString(str_replace("\n", "\r\n", $kondisi), $text);
        $this->assertStringContainsString(str_replace("\n", "\r\n", $harapan), $text);

        // Tidak ada penomoran/bullet tambahan dari exporter.
        $this->assertStringNotContainsString('A. ', $text);
        $this->assertStringNotContainsString('- Masalah muncul', $text);
        $this->assertStringNotContainsString('1. - Hapus kolom', $text);
        $this->assertStringNotContainsString('1. Hapus kolom', $text);
    }

    public function test_export_page_offers_excel_and_pdf_buttons_for_every_export(): void
    {
        $this->get(route('exports.index'))
            ->assertOk()
            ->assertSee(route('exports.tickets'), false)
            ->assertSee(route('exports.tickets-pdf'), false)
            ->assertSee(route('exports.verifications'), false)
            ->assertSee(route('exports.verifications-pdf'), false)
            ->assertSee(route('exports.finished'), false)
            ->assertSee(route('exports.finished-pdf'), false)
            ->assertSee('PDF');
    }

    public function test_daftar_ticket_can_be_exported_as_pdf(): void
    {
        $ticket = Ticket::factory()->create([
            'nomor' => 7,
            'judul' => 'Filter assignee kosong',
            'kondisi_sekarang' => 'Filter assignee tidak menampilkan data.',
        ]);

        TicketVerification::factory()->create([
            'ticket_id' => $ticket->id,
            'masalah' => 'Filter assignee kosong.',
            'hasil' => 'Filter sudah terisi.',
        ]);

        $response = $this->get(route('exports.tickets-pdf'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString('Ticket-Perbaikan-Neo-Dexter-', (string) $response->headers->get('content-disposition'));
        $this->assertStringContainsString('.pdf', (string) $response->headers->get('content-disposition'));

        $html = view('exports.pdf.daftar-ticket', [
            'tickets' => Ticket::query()->with('verification')->orderBy('nomor')->get(),
            'generatedAt' => now(),
        ])->render();

        $this->assertStringContainsString('DAFTAR TICKET', $html);
        $this->assertStringContainsString('Filter assignee kosong', $html);
        $this->assertStringContainsString('Masalah: Filter assignee kosong.', $html);
    }

    public function test_bukti_pengecekan_can_be_exported_as_pdf(): void
    {
        $ticket = Ticket::factory()->create(['nomor' => 9, 'judul' => 'Kolom gudang asal']);

        TicketVerification::factory()->create([
            'ticket_id' => $ticket->id,
            'masalah' => 'Kolom gudang asal muncul.',
            'langkah_uji' => 'Buka laporan performance.',
            'hasil' => 'Kolom sudah hilang.',
            'dicek_oleh' => 'RIO',
            'ada_bukti' => false,
        ]);

        $response = $this->get(route('exports.verifications-pdf'));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString('Bukti-Pengecekan-Neo-Dexter-', (string) $response->headers->get('content-disposition'));

        $html = view('exports.pdf.bukti-pengecekan', [
            'tickets' => Ticket::query()->with('verification')->orderBy('nomor')->get(),
            'generatedAt' => now(),
        ])->render();

        $this->assertStringContainsString('BUKTI PENGECEKAN', $html);
        $this->assertStringContainsString('Kolom gudang asal muncul.', $html);
        $this->assertStringContainsString('BUKTI KURANG', $html);
    }

    public function test_sidebar_shows_the_number_of_tickets_without_evidence(): void
    {
        $lengkap = Ticket::factory()->create(['nomor' => 1]);
        TicketVerification::factory()->lengkap()->create(['ticket_id' => $lengkap->id]);

        $kurang = Ticket::factory()->create(['nomor' => 2]);
        TicketVerification::factory()->create(['ticket_id' => $kurang->id, 'ada_bukti' => false]);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Bukti Pengecekan')
            ->assertSee('1 ticket belum lengkap bukti');
    }

    public function test_finished_export_requires_a_date(): void
    {
        $this->get(route('exports.finished'))
            ->assertSessionHasErrors('tanggal');
    }

    public function test_finished_export_uses_the_full_date_range(): void
    {
        Ticket::factory()->selesai('2026-12-08')->create(['nomor' => 1, 'judul' => 'Sebelum rentang']);
        Ticket::factory()->selesai('2026-12-09')->create(['nomor' => 2, 'judul' => 'Awal rentang']);
        Ticket::factory()->selesai('2026-12-10')->create(['nomor' => 3, 'judul' => 'Tengah rentang']);
        Ticket::factory()->selesai('2026-12-11')->create(['nomor' => 4, 'judul' => 'Akhir rentang']);
        Ticket::factory()->selesai('2026-12-12')->create(['nomor' => 5, 'judul' => 'Setelah rentang']);

        $response = $this->get(route('exports.finished', ['dari' => '2026-12-09', 'sampai' => '2026-12-11']));

        $response->assertOk();
        $this->assertStringContainsString(
            'Ticket-Selesai-2026-12-09_sd_2026-12-11.xlsx',
            (string) $response->headers->get('content-disposition')
        );

        $sheet = $this->sheetFromResponse($response->getFile()->getPathname());

        $judul = [
            $sheet->getCell('D7')->getValue(),
            $sheet->getCell('D8')->getValue(),
            $sheet->getCell('D9')->getValue(),
        ];

        $this->assertSame(['Awal rentang', 'Tengah rentang', 'Akhir rentang'], $judul);
    }

    public function test_finished_pdf_export_uses_the_full_date_range(): void
    {
        Ticket::factory()->selesai('2026-12-09')->create(['nomor' => 1, 'judul' => 'Awal rentang']);
        Ticket::factory()->selesai('2026-12-10')->create(['nomor' => 2, 'judul' => 'Tengah rentang']);
        Ticket::factory()->selesai('2026-12-12')->create(['nomor' => 3, 'judul' => 'Setelah rentang']);

        $response = $this->get(route('exports.finished-pdf', ['dari' => '2026-12-09', 'sampai' => '2026-12-10']));

        $response->assertOk();
        $this->assertStringContainsString(
            'Ticket-Selesai-2026-12-09_sd_2026-12-10.pdf',
            (string) $response->headers->get('content-disposition')
        );
    }

    public function test_finished_export_rejects_mixing_a_single_date_with_a_range(): void
    {
        $this->get(route('exports.finished', ['tanggal' => '2026-12-10', 'dari' => '2026-12-09', 'sampai' => '2026-12-11']))
            ->assertSessionHasErrors('tanggal');
    }

    public function test_finished_export_requires_both_range_endpoints(): void
    {
        $this->get(route('exports.finished', ['dari' => '2026-12-09']))
            ->assertSessionHasErrors('dari');

        $this->get(route('exports.finished', ['sampai' => '2026-12-11']))
            ->assertSessionHasErrors('dari');
    }

    public function test_finished_tickets_can_be_exported_as_pdf(): void
    {
        $ticket = Ticket::factory()->selesai('2026-12-10')->create([
            'nomor' => 1,
            'judul' => 'Print Job Order tab baru',
        ]);
        TicketVerification::factory()->create([
            'ticket_id' => $ticket->id,
            'masalah' => 'Tombol print tidak membuka tab baru.',
            'hasil' => 'Print sudah membuka tab baru.',
        ]);
        Ticket::factory()->selesai('2026-12-11')->create(['nomor' => 2, 'judul' => 'Selesai 11 Des']);

        $response = $this->get(route('exports.finished-pdf', ['tanggal' => '2026-12-10']));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString(
            'Ticket-Selesai-2026-12-10.pdf',
            (string) $response->headers->get('content-disposition')
        );

        $content = (string) $response->getContent();

        $this->assertStringStartsWith('%PDF', $content);
    }

    public function test_finished_pdf_view_renders_one_checklist_table_per_ticket(): void
    {
        $ticket = Ticket::factory()->selesai('2026-12-10')->create([
            'nomor' => 7,
            'modul' => 'Ops / Job Order',
            'halaman_menu' => 'Print Dokumen',
            'judul' => 'Print Job Order tab baru',
            'tanggal_diminta' => '2026-12-08',
            'diverifikasi_tanggal' => '2026-12-11',
        ]);
        TicketVerification::factory()->create([
            'ticket_id' => $ticket->id,
            'masalah' => 'Tombol print tidak membuka tab baru.',
            'hasil' => 'Print sudah membuka tab baru.',
            'langkah_uji' => 'Klik print lalu cek tab baru.',
        ]);
        Ticket::factory()->selesai('2026-12-10')->create(['nomor' => 8, 'judul' => 'Filter assignee kosong']);

        $html = view('exports.pdf.tiket-selesai', [
            'tickets' => Ticket::query()->with('verification')->orderBy('nomor')->get(),
            'periodLabel' => '10 Desember 2026',
            'generatedAt' => now(),
        ])->render();

        $this->assertSame(2, substr_count($html, 'class="ticket"'));

        $this->assertStringContainsString('CHECKLIST', $html);
        $this->assertStringContainsString('NEO DEXTER', $html);
        $this->assertStringContainsString('Ticket selesai dikerjakan: <strong>10 Desember 2026</strong>', $html);

        $this->assertStringContainsString('Tanggal minta dikerjakan', $html);
        $this->assertStringContainsString('Selesai dikerjakan', $html);
        $this->assertStringContainsString('Diverifikasi', $html);

        $this->assertStringContainsString('08 Des 2026', $html);
        $this->assertStringContainsString('10 Des 2026', $html);
        $this->assertStringContainsString('11 Des 2026', $html);

        $this->assertStringContainsString('Print Job Order tab baru', $html);
        $this->assertStringContainsString('Masalah:', $html);
        $this->assertStringContainsString('Tombol print tidak membuka tab baru.', $html);
        $this->assertStringContainsString('Langkah / Skenario Uji:', $html);
        $this->assertStringContainsString('Klik print lalu cek tab baru.', $html);
        $this->assertStringContainsString('Hasil:', $html);
        $this->assertStringContainsString('Print sudah membuka tab baru.', $html);
    }

    public function test_finished_pdf_uses_sequence_numbers_instead_of_ticket_numbers(): void
    {
        Ticket::factory()->selesai('2026-12-10')->create(['nomor' => 7, 'judul' => 'Ticket pertama']);
        Ticket::factory()->selesai('2026-12-10')->create(['nomor' => 8, 'judul' => 'Ticket kedua']);
        Ticket::factory()->selesai('2026-12-10')->create(['nomor' => 9, 'judul' => 'Ticket ketiga']);

        $html = view('exports.pdf.tiket-selesai', [
            'tickets' => Ticket::query()->with('verification')->orderBy('nomor')->get(),
            'periodLabel' => '10 Desember 2026',
            'generatedAt' => now(),
        ])->render();

        $this->assertStringContainsString('<th class="col-no">No</th>', $html);
        $this->assertSame(1, substr_count($html, 'rowspan="3">1<'));
        $this->assertSame(1, substr_count($html, 'rowspan="3">2<'));
        $this->assertSame(1, substr_count($html, 'rowspan="3">3<'));

        $this->assertStringNotContainsString('>#7<', $html);
        $this->assertStringNotContainsString('>#8<', $html);
        $this->assertStringNotContainsString('>#9<', $html);
        $this->assertStringNotContainsString('#7 ', $html);
        $this->assertStringNotContainsString('#8 ', $html);
        $this->assertStringNotContainsString('#9 ', $html);
    }

    public function test_finished_pdf_export_requires_a_date(): void
    {
        $this->get(route('exports.finished-pdf'))
            ->assertSessionHasErrors('tanggal');
    }

    public function test_finished_pdf_export_rejects_reversed_date_range(): void
    {
        $this->get(route('exports.finished-pdf', ['dari' => '2026-12-11', 'sampai' => '2026-12-10']))
            ->assertSessionHasErrors('sampai');
    }

    private function sheetFromResponse(string $path): Worksheet
    {
        return IOFactory::load($path)->getActiveSheet();
    }
}

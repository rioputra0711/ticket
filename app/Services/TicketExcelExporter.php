<?php

namespace App\Services;

use App\Models\Ticket;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Builds workbooks that mirror the layout of the reference file
 * "Ticket Perbaikan tanpa detail — Neo Dexter (QA).xlsx": 13 columns,
 * summary formulas, and no frozen panes.
 */
class TicketExcelExporter
{
    private const HEADER_FILL = 'FF77909C';

    private const HEADER_FILL_ACCENT = 'FFCCA576';

    private const HEADER_FILL_DETAIL = 'FFE16465';

    private const TITLE_FILL = 'FF45818E';

    private const TEXT_DARK = 'FF2C3A3E';

    private const TEXT_MUTED = 'FF77909C';

    private const DATE_FORMAT = 'dd mmm yyyy';

    private const BORDER_COLOR = 'FFE1E7EC';

    /**
     * Kolom "Daftar Ticket" persis seperti file referensi.
     *
     * @var array<int, array{label: string, fill: string}>
     */
    private const COLUMNS = [
        ['label' => 'No', 'fill' => self::HEADER_FILL],
        ['label' => 'Modul', 'fill' => self::HEADER_FILL_ACCENT],
        ['label' => 'Halaman / Menu', 'fill' => self::HEADER_FILL],
        ['label' => 'Judul Ticket', 'fill' => self::HEADER_FILL_ACCENT],
        ['label' => 'Penjelasan Detail', 'fill' => self::HEADER_FILL_DETAIL],
        ['label' => 'Prioritas', 'fill' => self::HEADER_FILL],
        ['label' => 'Selesai', 'fill' => self::HEADER_FILL_ACCENT],
        ['label' => 'Status', 'fill' => self::HEADER_FILL],
        ['label' => 'PIC', 'fill' => self::HEADER_FILL_ACCENT],
        ['label' => 'minta dikerjakan pak webster (Tanggal)', 'fill' => self::HEADER_FILL],
        ['label' => 'SELESAI DIKERJAKAN', 'fill' => self::HEADER_FILL_ACCENT],
        ['label' => 'DIVERIFIKASI TANGGAL', 'fill' => self::HEADER_FILL],
        ['label' => 'BUKTI VERIFIKASI QA', 'fill' => self::HEADER_FILL],
    ];

    /**
     * Gaya tiap kolom pada baris data "Daftar Ticket".
     *
     * @var array<string, array<string, mixed>>
     */
    private const COLUMN_STYLES = [
        'A' => ['font' => ['name' => 'Georgia', 'size' => 14, 'bold' => true, 'color' => ['argb' => self::TITLE_FILL]], 'fill' => 'FFD3E7EA', 'align' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER]],
        'B' => ['font' => ['name' => 'Roboto', 'size' => 9, 'bold' => true, 'color' => ['argb' => self::TITLE_FILL]], 'fill' => 'FFEBEEF1', 'align' => ['vertical' => Alignment::VERTICAL_TOP]],
        'C' => ['font' => ['name' => 'Roboto', 'size' => 10, 'color' => ['argb' => self::TEXT_DARK]], 'fill' => 'FFF8F2EB', 'align' => ['vertical' => Alignment::VERTICAL_TOP]],
        'D' => ['font' => ['name' => 'Georgia', 'size' => 11, 'bold' => true, 'color' => ['argb' => 'FF2B3D42']], 'fill' => 'FFEBEEF1', 'align' => ['vertical' => Alignment::VERTICAL_TOP]],
        'E' => ['font' => ['name' => 'Roboto', 'size' => 10, 'color' => ['argb' => self::TEXT_DARK]], 'fill' => 'FFFFE6DD', 'align' => ['vertical' => Alignment::VERTICAL_TOP]],
        'F' => ['font' => ['name' => 'Roboto', 'size' => 9, 'bold' => true, 'color' => ['argb' => self::TEXT_DARK]], 'fill' => 'FFEBEEF1', 'align' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER]],
        'G' => ['font' => ['name' => 'Roboto', 'size' => 10, 'color' => ['argb' => self::TEXT_DARK]], 'fill' => 'FFF8F2EB', 'align' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER]],
        'H' => ['font' => ['name' => 'Roboto', 'size' => 9, 'bold' => true, 'color' => ['argb' => self::TEXT_DARK]], 'fill' => 'FFEBEEF1', 'align' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER]],
        'I' => ['font' => ['name' => 'Roboto', 'size' => 9, 'color' => ['argb' => self::TEXT_DARK]], 'fill' => 'FFF8F2EB', 'align' => ['vertical' => Alignment::VERTICAL_TOP]],
        'J' => ['font' => ['name' => 'Roboto', 'size' => 9, 'color' => ['argb' => self::TEXT_MUTED]], 'fill' => 'FFFFFFFF', 'align' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_TOP]],
        'K' => ['font' => ['name' => 'Roboto', 'size' => 9, 'color' => ['argb' => self::TEXT_MUTED]], 'fill' => 'FFB7B7B7', 'align' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_TOP]],
        'L' => ['font' => ['name' => 'Roboto', 'size' => 9, 'color' => ['argb' => self::TEXT_MUTED]], 'fill' => 'FF9FC5E8', 'align' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_TOP]],
        'M' => ['font' => ['name' => 'Roboto', 'size' => 9, 'color' => ['argb' => self::TEXT_MUTED]], 'fill' => 'FF9FC5E8', 'align' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_TOP]],
    ];

    /**
     * Lebar kolom "Daftar Ticket" (A–M) dalam satuan karakter Excel.
     *
     * @var array<string, float>
     */
    private const COLUMN_WIDTHS = [
        'A' => 5.88, 'B' => 16.63, 'C' => 22.13, 'D' => 29.63, 'E' => 75.5,
        'F' => 10.38, 'G' => 15.13, 'H' => 12.13, 'I' => 13.13, 'J' => 29.0,
        'K' => 15.13, 'L' => 15.13, 'M' => 42.63,
    ];

    /**
     * Lebar kolom "Bukti Pengecekan" (A–K). Kolom G–I dilebarkan agar nama
     * penguji, langkah uji, dan hasil tidak terpotong.
     *
     * @var array<string, float>
     */
    private const BUKTI_COLUMN_WIDTHS = [
        'A' => 7.13, 'B' => 18.88, 'C' => 26.38, 'D' => 37.63, 'E' => 12.13,
        'F' => 15.13, 'G' => 18.88, 'H' => 37.63, 'I' => 37.63, 'J' => 12.63, 'K' => 16.38,
    ];

    /**
     * Tinggi minimum baris data tiap sheet supaya tampilan tetap seperti referensi.
     */
    private const MIN_DATA_ROW_HEIGHT = 118.5;

    private const MIN_BUKTI_ROW_HEIGHT = 45.0;

    /**
     * Batas tinggi baris Excel: 409 pt. Di atas ini Excel memotong baris,
     * jadi lebar kolom teks ikut dilebarkan supaya isi tetap muat.
     */
    private const MAX_ROW_HEIGHT = 409.0;

    /**
     * Perkiraan jumlah karakter per satuan lebar kolom Excel.
     */
    private const CHARS_PER_WIDTH_UNIT = 1.1;

    private const CELL_PADDING = 6.0;

    private const DAFTAR_LINE_HEIGHT = 12.5;

    private const BUKTI_LINE_HEIGHT = 13.0;

    /**
     * @param  Collection<int, Ticket>  $tickets
     */
    public function daftarTicket(Collection $tickets, Carbon $generatedAt): Spreadsheet
    {
        $spreadsheet = new Spreadsheet;
        $spreadsheet->getDefaultStyle()->getFont()->setName('Arial')->setSize(10);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Daftar Ticket');

        $this->writeTitleBlock(
            $sheet,
            'TICKET PERBAIKAN — NEO DEXTER',
            'Daftar Perbaikan dari modul Neo Dexter',
            $generatedAt,
            count(self::COLUMNS),
            'I',
        );

        $this->writeHeaderRow($sheet);
        $lastRow = $this->writeTicketRows($sheet, $tickets, true);
        $this->writeSummaryRow($sheet, $lastRow);
        $this->fitHeaderRow($sheet, self::COLUMN_WIDTHS, 11.5, 34.5);

        $sheet->setAutoFilter('A6:M'.$lastRow);
        $this->applyThinBorder($sheet, "A6:M{$lastRow}");

        return $spreadsheet;
    }

    /**
     * @param  Collection<int, Ticket>  $tickets
     */
    public function buktiPengecekan(Collection $tickets, Carbon $generatedAt): Spreadsheet
    {
        $spreadsheet = new Spreadsheet;
        $spreadsheet->getDefaultStyle()->getFont()->setName('Arial')->setSize(10);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Bukti Pengecekan');

        $sheet->mergeCells('A1:K1');
        $sheet->setCellValue('A1', 'BUKTI PENGECEKAN — NEO DEXTER');
        $sheet->getStyle('A1')->getFont()->setName('Arial')->setBold(true)->setSize(14)->getColor()->setARGB('FFFFFFFF');
        $sheet->getStyle('A1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF162847');
        $sheet->getStyle('A1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setHorizontal(Alignment::HORIZONTAL_LEFT);
        $sheet->getRowDimension(1)->setRowHeight(25.5);

        $sheet->mergeCells('A2:K2');
        $sheet->setCellValue(
            'A2',
            'Satu baris untuk satu ticket. Isi tanggal cek, nama penguji, langkah uji, hasil, lalu tempel link atau nama file bukti (screenshot, rekaman, log). Kolom "Ada Bukti?" dicentang setelah bukti dilampirkan.',
        );
        $sheet->getStyle('A2')->getFont()->setName('Arial')->setItalic(true)->setSize(9)->getColor()->setARGB('FF595959');
        $sheet->getStyle('A2')->getAlignment()->setWrapText(true)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension(2)->setRowHeight(30);

        $this->applyThinBorder($sheet, 'A1:K2');

        $this->writeBuktiHeaderRow($sheet);
        $lastRow = $this->writeBuktiRows($sheet, $tickets);
        $this->writeBuktiSummaryRow($sheet, $tickets, $lastRow);
        $this->fitHeaderRow($sheet, self::BUKTI_COLUMN_WIDTHS, 12.5, 28.5);

        $this->applyThinBorder($sheet, "A6:K{$lastRow}");

        return $spreadsheet;
    }

    /**
     * @param  Collection<int, Ticket>  $tickets
     */
    public function tiketSelesai(Collection $tickets, Carbon $generatedAt, string $periodLabel): Spreadsheet
    {
        $spreadsheet = new Spreadsheet;
        $spreadsheet->getDefaultStyle()->getFont()->setName('Arial')->setSize(10);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Ticket Selesai');

        $this->writeTitleBlock(
            $sheet,
            'TICKET SELESAI — NEO DEXTER',
            'Daftar ticket yang selesai dikerjakan: '.$periodLabel,
            $generatedAt,
            count(self::COLUMNS),
            'I',
        );

        $this->writeHeaderRow($sheet);
        $lastRow = $this->writeTicketRows($sheet, $tickets, true);
        $this->writeSummaryRow($sheet, $lastRow);
        $this->fitHeaderRow($sheet, self::COLUMN_WIDTHS, 11.5, 34.5);

        $sheet->setAutoFilter('A6:M'.$lastRow);
        $this->applyThinBorder($sheet, "A6:M{$lastRow}");

        return $spreadsheet;
    }

    public function download(Spreadsheet $spreadsheet, string $filename): BinaryFileResponse
    {
        $path = tempnam(sys_get_temp_dir(), 'ticket-export-').'.xlsx';

        (new Xlsx($spreadsheet))->save($path);

        return response()->download($path, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend();
    }

    private function writeTitleBlock(Worksheet $sheet, string $title, string $subtitle, Carbon $generatedAt, int $columnCount, string $mergeLastColumn): void
    {
        $lastColumn = Coordinate::stringFromColumnIndex($columnCount);

        $sheet->mergeCells("A1:{$mergeLastColumn}1");
        $sheet->setCellValue('A1', $title);
        $sheet->getStyle("A1:{$lastColumn}1")->getFont()->setName('Georgia')->setBold(true)->setSize(19)->getColor()->setARGB('FFFFFFFF');
        $sheet->getStyle("A1:{$lastColumn}1")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB(self::TITLE_FILL);
        $sheet->getStyle("A1:{$lastColumn}1")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension(1)->setRowHeight(46.5);

        $sheet->mergeCells("A2:{$mergeLastColumn}2");
        $sheet->setCellValue('A2', $subtitle);
        $sheet->getStyle("A2:{$lastColumn}2")->getFont()->setName('Roboto')->setSize(10)->getColor()->setARGB('FFE5F2F4');
        $sheet->getStyle("A2:{$lastColumn}2")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB(self::TITLE_FILL);
        $sheet->getStyle("A2:{$lastColumn}2")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension(2)->setRowHeight(19.5);

        $sheet->mergeCells("A3:{$mergeLastColumn}3");
        $sheet->setCellValue('A3', 'Dibuat: '.$generatedAt->locale('id')->translatedFormat('d F Y'));
        $sheet->getStyle("A3:{$lastColumn}3")->getFont()->setName('Georgia')->setItalic(true)->setSize(10)->getColor()->setARGB(self::TEXT_MUTED);
        $sheet->getStyle("A3:{$lastColumn}3")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFFFFFF');
        $sheet->getStyle("A3:{$lastColumn}3")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT)->setVertical(Alignment::VERTICAL_CENTER);
        $sheet->getRowDimension(3)->setRowHeight(22.5);

        $this->applyThinBorder($sheet, "A1:{$lastColumn}3");

        $sheet->getRowDimension(5)->setRowHeight(13.5);
    }

    /**
     * Baris ringkasan memakai formula COUNTA/COUNTIF seperti file referensi.
     */
    private function writeSummaryRow(Worksheet $sheet, int $lastRow): void
    {
        $sheet->setCellValue('A4', 'TOTAL TICKET');
        $sheet->setCellValue('B4', "=COUNTA(\$D\$7:\$D\${$lastRow})");
        $sheet->setCellValue('C4', 'SELESAI');
        $sheet->setCellValue('D4', "=COUNTIF(\$G\$7:\$G\${$lastRow},\"Selesai\")");
        $sheet->setCellValue('E4', 'BELUM SELESAI');
        $sheet->setCellValue('F4', "=COUNTA(\$D\$7:\$D\${$lastRow})-COUNTIF(\$G\$7:\$G\${$lastRow},\"Selesai\")");

        $groups = [
            'A4:B4' => ['fill' => 'FFD3E7EA', 'color' => self::TITLE_FILL],
            'C4:D4' => ['fill' => 'FFEFF5F1', 'color' => 'FF6B9080'],
            'E4:F4' => ['fill' => 'FFFDEEED', 'color' => 'FFE16465'],
        ];

        foreach ($groups as $range => $style) {
            $sheet->getStyle($range)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB($style['fill']);
            $sheet->getStyle($range)->getFont()->setName('Roboto')->setBold(true)->getColor()->setARGB($style['color']);
            $sheet->getStyle($range)->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
        }

        foreach (['A4', 'C4', 'E4'] as $coordinate) {
            $sheet->getStyle($coordinate)->getFont()->setSize(9);
            $sheet->getStyle($coordinate)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
        }

        foreach (['B4', 'D4', 'F4'] as $coordinate) {
            $sheet->getStyle($coordinate)->getFont()->setSize(20);
            $sheet->getStyle($coordinate)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        $sheet->getRowDimension(4)->setRowHeight(42);

        $this->applyThinBorder($sheet, 'A4:F4');
    }

    private function writeHeaderRow(Worksheet $sheet): void
    {
        $this->applyColumnWidths($sheet, self::COLUMN_WIDTHS);

        foreach (self::COLUMNS as $index => $column) {
            $coordinate = Coordinate::stringFromColumnIndex($index + 1).'6';

            $sheet->setCellValue($coordinate, $column['label']);
            $sheet->getStyle($coordinate)->getFont()->setName('Roboto')->setBold(true)->setSize(9)->getColor()->setARGB('FFFFFFFF');
            $sheet->getStyle($coordinate)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB($column['fill']);
            $sheet->getStyle($coordinate)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                ->setVertical(Alignment::VERTICAL_CENTER)
                ->setWrapText(true);
            $sheet->getStyle($coordinate)->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN)
                ->setColor(new Color(self::BORDER_COLOR));
        }
    }

    /**
     * @param  Collection<int, Ticket>  $tickets
     * @return int baris terakhir yang dipakai
     */
    private function writeTicketRows(Worksheet $sheet, Collection $tickets, bool $withPenjelasan = false): int
    {
        $row = 7;

        foreach ($tickets as $ticket) {
            $row = $this->writeTicketRow($sheet, $row, $ticket, $withPenjelasan);
        }

        return max(7, $row - 1);
    }

    /**
     * Tulis satu ticket. Kolom panjang (Penjelasan Detail & BUKTI VERIFIKASI QA)
     * dipecah ke baris lanjutan supaya isinya tidak terpotong batas 409 pt Excel;
     * kolom identitas di-merge vertikal.
     *
     * @return int baris berikutnya yang bebas
     */
    private function writeTicketRow(Worksheet $sheet, int $startRow, Ticket $ticket, bool $withPenjelasan = false): int
    {
        $penjelasanChunks = $this->splitIntoChunks(
            $withPenjelasan ? $ticket->penjelasanBukti() : null,
            $this->charsPerLine(self::COLUMN_WIDTHS['E']),
            $this->maxLines(self::DAFTAR_LINE_HEIGHT),
        );

        $hasilChunks = $this->splitIntoChunks(
            $ticket->verification?->hasil,
            $this->charsPerLine(self::COLUMN_WIDTHS['M']),
            $this->maxLines(self::DAFTAR_LINE_HEIGHT),
        );

        $span = max(count($penjelasanChunks), count($hasilChunks));
        $lastRow = $startRow + $span - 1;

        for ($offset = 0; $offset < $span; $offset++) {
            $row = $startRow + $offset;

            if ($offset === 0) {
                $sheet->setCellValue("A{$row}", $ticket->nomor);
                $sheet->setCellValue("B{$row}", $ticket->modul);
                $sheet->setCellValue("C{$row}", $ticket->halaman_menu);
                $sheet->setCellValue("D{$row}", $ticket->judul);
                $sheet->setCellValue("F{$row}", $ticket->prioritas->value);
                $sheet->setCellValue("G{$row}", $ticket->status->value);
                $sheet->setCellValue("H{$row}", $ticket->status->excelLabel());
                $sheet->setCellValue("I{$row}", $ticket->pic);

                $diminta = $ticket->tanggal_diminta;
                if ($diminta !== null && filled($ticket->catatan_diminta)) {
                    $sheet->setCellValue("J{$row}", $diminta->locale('id')->translatedFormat('d M Y').' ('.$ticket->catatan_diminta.')');
                } else {
                    $this->writeDateCell($sheet, "J{$row}", $diminta);
                }

                $this->writeDateCell($sheet, "K{$row}", $ticket->selesai_dikerjakan);
                $this->writeDateCell($sheet, "L{$row}", $ticket->diverifikasi_tanggal);
            }

            $sheet->setCellValue("E{$row}", $penjelasanChunks[$offset] ?? null);
            $sheet->setCellValue("M{$row}", $hasilChunks[$offset] ?? null);

            foreach (self::COLUMN_STYLES as $column => $style) {
                $sheet->getStyle("{$column}{$row}")->applyFromArray([
                    'font' => $style['font'],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => $style['fill']]],
                    'alignment' => $style['align'] + ['wrapText' => true],
                    'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => self::BORDER_COLOR]]],
                ]);
            }

            foreach (['J', 'K', 'L'] as $column) {
                $sheet->getStyle("{$column}{$row}")->getNumberFormat()->setFormatCode(self::DATE_FORMAT);
            }

            $sheet->getRowDimension($row)->setRowHeight(
                $this->rowHeight($sheet, $row, self::COLUMN_WIDTHS, self::DAFTAR_LINE_HEIGHT, self::MIN_DATA_ROW_HEIGHT),
            );
        }

        if ($span > 1) {
            foreach (['A', 'B', 'C', 'D', 'F', 'G', 'H', 'I', 'J', 'K', 'L'] as $column) {
                $sheet->mergeCells("{$column}{$startRow}:{$column}{$lastRow}");
            }
        }

        return $lastRow + 1;
    }

    /**
     * @param  Collection<int, Ticket>  $tickets
     */
    private function writeBuktiSummaryRow(Worksheet $sheet, Collection $tickets, int $lastRow): void
    {
        $sheet->setCellValue('A4', 'TOTAL TICKET');
        $sheet->setCellValue('B4', $tickets->count());
        $sheet->setCellValue('C4', 'SUDAH LENGKAP');
        $sheet->setCellValue('D4', "=COUNTIF(\$K\$7:\$K\${$lastRow},\"LENGKAP\")");
        $sheet->setCellValue('E4', 'BUKTI KURANG');
        $sheet->setCellValue('F4', "=COUNTIF(\$K\$7:\$K\${$lastRow},\"BUKTI KURANG\")");
        $sheet->setCellValue('G4', 'SUDAH DICEK');
        $sheet->setCellValue('H4', "=COUNTIF(\$I\$7:\$I\${$lastRow},\"SESUAI\")+COUNTIF(\$I\$7:\$I\${$lastRow},\"SEBAGIAN\")+COUNTIF(\$I\$7:\$I\${$lastRow},\"BELUM SESUAI\")");

        $sheet->getStyle('A4:H4')->getFont()->setName('Arial')->setBold(true)->setSize(10);
        $sheet->getStyle('D4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        $this->applyThinBorder($sheet, 'A4:H4');
    }

    private function writeBuktiHeaderRow(Worksheet $sheet): void
    {
        $this->applyColumnWidths($sheet, self::BUKTI_COLUMN_WIDTHS);

        $headers = [
            'No',
            'Modul',
            'Halaman / Menu',
            'Judul Ticket',
            'Prioritas',
            'Tanggal Cek',
            'Dicek Oleh',
            'Langkah / Skenario Uji',
            'Hasil',
            'Ada Bukti?',
            'Status Bukti',
        ];

        foreach ($headers as $index => $header) {
            $coordinate = Coordinate::stringFromColumnIndex($index + 1).'6';

            $sheet->setCellValue($coordinate, $header);
            $sheet->getStyle($coordinate)->getFont()->setName('Arial')->setBold(true)->setSize(10)->getColor()->setARGB('FFFFFFFF');
            $sheet->getStyle($coordinate)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF284770');
            $sheet->getStyle($coordinate)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER)
                ->setVertical(Alignment::VERTICAL_CENTER)
                ->setWrapText(true);
            $sheet->getStyle($coordinate)->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN)
                ->setColor(new Color(self::BORDER_COLOR));
        }
    }

    /**
     * @param  Collection<int, Ticket>  $tickets
     * @return int baris terakhir yang dipakai
     */
    private function writeBuktiRows(Worksheet $sheet, Collection $tickets): int
    {
        $row = 7;

        foreach ($tickets as $ticket) {
            $row = $this->writeBuktiRow($sheet, $row, $ticket);
        }

        $lastRow = max(7, $row - 1);

        $sheet->getStyle("A7:K{$lastRow}")->applyFromArray([
            'font' => ['name' => 'Arial', 'size' => 10],
            'alignment' => ['vertical' => Alignment::VERTICAL_TOP, 'wrapText' => true],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => self::BORDER_COLOR]]],
        ]);

        $sheet->getStyle("I7:K{$lastRow}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle("J7:K{$lastRow}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

        return $lastRow;
    }

    /**
     * Satu baris bukti pengecekan. Langkah uji dan hasil dipecah ke baris
     * lanjutan bila melebihi tinggi maksimum baris Excel.
     */
    private function writeBuktiRow(Worksheet $sheet, int $startRow, Ticket $ticket): int
    {
        $verification = $ticket->verification;

        $langkahChunks = $this->splitIntoChunks(
            $verification?->langkah_uji,
            $this->charsPerLine(self::BUKTI_COLUMN_WIDTHS['H']),
            $this->maxLines(self::BUKTI_LINE_HEIGHT),
        );

        $hasilChunks = $this->splitIntoChunks(
            $verification?->hasil,
            $this->charsPerLine(self::BUKTI_COLUMN_WIDTHS['I']),
            $this->maxLines(self::BUKTI_LINE_HEIGHT),
        );

        $span = max(count($langkahChunks), count($hasilChunks));
        $lastRow = $startRow + $span - 1;

        for ($offset = 0; $offset < $span; $offset++) {
            $row = $startRow + $offset;

            if ($offset === 0) {
                $sheet->setCellValue("A{$row}", $ticket->nomor);
                $sheet->setCellValue("B{$row}", $ticket->modul);
                $sheet->setCellValue("C{$row}", $ticket->halaman_menu);
                $sheet->setCellValue("D{$row}", $ticket->judul);
                $sheet->setCellValue("E{$row}", $ticket->prioritas->value);
                $this->writeDateCell($sheet, "F{$row}", $verification?->tanggal_cek);
                $sheet->setCellValue("G{$row}", $verification?->dicek_oleh);
                $sheet->setCellValue("J{$row}", $verification?->ada_bukti ?? false);
                $sheet->setCellValue("K{$row}", $verification?->status_bukti->value ?? 'BUKTI KURANG');
            }

            $sheet->setCellValue("H{$row}", $langkahChunks[$offset] ?? null);
            $sheet->setCellValue("I{$row}", $hasilChunks[$offset] ?? null);

            $sheet->getRowDimension($row)->setRowHeight(
                $this->rowHeight($sheet, $row, self::BUKTI_COLUMN_WIDTHS, self::BUKTI_LINE_HEIGHT, self::MIN_BUKTI_ROW_HEIGHT),
            );
        }

        if ($span > 1) {
            foreach (['A', 'B', 'C', 'D', 'E', 'F', 'G', 'J', 'K'] as $column) {
                $sheet->mergeCells("{$column}{$startRow}:{$column}{$lastRow}");
            }
        }

        return $lastRow + 1;
    }

    private function applyThinBorder(Worksheet $sheet, string $range): void
    {
        $sheet->getStyle($range)->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN)
            ->setColor(new Color(self::BORDER_COLOR));
    }

    /**
     * @param  array<string, float>  $widths
     */
    private function applyColumnWidths(Worksheet $sheet, array $widths): void
    {
        foreach ($widths as $column => $width) {
            $sheet->getColumnDimension($column)->setWidth($width);
        }
    }

    /**
     * Tinggi baris header mengikuti isi yang di-wrap.
     *
     * @param  array<string, float>  $widths
     */
    private function fitHeaderRow(Worksheet $sheet, array $widths, float $lineHeight, float $minHeight): void
    {
        $sheet->getRowDimension(6)->setRowHeight($this->rowHeight($sheet, 6, $widths, $lineHeight, $minHeight));
    }

    /**
     * Hitung tinggi baris dari jumlah baris teks yang terbungkus (wrap),
     * dibatasi tinggi maksimum Excel supaya tidak terpotong.
     *
     * @param  array<string, float>  $widths
     */
    private function rowHeight(Worksheet $sheet, int $row, array $widths, float $lineHeight, float $minHeight): float
    {
        $lines = 1;

        foreach ($widths as $column => $width) {
            $charsPerLine = $this->charsPerLine($width);
            $cellLines = 0;

            foreach ($this->wrappedLines($sheet->getCell($column.$row)->getValue()) as $line) {
                $cellLines += max(1, (int) ceil(mb_strlen($line) / $charsPerLine));
            }

            $lines = max($lines, $cellLines);
        }

        return min(self::MAX_ROW_HEIGHT, max($minHeight, $lines * $lineHeight + self::CELL_PADDING));
    }

    /**
     * Pecah teks jadi beberapa potongan yang masing-masing muat dalam satu
     * baris Excel (maks 409 pt) setelah di-wrap.
     *
     * @return array<int, string>
     */
    private function splitIntoChunks(?string $text, int $charsPerLine, int $maxLines): array
    {
        if ($text === null || trim($text) === '') {
            return [''];
        }

        $lines = [];

        foreach ($this->wrappedLines($text) as $paragraph) {
            if (trim($paragraph) === '') {
                $lines[] = '';

                continue;
            }

            foreach ($this->wrapText($paragraph, $charsPerLine) as $line) {
                $lines[] = $line;
            }
        }

        if ($lines === []) {
            return [''];
        }

        return array_map(
            fn (array $chunk): string => implode("\n", $chunk),
            array_chunk($lines, $maxLines),
        );
    }

    /**
     * Bungkus satu paragraf jadi baris-baris yang tidak lebih panjang dari
     * $charsPerLine, memotong di batas kata (kata super panjang tetap dipotong).
     *
     * @return array<int, string>
     */
    private function wrapText(string $text, int $charsPerLine): array
    {
        $lines = [];
        $current = '';

        foreach (preg_split('/\s+/u', trim($text)) ?: [] as $word) {
            if ($word === '') {
                continue;
            }

            while (mb_strlen($word) > $charsPerLine) {
                if ($current !== '') {
                    $lines[] = $current;
                    $current = '';
                }

                $lines[] = mb_substr($word, 0, $charsPerLine);
                $word = mb_substr($word, $charsPerLine);
            }

            if ($current === '') {
                $current = $word;
            } elseif (mb_strlen($current) + 1 + mb_strlen($word) <= $charsPerLine) {
                $current .= ' '.$word;
            } else {
                $lines[] = $current;
                $current = $word;
            }
        }

        if ($current !== '') {
            $lines[] = $current;
        }

        return $lines;
    }

    private function maxLines(float $lineHeight): int
    {
        return max(1, (int) floor((self::MAX_ROW_HEIGHT - self::CELL_PADDING) / $lineHeight));
    }

    private function charsPerLine(float $width): int
    {
        return max(4, (int) floor($width * self::CHARS_PER_WIDTH_UNIT));
    }

    /**
     * @return array<int, string>
     */
    private function wrappedLines(mixed $value): array
    {
        if (! is_string($value) || $value === '') {
            return [];
        }

        return preg_split('/\R/u', $value) ?: [];
    }

    private function writeDateCell(Worksheet $sheet, string $coordinate, ?Carbon $date): void
    {
        if ($date === null) {
            $sheet->setCellValue($coordinate, null);

            return;
        }

        $sheet->setCellValue($coordinate, ExcelDate::PHPToExcel($date->toDateTime()));
        $sheet->getStyle($coordinate)->getNumberFormat()->setFormatCode(self::DATE_FORMAT);
    }
}

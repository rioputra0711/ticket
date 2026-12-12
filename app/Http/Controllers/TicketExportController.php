<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExportFinishedTicketsRequest;
use App\Models\Ticket;
use App\Models\TicketVerification;
use App\Services\TicketExcelExporter;
use App\Services\TicketTextExporter;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as DomPdfDocument;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TicketExportController extends Controller
{
    public function __construct(
        private readonly TicketExcelExporter $exporter,
        private readonly TicketTextExporter $textExporter,
    ) {}

    public function index(Request $request): View
    {
        $tanggal = $request->string('tanggal')->toString();
        $dari = $request->string('dari')->toString();
        $sampai = $request->string('sampai')->toString();

        $preview = null;

        try {
            if ($dari !== '' || $sampai !== '') {
                $from = Carbon::parse($dari !== '' ? $dari : $sampai)->startOfDay();
                $to = Carbon::parse($sampai !== '' ? $sampai : $dari)->startOfDay();

                if ($to->greaterThanOrEqualTo($from)) {
                    $preview = [
                        'label' => $from->locale('id')->translatedFormat('d F Y').' s/d '.$to->locale('id')->translatedFormat('d F Y'),
                        'count' => Ticket::query()->finishedBetween($from, $to)->count(),
                    ];
                }
            } elseif ($tanggal !== '') {
                $preview = [
                    'label' => Carbon::parse($tanggal)->locale('id')->translatedFormat('d F Y'),
                    'count' => Ticket::query()->finishedBetween(Carbon::parse($tanggal), Carbon::parse($tanggal))->count(),
                ];
            }
        } catch (\Throwable) {
            $preview = null;
        }

        return view('exports.index', [
            'tanggal' => $tanggal,
            'dari' => $dari,
            'sampai' => $sampai,
            'preview' => $preview,
            'totalTickets' => Ticket::query()->count(),
            'totalSelesai' => Ticket::query()->finished()->count(),
            'buktiKurang' => TicketVerification::query()->where('ada_bukti', false)->count(),
            'selesaiHariIni' => Ticket::query()->finishedBetween(now(), now())->count(),
        ]);
    }

    public function ticketText(Ticket $ticket): StreamedResponse
    {
        return $this->textExporter->download($ticket);
    }

    public function daftarTicket(): BinaryFileResponse
    {
        $tickets = Ticket::query()->with('verification')->orderBy('nomor')->get();

        $filename = 'Ticket-Perbaikan-Neo-Dexter-'.now()->format('Ymd').'.xlsx';

        return $this->exporter->download(
            $this->exporter->daftarTicket($tickets, now()),
            $filename,
        );
    }

    public function buktiPengecekan(): BinaryFileResponse
    {
        $tickets = Ticket::query()->with('verification')->orderBy('nomor')->get();

        $filename = 'Bukti-Pengecekan-Neo-Dexter-'.now()->format('Ymd').'.xlsx';

        return $this->exporter->download(
            $this->exporter->buktiPengecekan($tickets, now()),
            $filename,
        );
    }

    public function daftarTicketPdf(): Response
    {
        $tickets = Ticket::query()->with('verification')->orderBy('nomor')->get();

        return $this->pdf('exports.pdf.daftar-ticket', [
            'tickets' => $tickets,
        ])->download('Ticket-Perbaikan-Neo-Dexter-'.now()->format('Ymd').'.pdf');
    }

    public function buktiPengecekanPdf(): Response
    {
        $tickets = Ticket::query()->with('verification')->orderBy('nomor')->get();

        return $this->pdf('exports.pdf.bukti-pengecekan', [
            'tickets' => $tickets,
        ])->download('Bukti-Pengecekan-Neo-Dexter-'.now()->format('Ymd').'.pdf');
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function pdf(string $view, array $data): DomPdfDocument
    {
        return Pdf::loadView($view, $data + ['generatedAt' => now()])
            ->setPaper('a4', 'landscape');
    }

    public function tiketSelesai(ExportFinishedTicketsRequest $request): BinaryFileResponse
    {
        $range = $request->range();
        $tickets = $this->finishedTickets($range['from'], $range['to']);

        return $this->exporter->download(
            $this->exporter->tiketSelesai($tickets, now(), $range['label']),
            'Ticket-Selesai-'.$range['slug'].'.xlsx',
        );
    }

    public function tiketSelesaiPdf(ExportFinishedTicketsRequest $request): Response
    {
        $range = $request->range();
        $tickets = $this->finishedTickets($range['from'], $range['to']);

        return Pdf::loadView('exports.pdf.tiket-selesai', [
            'tickets' => $tickets,
            'periodLabel' => $range['label'],
            'generatedAt' => now(),
        ])
            ->setPaper('a4', 'portrait')
            ->download('Ticket-Selesai-'.$range['slug'].'.pdf');
    }

    /**
     * @return Collection<int, Ticket>
     */
    private function finishedTickets(Carbon $from, Carbon $to): Collection
    {
        return Ticket::query()
            ->with('verification')
            ->finishedBetween($from, $to)
            ->orderBy('selesai_dikerjakan')
            ->orderBy('nomor')
            ->get();
    }
}

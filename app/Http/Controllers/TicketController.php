<?php

namespace App\Http\Controllers;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Http\Requests\StoreTicketRequest;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'q' => $request->string('q')->toString(),
            'status' => $request->string('status')->toString(),
            'prioritas' => $request->string('prioritas')->toString(),
            'modul' => $request->string('modul')->toString(),
            'sort' => $request->string('sort')->toString(),
            'tanggal' => $request->string('tanggal')->toString() ?: null,
            'dari' => $request->string('dari')->toString() ?: null,
            'sampai' => $request->string('sampai')->toString() ?: null,
        ];

        Validator::make($filters, [
            'tanggal' => ['nullable', Rule::in(['dibuat', 'diminta', 'selesai', 'verifikasi'])],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ], [
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal mulai.',
        ])->validate();

        $tickets = Ticket::query()
            ->filter($filters)
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'all' => Ticket::query()->count(),
            'Belum' => Ticket::query()->where('status', TicketStatus::Belum->value)->count(),
            'Progress' => Ticket::query()->where('status', TicketStatus::Progress->value)->count(),
            'Selesai' => Ticket::query()->where('status', TicketStatus::Selesai->value)->count(),
        ];

        return view('tickets.index', [
            'tickets' => $tickets,
            'filters' => $filters,
            'counts' => $counts,
            'modules' => Ticket::query()->distinct()->orderBy('modul')->pluck('modul'),
        ]);
    }

    public function today(Request $request): View
    {
        $sort = $request->string('sort')->toString();

        $tickets = Ticket::query()
            ->createdToday()
            ->sort($sort ?: 'terbaru')
            ->get();

        return view('tickets.today', [
            'tickets' => $tickets,
            'sort' => $sort,
            'totalHariIni' => $tickets->count(),
            'selesaiHariIni' => $tickets->filter(fn (Ticket $ticket): bool => $ticket->status->isFinished())->count(),
            'tinggiHariIni' => $tickets->where('prioritas', TicketPriority::Tinggi)->count(),
        ]);
    }

    public function create(): View
    {
        return view('tickets.create', [
            'ticket' => new Ticket([
                'nomor' => (int) Ticket::query()->max('nomor') + 1,
                'prioritas' => TicketPriority::Sedang,
                'status' => TicketStatus::Belum,
            ]),
            'modules' => Ticket::query()->distinct()->orderBy('modul')->pluck('modul'),
        ]);
    }

    public function store(StoreTicketRequest $request): RedirectResponse
    {
        $ticket = Ticket::query()->create($this->payload($request));

        $ticket->verification()->create([
            'ada_bukti' => false,
            'status_bukti' => 'BUKTI KURANG',
        ]);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('status', "Ticket #{$ticket->nomor} berhasil dibuat.");
    }

    public function show(Ticket $ticket): View
    {
        $ticket->load('verification');

        return view('tickets.show', [
            'ticket' => $ticket,
        ]);
    }

    public function edit(Ticket $ticket): View
    {
        return view('tickets.edit', [
            'ticket' => $ticket,
            'modules' => Ticket::query()->distinct()->orderBy('modul')->pluck('modul'),
        ]);
    }

    public function update(StoreTicketRequest $request, Ticket $ticket): RedirectResponse
    {
        $ticket->update($this->payload($request));

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('status', "Ticket #{$ticket->nomor} berhasil diperbarui.");
    }

    public function destroy(Ticket $ticket): RedirectResponse
    {
        $nomor = $ticket->nomor;
        $ticket->delete();

        return redirect()
            ->route('tickets.index')
            ->with('status', "Ticket #{$nomor} berhasil dihapus.");
    }

    public function updateStatus(Request $request, Ticket $ticket): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:'.implode(',', TicketStatus::values())],
        ]);

        $status = TicketStatus::from($validated['status']);

        $ticket->update([
            'status' => $status,
            'selesai_dikerjakan' => $status->isFinished()
                ? ($ticket->selesai_dikerjakan ?? now()->toDateString())
                : null,
        ]);

        return back()->with('status', "Status ticket #{$ticket->nomor} diubah menjadi {$status->label()}.");
    }

    public function updateDates(Request $request, Ticket $ticket): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_diminta' => ['sometimes', 'nullable', 'date'],
            'catatan_diminta' => ['sometimes', 'nullable', 'string', 'max:255'],
            'selesai_dikerjakan' => ['sometimes', 'nullable', 'date'],
            'diverifikasi_tanggal' => ['sometimes', 'nullable', 'date'],
        ]);

        $ticket->update($validated);

        return back()->with('status', "Tanggal ticket #{$ticket->nomor} berhasil diperbarui.");
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(StoreTicketRequest $request): array
    {
        $data = $request->validated();
        $status = TicketStatus::from($data['status']);

        if ($status->isFinished() && blank($data['selesai_dikerjakan'] ?? null)) {
            $data['selesai_dikerjakan'] = now()->toDateString();
        }

        if (! $status->isFinished()) {
            $data['selesai_dikerjakan'] = null;
        }

        return $data;
    }
}

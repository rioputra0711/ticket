<?php

namespace App\Http\Controllers;

use App\Enums\VerificationStatus;
use App\Http\Requests\UpdateTicketVerificationRequest;
use App\Models\Ticket;
use App\Models\TicketVerification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketVerificationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status_bukti')->toString();

        $verifications = TicketVerification::query()
            ->with('ticket')
            ->when($status !== '', fn ($query) => $query->where('status_bukti', $status))
            ->whereHas('ticket', function ($query) use ($request): void {
                $term = $request->string('q')->toString();

                if ($term !== '') {
                    $query->where(function ($query) use ($term): void {
                        $query->where('judul', 'like', "%{$term}%")
                            ->orWhere('modul', 'like', "%{$term}%");
                    });
                }
            })
            ->join('tickets', 'tickets.id', '=', 'ticket_verifications.ticket_id')
            ->orderBy('tickets.nomor')
            ->select('ticket_verifications.*')
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'all' => TicketVerification::query()->count(),
            VerificationStatus::Lengkap->value => TicketVerification::query()->where('ada_bukti', true)->count(),
            VerificationStatus::BuktiKurang->value => TicketVerification::query()->where('ada_bukti', false)->count(),
        ];

        return view('verifications.index', [
            'verifications' => $verifications,
            'counts' => $counts,
            'status' => $status,
            'q' => $request->string('q')->toString(),
        ]);
    }

    public function show(Ticket $ticket): View
    {
        $verification = $ticket->verification()->firstOrCreate([], [
            'ada_bukti' => false,
            'status_bukti' => VerificationStatus::BuktiKurang,
        ]);

        return view('verifications.show', [
            'ticket' => $ticket,
            'verification' => $verification,
        ]);
    }

    public function edit(Ticket $ticket): View
    {
        $verification = $ticket->verification()->firstOrCreate([], [
            'ada_bukti' => false,
            'status_bukti' => VerificationStatus::BuktiKurang,
        ]);

        return view('verifications.edit', [
            'ticket' => $ticket,
            'verification' => $verification,
        ]);
    }

    public function update(UpdateTicketVerificationRequest $request, Ticket $ticket): RedirectResponse
    {
        $verification = $ticket->verification()->firstOrCreate([], [
            'ada_bukti' => false,
            'status_bukti' => VerificationStatus::BuktiKurang,
        ]);

        $data = $request->validated();
        $data['ada_bukti'] = $request->boolean('ada_bukti');

        $verification->update($data);

        return redirect()
            ->route('tickets.show', $ticket)
            ->with('status', "Bukti pengecekan ticket #{$ticket->nomor} berhasil disimpan.");
    }
}

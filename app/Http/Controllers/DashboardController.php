<?php

namespace App\Http\Controllers;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $tickets = Ticket::query()->with('verification')->get();

        $total = $tickets->count();
        $selesai = $tickets->filter(fn (Ticket $ticket): bool => $ticket->status->isFinished())->count();
        $progress = $tickets->where('status', TicketStatus::Progress)->count();
        $belum = $total - $selesai - $progress;

        $byPriority = collect(TicketPriority::cases())
            ->map(fn (TicketPriority $priority): array => [
                'priority' => $priority,
                'total' => $tickets->where('prioritas', $priority)->count(),
                'selesai' => $tickets->where('prioritas', $priority)->filter(fn (Ticket $ticket): bool => $ticket->status->isFinished())->count(),
            ]);

        $byModule = $tickets
            ->groupBy('modul')
            ->map(fn ($group, string $modul): array => [
                'modul' => $modul,
                'total' => $group->count(),
                'selesai' => $group->filter(fn (Ticket $ticket): bool => $ticket->status->isFinished())->count(),
            ])
            ->sortByDesc('total')
            ->take(6)
            ->values();

        $trend = collect(range(6, 0))->map(function (int $daysAgo) use ($tickets): array {
            $date = now()->subDays($daysAgo)->startOfDay();

            return [
                'label' => $date->locale('id')->translatedFormat('d M'),
                'date' => $date->toDateString(),
                'count' => $tickets->filter(
                    fn (Ticket $ticket): bool => $ticket->selesai_dikerjakan?->toDateString() === $date->toDateString()
                )->count(),
            ];
        });

        $buktiLengkap = $tickets->filter(fn (Ticket $ticket): bool => $ticket->verification?->ada_bukti === true)->count();

        return view('dashboard', [
            'total' => $total,
            'selesai' => $selesai,
            'belum' => $belum,
            'progress' => $progress,
            'selesaiHariIni' => $tickets->filter(
                fn (Ticket $ticket): bool => $ticket->selesai_dikerjakan?->toDateString() === now()->toDateString()
            )->count(),
            'persenSelesai' => $total > 0 ? (int) round($selesai / $total * 100) : 0,
            'byPriority' => $byPriority,
            'byModule' => $byModule,
            'trend' => $trend,
            'trendMax' => max(1, $trend->max('count')),
            'buktiLengkap' => $buktiLengkap,
            'buktiKurang' => $total - $buktiLengkap,
            'terbaru' => Ticket::query()->latest('updated_at')->limit(5)->get(),
        ]);
    }
}

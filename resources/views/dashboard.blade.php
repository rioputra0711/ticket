@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan ticket perbaikan modul Neo Dexter')

@section('content')
    @php
        $spark = collect($trend)->values();
        $sparkMax = max(1, (int) $spark->max('count'));
        $sparkStep = $spark->count() > 1 ? 100 / ($spark->count() - 1) : 100;
        $sparkPoints = $spark->map(fn (array $day, int $index): array => [
            'x' => round(2 + $index * ($sparkStep * 0.96), 2),
            'y' => round(34 - ($day['count'] / $sparkMax) * 28, 2),
            'day' => $day,
        ]);
        $sparkLine = $sparkPoints
            ->map(fn (array $point, int $index): string => ($index === 0 ? 'M' : 'L').$point['x'].' '.$point['y'])
            ->implode(' ');
        $sparkArea = $sparkLine.' L98 38 L2 38 Z';
        $sparkLast = $sparkPoints->last();
        $trendTotal = $spark->sum('count');
    @endphp

    <div class="grid gap-3 lg:grid-cols-3">
        <section class="hero-ember animate-settle flex flex-col justify-between p-4 sm:p-5 lg:col-span-2">
            <div class="flex items-start justify-between gap-5">
                <div class="min-w-0">
                    <h2 class="max-w-[22ch] text-[25px] font-semibold leading-[1.06] tracking-[-0.035em] text-ink sm:text-[29px]">
                        Semua perbaikan, satu pandangan.
                    </h2>
                    <p class="mt-2 max-w-[46ch] text-[12.5px] leading-relaxed text-ink-soft">
                        {{ $belum + $progress }} ticket masih berjalan. Ubah status, isi bukti pengecekan, lalu rekap di akhir pekan.
                    </p>

                    <div class="mt-3.5 flex flex-wrap items-center gap-2">
                        <a href="{{ route('tickets.create') }}" class="btn-plate">
                            <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="2.6" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                            </svg>
                            Add Ticket
                        </a>
                        <a href="{{ route('tickets.today') }}" class="inline-flex h-[34px] items-center gap-1.5 rounded-full border border-hairline-strong px-3.5 text-[12.5px] font-semibold text-ink transition-colors hover:bg-white/70">
                            Today Ticket
                            <svg class="size-3" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="hidden shrink-0 text-right sm:block">
                    <p class="num text-[46px] font-semibold leading-none tracking-[-0.05em] text-ink">{{ $persenSelesai }}<span class="align-top text-[22px]">%</span></p>
                    <p class="mt-1 text-[11.5px] font-medium uppercase tracking-[0.1em] text-ink-faint">Selesai</p>
                    <p class="num mt-0.5 text-[11.5px] text-ink-faint">{{ $selesai }} dari {{ $total }} ticket</p>
                </div>
            </div>

            <div class="mt-4">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.1em] text-ink-faint">Progress ticket</p>
                    <p class="num text-[11.5px] text-ink-faint">{{ $selesai }} selesai &middot; {{ $progress }} progress &middot; {{ $belum }} belum</p>
                </div>

                <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-white/55" role="img"
                     aria-label="{{ $selesai }} dari {{ $total }} ticket selesai ({{ $persenSelesai }}%)">
                    <div class="meter-fill h-full rounded-full bg-signal" style="width: {{ $persenSelesai }}%"></div>
                </div>
            </div>

            <div class="mt-3.5 grid grid-cols-2 gap-2 sm:grid-cols-4">
                <div class="animate-rise lift-slip rounded-[16px] border border-hairline bg-white/50 px-3 py-2 backdrop-blur-sm" style="--i: 1">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-ink-faint">Total ticket</p>
                    <p class="num mt-1 text-[20px] font-semibold leading-none text-ink">{{ $total }}</p>
                </div>
                <div class="animate-rise lift-slip rounded-[16px] border border-hairline bg-white/50 px-3 py-2 backdrop-blur-sm" style="--i: 2">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-ink-faint">Selesai</p>
                    <p class="num mt-1 text-[20px] font-semibold leading-none text-ink">{{ $selesai }}</p>
                </div>
                <div class="animate-rise lift-slip rounded-[16px] border border-hairline bg-white/50 px-3 py-2 backdrop-blur-sm" style="--i: 3">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-ink-faint">Belum / progress</p>
                    <p class="num mt-1 text-[20px] font-semibold leading-none text-ink">{{ $belum + $progress }}</p>
                </div>
                <div class="animate-rise lift-slip rounded-[16px] border border-hairline-strong bg-white/55 px-3 py-2 backdrop-blur-sm" style="--i: 4">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.08em] text-ink-faint">Selesai hari ini</p>
                    <p class="num mt-1 text-[20px] font-semibold leading-none text-ink">{{ $selesaiHariIni }}</p>
                </div>
            </div>
        </section>

        <div class="grid gap-3">
            <section class="panel animate-settle flex flex-col px-3.5 py-3" style="--i: 1">
                <div class="flex items-baseline justify-between gap-2">
                    <h2 class="panel-heading">Selesai 7 hari</h2>
                    <span class="num text-[12px] text-ink-faint">{{ $trendTotal }} ticket</span>
                </div>

                <div class="relative mt-2 flex-1">
                    <svg viewBox="0 0 100 40" preserveAspectRatio="none" class="h-[92px] w-full" role="img"
                         aria-label="Tren ticket selesai tujuh hari terakhir">
                        <defs>
                            <linearGradient id="emberFill" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#1d3a5f" stop-opacity="0.32"/>
                                <stop offset="100%" stop-color="#1d3a5f" stop-opacity="0"/>
                            </linearGradient>
                            <linearGradient id="emberLine" x1="0" y1="0" x2="1" y2="0">
                                <stop offset="0%" stop-color="#4a7fb5"/>
                                <stop offset="100%" stop-color="#1d3a5f"/>
                            </linearGradient>
                        </defs>
                        <path class="spark-area" d="{{ $sparkArea }}" fill="url(#emberFill)"/>
                        <path class="spark-line" d="{{ $sparkLine }}" fill="none" stroke="url(#emberLine)" stroke-width="2"
                              stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/>
                        @if ($sparkLast)
                            <circle class="spark-dot" cx="{{ $sparkLast['x'] }}" cy="{{ $sparkLast['y'] }}" r="1.6" fill="#eaf1f8" stroke="#1d3a5f" stroke-width="1" vector-effect="non-scaling-stroke"/>
                        @endif
                    </svg>

                    <div class="mt-1 flex justify-between">
                        @foreach ($spark as $day)
                            <span class="num text-[11px] text-ink-faint">{{ $day['label'] }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="mt-2.5 flex items-center justify-between gap-2 border-t border-hairline pt-2.5">
                    <div class="min-w-0">
                        <p class="plate-label">Modul terbanyak</p>
                        <p class="mt-0.5 truncate text-[12.5px] font-medium text-ink">{{ $byModule->first()['modul'] ?? '-' }}</p>
                    </div>
                    <span class="serial shrink-0">{{ $byModule->first()['total'] ?? 0 }} ticket</span>
                </div>
            </section>

            <section class="panel animate-settle flex flex-col px-3.5 py-3" style="--i: 2">
                <div class="flex items-baseline justify-between gap-2">
                    <h2 class="panel-heading">Bukti pengecekan</h2>
                    <span class="chip {{ $buktiKurang > 0 ? 'chip-tone-brass' : 'chip-tone-bottle' }}">
                        {{ $buktiKurang > 0 ? 'Perlu dilengkapi' : 'Lengkap' }}
                    </span>
                </div>

                <div class="mt-2 flex items-end gap-2">
                    <span class="readout">{{ $buktiLengkap }}</span>
                    <span class="num pb-1 text-[12.5px] text-ink-faint">/ {{ $total }} lengkap</span>
                </div>

                <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-white/55">
                    <div class="meter-fill h-full rounded-full bg-gradient-to-r from-bottle/70 to-bottle" style="width: {{ $total > 0 ? round($buktiLengkap / $total * 100) : 0 }}%; --i: 2"></div>
                </div>

                <p class="mt-2 text-[12px] text-ink-faint">{{ $buktiKurang }} ticket masih kurang bukti.</p>
            </section>
        </div>
    </div>

    <div class="mt-3 grid items-start gap-3 md:grid-cols-2">
        <section class="panel animate-settle flex flex-col px-3.5 py-3" style="--i: 3">
            <div class="flex items-baseline justify-between gap-2">
                <h2 class="panel-heading">Berdasarkan prioritas</h2>
                <span class="text-[12px] text-ink-faint">selesai / total</span>
            </div>

            <div class="mt-3 flex-1 space-y-3">
                @foreach ($byPriority as $item)
                    @php
                        $percent = $item['total'] > 0 ? (int) round($item['selesai'] / $item['total'] * 100) : 0;
                    @endphp
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <x-priority-badge :priority="$item['priority']"/>
                            <span class="num text-[12px] text-ink-faint">
                                <span class="font-semibold text-ink">{{ $item['selesai'] }}</span>/{{ $item['total'] }}
                            </span>
                        </div>
                        <div class="mt-1.5 h-1.5 overflow-hidden rounded-full bg-white/55">
                            <div class="meter-fill h-full rounded-full {{ $item['priority']->barClasses() }}" style="width: {{ max($percent, 2) }}%; --i: {{ $loop->index }}"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <dl class="mt-3 space-y-1.5 border-t border-hairline pt-2.5 text-[12px]">
                <div class="flex items-center justify-between gap-2 rounded-[10px] bg-white/45 px-2.5 py-1.5">
                    <dt class="flex items-center gap-2 text-ink-soft"><span class="size-2 rounded-full bg-bottle"></span>Selesai</dt>
                    <dd class="num font-semibold text-ink">{{ $selesai }}</dd>
                </div>
                <div class="flex items-center justify-between gap-2 rounded-[10px] bg-white/45 px-2.5 py-1.5">
                    <dt class="flex items-center gap-2 text-ink-soft"><span class="size-2 rounded-full bg-brass"></span>Progress</dt>
                    <dd class="num font-semibold text-ink">{{ $progress }}</dd>
                </div>
                <div class="flex items-center justify-between gap-2 rounded-[10px] bg-white/45 px-2.5 py-1.5">
                    <dt class="flex items-center gap-2 text-ink-soft"><span class="size-2 rounded-full bg-hairline-strong"></span>Belum</dt>
                    <dd class="num font-semibold text-ink">{{ $belum }}</dd>
                </div>
            </dl>
        </section>

        <section class="panel animate-settle flex flex-col px-3.5 py-3" style="--i: 4">
            <div class="flex items-baseline justify-between gap-2">
                <h2 class="panel-heading">Modul terbanyak</h2>
                <span class="text-[12px] text-ink-faint">ticket</span>
            </div>

            <ul class="mt-2 flex flex-1 flex-col justify-between gap-1.5">
                @foreach ($byModule->take(6) as $module)
                    @php
                        $modulePercent = $total > 0 ? (int) round($module['total'] / $total * 100) : 0;
                    @endphp
                    <li class="flex items-center justify-between gap-3 rounded-[10px] bg-white/45 px-2.5 py-1.5 text-[12px]">
                        <span class="min-w-0 flex-1 truncate text-ink-soft">{{ $module['modul'] }}</span>
                        <span class="h-1 w-16 shrink-0 overflow-hidden rounded-full bg-white/55">
                            <span class="meter-fill block h-full rounded-full bg-ember/70" style="width: {{ max($modulePercent, 6) }}%; --i: {{ $loop->index }}"></span>
                        </span>
                        <span class="num w-4 shrink-0 text-right font-semibold text-ink">{{ $module['total'] }}</span>
                    </li>
                @endforeach
            </ul>
        </section>

    </div>

    <section class="panel animate-settle mt-3 px-3.5 py-3" style="--i: 5">
        <div class="flex flex-wrap items-baseline justify-between gap-2">
            <div>
                <h2 class="panel-heading">Ticket terbaru</h2>
                <p class="mt-0.5 text-[12px] text-ink-faint">5 ticket yang terakhir diperbarui</p>
            </div>
            <a href="{{ route('tickets.index') }}" class="text-[12px] font-semibold text-ember underline-offset-4 hover:underline">Lihat semua</a>
        </div>

        <ul class="mt-2 grid grid-cols-1 gap-x-6 sm:grid-cols-2">
            @forelse ($terbaru as $ticket)
                <li class="animate-rise flex min-w-0 items-center gap-2.5 border-t border-hairline py-2 first:border-t-0 sm:first:border-t sm:[&:nth-child(2)]:border-t-0" style="--i: {{ $loop->index + 2 }}">
                    <span class="size-2 shrink-0 rounded-full {{ $ticket->status->dotClasses() }}" aria-hidden="true"></span>
                    <span class="serial shrink-0">#{{ $ticket->nomor }}</span>
                    <div class="min-w-0 flex-1">
                        <a href="{{ route('tickets.show', $ticket) }}" class="block truncate text-[12.5px] font-medium text-ink underline-offset-4 hover:underline">
                            {{ $ticket->judul }}
                        </a>
                        <p class="truncate text-[11.5px] text-ink-faint">{{ $ticket->modul }} &middot; {{ $ticket->picList() }}</p>
                    </div>
                </li>
            @empty
                <li class="py-4 text-center text-[12px] text-ink-faint">Belum ada ticket.</li>
            @endforelse
        </ul>
    </section>
@endsection

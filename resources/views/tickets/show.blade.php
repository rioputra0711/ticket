@extends('layouts.app')

@section('title', 'Detail Ticket')
@section('subtitle', 'Ticket #'.$ticket->nomor.' · '.$ticket->modul)

@section('content')
    @php
        $verification = $ticket->verification;
    @endphp

    <div class="detail-columns grid gap-3 xl:grid-cols-3">
        <div class="detail-stack gap-3 xl:col-span-2">
            <div class="panel animate-rise shrink-0 px-3.5 py-3 sm:px-4" style="--i: 0">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="serial">#{{ $ticket->nomor }}</span>
                            <x-status-switcher :ticket="$ticket"/>
                            <x-priority-badge :priority="$ticket->prioritas"/>
                        </div>
                        <h2 class="mt-2 text-[18px] font-semibold leading-snug tracking-[-0.01em] text-ink">{{ $ticket->judul }}</h2>
                        <dl class="mt-2 grid gap-1.5 text-[12px] sm:grid-cols-[64px_minmax(0,1fr)] sm:gap-x-2">
                            <dt class="plate-label sm:pt-0.5">Modul</dt>
                            <dd class="text-ink-soft">{{ $ticket->modul }} &middot; {{ $ticket->halaman_menu }}</dd>
                            <dt class="plate-label sm:pt-0.5">Metode</dt>
                            <dd class="{{ $ticket->metode ? 'text-ink-soft' : 'text-ink-faint' }}">{{ $ticket->metode ?: 'Belum diisi.' }}</dd>
                        </dl>
                    </div>

                    <div class="flex items-center gap-1.5">
                        <a href="{{ route('exports.ticket-text', $ticket) }}" class="btn">
                            <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                            </svg>
                            Export .txt
                        </a>
                        <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-primary">Edit</a>
                        <form method="POST" action="{{ route('tickets.destroy', $ticket) }}" class="ml-3" onsubmit="return confirm('Hapus ticket #{{ $ticket->nomor }}? Tindakan ini tidak bisa dibatalkan.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </div>
                </div>

                <dl class="mt-3 grid gap-3 border-t border-hairline pt-3 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <dt class="plate-label">PIC</dt>
                        <dd class="mt-1 flex items-center gap-1.5 text-[12.5px] font-medium text-ink">
                            <span class="serial">{{ $ticket->initials() }}</span>
                            {{ $ticket->picList() }}
                        </dd>
                    </div>
                    <div>
                        <dt class="plate-label">Minta dikerjakan</dt>
                        <dd class="mt-1">
                            <form method="POST" action="{{ route('tickets.dates', $ticket) }}">
                                @csrf
                                @method('PATCH')
                                <input type="date" name="tanggal_diminta" value="{{ $ticket->tanggal_diminta?->toDateString() }}"
                                       onchange="this.form.requestSubmit()"
                                       aria-label="Tanggal minta dikerjakan"
                                       class="field h-7 px-1.5 text-[12px]">
                            </form>
                            @if ($ticket->catatan_diminta)
                                <span class="mt-0.5 block text-[12px] text-ink-faint">{{ $ticket->catatan_diminta }}</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="plate-label">Selesai dikerjakan</dt>
                        <dd class="mt-1">
                            <form method="POST" action="{{ route('tickets.dates', $ticket) }}">
                                @csrf
                                @method('PATCH')
                                <input type="date" name="selesai_dikerjakan" value="{{ $ticket->selesai_dikerjakan?->toDateString() }}"
                                       onchange="this.form.requestSubmit()"
                                       aria-label="Tanggal selesai dikerjakan"
                                       class="field h-7 px-1.5 text-[12px]">
                            </form>
                        </dd>
                    </div>
                    <div>
                        <dt class="plate-label">Diverifikasi</dt>
                        <dd class="mt-1">
                            <form method="POST" action="{{ route('tickets.dates', $ticket) }}">
                                @csrf
                                @method('PATCH')
                                <input type="date" name="diverifikasi_tanggal" value="{{ $ticket->diverifikasi_tanggal?->toDateString() }}"
                                       onchange="this.form.requestSubmit()"
                                       aria-label="Tanggal diverifikasi"
                                       class="field h-7 px-1.5 text-[12px]">
                            </form>
                        </dd>
                    </div>
                </dl>
            </div>

            <div class="slip animate-rise flex flex-1 flex-col overflow-hidden px-3.5 py-3 sm:px-4" style="--i: 1; min-height: 0">
                <div class="flex shrink-0 items-start justify-between gap-2">
                    <h3 class="panel-heading">Penjelasan detail</h3>
                    <button type="button" data-modal-open="detail-modal" class="press btn h-7 shrink-0 px-2.5 text-[11.5px]">
                        Detail
                        <svg class="size-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
                        </svg>
                    </button>
                </div>

                <div class="detail-scroll mt-2.5" data-detail-scroll>
                    <dl class="space-y-3">
                        <div>
                            <dt class="plate-label">Kondisi sekarang</dt>
                            <dd class="mt-1 whitespace-pre-wrap break-words border-t border-hairline pt-1.5 text-[12.5px] leading-relaxed text-ink-soft">{{ $ticket->kondisi_sekarang ?: 'Belum diisi.' }}</dd>
                        </div>
                        <div>
                            <dt class="plate-label">Hasil yang diharapkan</dt>
                            <dd class="mt-1 whitespace-pre-wrap break-words border-t border-hairline pt-1.5 text-[12.5px] leading-relaxed text-ink-soft">{{ $ticket->hasil_diharapkan ?: 'Belum diisi.' }}</dd>
                        </div>
                        <div>
                            <dt class="plate-label">Hasil validasi</dt>
                            <dd class="mt-1 whitespace-pre-wrap break-words border-t border-hairline pt-1.5 text-[12.5px] leading-relaxed text-ink-soft">{{ $ticket->hasil_validasi ?: 'Belum diisi.' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        <div class="detail-stack gap-3">
            <div class="panel animate-rise flex flex-1 flex-col overflow-hidden px-3.5 py-3 sm:px-4" style="--i: 2; min-height: 0">
                <div class="flex shrink-0 items-start justify-between gap-2">
                    <div>
                        <h3 class="panel-heading">Bukti pengecekan</h3>
                        <p class="mt-0.5 text-[12px] text-ink-faint">Satu baris untuk satu ticket.</p>
                    </div>
                    @if ($verification)
                        <span class="chip {{ $verification->status_bukti->badgeClasses() }}">
                            {{ $verification->status_bukti->label() }}
                        </span>
                    @endif
                </div>

                <div class="detail-scroll mt-2.5" data-detail-scroll>
                    <dl class="text-[12px]">
                        <div class="flex items-center justify-between gap-2 border-b border-hairline py-1.5">
                            <dt class="text-ink-faint">Tanggal cek</dt>
                            <dd class="num font-medium text-ink">{{ $verification?->tanggal_cek?->locale('id')->translatedFormat('d M Y') ?? '-' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2 border-b border-hairline py-1.5">
                            <dt class="text-ink-faint">Dicek oleh</dt>
                            <dd class="font-medium text-ink">{{ $verification?->dicek_oleh ?? '-' }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2 py-1.5">
                            <dt class="text-ink-faint">Ada bukti?</dt>
                            <dd class="flex items-center gap-1.5 font-semibold {{ $verification?->ada_bukti ? 'text-bottle' : 'text-brass' }}">
                                <span class="size-2 rounded-full {{ $verification?->ada_bukti ? 'bg-bottle' : 'bg-brass' }}"></span>
                                {{ $verification?->ada_bukti ? 'Ya' : 'Belum' }}
                            </dd>
                        </div>
                    </dl>

                    <div class="mt-2 space-y-2.5 border-t border-hairline pt-2.5">
                        <div>
                            <p class="plate-label">Masalah awal</p>
                            <p class="mt-0.5 whitespace-pre-wrap break-words text-[12px] leading-relaxed text-ink-soft">{{ $verification?->masalah ?: '-' }}</p>
                        </div>
                        <div>
                            <p class="plate-label">Langkah / skenario uji</p>
                            <p class="mt-0.5 whitespace-pre-wrap break-words text-[12px] leading-relaxed text-ink-soft">{{ $verification?->langkah_uji ?: '-' }}</p>
                        </div>
                        <div>
                            <p class="plate-label">Hasil</p>
                            <p class="mt-0.5 whitespace-pre-wrap break-words text-[12px] leading-relaxed text-ink-soft">{{ $verification?->hasil ?: '-' }}</p>
                        </div>
                    </div>
                </div>

                <a href="{{ route('verifications.edit', $ticket) }}" class="btn mt-3 w-full shrink-0">Isi / ubah bukti</a>
            </div>

            <div class="panel animate-rise shrink-0 px-3.5 py-3 sm:px-4" style="--i: 3">
                <h3 class="panel-heading">Ubah status</h3>
                <p class="mt-0.5 text-[12px] text-ink-faint">Klik satu status untuk memindahkan ticket.</p>

                <div class="mt-2 grid gap-1.5">
                    @foreach (\App\Enums\TicketStatus::cases() as $status)
                        <form method="POST" action="{{ route('tickets.status', $ticket) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="{{ $status->value }}">
                            <button type="submit" @class([
                                'press flex w-full items-center gap-2 rounded-full border px-2.5 py-1.5 text-[12px] font-medium',
                                'border-signal/50 bg-signal/15 text-ink' => $ticket->status === $status,
                                'border-hairline text-ink-soft hover:border-hairline hover:text-ink' => $ticket->status !== $status,
                            ])>
                                <span @class([
                                    'size-2 rounded-full',
                                    $status->dotClasses(),
                                    'opacity-40' => $ticket->status !== $status,
                                ])></span>
                                <span class="flex-1 text-left">{{ $status->label() }}</span>
                                @if ($ticket->status === $status)
                                    <span class="plate-label text-ink-soft">aktif</span>
                                @endif
                            </button>
                        </form>
                    @endforeach
                </div>

                <a href="{{ route('tickets.index') }}" class="mt-3 inline-flex items-center gap-1 text-[12px] font-medium text-ink-soft hover:text-ink">
                    <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>
                    </svg>
                    Kembali ke daftar
                </a>
            </div>
        </div>
    </div>

    {{--
        Full detail of the ticket description. The pane on the left is a
        scannable summary; this modal is the reading surface, so long text is
        never squeezed into a column.
    --}}
    <div id="detail-modal" data-modal hidden
         class="fixed inset-0 z-50 flex items-end justify-center p-3 sm:items-center sm:p-6"
         role="dialog" aria-modal="true" aria-labelledby="detail-modal-title">
        <div data-modal-backdrop class="absolute inset-0 bg-signal-deep/35 backdrop-blur-[2px]"></div>

        <div data-modal-panel
             class="panel relative flex max-h-[88dvh] w-full max-w-[720px] flex-col overflow-hidden bg-panel-deep px-4 py-3.5 sm:px-5 sm:py-4">
            <div class="flex shrink-0 items-start justify-between gap-3 border-b border-hairline pb-2.5">
                <div class="min-w-0">
                    <p class="plate-label">Ticket #{{ $ticket->nomor }}</p>
                    <h2 id="detail-modal-title" class="mt-0.5 text-[16px] font-semibold leading-snug tracking-[-0.01em] text-ink">
                        Penjelasan detail
                    </h2>
                    <p class="mt-0.5 truncate text-[12px] text-ink-faint">{{ $ticket->judul }}</p>
                </div>

                <button type="button" data-modal-close
                        class="press btn h-8 w-8 shrink-0 px-0"
                        aria-label="Tutup penjelasan detail">
                    <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="detail-scroll mt-3" data-detail-scroll>
                <dl class="space-y-4">
                    <div>
                        <dt class="plate-label">Kondisi sekarang</dt>
                        <dd class="mt-1.5 whitespace-pre-wrap break-words border-t border-hairline pt-2 text-[13px] leading-relaxed text-ink-soft">{{ $ticket->kondisi_sekarang ?: 'Belum diisi.' }}</dd>
                    </div>
                    <div>
                        <dt class="plate-label">Hasil yang diharapkan</dt>
                        <dd class="mt-1.5 whitespace-pre-wrap break-words border-t border-hairline pt-2 text-[13px] leading-relaxed text-ink-soft">{{ $ticket->hasil_diharapkan ?: 'Belum diisi.' }}</dd>
                    </div>
                    <div>
                        <dt class="plate-label">Hasil validasi</dt>
                        <dd class="mt-1.5 whitespace-pre-wrap break-words border-t border-hairline pt-2 text-[13px] leading-relaxed text-ink-soft">{{ $ticket->hasil_validasi ?: 'Belum diisi.' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="mt-3 flex shrink-0 items-center justify-end gap-2 border-t border-hairline pt-3">
                <a href="{{ route('tickets.edit', $ticket) }}" class="btn">Edit ticket</a>
                <button type="button" data-modal-close class="btn btn-primary">Tutup</button>
            </div>
        </div>
    </div>
@endsection

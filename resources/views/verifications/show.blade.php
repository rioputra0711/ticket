@extends('layouts.app')

@section('title', 'Detail Bukti Pengecekan')
@section('subtitle', 'Ticket #'.$ticket->nomor.' · '.$ticket->judul)

@section('content')
    <div class="grid gap-3 xl:grid-cols-3">
        <div class="space-y-3 xl:col-span-2">
            <div @class([
                'panel animate-rise px-3.5 py-3 sm:px-4',
                $ticket->status->rowClasses(),
            ]) style="--i: 0">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="serial">#{{ $ticket->nomor }}</span>
                            <x-status-switcher :ticket="$ticket"/>
                            <x-priority-badge :priority="$ticket->prioritas"/>
                        </div>
                        <h2 class="mt-2 text-[18px] font-semibold leading-snug tracking-[-0.01em] text-ink">{{ $ticket->judul }}</h2>
                        <p class="mt-0.5 text-[12px] text-ink-faint">{{ $ticket->modul }} &middot; {{ $ticket->halaman_menu }}</p>
                    </div>

                    <div class="flex items-center gap-1.5">
                        <a href="{{ route('verifications.edit', $ticket) }}" class="btn btn-primary">Ubah bukti</a>
                        <a href="{{ route('tickets.show', $ticket) }}" class="btn">Detail ticket</a>
                    </div>
                </div>
            </div>

            <div class="slip animate-rise px-3.5 py-3 sm:px-4" style="--i: 1">
                <div class="flex items-baseline justify-between gap-2">
                    <h3 class="panel-heading">Masalah awal</h3>
                    <span class="text-[12px] text-ink-faint">saat ticket dibuat</span>
                </div>
                <div class="mt-2 whitespace-pre-wrap border-t border-hairline pt-2 text-[12.5px] leading-relaxed text-ink-soft">{{ $verification->masalah ?: 'Belum ada masalah awal.' }}</div>
            </div>

            <div class="slip animate-rise px-3.5 py-3 sm:px-4" style="--i: 2">
                <div class="flex items-baseline justify-between gap-2">
                    <h3 class="panel-heading">Langkah / skenario uji</h3>
                    <span class="text-[12px] text-ink-faint">cara pengujian</span>
                </div>
                <div class="mt-2 whitespace-pre-wrap border-t border-hairline pt-2 text-[12.5px] leading-relaxed text-ink-soft">{{ $verification->langkah_uji ?: 'Belum ada langkah uji.' }}</div>
            </div>

            <div class="slip animate-rise px-3.5 py-3 sm:px-4" style="--i: 3">
                <div class="flex items-baseline justify-between gap-2">
                    <h3 class="panel-heading">Hasil</h3>
                    <span class="text-[12px] text-ink-faint">hasil pengecekan</span>
                </div>
                <div class="mt-2 whitespace-pre-wrap border-t border-hairline pt-2 text-[12.5px] leading-relaxed text-ink-soft">{{ $verification->hasil ?: 'Belum ada hasil pengecekan.' }}</div>
            </div>
        </div>

        <div class="space-y-3">
            <div class="panel animate-rise px-3.5 py-3 sm:px-4" style="--i: 1">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <h3 class="panel-heading">Data pengecekan</h3>
                        <p class="mt-0.5 text-[12px] text-ink-faint">Satu baris untuk satu ticket.</p>
                    </div>
                    <span class="chip {{ $verification->status_bukti->badgeClasses() }}">{{ $verification->status_bukti->label() }}</span>
                </div>

                <dl class="mt-2.5 text-[12px]">
                    <div class="flex items-center justify-between gap-2 border-b border-hairline py-1.5">
                        <dt class="text-ink-faint">Tanggal cek</dt>
                        <dd class="num font-medium text-ink">{{ $verification->tanggal_cek?->locale('id')->translatedFormat('d M Y') ?? '-' }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2 border-b border-hairline py-1.5">
                        <dt class="text-ink-faint">Dicek oleh</dt>
                        <dd class="font-medium text-ink">{{ $verification->dicek_oleh ?? '-' }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2 border-b border-hairline py-1.5">
                        <dt class="text-ink-faint">Ada bukti?</dt>
                        <dd class="flex items-center gap-1.5 font-semibold {{ $verification->ada_bukti ? 'text-bottle' : 'text-brass' }}">
                            <span class="size-2 rounded-[1px] {{ $verification->ada_bukti ? 'bg-bottle' : 'bg-brass' }}"></span>
                            {{ $verification->ada_bukti ? 'Ya' : 'Belum' }}
                        </dd>
                    </div>
                    <div class="flex items-center justify-between gap-2 py-1.5">
                        <dt class="text-ink-faint">PIC</dt>
                        <dd class="font-medium text-ink">{{ $ticket->picList() }}</dd>
                    </div>
                </dl>
            </div>

            <div class="panel animate-rise px-3.5 py-3 sm:px-4" style="--i: 2">
                <h3 class="panel-heading">Status bukti</h3>

                <dl class="mt-2.5 text-[12px]">
                    <div class="flex items-center justify-between gap-2 border-b border-hairline py-1.5">
                        <dt class="text-ink-faint">Status</dt>
                        <dd class="chip {{ $verification->status_bukti->badgeClasses() }}">{{ $verification->status_bukti->label() }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2 py-1.5">
                        <dt class="text-ink-faint">Ada bukti?</dt>
                        <dd class="flex items-center gap-1.5 font-semibold {{ $verification->ada_bukti ? 'text-bottle' : 'text-brass' }}">
                            <span class="size-2 rounded-[1px] {{ $verification->ada_bukti ? 'bg-bottle' : 'bg-brass' }}"></span>
                            {{ $verification->ada_bukti ? 'Ya' : 'Belum' }}
                        </dd>
                    </div>
                </dl>

                <a href="{{ route('verifications.edit', $ticket) }}" class="btn btn-primary mt-3 w-full">Ubah bukti</a>
            </div>

            <a href="{{ route('verifications.index') }}" class="inline-flex items-center gap-1 text-[12px] font-medium text-ink-soft hover:text-ink">
                <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>
                </svg>
                Kembali ke daftar bukti
            </a>
        </div>
    </div>
@endsection

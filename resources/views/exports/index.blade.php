@extends('layouts.app')

@section('title', 'Export')
@section('subtitle', 'Unduh rekap ticket sesuai format Excel referensi')

@section('content')
    <div class="grid gap-3 lg:grid-cols-2">
        <div class="panel lift animate-rise flex flex-col px-3.5 py-3" style="--i: 0">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <h2 class="panel-heading">Daftar ticket</h2>
                    <p class="mt-0.5 text-[12px] text-ink-faint">Semua ticket, 13 kolom persis seperti sheet "Daftar Ticket".</p>
                </div>
                <span class="plate-label">XLSX / PDF</span>
            </div>

            <div class="mt-2.5 flex items-center gap-3 text-[12px] text-ink-soft">
                <span><span class="num font-semibold text-ink">{{ $totalTickets }}</span> ticket</span>
                <span class="h-3 w-px bg-white/55"></span>
                <span><span class="num font-semibold text-bottle">{{ $totalSelesai }}</span> selesai</span>
            </div>

            <div class="mt-auto grid gap-1.5 pt-3 sm:grid-cols-2">
                <a href="{{ route('exports.tickets') }}" class="btn btn-primary w-full" data-ripple>
                    <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                    </svg>
                    Excel
                </a>
                <a href="{{ route('exports.tickets-pdf') }}" class="btn w-full">
                    <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/>
                    </svg>
                    PDF
                </a>
            </div>
        </div>

        <div class="panel lift animate-rise flex flex-col px-3.5 py-3" style="--i: 1">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <h2 class="panel-heading">Bukti pengecekan</h2>
                    <p class="mt-0.5 text-[12px] text-ink-faint">Sheet "Bukti Pengecekan", 11 kolom sesuai referensi.</p>
                </div>
                <span class="plate-label">XLSX / PDF</span>
            </div>

            <div class="mt-2.5 flex items-center gap-3 text-[12px] text-ink-soft">
                <span><span class="num font-semibold text-ink">{{ $totalTickets }}</span> baris</span>
                <span class="h-3 w-px bg-white/55"></span>
                <span><span class="num font-semibold text-brass">{{ $buktiKurang }}</span> bukti kurang</span>
            </div>

            <div class="mt-auto grid gap-1.5 pt-3 sm:grid-cols-2">
                <a href="{{ route('exports.verifications') }}" class="btn btn-primary w-full" data-ripple>
                    <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                    </svg>
                    Excel
                </a>
                <a href="{{ route('exports.verifications-pdf') }}" class="btn w-full">
                    <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/>
                    </svg>
                    PDF
                </a>
            </div>
        </div>
    </div>

    <div class="panel animate-rise mt-3 px-3.5 py-3" style="--i: 2">
        <div class="flex flex-wrap items-baseline justify-between gap-2">
            <h2 class="panel-heading">Ticket selesai per tanggal</h2>
            <p class="num text-[12px] text-ink-faint">Selesai hari ini: <span class="font-semibold text-bottle">{{ $selesaiHariIni }}</span></p>
        </div>
        <p class="mt-0.5 text-[12px] text-ink-faint">Isi salah satu: satu tanggal, atau rentang dari&ndash;sampai. Filter memakai kolom "SELESAI DIKERJAKAN".</p>

        <form method="GET" action="{{ route('exports.finished') }}" class="mt-3 grid gap-2 sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
            <label class="flex flex-col gap-1 lg:col-span-3">
                <span class="plate-label">Tanggal selesai</span>
                <input type="date" name="tanggal" value="{{ old('tanggal', $tanggal) }}" class="field">
            </label>

            <div class="hidden lg:col-span-1 lg:block lg:pb-2 lg:text-center">
                <span class="plate-label">atau</span>
            </div>

            <label class="flex flex-col gap-1 lg:col-span-2">
                <span class="plate-label">Dari tanggal</span>
                <input type="date" name="dari" value="{{ old('dari', $dari) }}" class="field">
            </label>

            <label class="flex flex-col gap-1 lg:col-span-2">
                <span class="plate-label">Sampai tanggal</span>
                <input type="date" name="sampai" value="{{ old('sampai', $sampai) }}" class="field">
            </label>

            <button type="submit" class="btn btn-primary lg:col-span-2" data-ripple>
                <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                </svg>
                Excel
            </button>

            <button type="submit" formaction="{{ route('exports.finished-pdf') }}" class="btn lg:col-span-2">
                <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/>
                </svg>
                PDF checklist
            </button>
        </form>

        @error('tanggal')
            <p class="mt-2 text-[12px] text-vermilion">{{ $message }}</p>
        @enderror
        @error('dari')
            <p class="mt-2 text-[12px] text-vermilion">{{ $message }}</p>
        @enderror
        @error('sampai')
            <p class="mt-2 text-[12px] text-vermilion">{{ $message }}</p>
        @enderror

        <p class="mt-2 text-[12px] text-ink-faint">Tombol PDF menghasilkan checklist A4 portrait: satu ticket satu tabel berisi masalah awal, langkah uji, dan hasil pengecekan. Rentang dari&ndash;sampai ikut disaring per hari (inklusif).</p>

        @if ($preview)
            <div class="mt-2.5 flex flex-wrap items-baseline gap-1 rounded-[8px] border border-brass/35 bg-brass/10 px-2.5 py-1.5 text-[12px] text-ink">
                Ticket selesai pada <span class="font-semibold">{{ $preview['label'] }}</span>:
                <span class="num font-semibold">{{ $preview['count'] }}</span> ticket.
            </div>
        @endif
    </div>

    <div class="panel animate-rise mt-3 px-3.5 py-3" style="--i: 3">
        <h2 class="panel-heading">Kolom export "Daftar Ticket"</h2>
        <p class="mt-0.5 text-[12px] text-ink-faint">Urutan dan nama kolom sama dengan file Excel referensi.</p>

        <ol class="mt-2.5 grid gap-x-5 gap-y-1 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                'No', 'Modul', 'Halaman / Menu', 'Judul Ticket', 'Penjelasan Detail', 'Prioritas',
                'Selesai', 'Status', 'PIC', 'minta dikerjakan pak webster (Tanggal)',
                'SELESAI DIKERJAKAN', 'DIVERIFIKASI TANGGAL', 'BUKTI VERIFIKASI QA',
            ] as $index => $column)
                <li class="animate-rise flex items-baseline gap-2 border-b border-hairline py-1 text-[12px] text-ink-soft" style="--i: {{ $loop->index }}">
                    <span class="num w-4 shrink-0 text-[12px] font-semibold text-ink-faint">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    {{ $column }}
                </li>
            @endforeach
        </ol>
    </div>
@endsection

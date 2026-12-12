@extends('layouts.app')

@section('title', 'Today Ticket')
@section('subtitle', 'Ticket yang ditambahkan hari ini · '.now()->locale('id')->translatedFormat('d F Y'))

@section('content')
    <div class="grid grid-cols-3 gap-3">
        <div class="panel animate-rise px-3 py-2.5" style="--i: 0">
            <p class="plate-label">Ditambahkan hari ini</p>
            <p class="readout mt-1.5">{{ $totalHariIni }}</p>
            <p class="mt-1 text-[12px] text-ink-faint">{{ now()->locale('id')->translatedFormat('d F Y') }}</p>
        </div>

        <div class="panel animate-rise px-3 py-2.5" style="--i: 1">
            <p class="plate-label">Selesai</p>
            <p class="readout mt-1.5">{{ $selesaiHariIni }}</p>
            <p class="mt-1 text-[12px] text-bottle">dari {{ $totalHariIni }} ticket hari ini</p>
        </div>

        <div class="panel animate-rise px-3 py-2.5" style="--i: 2">
            <p class="plate-label">Prioritas tinggi</p>
            <p class="readout mt-1.5">{{ $tinggiHariIni }}</p>
            <p class="mt-1 text-[12px] text-vermilion">perlu dikerjakan lebih dulu</p>
        </div>
    </div>

    <div class="panel animate-settle mt-3 px-3 py-3" style="--i: 2">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="panel-heading">Ticket hari ini</h2>
                <p class="mt-0.5 text-[12px] text-ink-faint">
                    @switch($sort)
                        @case('terlama') Diurutkan dari yang paling lama ditambahkan. @break
                        @case('nomor') Diurutkan berdasarkan nomor ticket. @break
                        @default Diurutkan dari yang paling baru ditambahkan.
                    @endswitch
                </p>
            </div>

            <div class="flex flex-wrap items-end gap-2">
                <form action="{{ route('tickets.today') }}" method="GET">
                    <label class="flex flex-col gap-1">
                        <span class="plate-label">Urutkan</span>
                        <select name="sort" onchange="this.form.submit()" class="field w-auto pr-6">
                            <option value="terbaru" @selected($sort === '' || $sort === 'terbaru')>Terbaru</option>
                            <option value="terlama" @selected($sort === 'terlama')>Terlama</option>
                            <option value="nomor" @selected($sort === 'nomor')>Nomor ticket</option>
                        </select>
                    </label>
                </form>

                <a href="{{ route('tickets.index') }}" class="btn">
                    Lihat semua ticket
                    <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
                    </svg>
                </a>
            </div>
        </div>

        <div class="mt-2.5 flex flex-col gap-2">
            @forelse ($tickets as $ticket)
                <x-ticket-card :ticket="$ticket" :stagger="$loop->index"/>
            @empty
                <div class="animate-drop rounded-[6px] border border-hairline bg-panel-deep px-3 py-8 text-center">
                    <p class="text-[13px] font-semibold text-ink">Belum ada ticket yang ditambahkan hari ini</p>
                    <p class="mt-1 text-[12px] text-ink-faint">Ticket baru otomatis muncul di halaman ini.</p>
                    <a href="{{ route('tickets.create') }}" class="btn btn-primary mt-3">Add Ticket</a>
                </div>
            @endforelse
        </div>
    </div>
@endsection

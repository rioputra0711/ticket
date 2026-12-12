@extends('layouts.app')

@section('title', 'Ticket List')
@section('subtitle', 'Daftar perbaikan dari modul Neo Dexter')

@section('content')
    <div class="panel animate-settle px-3 py-3 sm:px-4">
        @php
            $tabs = [
                '' => ['label' => 'Semua', 'count' => $counts['all']],
                'Belum' => ['label' => 'Belum', 'count' => $counts['Belum']],
                'Progress' => ['label' => 'Progress', 'count' => $counts['Progress']],
                'Selesai' => ['label' => 'Selesai', 'count' => $counts['Selesai']],
            ];
        @endphp

        <div class="flex flex-wrap items-center gap-1.5 border-b border-hairline pb-2.5">
            @foreach ($tabs as $value => $tab)
                <a href="{{ route('tickets.index', array_filter(array_merge(request()->except('status', 'page'), $value !== '' ? ['status' => $value] : []))) }}"
                   @class([
                       'press inline-flex h-8 items-center gap-2 rounded-full border px-3 text-[12px] font-medium',
                       'border-signal bg-signal text-white' => ($filters['status'] ?? '') === $value,
                       'border-hairline bg-white/45 text-ink-soft hover:border-hairline hover:text-ink' => ($filters['status'] ?? '') !== $value,
                   ])>
                    {{ $tab['label'] }}
                    <span @class([
                        'num text-[12px] font-semibold',
                        'text-white/75' => ($filters['status'] ?? '') === $value,
                        'text-ink-faint' => ($filters['status'] ?? '') !== $value,
                    ])>{{ $tab['count'] }}</span>
                </a>
            @endforeach

            @if (array_filter($filters))
                <a href="{{ route('tickets.index') }}" class="btn btn-quiet ml-auto">Reset filter</a>
            @endif
        </div>

        <form action="{{ route('tickets.index') }}" method="GET" class="mt-2.5 flex flex-wrap items-end gap-x-3 gap-y-2">
            <input type="hidden" name="status" value="{{ $filters['status'] }}">

            <label class="flex flex-col gap-1">
                <span class="plate-label">Prioritas</span>
                <select name="prioritas" onchange="this.form.submit()" class="field w-auto pr-6">
                    <option value="">Semua</option>
                    @foreach (\App\Enums\TicketPriority::values() as $priority)
                        <option value="{{ $priority }}" @selected($filters['prioritas'] === $priority)>{{ $priority }}</option>
                    @endforeach
                </select>
            </label>

            <label class="flex flex-col gap-1">
                <span class="plate-label">Modul</span>
                <select name="modul" onchange="this.form.submit()" class="field w-auto max-w-[180px] pr-6">
                    <option value="">Semua</option>
                    @foreach ($modules as $module)
                        <option value="{{ $module }}" @selected($filters['modul'] === $module)>{{ $module }}</option>
                    @endforeach
                </select>
            </label>

            <span class="hidden h-8 w-px bg-white/55 sm:block"></span>

            <label class="flex flex-col gap-1">
                <span class="plate-label">Basis tanggal</span>
                <select name="tanggal" onchange="this.form.submit()" class="field w-auto pr-6">
                    <option value="">Dibuat</option>
                    <option value="diminta" @selected($filters['tanggal'] === 'diminta')>Diminta</option>
                    <option value="selesai" @selected($filters['tanggal'] === 'selesai')>Selesai dikerjakan</option>
                    <option value="verifikasi" @selected($filters['tanggal'] === 'verifikasi')>Diverifikasi</option>
                </select>
            </label>

            <label class="flex flex-col gap-1">
                <span class="plate-label">Dari</span>
                <input type="date" name="dari" value="{{ $filters['dari'] }}" onchange="this.form.submit()" class="field w-auto">
            </label>

            <label class="flex flex-col gap-1">
                <span class="plate-label">Sampai</span>
                <input type="date" name="sampai" value="{{ $filters['sampai'] }}" onchange="this.form.submit()" class="field w-auto">
            </label>

            <span class="hidden h-8 w-px bg-white/55 sm:block"></span>

            <label class="flex flex-col gap-1">
                <span class="plate-label">Urutkan</span>
                <select name="sort" onchange="this.form.submit()" class="field w-auto pr-6">
                    <option value="">Nomor ticket</option>
                    <option value="terbaru" @selected($filters['sort'] === 'terbaru')>Terbaru</option>
                    <option value="terlama" @selected($filters['sort'] === 'terlama')>Terlama</option>
                    <option value="prioritas" @selected($filters['sort'] === 'prioritas')>Prioritas</option>
                </select>
            </label>
        </form>

        <div class="mt-3 flex flex-col gap-2">
            @forelse ($tickets as $ticket)
                <x-ticket-card :ticket="$ticket" :stagger="$loop->index"/>
            @empty
                <div class="animate-drop rounded-[6px] border border-hairline bg-panel-deep px-3 py-8 text-center">
                    <p class="text-[13px] font-semibold text-ink">Tidak ada ticket yang cocok</p>
                    <p class="mt-1 text-[12px] text-ink-faint">Ubah filter, atau buat ticket baru untuk modul ini.</p>
                    <a href="{{ route('tickets.create') }}" class="btn btn-primary mt-3">Add Ticket</a>
                </div>
            @endforelse
        </div>

        <div class="mt-3 flex flex-col items-center justify-between gap-2 border-t border-hairline pt-3 text-[12px] text-ink-faint sm:flex-row">
            <p class="num">Menampilkan {{ $tickets->firstItem() ?? 0 }}–{{ $tickets->lastItem() ?? 0 }} dari {{ $tickets->total() }} ticket</p>
            {{ $tickets->links('vendor.pagination.plate') }}
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Bukti Pengecekan')
@section('subtitle', 'Satu baris untuk satu ticket')

@section('content')
    <div class="panel animate-settle px-3 py-3 sm:px-4">
        <div class="flex flex-wrap items-center gap-1.5 border-b border-hairline pb-2.5">
            @php
                $tabs = [
                    '' => ['label' => 'Semua', 'count' => $counts['all']],
                    \App\Enums\VerificationStatus::Lengkap->value => ['label' => 'Lengkap', 'count' => $counts[\App\Enums\VerificationStatus::Lengkap->value]],
                    \App\Enums\VerificationStatus::BuktiKurang->value => ['label' => 'Bukti kurang', 'count' => $counts[\App\Enums\VerificationStatus::BuktiKurang->value]],
                ];
            @endphp

            @foreach ($tabs as $value => $tab)
                <a href="{{ route('verifications.index', array_filter(array_merge(request()->except('status_bukti', 'page'), $value !== '' ? ['status_bukti' => $value] : []))) }}"
                   @class([
                       'press inline-flex h-8 items-center gap-2 rounded-full border px-3 text-[12px] font-medium',
                       'border-signal bg-signal text-white' => $status === $value,
                       'border-hairline bg-white/45 text-ink-soft hover:border-hairline hover:text-ink' => $status !== $value,
                   ])>
                    {{ $tab['label'] }}
                    <span @class([
                        'num text-[12px] font-semibold',
                        'text-white/75' => $status === $value,
                        'text-ink-faint' => $status !== $value,
                    ])>{{ $tab['count'] }}</span>
                </a>
            @endforeach

            <form action="{{ route('verifications.index') }}" method="GET" class="ml-auto flex items-center gap-1.5">
                <input type="hidden" name="status_bukti" value="{{ $status }}">
                <input type="search" name="q" value="{{ $q }}" placeholder="Cari judul atau modul" aria-label="Cari bukti pengecekan"
                       class="field w-56">
                <button type="submit" class="btn btn-primary">Cari</button>
            </form>
        </div>

        <div class="mt-3 flex flex-col gap-2">
            @forelse ($verifications as $verification)
                @php($ticket = $verification->ticket)
                <div @class([
                    'animate-rise lift-slip flex flex-col gap-2 rounded-[6px] border border-hairline bg-panel-deep px-3 py-2.5 shadow-[inset_0_1px_0_rgba(255,255,255,0.95),0_1px_2px_rgba(18,28,34,0.12)] hover:border-hairline-strong hover:bg-white lg:flex-row lg:items-center lg:gap-3',
                    $ticket->status->rowClasses(),
                ]) style="--i: {{ $loop->index }}">
                    <div class="flex shrink-0 items-center gap-2 lg:w-[196px]">
                        <span class="size-2 rounded-full {{ $ticket->status->dotClasses() }}" aria-hidden="true"></span>
                        <span class="serial">#{{ $ticket->nomor }}</span>
                        <span class="chip {{ $verification->status_bukti->badgeClasses() }}">{{ $verification->status_bukti->label() }}</span>
                    </div>

                    <div class="min-w-0 flex-1">
                        <a href="{{ route('tickets.show', $ticket) }}" class="block truncate text-[13px] font-semibold text-ink underline-offset-2 hover:underline">{{ $ticket->judul }}</a>
                        <p class="mt-0.5 truncate text-[12px] text-ink-faint">
                            {{ $ticket->modul }} &middot;
                            cek: {{ $verification->tanggal_cek?->locale('id')->translatedFormat('d M Y') ?? '-' }} &middot;
                            oleh: {{ $verification->dicek_oleh ?? '-' }}
                        </p>
                    </div>

                    <div class="flex shrink-0 flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 text-[12px] text-ink-soft">
                            <span class="size-2 rounded-full {{ $verification->ada_bukti ? 'bg-bottle' : 'bg-brass' }}"></span>
                            {{ $verification->ada_bukti ? 'Ada bukti' : 'Belum ada bukti' }}
                        </span>
                        <a href="{{ route('verifications.show', $ticket) }}" class="btn btn-quiet">Detail</a>
                        <a href="{{ route('verifications.edit', $ticket) }}" class="btn">Isi bukti</a>
                    </div>
                </div>
            @empty
                <div class="animate-drop rounded-[6px] border border-hairline bg-panel-deep px-3 py-8 text-center text-[12px] text-ink-faint">
                    Tidak ada data bukti pengecekan untuk filter ini.
                </div>
            @endforelse
        </div>

        <div class="mt-3 flex flex-col items-center justify-between gap-2 border-t border-hairline pt-3 text-[12px] text-ink-faint sm:flex-row">
            <p class="num">Menampilkan {{ $verifications->firstItem() ?? 0 }}&ndash;{{ $verifications->lastItem() ?? 0 }} dari {{ $verifications->total() }} data</p>
            {{ $verifications->links('vendor.pagination.plate') }}
        </div>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Bukti Pengecekan')
@section('subtitle', 'Ticket #'.$ticket->nomor.' · '.$ticket->judul)

@section('content')
    <form method="POST" action="{{ route('verifications.update', $ticket) }}">
        @csrf
        @method('PUT')

        <div class="grid gap-3 xl:grid-cols-3">
            <div class="panel animate-rise px-3.5 py-3 xl:col-span-2" style="--i: 0">
                <h2 class="panel-heading">Data pengecekan</h2>
                <p class="mt-0.5 text-[12px] text-ink-faint">Isi masalah awal, tanggal cek, penguji, langkah uji, dan hasil.</p>

                <div class="mt-3 grid gap-2.5 sm:grid-cols-2">
                    <label class="flex flex-col gap-1">
                        <span class="plate-label">Tanggal cek</span>
                        <input type="date" name="tanggal_cek" value="{{ old('tanggal_cek', $verification->tanggal_cek?->toDateString()) }}" class="field">
                    </label>

                    <label class="flex flex-col gap-1">
                        <span class="plate-label">Dicek oleh</span>
                        <input type="text" name="dicek_oleh" value="{{ old('dicek_oleh', $verification->dicek_oleh) }}" placeholder="Nama penguji" class="field">
                    </label>

                    <label class="flex flex-col gap-1 sm:col-span-2">
                        <span class="plate-label">Masalah awal</span>
                        <textarea name="masalah" rows="3" placeholder="Apa masalah awalnya saat ticket dibuat" class="textarea">{{ old('masalah', $verification->masalah) }}</textarea>
                        <span class="text-[12px] text-ink-faint">Dipakai untuk kolom Penjelasan Detail di export ticket selesai.</span>
                    </label>

                    <label class="flex flex-col gap-1 sm:col-span-2">
                        <span class="plate-label">Langkah / skenario uji</span>
                        <textarea name="langkah_uji" rows="4" class="textarea">{{ old('langkah_uji', $verification->langkah_uji) }}</textarea>
                    </label>

                    <label class="flex flex-col gap-1 sm:col-span-2">
                        <span class="plate-label">Hasil</span>
                        <textarea name="hasil" rows="3" class="textarea">{{ old('hasil', $verification->hasil) }}</textarea>
                    </label>
                </div>
            </div>

            <div class="space-y-3">
                <div class="panel animate-rise px-3.5 py-3" style="--i: 1">
                    <h2 class="panel-heading">Status bukti</h2>

                    <div class="mt-2.5 space-y-2.5">
                        <label class="flex items-center gap-2 rounded-[6px] border border-hairline bg-white/70 px-2.5 py-2">
                            <input type="checkbox" name="ada_bukti" value="1" @checked(old('ada_bukti', $verification->ada_bukti))
                                   class="size-3.5 rounded-[3px] border-hairline accent-[var(--color-signal)]">
                            <span class="text-[12px] font-medium text-ink">Ada bukti?</span>
                        </label>

                        <label class="flex flex-col gap-1">
                            <span class="plate-label">Status bukti</span>
                            <select name="status_bukti" required class="field">
                                @foreach (\App\Enums\VerificationStatus::values() as $status)
                                    <option value="{{ $status }}" @selected(old('status_bukti', $verification->status_bukti->value) === $status)>{{ $status }}</option>
                                @endforeach
                            </select>
                        </label>
                    </div>

                    <div class="mt-3 flex flex-col gap-2">
                        <button type="submit" class="btn btn-primary w-full" data-ripple>Simpan bukti</button>
                        <a href="{{ route('tickets.show', $ticket) }}" class="btn w-full">Batal</a>
                    </div>
                </div>

                <div class="panel animate-rise px-3.5 py-3" style="--i: 2">
                    <h2 class="panel-heading">Ringkasan ticket</h2>
                    <dl class="mt-2 text-[12px]">
                        <div class="flex items-center justify-between gap-2 border-b border-hairline py-1.5">
                            <dt class="text-ink-faint">Prioritas</dt>
                            <dd class="flex items-center gap-1.5">
                                <x-priority-dot :priority="$ticket->prioritas"/>
                                <span class="font-medium text-ink">{{ $ticket->prioritas->label() }}</span>
                            </dd>
                        </div>
                        <div class="flex items-center justify-between gap-2 border-b border-hairline py-1.5">
                            <dt class="text-ink-faint">Status</dt>
                            <dd><x-status-switcher :ticket="$ticket" :label="false"/></dd>
                        </div>
                        <div class="flex items-center justify-between gap-2 py-1.5">
                            <dt class="text-ink-faint">Modul</dt>
                            <dd class="truncate text-right font-medium text-ink">{{ $ticket->modul }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </form>
@endsection

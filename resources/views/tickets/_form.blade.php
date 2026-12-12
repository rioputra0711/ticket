@php
    /** @var \App\Models\Ticket $ticket */
    $isEdit = $ticket->exists;
    $labelClass = 'plate-label';
@endphp

<div class="grid gap-3 lg:grid-cols-3">
    <div class="space-y-3 lg:col-span-2">
        <div class="panel animate-rise px-3.5 py-3" style="--i: 0">
            <h2 class="panel-heading">Informasi ticket</h2>
            <p class="mt-0.5 text-[12px] text-ink-faint">Judul dan prioritas tampil di daftar ticket.</p>

            <div class="mt-3 grid gap-2.5 sm:grid-cols-6">
                <label class="flex flex-col gap-1 sm:col-span-1">
                    <span class="{{ $labelClass }}">No</span>
                    <input type="number" name="nomor" min="1" value="{{ old('nomor', $ticket->nomor) }}" required class="field num">
                </label>

                <label class="flex flex-col gap-1 sm:col-span-5">
                    <span class="{{ $labelClass }}">Judul ticket</span>
                    <input type="text" name="judul" value="{{ old('judul', $ticket->judul) }}" required class="field">
                </label>

                <label class="flex flex-col gap-1 sm:col-span-3">
                    <span class="{{ $labelClass }}">Modul</span>
                    <input type="text" name="modul" value="{{ old('modul', $ticket->modul) }}" list="modul-options" required placeholder="Contoh: Ops / Job Order" class="field">
                    <datalist id="modul-options">
                        @foreach ($modules as $module)
                            <option value="{{ $module }}"></option>
                        @endforeach
                    </datalist>
                </label>

                <label class="flex flex-col gap-1 sm:col-span-3">
                    <span class="{{ $labelClass }}">Halaman / menu</span>
                    <input type="text" name="halaman_menu" value="{{ old('halaman_menu', $ticket->halaman_menu) }}" required class="field">
                </label>

                <label class="flex flex-col gap-1 sm:col-span-2">
                    <span class="{{ $labelClass }}">Prioritas</span>
                    <select name="prioritas" required class="field">
                        @foreach (\App\Enums\TicketPriority::values() as $priority)
                            <option value="{{ $priority }}" @selected(old('prioritas', $ticket->prioritas?->value) === $priority)>{{ $priority }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="flex flex-col gap-1 sm:col-span-2">
                    <span class="{{ $labelClass }}">Status</span>
                    <select name="status" required class="field">
                        @foreach (\App\Enums\TicketStatus::values() as $status)
                            <option value="{{ $status }}" @selected(old('status', $ticket->status?->value) === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </label>

                <label class="flex flex-col gap-1 sm:col-span-2">
                    <span class="{{ $labelClass }}">PIC</span>
                    <input type="text" name="pic" value="{{ old('pic', $ticket->pic) }}" placeholder="RIO, WEBSTER" class="field">
                </label>

                <label class="flex flex-col gap-1 sm:col-span-6">
                    <span class="{{ $labelClass }}">Metode</span>
                    <input type="text" name="metode" value="{{ old('metode', $ticket->metode) }}" placeholder="Verifikasi read-only (GET API + inspeksi bundle JS; tanpa ubah data NEO)" class="field">
                    <span class="text-[12px] text-ink-faint">Cara pengecekan. Tampil di baris "Metode:" pada export .txt.</span>
                </label>

                <label class="flex flex-col gap-1 sm:col-span-6">
                    <span class="{{ $labelClass }}">Kondisi sekarang</span>
                    <textarea name="kondisi_sekarang" rows="4" class="textarea">{{ old('kondisi_sekarang', $ticket->kondisi_sekarang) }}</textarea>
                    <span class="text-[12px] text-ink-faint">Masalah yang dikeluhkan sekarang.</span>
                </label>

                <label class="flex flex-col gap-1 sm:col-span-6">
                    <span class="{{ $labelClass }}">Hasil yang diharapkan</span>
                    <textarea name="hasil_diharapkan" rows="4" class="textarea">{{ old('hasil_diharapkan', $ticket->hasil_diharapkan) }}</textarea>
                    <span class="text-[12px] text-ink-faint">Dipakai untuk bagian "Yang diharapkan" di export .txt.</span>
                </label>

                <label class="flex flex-col gap-1 sm:col-span-6">
                    <span class="{{ $labelClass }}">Hasil validasi</span>
                    <textarea name="hasil_validasi" rows="4" class="textarea">{{ old('hasil_validasi', $ticket->hasil_validasi) }}</textarea>
                    <span class="text-[12px] text-ink-faint">Catatan validasi / bukti tambahan. Tampil di export .txt bila ada.</span>
                </label>
            </div>
        </div>
    </div>

    <div class="space-y-3">
        <div class="panel animate-rise px-3.5 py-3" style="--i: 1">
            <h2 class="panel-heading">Jadwal</h2>
            <p class="mt-0.5 text-[12px] text-ink-faint">Tanggal untuk rekap export.</p>

            <div class="mt-2.5 space-y-2.5">
                <label class="flex flex-col gap-1">
                    <span class="{{ $labelClass }}">Minta dikerjakan</span>
                    <input type="date" name="tanggal_diminta" value="{{ old('tanggal_diminta', $ticket->tanggal_diminta?->toDateString()) }}" class="field">
                </label>

                <label class="flex flex-col gap-1">
                    <span class="{{ $labelClass }}">Catatan target</span>
                    <input type="text" name="catatan_diminta" value="{{ old('catatan_diminta', $ticket->catatan_diminta) }}" placeholder="target: Senin 7 Des" class="field">
                </label>

                <label class="flex flex-col gap-1">
                    <span class="{{ $labelClass }}">Selesai dikerjakan</span>
                    <input type="date" name="selesai_dikerjakan" value="{{ old('selesai_dikerjakan', $ticket->selesai_dikerjakan?->toDateString()) }}" class="field">
                    <span class="text-[12px] text-ink-faint">Dipakai untuk export "ticket selesai pada tanggal tertentu".</span>
                </label>

                <label class="flex flex-col gap-1">
                    <span class="{{ $labelClass }}">Diverifikasi tanggal</span>
                    <input type="date" name="diverifikasi_tanggal" value="{{ old('diverifikasi_tanggal', $ticket->diverifikasi_tanggal?->toDateString()) }}" class="field">
                </label>
            </div>
        </div>

        <div class="panel animate-rise px-3.5 py-3" style="--i: 2">
            <div class="flex flex-col gap-2">
                <button type="submit" class="btn btn-primary w-full" data-ripple>
                    <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                    </svg>
                    {{ $isEdit ? 'Simpan perubahan' : 'Simpan ticket' }}
                </button>
                <a href="{{ $isEdit ? route('tickets.show', $ticket) : route('tickets.index') }}" class="btn w-full">Batal</a>
            </div>
        </div>
    </div>
</div>

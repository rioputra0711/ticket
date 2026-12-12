@props(['ticket', 'stagger' => 0])

<article @class([
    'ticket-3d animate-rise flex flex-col gap-2 rounded-[6px] border border-hairline px-3 py-2.5 hover:border-hairline-strong lg:flex-row lg:items-center lg:gap-3',
    'ticket-3d-done' => $ticket->status === \App\Enums\TicketStatus::Selesai,
    $ticket->status->rowClasses(),
]) style="--i: {{ $stagger ?? 0 }}" data-tilt>
    <div class="flex shrink-0 items-center gap-2.5 lg:w-[152px]">
        <x-status-switcher :ticket="$ticket" :label="false"/>
        <span class="serial">#{{ $ticket->nomor }}</span>
    </div>

    <div class="min-w-0 flex-1">
        <a href="{{ route('tickets.show', $ticket) }}"
           class="block truncate text-[13px] font-semibold text-ink underline-offset-2 hover:underline">
            {{ $ticket->judul }}
        </a>
        <p class="mt-0.5 flex items-center gap-2 text-[12px] text-ink-faint">
            <span class="shrink-0 font-medium text-ink-soft">{{ $ticket->modul }}</span>
            <span aria-hidden="true" class="shrink-0 text-hairline-strong">/</span>
            <span class="min-w-0 truncate">{{ $ticket->halaman_menu }}</span>
        </p>
    </div>

    <div class="flex flex-wrap items-center gap-2 lg:shrink-0">
        <x-priority-dot :priority="$ticket->prioritas"/>

        <span class="inline-flex max-w-[170px] items-center gap-1.5 text-[12px] text-ink-soft">
            <span class="serial">{{ $ticket->initials() }}</span>
            <span class="truncate">{{ $ticket->picList() }}</span>
        </span>

        <a href="{{ route('tickets.show', $ticket) }}" class="press btn">
            Detail
        </a>

        <div class="relative" data-dropdown>
            <button type="button" data-dropdown-trigger
                    class="btn w-8 px-0"
                    aria-label="Aksi lain untuk ticket #{{ $ticket->nomor }}">
                <svg class="size-3.5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M6.75 12a1.75 1.75 0 1 1-3.5 0 1.75 1.75 0 0 1 3.5 0ZM13.75 12a1.75 1.75 0 1 1-3.5 0 1.75 1.75 0 0 1 3.5 0ZM20.75 12a1.75 1.75 0 1 1-3.5 0 1.75 1.75 0 0 1 3.5 0Z"/>
                </svg>
            </button>

            <div data-dropdown-menu
                 class="absolute right-0 z-20 mt-1.5 hidden w-48 rounded-[14px] border border-hairline bg-white/92 p-1 shadow-[0_30px_60px_-30px_rgba(0,0,0,0.95)] backdrop-blur-xl">
                <a href="{{ route('tickets.edit', $ticket) }}" class="flex items-center gap-2 rounded-[9px] px-2.5 py-1.5 text-[12px] text-ink-soft hover:bg-white/70 hover:text-ink">
                    <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Z"/>
                    </svg>
                    Edit ticket
                </a>
                <a href="{{ route('verifications.edit', $ticket) }}" class="flex items-center gap-2 rounded-[9px] px-2.5 py-1.5 text-[12px] text-ink-soft hover:bg-white/70 hover:text-ink">
                    <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/>
                    </svg>
                    Bukti pengecekan
                </a>
                <div class="my-1 h-px bg-hairline"></div>
                <form method="POST" action="{{ route('tickets.destroy', $ticket) }}" onsubmit="return confirm('Hapus ticket #{{ $ticket->nomor }}? Tindakan ini tidak bisa dibatalkan.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="flex w-full items-center gap-2 rounded-[9px] px-2.5 py-1.5 text-left text-[12px] text-vermilion hover:bg-vermilion/10">
                        <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.2v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                        </svg>
                        Hapus ticket
                    </button>
                </form>
            </div>
        </div>
    </div>
</article>

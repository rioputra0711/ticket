@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex items-center gap-1">
        @if ($paginator->onFirstPage())
            <span class="btn w-7 cursor-default px-0 text-ink-faint/60" aria-disabled="true">
                <svg class="size-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/>
                </svg>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="press btn w-7 px-0" aria-label="Halaman sebelumnya">
                <svg class="size-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5"/>
                </svg>
            </a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="num px-1 text-[12px] text-ink-faint">{{ $element }}</span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="num flex h-7 min-w-7 items-center justify-center rounded-full border border-signal/40 bg-signal/20 px-1.5 text-[12px] font-semibold text-ink is-stamped" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="press num flex h-7 min-w-7 items-center justify-center rounded-full border border-hairline bg-white/45 px-1.5 text-[12px] font-medium text-ink-soft hover:border-hairline-strong hover:text-ink">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="press btn w-7 px-0" aria-label="Halaman berikutnya">
                <svg class="size-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/>
                </svg>
            </a>
        @else
            <span class="btn w-7 cursor-default px-0 text-ink-faint/60" aria-disabled="true">
                <svg class="size-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/>
                </svg>
            </span>
        @endif
    </nav>
@endif

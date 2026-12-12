@props(['priority'])

@php
    $priority = $priority instanceof \App\Enums\TicketPriority
        ? $priority
        : \App\Enums\TicketPriority::tryFrom((string) $priority) ?? \App\Enums\TicketPriority::Sedang;
@endphp

<span {{ $attributes->class(['chip', $priority->badgeClasses()]) }}>
    <span class="size-1.5 rounded-[1px] bg-current"></span>
    {{ $priority->label() }}
</span>

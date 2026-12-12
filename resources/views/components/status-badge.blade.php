@props(['status'])

@php
    $status = $status instanceof \App\Enums\TicketStatus
        ? $status
        : \App\Enums\TicketStatus::tryFrom((string) $status) ?? \App\Enums\TicketStatus::Belum;
@endphp

<span {{ $attributes->class(['chip', $status->badgeClasses()]) }}>
    {{ $status->label() }}
</span>

@props(['priority'])

@php
    $priority = $priority instanceof \App\Enums\TicketPriority
        ? $priority
        : \App\Enums\TicketPriority::tryFrom((string) $priority) ?? \App\Enums\TicketPriority::Sedang;
@endphp

<span {{ $attributes->class(['inline-block size-2 shrink-0 rounded-full', $priority->dotClasses()]) }}
      title="Prioritas {{ $priority->label() }}"
      aria-label="Prioritas {{ $priority->label() }}"></span>

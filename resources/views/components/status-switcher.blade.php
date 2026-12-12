@props(['ticket', 'label' => true])

<div {{ $attributes->class(['flex items-center gap-2']) }}>
    <div class="flex items-center gap-1" role="group" aria-label="Status ticket #{{ $ticket->nomor }}">
        @foreach (\App\Enums\TicketStatus::cases() as $status)
            <form method="POST" action="{{ route('tickets.status', $ticket) }}" class="inline-flex">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="{{ $status->value }}">
                <button type="submit"
                        @class([
                            'punch',
                            'punch-on' => $status->stage() <= $ticket->status->stage(),
                        ])
                        @if ($status->stage() <= $ticket->status->stage()) data-tone="{{ $status->punchTone() }}" @endif
                        title="Tandai {{ $status->label() }}"
                        aria-label="Tandai status {{ $status->label() }}"
                        aria-pressed="{{ $ticket->status === $status ? 'true' : 'false' }}"></button>
            </form>
        @endforeach
    </div>

    @if ($label)
        <span class="plate-label leading-none">{{ $ticket->status->label() }}</span>
    @endif
</div>

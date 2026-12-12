<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\TicketVerification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_verification_index_lists_tickets(): void
    {
        $ticket = Ticket::factory()->create(['judul' => 'Ticket dengan bukti']);
        TicketVerification::factory()->lengkap()->create(['ticket_id' => $ticket->id]);

        $this->get(route('verifications.index'))
            ->assertOk()
            ->assertSee('Ticket dengan bukti')
            ->assertSee('LENGKAP');
    }

    public function test_verification_detail_shows_full_evidence(): void
    {
        $ticket = Ticket::factory()->create(['judul' => 'Ticket dengan bukti detail']);
        TicketVerification::factory()->lengkap()->create([
            'ticket_id' => $ticket->id,
            'tanggal_cek' => '2026-12-10',
            'dicek_oleh' => 'QA Neo Dexter',
            'langkah_uji' => 'Klik print, cek tab baru.',
            'hasil' => 'Print muncul di tab baru.',
        ]);

        $this->get(route('verifications.show', $ticket))
            ->assertOk()
            ->assertSee('Detail Bukti Pengecekan')
            ->assertSee('Ticket dengan bukti detail')
            ->assertSee('Klik print, cek tab baru.')
            ->assertSee('Print muncul di tab baru.')
            ->assertSee('QA Neo Dexter')
            ->assertSee('LENGKAP');
    }

    public function test_verification_detail_creates_row_for_ticket_without_evidence(): void
    {
        $ticket = Ticket::factory()->create(['judul' => 'Belum dicek']);

        $this->get(route('verifications.show', $ticket))
            ->assertOk()
            ->assertSee('Belum ada langkah uji.');

        $this->assertDatabaseHas('ticket_verifications', [
            'ticket_id' => $ticket->id,
            'status_bukti' => 'BUKTI KURANG',
        ]);
    }

    public function test_verification_index_links_to_detail_page(): void
    {
        $ticket = Ticket::factory()->create();
        TicketVerification::factory()->create(['ticket_id' => $ticket->id]);

        $this->get(route('verifications.index'))
            ->assertOk()
            ->assertSee(route('verifications.show', $ticket), false);
    }

    public function test_verification_can_be_saved(): void
    {
        $ticket = Ticket::factory()->create();

        $this->put(route('verifications.update', $ticket), [
            'tanggal_cek' => '2026-12-10',
            'dicek_oleh' => 'QA Neo Dexter',
            'masalah' => 'Tombol print tidak membuka tab baru.',
            'langkah_uji' => 'Klik print, cek tab baru.',
            'hasil' => 'Sesuai.',
            'ada_bukti' => '1',
            'status_bukti' => 'LENGKAP',
        ])->assertRedirect(route('tickets.show', $ticket));

        $this->assertDatabaseHas('ticket_verifications', [
            'ticket_id' => $ticket->id,
            'dicek_oleh' => 'QA Neo Dexter',
            'masalah' => 'Tombol print tidak membuka tab baru.',
            'ada_bukti' => true,
            'status_bukti' => 'LENGKAP',
        ]);
    }

    public function test_verification_edit_page_has_masalah_field(): void
    {
        $ticket = Ticket::factory()->create();

        $this->get(route('verifications.edit', $ticket))
            ->assertOk()
            ->assertSee('Masalah awal')
            ->assertSee('name="masalah"', false);
    }
}

<?php

namespace Tests\Feature;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_shows_summary_of_tickets(): void
    {
        Ticket::factory()->count(3)->create();
        Ticket::factory()->selesai()->create(['judul' => 'Ticket selesai']);

        $response = $this->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Total ticket');
        $response->assertSee('4');
    }

    public function test_ticket_index_can_be_searched_and_filtered(): void
    {
        Ticket::factory()->create(['judul' => 'Print Job Order tab baru', 'prioritas' => 'Tinggi', 'modul' => 'Ops / Job Order']);
        Ticket::factory()->create(['judul' => 'Filter assignee Ops Activities', 'prioritas' => 'Sedang', 'modul' => 'Sales / Inquiry']);

        $this->get(route('tickets.index', ['q' => 'Job Order']))
            ->assertOk()
            ->assertSee('Print Job Order tab baru')
            ->assertDontSee('Filter assignee Ops Activities');

        $this->get(route('tickets.index', ['prioritas' => 'Tinggi']))
            ->assertOk()
            ->assertSee('Print Job Order tab baru')
            ->assertDontSee('Filter assignee Ops Activities');
    }

    public function test_ticket_index_can_be_sorted_by_newest_oldest_and_nomor(): void
    {
        $oldest = Ticket::factory()->create(['nomor' => 9, 'judul' => 'Ticket lama', 'created_at' => now()->subHours(3)]);
        $newest = Ticket::factory()->create(['nomor' => 3, 'judul' => 'Ticket baru', 'created_at' => now()->subHour()]);

        $terbaru = $this->get(route('tickets.index', ['sort' => 'terbaru']))->assertOk();
        $this->assertSame([$newest->id, $oldest->id], $terbaru->viewData('tickets')->pluck('id')->all());

        $terlama = $this->get(route('tickets.index', ['sort' => 'terlama']))->assertOk();
        $this->assertSame([$oldest->id, $newest->id], $terlama->viewData('tickets')->pluck('id')->all());

        $nomor = $this->get(route('tickets.index', ['sort' => '']))->assertOk();
        $this->assertSame([$newest->id, $oldest->id], $nomor->viewData('tickets')->pluck('id')->all());
    }

    public function test_ticket_index_can_be_filtered_by_date_range(): void
    {
        $early = Ticket::factory()->create([
            'nomor' => 1,
            'judul' => 'Ticket awal Desember',
            'tanggal_diminta' => '2026-12-01',
            'created_at' => '2026-12-01 08:00:00',
        ]);
        $late = Ticket::factory()->create([
            'nomor' => 2,
            'judul' => 'Ticket akhir Desember',
            'tanggal_diminta' => '2026-12-20',
            'created_at' => '2026-12-20 08:00:00',
        ]);

        $byCreated = $this->get(route('tickets.index', ['dari' => '2026-12-10', 'sampai' => '2026-12-31']))->assertOk();
        $this->assertSame([$late->id], $byCreated->viewData('tickets')->pluck('id')->all());

        $byDiminta = $this->get(route('tickets.index', ['tanggal' => 'diminta', 'dari' => '2026-12-15']))->assertOk();
        $this->assertSame([$late->id], $byDiminta->viewData('tickets')->pluck('id')->all());

        $byDimintaSampai = $this->get(route('tickets.index', ['tanggal' => 'diminta', 'sampai' => '2026-12-05']))->assertOk();
        $this->assertSame([$early->id], $byDimintaSampai->viewData('tickets')->pluck('id')->all());

        $this->get(route('tickets.index', ['dari' => '2026-12-31', 'sampai' => '2026-12-01']))
            ->assertSessionHasErrors('sampai');
    }

    public function test_ticket_can_be_created_with_verification_row(): void
    {
        $response = $this->post(route('tickets.store'), [
            'nomor' => 101,
            'modul' => 'Ops / Job Order',
            'halaman_menu' => 'Print Dokumen',
            'judul' => 'Print langsung tab baru',
            'kondisi_sekarang' => 'kecil.',
            'hasil_diharapkan' => 'besar.',
            'hasil_validasi' => null,
            'prioritas' => 'Tinggi',
            'status' => 'Belum',
            'pic' => 'RIO',
        ]);

        $ticket = Ticket::query()->where('nomor', 101)->firstOrFail();

        $response->assertRedirect(route('tickets.show', $ticket));
        $this->assertDatabaseHas('tickets', ['nomor' => 101, 'judul' => 'Print langsung tab baru']);
        $this->assertDatabaseHas('ticket_verifications', ['ticket_id' => $ticket->id, 'status_bukti' => 'BUKTI KURANG']);
    }

    public function test_ticket_validation_rejects_duplicate_nomor(): void
    {
        Ticket::factory()->create(['nomor' => 5]);

        $this->post(route('tickets.store'), [
            'nomor' => 5,
            'modul' => 'Laporan',
            'halaman_menu' => 'Rekap',
            'judul' => 'Judul',
            'prioritas' => 'Sedang',
            'status' => 'Belum',
        ])->assertSessionHasErrors('nomor');
    }

    public function test_ticket_can_be_updated(): void
    {
        $ticket = Ticket::factory()->create(['nomor' => 7]);

        $this->put(route('tickets.update', $ticket), [
            'nomor' => 7,
            'modul' => 'Billing',
            'halaman_menu' => 'Invoice',
            'judul' => 'Judul baru',
            'hasil_validasi' => null,
            'prioritas' => 'Rendah',
            'status' => 'Progress',
            'pic' => 'WEBSTER',
        ])->assertRedirect(route('tickets.show', $ticket));

        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'judul' => 'Judul baru',
            'prioritas' => 'Rendah',
            'status' => 'Progress',
        ]);
    }

    public function test_marking_ticket_as_selesai_sets_finished_date(): void
    {
        $ticket = Ticket::factory()->create();

        $this->patch(route('tickets.status', $ticket), ['status' => 'Selesai'])
            ->assertRedirect();

        $ticket->refresh();

        $this->assertSame(TicketStatus::Selesai, $ticket->status);
        $this->assertSame(now()->toDateString(), $ticket->selesai_dikerjakan?->toDateString());
    }

    public function test_status_can_be_changed_to_progress_and_belum(): void
    {
        $ticket = Ticket::factory()->selesai()->create();

        $this->patch(route('tickets.status', $ticket), ['status' => 'Progress'])->assertRedirect();

        $ticket->refresh();
        $this->assertSame(TicketStatus::Progress, $ticket->status);
        $this->assertNull($ticket->selesai_dikerjakan);

        $this->patch(route('tickets.status', $ticket), ['status' => 'Belum'])->assertRedirect();

        $this->assertSame(TicketStatus::Belum, $ticket->refresh()->status);
    }

    public function test_ticket_list_colors_rows_by_status_and_shows_priority_dots(): void
    {
        Ticket::factory()->selesai()->create(['judul' => 'Sudah beres', 'prioritas' => 'Tinggi']);
        Ticket::factory()->create(['judul' => 'Sedang jalan', 'status' => 'Progress', 'prioritas' => 'Sedang']);
        Ticket::factory()->create(['judul' => 'Belum disentuh', 'prioritas' => 'Rendah']);

        $this->get(route('tickets.index'))
            ->assertOk()
            ->assertSee('row-accent-progress', false)
            ->assertSee('bg-bottle/[0.07]', false)
            ->assertSee('bg-vermilion', false)
            ->assertSee('bg-brass', false)
            ->assertSee('bg-bottle', false);
    }

    public function test_status_rail_gives_each_cell_its_own_colour(): void
    {
        Ticket::factory()->create(['status' => 'Selesai']);

        $this->get(route('tickets.index'))
            ->assertOk()
            ->assertSee('data-tone="belum"', false)
            ->assertSee('data-tone="progress"', false)
            ->assertSee('data-tone="selesai"', false);
    }

    public function test_ticket_can_be_deleted(): void
    {
        $ticket = Ticket::factory()->create();

        $this->delete(route('tickets.destroy', $ticket))->assertRedirect(route('tickets.index'));

        $this->assertDatabaseMissing('tickets', ['id' => $ticket->id]);
    }

    public function test_show_page_renders_inline_date_inputs(): void
    {
        $ticket = Ticket::factory()->create();

        $this->get(route('tickets.show', $ticket))
            ->assertOk()
            ->assertSee('name="tanggal_diminta"', false)
            ->assertSee('name="selesai_dikerjakan"', false)
            ->assertSee('name="diverifikasi_tanggal"', false)
            ->assertSee('requestSubmit', false);
    }

    public function test_show_page_has_detail_modal_for_long_description(): void
    {
        $ticket = Ticket::factory()->create([
            'kondisi_sekarang' => 'Tabel job order tidak memuat baris terakhir.',
            'hasil_diharapkan' => 'Semua baris termuat tanpa perlu refresh.',
            'hasil_validasi' => 'Sudah dicek ulang oleh QA.',
        ]);

        $this->get(route('tickets.show', $ticket))
            ->assertOk()
            ->assertSee('data-modal-open="detail-modal"', false)
            ->assertSee('id="detail-modal"', false)
            ->assertSee('data-modal-panel', false)
            ->assertSee('data-modal-close', false)
            ->assertSee('Tabel job order tidak memuat baris terakhir.')
            ->assertSee('Semua baris termuat tanpa perlu refresh.')
            ->assertSee('Sudah dicek ulang oleh QA.');
    }

    public function test_detail_modal_is_closed_by_default(): void
    {
        $ticket = Ticket::factory()->create();

        $this->get(route('tickets.show', $ticket))
            ->assertOk()
            ->assertSee('id="detail-modal" data-modal hidden', false);
    }

    public function test_ticket_dates_can_be_updated_inline_from_show_page(): void
    {
        $ticket = Ticket::factory()->create();

        $this->patch(route('tickets.dates', $ticket), [
            'tanggal_diminta' => '2026-12-01',
            'selesai_dikerjakan' => '2026-12-05',
            'diverifikasi_tanggal' => '2026-12-06',
        ])->assertRedirect();

        $ticket->refresh();

        $this->assertSame('2026-12-01', $ticket->tanggal_diminta?->toDateString());
        $this->assertSame('2026-12-05', $ticket->selesai_dikerjakan?->toDateString());
        $this->assertSame('2026-12-06', $ticket->diverifikasi_tanggal?->toDateString());
    }

    public function test_inline_date_update_only_changes_submitted_field(): void
    {
        $ticket = Ticket::factory()->create([
            'tanggal_diminta' => '2026-12-01',
            'selesai_dikerjakan' => '2026-12-05',
        ]);

        $this->patch(route('tickets.dates', $ticket), [
            'diverifikasi_tanggal' => '2026-12-07',
        ])->assertRedirect();

        $ticket->refresh();

        $this->assertSame('2026-12-01', $ticket->tanggal_diminta?->toDateString());
        $this->assertSame('2026-12-05', $ticket->selesai_dikerjakan?->toDateString());
        $this->assertSame('2026-12-07', $ticket->diverifikasi_tanggal?->toDateString());
    }

    public function test_inline_date_update_can_clear_a_date(): void
    {
        $ticket = Ticket::factory()->create(['tanggal_diminta' => '2026-12-01']);

        $this->patch(route('tickets.dates', $ticket), ['tanggal_diminta' => null])->assertRedirect();

        $this->assertNull($ticket->refresh()->tanggal_diminta);
    }
}

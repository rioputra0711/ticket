<?php

namespace Tests\Feature;

use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TodayTicketTest extends TestCase
{
    use RefreshDatabase;

    public function test_today_page_only_lists_tickets_created_today(): void
    {
        Ticket::factory()->create(['judul' => 'Ticket baru hari ini']);
        Ticket::factory()->create([
            'judul' => 'Ticket lama kemarin',
            'created_at' => now()->subDay(),
        ]);

        $this->get(route('tickets.today'))
            ->assertOk()
            ->assertSee('Ticket baru hari ini')
            ->assertDontSee('Ticket lama kemarin');
    }

    public function test_today_page_shows_empty_state_when_nothing_added_today(): void
    {
        Ticket::factory()->create([
            'judul' => 'Ticket lama',
            'created_at' => now()->subDays(3),
        ]);

        $this->get(route('tickets.today'))
            ->assertOk()
            ->assertSee('Belum ada ticket yang ditambahkan hari ini')
            ->assertDontSee('Ticket lama');
    }

    public function test_today_page_can_be_sorted_by_newest_oldest_and_nomor(): void
    {
        $oldest = Ticket::factory()->create(['nomor' => 10, 'judul' => 'Paling lama', 'created_at' => now()->subMinutes(30)]);
        $newest = Ticket::factory()->create(['nomor' => 2, 'judul' => 'Paling baru', 'created_at' => now()->subMinutes(5)]);

        $terbaru = $this->get(route('tickets.today', ['sort' => 'terbaru']))->assertOk();
        $this->assertSame([$newest->id, $oldest->id], $terbaru->viewData('tickets')->pluck('id')->all());

        $terlama = $this->get(route('tickets.today', ['sort' => 'terlama']))->assertOk();
        $this->assertSame([$oldest->id, $newest->id], $terlama->viewData('tickets')->pluck('id')->all());

        $nomor = $this->get(route('tickets.today', ['sort' => 'nomor']))->assertOk();
        $this->assertSame([$newest->id, $oldest->id], $nomor->viewData('tickets')->pluck('id')->all());
    }

    public function test_sidebar_shows_today_ticket_menu_with_count(): void
    {
        Ticket::factory()->count(2)->create();

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Today Ticket')
            ->assertSee(route('tickets.today'));
    }
}

<?php

namespace Database\Factories;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nomor' => fake()->unique()->numberBetween(1, 9999),
            'modul' => fake()->randomElement(['Ops / Job Order', 'Sales / Inquiry', 'Master / User', 'Billing', 'Laporan']),
            'halaman_menu' => fake()->words(3, true),
            'judul' => fake()->sentence(8),
            'kondisi_sekarang' => fake()->paragraph(),
            'hasil_diharapkan' => fake()->sentence(),
            'hasil_validasi' => null,
            'prioritas' => fake()->randomElement(TicketPriority::values()),
            'status' => TicketStatus::Belum,
            'pic' => fake()->randomElement(['RIO', 'WEBSTER', 'RIO, WEBSTER', null]),
            'tanggal_diminta' => fake()->optional()->dateTimeBetween('-2 months', 'now'),
            'catatan_diminta' => null,
            'selesai_dikerjakan' => null,
            'diverifikasi_tanggal' => null,
        ];
    }

    public function selesai(?string $date = null): static
    {
        $finishedAt = $date ?? now()->toDateString();

        return $this->state(fn (): array => [
            'status' => TicketStatus::Selesai,
            'selesai_dikerjakan' => $finishedAt,
        ]);
    }

    public function tinggi(): static
    {
        return $this->state(fn (): array => ['prioritas' => TicketPriority::Tinggi]);
    }
}

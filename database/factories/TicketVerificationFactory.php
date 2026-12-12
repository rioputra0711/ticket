<?php

namespace Database\Factories;

use App\Enums\VerificationStatus;
use App\Models\Ticket;
use App\Models\TicketVerification;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TicketVerification>
 */
class TicketVerificationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ticket_id' => Ticket::factory(),
            'tanggal_cek' => null,
            'dicek_oleh' => null,
            'masalah' => null,
            'langkah_uji' => null,
            'hasil' => null,
            'ada_bukti' => false,
            'status_bukti' => VerificationStatus::BuktiKurang,
        ];
    }

    public function lengkap(): static
    {
        return $this->state(fn (): array => [
            'tanggal_cek' => now()->toDateString(),
            'dicek_oleh' => 'QA Neo Dexter',
            'langkah_uji' => 'Buka halaman, klik tombol print, pastikan preview terbuka penuh.',
            'hasil' => 'Sesuai harapan.',
            'ada_bukti' => true,
            'status_bukti' => VerificationStatus::Lengkap,
        ]);
    }
}

<?php

namespace App\Models;

use App\Enums\VerificationStatus;
use Database\Factories\TicketVerificationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $ticket_id
 * @property Carbon|null $tanggal_cek
 * @property string|null $dicek_oleh
 * @property string|null $masalah
 * @property string|null $langkah_uji
 * @property string|null $hasil
 * @property bool $ada_bukti
 * @property VerificationStatus $status_bukti
 */
class TicketVerification extends Model
{
    /** @use HasFactory<TicketVerificationFactory> */
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'tanggal_cek',
        'dicek_oleh',
        'masalah',
        'langkah_uji',
        'hasil',
        'ada_bukti',
        'status_bukti',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_cek' => 'date',
            'ada_bukti' => 'boolean',
            'status_bukti' => VerificationStatus::class,
        ];
    }

    /**
     * @return BelongsTo<Ticket, $this>
     */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }
}

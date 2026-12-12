<?php

namespace App\Models;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use Database\Factories\TicketFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

/**
 * @property int $nomor
 * @property string $modul
 * @property string $halaman_menu
 * @property string|null $metode
 * @property string $judul
 * @property string|null $kondisi_sekarang
 * @property string|null $hasil_diharapkan
 * @property string|null $hasil_validasi
 * @property TicketPriority $prioritas
 * @property TicketStatus $status
 * @property string|null $pic
 * @property Carbon|null $tanggal_diminta
 * @property string|null $catatan_diminta
 * @property Carbon|null $selesai_dikerjakan
 * @property Carbon|null $diverifikasi_tanggal
 */
class Ticket extends Model
{
    /** @use HasFactory<TicketFactory> */
    use HasFactory;

    protected $fillable = [
        'nomor',
        'modul',
        'halaman_menu',
        'metode',
        'judul',
        'kondisi_sekarang',
        'hasil_diharapkan',
        'hasil_validasi',
        'prioritas',
        'status',
        'pic',
        'tanggal_diminta',
        'catatan_diminta',
        'selesai_dikerjakan',
        'diverifikasi_tanggal',
    ];

    protected function casts(): array
    {
        return [
            'nomor' => 'integer',
            'prioritas' => TicketPriority::class,
            'status' => TicketStatus::class,
            'tanggal_diminta' => 'date',
            'selesai_dikerjakan' => 'date',
            'diverifikasi_tanggal' => 'date',
        ];
    }

    /**
     * @return HasOne<TicketVerification, $this>
     */
    public function verification(): HasOne
    {
        return $this->hasOne(TicketVerification::class);
    }

    /**
     * @param  Builder<Ticket>  $query
     * @param  array{q?: string|null, status?: string|null, prioritas?: string|null, modul?: string|null, sort?: string|null, tanggal?: string|null, dari?: string|null, sampai?: string|null}  $filters
     * @return Builder<Ticket>
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when(filled($filters['q'] ?? null), function (Builder $query) use ($filters): void {
                $term = '%'.trim((string) $filters['q']).'%';
                $query->where(function (Builder $query) use ($term): void {
                    $query->where('judul', 'like', $term)
                        ->orWhere('modul', 'like', $term)
                        ->orWhere('halaman_menu', 'like', $term)
                        ->orWhere('pic', 'like', $term);
                });
            })
            ->when(filled($filters['status'] ?? null), fn (Builder $query) => $query->where('status', $filters['status']))
            ->when(filled($filters['prioritas'] ?? null), fn (Builder $query) => $query->where('prioritas', $filters['prioritas']))
            ->when(filled($filters['modul'] ?? null), fn (Builder $query) => $query->where('modul', $filters['modul']))
            ->dateBetween($filters['tanggal'] ?? null, $filters['dari'] ?? null, $filters['sampai'] ?? null)
            ->sort($filters['sort'] ?? null);
    }

    /**
     * Filter rentang tanggal: dibuat (default), diminta, selesai, atau verifikasi.
     *
     * @param  Builder<Ticket>  $query
     * @return Builder<Ticket>
     */
    public function scopeDateBetween(Builder $query, ?string $basis, ?string $from, ?string $to): Builder
    {
        $column = match ($basis) {
            'diminta' => 'tanggal_diminta',
            'selesai' => 'selesai_dikerjakan',
            'verifikasi' => 'diverifikasi_tanggal',
            default => 'created_at',
        };

        return $query
            ->when(filled($from), fn (Builder $query) => $query->whereDate($column, '>=', $from))
            ->when(filled($to), fn (Builder $query) => $query->whereDate($column, '<=', $to));
    }

    /**
     * Urutkan ticket: nomor, terbaru, terlama, atau prioritas.
     *
     * @param  Builder<Ticket>  $query
     * @return Builder<Ticket>
     */
    public function scopeSort(Builder $query, ?string $sort): Builder
    {
        return match ($sort) {
            'terbaru' => $query->orderByDesc('created_at')->orderByDesc('nomor'),
            'terlama' => $query->orderBy('created_at')->orderBy('nomor'),
            'prioritas' => $query->orderByRaw(
                "case prioritas when 'Tinggi' then 3 when 'Sedang' then 2 else 1 end desc"
            )->orderBy('nomor'),
            default => $query->orderBy('nomor'),
        };
    }

    /**
     * @param  Builder<Ticket>  $query
     * @return Builder<Ticket>
     */
    public function scopeFinished(Builder $query): Builder
    {
        return $query->where('status', TicketStatus::Selesai->value);
    }

    /**
     * @param  Builder<Ticket>  $query
     * @return Builder<Ticket>
     */
    public function scopeFinishedBetween(Builder $query, Carbon $from, Carbon $to): Builder
    {
        return $query->finished()
            ->whereNotNull('selesai_dikerjakan')
            ->whereDate('selesai_dikerjakan', '>=', $from->toDateString())
            ->whereDate('selesai_dikerjakan', '<=', $to->toDateString());
    }

    /**
     * @param  Builder<Ticket>  $query
     * @return Builder<Ticket>
     */
    public function scopeCreatedToday(Builder $query): Builder
    {
        return $query->whereDate('created_at', now()->toDateString());
    }

    public function picList(): string
    {
        return $this->pic !== null && $this->pic !== '' ? $this->pic : '-';
    }

    /**
     * Gabungan masalah awal dan hasil dari halaman bukti pengecekan.
     * Dipakai untuk kolom "Penjelasan Detail" pada export.
     */
    public function penjelasanBukti(): ?string
    {
        $verification = $this->verification;
        $parts = [];

        if (filled($verification?->masalah)) {
            $parts[] = 'Masalah: '.trim((string) $verification->masalah);
        }

        if (filled($verification?->hasil)) {
            $parts[] = 'Hasil: '.trim((string) $verification->hasil);
        }

        return $parts === [] ? null : implode("\n\n", $parts);
    }

    public function initials(): string
    {
        $name = $this->picList();

        if ($name === '-') {
            return '?';
        }

        $parts = preg_split('/[\s,\/]+/', trim($name)) ?: [];
        $letters = array_map(fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)), array_slice($parts, 0, 2));

        return implode('', $letters);
    }
}

<?php

namespace App\Enums;

enum TicketStatus: string
{
    case Belum = 'Belum';
    case Progress = 'Progress';
    case Selesai = 'Selesai';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return $this->value;
    }

    public function excelLabel(): string
    {
        return strtoupper($this->value);
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Belum => 'chip-tone-vermilion',
            self::Progress => 'chip-tone-brass',
            self::Selesai => 'chip-tone-bottle',
        };
    }

    /**
     * Warna titik penanda status (tanpa teks).
     */
    public function dotClasses(): string
    {
        return match ($this) {
            self::Belum => 'bg-vermilion',
            self::Progress => 'bg-brass',
            self::Selesai => 'bg-bottle',
        };
    }

    /**
     * Penanda baris ticket: Progress diberi tepi kiri kuningan,
     * Selesai diberi latar hijau tipis.
     */
    public function rowClasses(): string
    {
        return match ($this) {
            self::Belum => '',
            self::Progress => 'row-accent-progress',
            self::Selesai => 'bg-bottle/[0.07]',
        };
    }

    /**
     * Posisi status pada punch rail: 1 dari 3, 2 dari 3, 3 dari 3.
     */
    public function stage(): int
    {
        return match ($this) {
            self::Belum => 1,
            self::Progress => 2,
            self::Selesai => 3,
        };
    }

    /**
     * Nada isi sel punch rail.
     */
    public function punchTone(): string
    {
        return match ($this) {
            self::Belum => 'belum',
            self::Progress => 'progress',
            self::Selesai => 'selesai',
        };
    }

    public function isFinished(): bool
    {
        return $this === self::Selesai;
    }
}

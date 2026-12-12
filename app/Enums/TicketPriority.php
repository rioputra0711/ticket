<?php

namespace App\Enums;

enum TicketPriority: string
{
    case Tinggi = 'Tinggi';
    case Sedang = 'Sedang';
    case Rendah = 'Rendah';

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

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Tinggi => 'chip-tone-vermilion',
            self::Sedang => 'chip-tone-brass',
            self::Rendah => 'chip-tone-slate',
        };
    }

    /**
     * Titik prioritas: vermilion = Tinggi, kuningan = Sedang, hijau = Rendah.
     */
    public function dotClasses(): string
    {
        return match ($this) {
            self::Tinggi => 'bg-vermilion',
            self::Sedang => 'bg-brass',
            self::Rendah => 'bg-bottle',
        };
    }

    /**
     * Warna batang skala prioritas di dashboard.
     */
    public function barClasses(): string
    {
        return match ($this) {
            self::Tinggi => 'bg-vermilion',
            self::Sedang => 'bg-brass',
            self::Rendah => 'bg-bottle',
        };
    }

    public function weight(): int
    {
        return match ($this) {
            self::Tinggi => 3,
            self::Sedang => 2,
            self::Rendah => 1,
        };
    }
}

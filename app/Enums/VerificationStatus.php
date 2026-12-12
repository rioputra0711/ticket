<?php

namespace App\Enums;

enum VerificationStatus: string
{
    case Lengkap = 'LENGKAP';
    case BuktiKurang = 'BUKTI KURANG';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function badgeClasses(): string
    {
        return match ($this) {
            self::Lengkap => 'chip-tone-bottle',
            self::BuktiKurang => 'chip-tone-brass',
        };
    }

    public function label(): string
    {
        return $this->value;
    }
}

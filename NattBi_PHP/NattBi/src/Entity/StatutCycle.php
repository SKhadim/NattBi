<?php

namespace App\Entity;

enum StatutCycle: string
{
    case EN_COURS = "EN_COURS";
    case FERME = "FERME";

    public static function fromString(string $value): StatutCycle
    {
        return match ($value) {
            'EN_COURS' => self::EN_COURS,
            'FERME' => self::FERME,
            default => throw new \InvalidArgumentException("Valeur invalide pour StatutCycle : $value"),
        };
    }
}

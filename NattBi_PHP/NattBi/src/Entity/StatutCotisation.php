<?php

namespace App\Entity;

enum StatutCotisation: string
{
    case RECUE = "RECUE";
    case DECALEE = "DECALEE";

    public static function fromString(string $value): StatutCotisation
    {
        return match ($value) {
            'RECUE' => self::RECUE,
            'DECALEE' => self::DECALEE,
            default => throw new \InvalidArgumentException("Valeur invalide pour StatutCotisation : $value"),
        };
    }
}

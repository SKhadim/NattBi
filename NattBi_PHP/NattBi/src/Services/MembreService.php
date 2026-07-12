<?php

namespace App\Services;

use App\Entity\Membre;
use App\Repository\MembreRepository;

class MembreService
{
    private function __construct()
    {
    }

    public static function ajouterMembre(Membre $membre): bool
    {
        return MembreRepository::getInstance()->insert($membre) !== 0;
    }

    public static function listerMembres(): array
    {
        return MembreRepository::getInstance()->selectAll();
    }

    public static function getMembresActifs(): array
    {
        return MembreRepository::getInstance()->selectActifs();
    }

    public static function getMembreById(int $id): ?Membre
    {
        return MembreRepository::getInstance()->selectById($id);
    }

    public static function getMembreByUserId(int $userId): ?Membre
    {
        return MembreRepository::getInstance()->selectByUserId($userId);
    }

    public static function modifierMembre(Membre $membre): bool
    {
        return MembreRepository::getInstance()->update($membre);
    }

    public static function desactiverMembre(Membre $membre): bool
    {
        return MembreRepository::getInstance()->update($membre);
    }
}

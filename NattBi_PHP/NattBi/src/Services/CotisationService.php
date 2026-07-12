<?php

namespace App\Services;

use App\Entity\Cotisation;
use App\Repository\CotisationRepository;

class CotisationService
{
    private function __construct()
    {
    }

    public static function enregistrerCotisation(Cotisation $cotisation): bool
    {
        return CotisationRepository::getInstance()->insert($cotisation) !== 0;
    }

    public static function listerCotisations(): array
    {
        return CotisationRepository::getInstance()->selectAll();
    }

    public static function quiAPayer(int $cycleId): array
    {
        return CotisationRepository::getInstance()->selectByCycleId($cycleId);
    }

    public static function quiDoitPayer(int $cycleId): array
    {
        $cotisationsPayees = self::quiAPayer($cycleId);
        $idsMembresPayes = array_map(
            fn(Cotisation $c) => $c->getMembre()->getId(),
            $cotisationsPayees
        );

        $tousLesMembres = MembreService::listerMembres();

        return array_values(array_filter(
            $tousLesMembres,
            fn($membre) => !in_array($membre->getId(), $idsMembresPayes, true)
        ));
    }

    public static function getCotisationsByMembre(int $membreId): array
    {
        return CotisationRepository::getInstance()->selectByMembreId($membreId);
    }
}

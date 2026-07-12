<?php

namespace App\Services;

use App\Entity\Cycle;
use App\Entity\Membre;
use App\Entity\StatutCycle;
use App\Repository\CycleRepository;

class CycleService
{
    private function __construct()
    {
    }

    public static function creerCycle(Cycle $cycle): bool
    {
        return CycleRepository::getInstance()->insert($cycle) !== 0;
    }

    public static function listerCycles(): array
    {
        return CycleRepository::getInstance()->selectAll();
    }

    public static function getCycleById(int $id): ?Cycle
    {
        return CycleRepository::getInstance()->selectById($id);
    }

    public static function getCycleActif(): ?Cycle
    {
        return CycleRepository::getInstance()->selectActif();
    }

    public static function modifierCycle(Cycle $cycle): bool
    {
        return CycleRepository::getInstance()->update($cycle);
    }

    private static function getDernierCycleBeneficiaire(Membre $membre): int
    {
        $dernier = 0;
        foreach (self::listerCycles() as $cycle) {
            if (
                $cycle->getStatut() === StatutCycle::FERME
                && $cycle->getBeneficiaire() !== null
                && $cycle->getBeneficiaire()->getId() === $membre->getId()
            ) {
                if ($cycle->getNumero() > $dernier) {
                    $dernier = $cycle->getNumero();
                }
            }
        }
        return $dernier;
    }

    public static function getProchainBeneficiairePrevu(): ?Membre
    {
        $actifs = MembreService::getMembresActifs();
        if (empty($actifs)) {
            return null;
        }

        $candidat = null;
        $numeroMin = null;

        foreach ($actifs as $membre) {
            $dernierNumero = self::getDernierCycleBeneficiaire($membre);
            if ($dernierNumero === 0) {
                return $membre;
            }
            if ($numeroMin === null || $dernierNumero < $numeroMin) {
                $numeroMin = $dernierNumero;
                $candidat = $membre;
            }
        }

        return $candidat;
    }
}

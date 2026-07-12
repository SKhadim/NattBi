<?php

namespace App\Entity;

use App\Repository\MembreRepository;
use App\Repository\CycleRepository;

class Cotisation
{
    private int $id;
    private float $montant;
    private string $date_paiement;
    private int $membre_id;
    private ?Membre $membre = null;
    private int $cycle_id;
    private ?Cycle $cycle = null;
    private string $statut = "RECUE";
    private ?StatutCotisation $statutEnum = null;

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getMontant(): float
    {
        return $this->montant;
    }

    public function setMontant(float $montant): self
    {
        $this->montant = $montant;
        return $this;
    }

    public function getDatePaiement(): string
    {
        return $this->date_paiement;
    }

    public function setDatePaiement(string $datePaiement): self
    {
        $this->date_paiement = $datePaiement;
        return $this;
    }

    public function getMembre(): Membre
    {
        if ($this->membre === null && isset($this->membre_id)) {
            $this->membre = MembreRepository::getInstance()->selectById($this->membre_id);
        }
        return $this->membre;
    }

    public function setMembre(Membre $membre): self
    {
        $this->membre = $membre;
        $this->membre_id = $membre->getId();
        return $this;
    }

    public function getCycle(): Cycle
    {
        if ($this->cycle === null && isset($this->cycle_id)) {
            $this->cycle = CycleRepository::getInstance()->selectById($this->cycle_id);
        }
        return $this->cycle;
    }

    public function setCycle(Cycle $cycle): self
    {
        $this->cycle = $cycle;
        $this->cycle_id = $cycle->getId();
        return $this;
    }

    public function getStatut(): StatutCotisation
    {
        if ($this->statutEnum === null && isset($this->statut)) {
            $this->statutEnum = StatutCotisation::fromString($this->statut);
        }
        return $this->statutEnum;
    }

    public function setStatut(StatutCotisation $statut): self
    {
        $this->statutEnum = $statut;
        $this->statut = $statut->value;
        return $this;
    }

    public function valider(): void
    {
        $this->setStatut(StatutCotisation::RECUE);
    }

    public function __toString(): string
    {
        return "Cotisation #" . ($this->id ?? "?") . " - " . $this->montant . " FCFA";
    }
}

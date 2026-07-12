<?php

namespace App\Entity;

use App\Repository\MembreRepository;

class Cycle
{
    private int $id;
    private int $numero;
    private string $date_debut;
    private string $date_fin;
    private float $montant_cible;
    private ?int $beneficiaire_id = null;
    private ?Membre $beneficiaire = null;
    private string $statut = "EN_COURS";
    private ?StatutCycle $statutEnum = null;

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getNumero(): int
    {
        return $this->numero;
    }

    public function setNumero(int $numero): self
    {
        $this->numero = $numero;
        return $this;
    }

    public function getDateDebut(): string
    {
        return $this->date_debut;
    }

    public function setDateDebut(string $dateDebut): self
    {
        $this->date_debut = $dateDebut;
        return $this;
    }

    public function getDateFin(): string
    {
        return $this->date_fin;
    }

    public function setDateFin(string $dateFin): self
    {
        $this->date_fin = $dateFin;
        return $this;
    }

    public function getMontantCible(): float
    {
        return $this->montant_cible;
    }

    public function setMontantCible(float $montantCible): self
    {
        $this->montant_cible = $montantCible;
        return $this;
    }

    public function getBeneficiaire(): ?Membre
    {
        if ($this->beneficiaire === null && $this->beneficiaire_id !== null) {
            $this->beneficiaire = MembreRepository::getInstance()->selectById($this->beneficiaire_id);
        }
        return $this->beneficiaire;
    }

    public function setBeneficiaire(?Membre $beneficiaire): self
    {
        $this->beneficiaire = $beneficiaire;
        $this->beneficiaire_id = $beneficiaire?->getId();
        return $this;
    }

    public function getStatut(): StatutCycle
    {
        if ($this->statutEnum === null && isset($this->statut)) {
            $this->statutEnum = StatutCycle::fromString($this->statut);
        }
        return $this->statutEnum;
    }

    public function setStatut(StatutCycle $statut): self
    {
        $this->statutEnum = $statut;
        $this->statut = $statut->value;
        return $this;
    }

    public function fermer(): void
    {
        $this->setStatut(StatutCycle::FERME);
    }

    public function isEnCours(): bool
    {
        return $this->getStatut() === StatutCycle::EN_COURS;
    }

    public function __toString(): string
    {
        return "Cycle n°" . $this->numero;
    }
}

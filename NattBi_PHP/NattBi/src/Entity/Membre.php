<?php

namespace App\Entity;

use App\Repository\UserRepository;

class Membre
{
    private int $id;
    private string $nom;
    private string $prenom;
    private string $telephone;
    private ?string $adresse = null;
    private string $date_adhesion;
    private int $user_id;
    private ?User $user = null;
    private int $actif = 1;

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): self
    {
        $this->nom = $nom;
        return $this;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): self
    {
        $this->prenom = $prenom;
        return $this;
    }

    public function getTelephone(): string
    {
        return $this->telephone;
    }

    public function setTelephone(string $telephone): self
    {
        $this->telephone = $telephone;
        return $this;
    }

    public function getAdresse(): ?string
    {
        return $this->adresse;
    }

    public function setAdresse(?string $adresse): self
    {
        $this->adresse = $adresse;
        return $this;
    }

    public function getDateAdhesion(): string
    {
        return $this->date_adhesion;
    }

    public function setDateAdhesion(string $dateAdhesion): self
    {
        $this->date_adhesion = $dateAdhesion;
        return $this;
    }

    public function getUserId(): int
    {
        return $this->user_id;
    }

    public function getUser(): User
    {
        if ($this->user === null && isset($this->user_id)) {
            $this->user = UserRepository::getInstance()->selectById($this->user_id);
        }
        return $this->user;
    }

    public function setUser(User $user): self
    {
        $this->user = $user;
        $this->user_id = $user->getId();
        return $this;
    }

    public function isActif(): bool
    {
        return (bool) $this->actif;
    }

    public function setActif(bool $actif): self
    {
        $this->actif = $actif ? 1 : 0;
        return $this;
    }

    public function __toString(): string
    {
        return $this->prenom . " " . $this->nom;
    }
}

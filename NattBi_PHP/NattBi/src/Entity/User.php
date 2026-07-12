<?php

namespace App\Entity;

class User
{
    private int $id;
    private string $email;
    private string $mot_de_passe;
    private string $role;
    private ?TypeUser $roleEnum = null;
    private string $date_creation;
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

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function setMotDePasse(string $motDePasse): self
    {
        $this->mot_de_passe = $motDePasse;
        return $this;
    }

    public function checkPassword(string $mdpEnClair): bool
    {
        return $mdpEnClair === $this->mot_de_passe;
    }

    public function getMotDePasse(): string
    {
        return $this->mot_de_passe;
    }

    public function getRole(): TypeUser
    {
        if ($this->roleEnum === null && isset($this->role)) {
            $this->roleEnum = TypeUser::from($this->role);
        }
        return $this->roleEnum;
    }

    public function setRole(TypeUser $role): self
    {
        $this->roleEnum = $role;
        $this->role = $role->value;
        return $this;
    }

    public function getDateCreation(): string
    {
        return $this->date_creation;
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
        return $this->email . " (" . $this->getRole()->value . ")";
    }
}

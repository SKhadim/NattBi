<?php

namespace App\Repository;

use App\Config\AbstractRepository;
use App\Entity\User;

class UserRepository extends AbstractRepository
{
    private static ?UserRepository $instance = null;

    public static function getInstance(): UserRepository
    {
        if (self::$instance === null) {
            self::$instance = new UserRepository();
        }
        return self::$instance;
    }

    private function __construct()
    {
        parent::__construct();
        $this->tableName = "users";
        $this->className = User::class;
    }

    public function insert(User $user): int
    {
        $pdo = $this->getConnection();
        $cursor = $pdo->prepare(
            "INSERT INTO {$this->tableName} (email, mot_de_passe, role, actif)
             VALUES (:email, :motDePasse, :role, :actif)"
        );
        $cursor->execute([
            ':email' => $user->getEmail(),
            ':motDePasse' => $user->getMotDePasse(),
            ':role' => $user->getRole()->value,
            ':actif' => $user->isActif() ? 1 : 0,
        ]);
        $lastInsertId = (int) $pdo->lastInsertId();
        $this->closeConnection();
        return $lastInsertId;
    }

    public function selectById(int $id): ?User
    {
        $pdo = $this->getConnection();
        $cursor = $pdo->prepare("select * from {$this->tableName} where id=:id");
        $cursor->execute([':id' => $id]);
        $user = $cursor->fetchObject($this->className);
        $this->closeConnection();
        return $user === false ? null : $user;
    }

    public function selectByEmail(string $email): ?User
    {
        $pdo = $this->getConnection();
        $cursor = $pdo->prepare("select * from {$this->tableName} where email=:email");
        $cursor->execute([':email' => $email]);
        $user = $cursor->fetchObject($this->className);
        $this->closeConnection();
        return $user === false ? null : $user;
    }

    public function update(User $user): bool
    {
        $pdo = $this->getConnection();
        $cursor = $pdo->prepare(
            "update {$this->tableName} set email=:email, role=:role, actif=:actif where id=:id"
        );
        $result = $cursor->execute([
            ':email' => $user->getEmail(),
            ':role' => $user->getRole()->value,
            ':actif' => $user->isActif() ? 1 : 0,
            ':id' => $user->getId(),
        ]);
        $this->closeConnection();
        return $result;
    }

    public function delete(int $id): bool
    {
        $pdo = $this->getConnection();
        $cursor = $pdo->prepare("delete from {$this->tableName} where id=:id");
        $result = $cursor->execute([':id' => $id]);
        $this->closeConnection();
        return $result;
    }
}

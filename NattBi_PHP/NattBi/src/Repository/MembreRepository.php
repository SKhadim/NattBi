<?php

namespace App\Repository;

use App\Config\AbstractRepository;
use App\Entity\Membre;

class MembreRepository extends AbstractRepository
{
    private static ?MembreRepository $instance = null;

    public static function getInstance(): MembreRepository
    {
        if (self::$instance === null) {
            self::$instance = new MembreRepository();
        }
        return self::$instance;
    }

    private function __construct()
    {
        parent::__construct();
        $this->tableName = "membres";
        $this->className = Membre::class;
    }

    public function insert(Membre $membre): int
    {
        $pdo = $this->getConnection();
        $cursor = $pdo->prepare(
            "INSERT INTO {$this->tableName} (nom, prenom, telephone, adresse, date_adhesion, user_id, actif)
             VALUES (:nom, :prenom, :telephone, :adresse, :dateAdhesion, :userId, :actif)"
        );
        $cursor->execute([
            ':nom' => $membre->getNom(),
            ':prenom' => $membre->getPrenom(),
            ':telephone' => $membre->getTelephone(),
            ':adresse' => $membre->getAdresse(),
            ':dateAdhesion' => $membre->getDateAdhesion(),
            ':userId' => $membre->getUserId(),
            ':actif' => $membre->isActif() ? 1 : 0,
        ]);
        $lastInsertId = (int) $pdo->lastInsertId();
        $this->closeConnection();
        return $lastInsertId;
    }

    public function selectById(int $id): ?Membre
    {
        $pdo = $this->getConnection();
        $cursor = $pdo->prepare("select * from {$this->tableName} where id=:id");
        $cursor->execute([':id' => $id]);
        $membre = $cursor->fetchObject($this->className);
        $this->closeConnection();
        return $membre === false ? null : $membre;
    }

    public function selectByUserId(int $userId): ?Membre
    {
        $pdo = $this->getConnection();
        $cursor = $pdo->prepare("select * from {$this->tableName} where user_id=:userId");
        $cursor->execute([':userId' => $userId]);
        $membre = $cursor->fetchObject($this->className);
        $this->closeConnection();
        return $membre === false ? null : $membre;
    }

    public function selectActifs(): array
    {
        $pdo = $this->getConnection();
        $cursor = $pdo->prepare("select * from {$this->tableName} where actif=1");
        $cursor->execute();
        $membres = $cursor->fetchAll(\PDO::FETCH_CLASS, $this->className);
        $this->closeConnection();
        return $membres;
    }

    public function update(Membre $membre): bool
    {
        $pdo = $this->getConnection();
        $cursor = $pdo->prepare(
            "update {$this->tableName}
             set nom=:nom, prenom=:prenom, telephone=:telephone, adresse=:adresse, actif=:actif
             where id=:id"
        );
        $result = $cursor->execute([
            ':nom' => $membre->getNom(),
            ':prenom' => $membre->getPrenom(),
            ':telephone' => $membre->getTelephone(),
            ':adresse' => $membre->getAdresse(),
            ':actif' => $membre->isActif() ? 1 : 0,
            ':id' => $membre->getId(),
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

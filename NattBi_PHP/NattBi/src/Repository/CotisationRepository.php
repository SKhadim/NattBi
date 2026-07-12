<?php

namespace App\Repository;

use App\Config\AbstractRepository;
use App\Entity\Cotisation;

class CotisationRepository extends AbstractRepository
{
    private static ?CotisationRepository $instance = null;

    public static function getInstance(): CotisationRepository
    {
        if (self::$instance === null) {
            self::$instance = new CotisationRepository();
        }
        return self::$instance;
    }

    private function __construct()
    {
        parent::__construct();
        $this->tableName = "cotisations";
        $this->className = Cotisation::class;
    }

    public function insert(Cotisation $cotisation): int
    {
        $pdo = $this->getConnection();
        $cursor = $pdo->prepare(
            "INSERT INTO {$this->tableName} (montant, date_paiement, membre_id, cycle_id, statut)
             VALUES (:montant, :datePaiement, :membreId, :cycleId, :statut)"
        );
        $cursor->execute([
            ':montant' => $cotisation->getMontant(),
            ':datePaiement' => $cotisation->getDatePaiement(),
            ':membreId' => $cotisation->getMembre()->getId(),
            ':cycleId' => $cotisation->getCycle()->getId(),
            ':statut' => $cotisation->getStatut()->value,
        ]);
        $lastInsertId = (int) $pdo->lastInsertId();
        $this->closeConnection();
        return $lastInsertId;
    }

    public function selectById(int $id): ?Cotisation
    {
        $pdo = $this->getConnection();
        $cursor = $pdo->prepare("select * from {$this->tableName} where id=:id");
        $cursor->execute([':id' => $id]);
        $cotisation = $cursor->fetchObject($this->className);
        $this->closeConnection();
        return $cotisation === false ? null : $cotisation;
    }

    public function selectByCycleId(int $cycleId): array
    {
        $pdo = $this->getConnection();
        $cursor = $pdo->prepare("select * from {$this->tableName} where cycle_id=:cycleId");
        $cursor->execute([':cycleId' => $cycleId]);
        $result = $cursor->fetchAll(\PDO::FETCH_CLASS, $this->className);
        $this->closeConnection();
        return $result;
    }

    public function selectByMembreId(int $membreId): array
    {
        $pdo = $this->getConnection();
        $cursor = $pdo->prepare("select * from {$this->tableName} where membre_id=:membreId");
        $cursor->execute([':membreId' => $membreId]);
        $result = $cursor->fetchAll(\PDO::FETCH_CLASS, $this->className);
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

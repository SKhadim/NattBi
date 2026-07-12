<?php

namespace App\Repository;

use App\Config\AbstractRepository;
use App\Entity\Cycle;

class CycleRepository extends AbstractRepository
{
    private static ?CycleRepository $instance = null;

    public static function getInstance(): CycleRepository
    {
        if (self::$instance === null) {
            self::$instance = new CycleRepository();
        }
        return self::$instance;
    }

    private function __construct()
    {
        parent::__construct();
        $this->tableName = "cycles";
        $this->className = Cycle::class;
    }

    public function insert(Cycle $cycle): int
    {
        $pdo = $this->getConnection();
        $cursor = $pdo->prepare(
            "INSERT INTO {$this->tableName} (numero, date_debut, date_fin, montant_cible, beneficiaire_id, statut)
             VALUES (:numero, :dateDebut, :dateFin, :montantCible, :beneficiaireId, :statut)"
        );
        $cursor->execute([
            ':numero' => $cycle->getNumero(),
            ':dateDebut' => $cycle->getDateDebut(),
            ':dateFin' => $cycle->getDateFin(),
            ':montantCible' => $cycle->getMontantCible(),
            ':beneficiaireId' => $cycle->getBeneficiaire()?->getId(),
            ':statut' => $cycle->getStatut()->value,
        ]);
        $lastInsertId = (int) $pdo->lastInsertId();
        $this->closeConnection();
        return $lastInsertId;
    }

    public function selectById(int $id): ?Cycle
    {
        $pdo = $this->getConnection();
        $cursor = $pdo->prepare("select * from {$this->tableName} where id=:id");
        $cursor->execute([':id' => $id]);
        $cycle = $cursor->fetchObject($this->className);
        $this->closeConnection();
        return $cycle === false ? null : $cycle;
    }

    public function selectActif(): ?Cycle
    {
        $pdo = $this->getConnection();
        $cursor = $pdo->prepare("select * from {$this->tableName} where statut='EN_COURS' order by id desc limit 1");
        $cursor->execute();
        $cycle = $cursor->fetchObject($this->className);
        $this->closeConnection();
        return $cycle === false ? null : $cycle;
    }

    public function update(Cycle $cycle): bool
    {
        $pdo = $this->getConnection();
        $cursor = $pdo->prepare(
            "update {$this->tableName}
             set numero=:numero, date_debut=:dateDebut, date_fin=:dateFin,
                 montant_cible=:montantCible, beneficiaire_id=:beneficiaireId, statut=:statut
             where id=:id"
        );
        $result = $cursor->execute([
            ':numero' => $cycle->getNumero(),
            ':dateDebut' => $cycle->getDateDebut(),
            ':dateFin' => $cycle->getDateFin(),
            ':montantCible' => $cycle->getMontantCible(),
            ':beneficiaireId' => $cycle->getBeneficiaire()?->getId(),
            ':statut' => $cycle->getStatut()->value,
            ':id' => $cycle->getId(),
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

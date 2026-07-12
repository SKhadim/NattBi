<?php

namespace App\Controller;

use App\Config\AbstractController;
use App\Entity\Cycle;
use App\Entity\StatutCycle;
use App\Services\CycleService;
use App\Services\CotisationService;
use App\Services\MembreService;

class CycleController extends AbstractController
{
    public function __construct()
    {
        parent::__construct();
    }

    public function create(): void
    {
        $this->requireRole(['ADMIN']);

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("location:/cycle/list");
            exit;
        }

        $numero = trim($_POST['numero'] ?? '');
        $dateDebut = trim($_POST['date_debut'] ?? '');
        $dateFin = trim($_POST['date_fin'] ?? '');
        $montantCible = trim($_POST['montant_cible'] ?? '');

        $errors = [];

        if (empty($numero)) {
            $errors['numero'] = "Le numéro du cycle est obligatoire";
        }
        if (empty($dateDebut)) {
            $errors['date_debut'] = "La date de début est obligatoire";
        }
        if (empty($dateFin)) {
            $errors['date_fin'] = "La date de fin est obligatoire";
        }
        if (empty($montantCible)) {
            $errors['montant_cible'] = "Le montant cible est obligatoire";
        } elseif ((float) $montantCible <= 0) {
            $errors['montant_cible'] = "Le montant cible doit être positif";
        }

        if (count($errors) != 0) {
            $this->render("cycle/form", ["errors" => $errors, "old" => $_POST]);
            exit;
        }

        $cycle = new Cycle();
        $cycle->setNumero((int) $numero);
        $cycle->setDateDebut($dateDebut);
        $cycle->setDateFin($dateFin);
        $cycle->setMontantCible((float) $montantCible);
        $cycle->setStatut(StatutCycle::EN_COURS);

        CycleService::creerCycle($cycle);

        header("location:/cycle/list");
        exit;
    }

    public function form(): void
    {
        $this->requireRole(['ADMIN']);

        $cycle = null;
        if (isset($_GET['id'])) {
            $cycle = CycleService::getCycleById((int) $_GET['id']);
        }

        $membres = MembreService::listerMembres();
        $beneficiairePrevu = CycleService::getProchainBeneficiairePrevu();
        $this->render("cycle/form", ["cycle" => $cycle, "membres" => $membres, "beneficiairePrevu" => $beneficiairePrevu]);
    }

    public function list(): void
    {
        $this->requireRole(['ADMIN', 'MEMBRE']);

        $cycles = CycleService::listerCycles();
        $this->render("cycle/list", ["cycles" => $cycles]);
    }

    public function update(): void
    {
        $this->requireRole(['ADMIN']);

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("location:/cycle/list");
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $montantCible = trim($_POST['montant_cible'] ?? '');
        $beneficiaireId = trim($_POST['beneficiaire_id'] ?? '');

        $errors = [];

        if (empty($montantCible)) {
            $errors['montant_cible'] = "Le montant cible est obligatoire";
        } elseif ((float) $montantCible <= 0) {
            $errors['montant_cible'] = "Le montant cible doit être positif";
        }

        if (count($errors) != 0) {
            $cycle = CycleService::getCycleById($id);
            $membres = MembreService::listerMembres();
            $this->render("cycle/form", ["errors" => $errors, "cycle" => $cycle, "membres" => $membres]);
            exit;
        }

        $cycle = CycleService::getCycleById($id);
        $cycle->setMontantCible((float) $montantCible);

        if ($beneficiaireId !== '') {
            $beneficiaire = MembreService::getMembreById((int) $beneficiaireId);
            $cycle->setBeneficiaire($beneficiaire);
        }

        CycleService::modifierCycle($cycle);

        header("location:/cycle/list");
        exit;
    }

    public function cloturerCycle(): void
    {
        $this->requireRole(['ADMIN']);

        $cycle = CycleService::getCycleActif();

        if ($cycle !== null) {
            $cycle->fermer();
            CycleService::modifierCycle($cycle);
        }

        header("location:/cycle/dashboard");
        exit;
    }

    public function monTour(): void
    {
        $this->requireRole(['MEMBRE']);

        $user = $_SESSION['user'];
        $membre = MembreService::getMembreByUserId($user->getId());
        $cycle = CycleService::getCycleActif();

        $estBeneficiaire = false;
        $estPrevu = false;

        if ($cycle !== null) {
            if ($cycle->getBeneficiaire() !== null) {
                $estBeneficiaire = $cycle->getBeneficiaire()->getId() === $membre->getId();
            } else {
                $prevu = CycleService::getProchainBeneficiairePrevu();
                $estPrevu = $prevu !== null && $prevu->getId() === $membre->getId();
            }
        }

        $this->render("cycle/mon-tour", ["cycle" => $cycle, "estBeneficiaire" => $estBeneficiaire, "estPrevu" => $estPrevu]);
    }

    public function dashboard(): void
    {
        $this->requireRole(['ADMIN']);

        $cycle = CycleService::getCycleActif();
        $payes = [];
        $nonPayes = [];
        $beneficiairePrevu = null;

        if ($cycle !== null) {
            $payes = CotisationService::quiAPayer($cycle->getId());
            $nonPayes = CotisationService::quiDoitPayer($cycle->getId());
            $beneficiairePrevu = CycleService::getProchainBeneficiairePrevu();
        }

        $this->render("cycle/dashboard", [
            "cycle" => $cycle,
            "payes" => $payes,
            "nonPayes" => $nonPayes,
            "beneficiairePrevu" => $beneficiairePrevu,
        ]);
    }
}

<?php

namespace App\Controller;

use App\Config\AbstractController;
use App\Entity\Cotisation;
use App\Entity\StatutCotisation;
use App\Services\CotisationService;
use App\Services\CycleService;
use App\Services\MembreService;

class CotisationController extends AbstractController
{
    public function __construct()
    {
        parent::__construct();
    }

    public function create(): void
    {
        $this->requireRole(['ADMIN']);

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("location:/cotisation/list");
            exit;
        }

        $membreId = trim($_POST['membre_id'] ?? '');
        $cycleId = trim($_POST['cycle_id'] ?? '');
        $montant = trim($_POST['montant'] ?? '');

        $errors = [];

        if (empty($membreId)) {
            $errors['membre_id'] = "Le membre est obligatoire";
        }
        if (empty($cycleId)) {
            $errors['cycle_id'] = "Le cycle est obligatoire";
        }
        if (empty($montant)) {
            $errors['montant'] = "Le montant est obligatoire";
        } elseif ((float) $montant <= 0) {
            $errors['montant'] = "Le montant doit être positif";
        }

        if (count($errors) != 0) {
            $membres = MembreService::listerMembres();
            $cycles = CycleService::listerCycles();
            $this->render("cotisation/form", ["errors" => $errors, "membres" => $membres, "cycles" => $cycles]);
            exit;
        }

        $membre = MembreService::getMembreById((int) $membreId);
        $cycle = CycleService::getCycleById((int) $cycleId);

        $cotisation = new Cotisation();
        $cotisation->setMembre($membre);
        $cotisation->setCycle($cycle);
        $cotisation->setMontant((float) $montant);
        $cotisation->setDatePaiement(date('Y-m-d'));
        $cotisation->setStatut(StatutCotisation::RECUE);

        CotisationService::enregistrerCotisation($cotisation);

        header("location:/cotisation/list");
        exit;
    }

    public function form(): void
    {
        $this->requireRole(['ADMIN']);

        $membres = MembreService::listerMembres();
        $cycles = CycleService::listerCycles();
        $this->render("cotisation/form", ["membres" => $membres, "cycles" => $cycles]);
    }

    public function list(): void
    {
        $this->requireRole(['ADMIN']);

        $cotisations = CotisationService::listerCotisations();
        $this->render("cotisation/list", ["cotisations" => $cotisations]);
    }

    public function etatPaiement(): void
    {
        $this->requireRole(['ADMIN']);

        $cycleId = (int) ($_GET['cycle_id'] ?? 0);
        $cycle = $cycleId > 0 ? CycleService::getCycleById($cycleId) : CycleService::getCycleActif();

        $payes = [];
        $nonPayes = [];
        if ($cycle !== null) {
            $payes = CotisationService::quiAPayer($cycle->getId());
            $nonPayes = CotisationService::quiDoitPayer($cycle->getId());
        }

        $this->render("cotisation/etat-paiement", [
            "cycle" => $cycle,
            "payes" => $payes,
            "nonPayes" => $nonPayes,
        ]);
    }

    public function mesCotisations(): void
    {
        $this->requireRole(['MEMBRE']);

        $user = $_SESSION['user'];
        $membre = MembreService::getMembreByUserId($user->getId());
        $cotisations = CotisationService::getCotisationsByMembre($membre->getId());

        $this->render("cotisation/mes-cotisations", ["cotisations" => $cotisations]);
    }
}

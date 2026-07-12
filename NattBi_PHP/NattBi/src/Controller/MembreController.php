<?php

namespace App\Controller;

use App\Config\AbstractController;
use App\Entity\Membre;
use App\Entity\TypeUser;
use App\Entity\User;
use App\Services\MembreService;
use App\Repository\UserRepository;

class MembreController extends AbstractController
{
    public function __construct()
    {
        parent::__construct();
    }

    public function create(): void
    {
        $this->requireRole(['ADMIN']);

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("location:/membre/list");
            exit;
        }

        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        $adresse = trim($_POST['adresse'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        $errors = [];

        if (empty($nom)) {
            $errors['nom'] = "Le nom est obligatoire";
        }
        if (empty($prenom)) {
            $errors['prenom'] = "Le prénom est obligatoire";
        }
        if (empty($telephone)) {
            $errors['telephone'] = "Le téléphone est obligatoire";
        }
        if (empty($email)) {
            $errors['email'] = "L'email est obligatoire";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = "Email invalide";
        }
        if (empty($password)) {
            $errors['password'] = "Le mot de passe est obligatoire";
        } elseif (strlen($password) < 6) {
            $errors['password'] = "Le mot de passe doit contenir au moins 6 caractères";
        }

        if (count($errors) != 0) {
            $this->render("membre/form", ["errors" => $errors, "old" => $_POST]);
            exit;
        }

        if (UserRepository::getInstance()->selectByEmail($email) !== null) {
            $this->render("membre/form", [
                "errors" => ["email" => "Cet email est déjà utilisé"],
                "old" => $_POST,
            ]);
            exit;
        }

        $user = new User();
        $user->setEmail($email);
        $user->setMotDePasse($password);
        $user->setRole(TypeUser::MEMBRE);
        $user->setActif(true);
        $userId = UserRepository::getInstance()->insert($user);
        $user->setId($userId);

        $membre = new Membre();
        $membre->setNom($nom);
        $membre->setPrenom($prenom);
        $membre->setTelephone($telephone);
        $membre->setAdresse($adresse !== '' ? $adresse : null);
        $membre->setDateAdhesion(date('Y-m-d'));
        $membre->setUser($user);
        $membre->setActif(true);

        MembreService::ajouterMembre($membre);

        header("location:/membre/list");
        exit;
    }

    public function form(): void
    {
        $this->requireRole(['ADMIN']);

        $membre = null;
        if (isset($_GET['id'])) {
            $membre = MembreService::getMembreById((int) $_GET['id']);
        }

        $this->render("membre/form", ["membre" => $membre]);
    }

    public function list(): void
    {
        $this->requireRole(['ADMIN']);

        $membres = MembreService::listerMembres();
        $this->render("membre/list", ["membres" => $membres]);
    }

    public function update(): void
    {
        $this->requireRole(['ADMIN']);

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            header("location:/membre/list");
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $telephone = trim($_POST['telephone'] ?? '');
        $adresse = trim($_POST['adresse'] ?? '');

        $errors = [];

        if (empty($nom)) {
            $errors['nom'] = "Le nom est obligatoire";
        }
        if (empty($prenom)) {
            $errors['prenom'] = "Le prénom est obligatoire";
        }
        if (empty($telephone)) {
            $errors['telephone'] = "Le téléphone est obligatoire";
        }

        if (count($errors) != 0) {
            $membre = MembreService::getMembreById($id);
            $this->render("membre/form", ["errors" => $errors, "membre" => $membre, "old" => $_POST]);
            exit;
        }

        $membre = MembreService::getMembreById($id);
        $membre->setNom($nom);
        $membre->setPrenom($prenom);
        $membre->setTelephone($telephone);
        $membre->setAdresse($adresse !== '' ? $adresse : null);

        MembreService::modifierMembre($membre);

        header("location:/membre/list");
        exit;
    }

    public function delete(): void
    {
        $this->requireRole(['ADMIN']);

        $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
        $membre = MembreService::getMembreById($id);

        if ($membre !== null) {
            $membre->setActif(false);
            MembreService::desactiverMembre($membre);
        }

        header("location:/membre/list");
        exit;
    }

    public function consulterProfil(): void
    {
        $this->requireRole(['MEMBRE']);

        $user = $_SESSION['user'];
        $membre = MembreService::getMembreByUserId($user->getId());

        $this->render("membre/profil", ["membre" => $membre]);
    }
}

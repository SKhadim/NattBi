<?php

namespace App\Controller;

use App\Entity\TypeUser;
use App\Services\UserService;

class SecurityController
{
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === "GET") {
            require_once dirname(__DIR__) . "/Views/security/login.php";
            return;
        }

        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $errors = [];

        if (empty($email)) {
            $errors['email'] = "L'email est obligatoire";
        }
        if (empty($password)) {
            $errors['password'] = "Le mot de passe est obligatoire";
        }

        if (count($errors) != 0) {
            require_once dirname(__DIR__) . "/Views/security/login.php";
            exit;
        }

        $user = UserService::authentification($email, $password);

        if ($user === null) {
            $errors = ['connexion' => "Email ou mot de passe incorrect"];
            require_once dirname(__DIR__) . "/Views/security/login.php";
            exit;
        }

        $_SESSION['user'] = $user;

        if ($user->getRole() === TypeUser::ADMIN) {
            header("location:/cycle/dashboard");
        } elseif ($user->getRole() === TypeUser::MEMBRE) {
            header("location:/membre/profil");
        } else {
            unset($_SESSION['user']);
            $errors = ['connexion' => "Vous n'avez pas les autorisations nécessaires"];
            require_once dirname(__DIR__) . "/Views/security/login.php";
        }
        exit;
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        session_destroy();
        header("location:/security/login");
        exit;
    }
}

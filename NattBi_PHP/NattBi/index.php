<?php

// -- Données de démonstration
// -- Mot de passe en clair pour les 2 comptes : "password123"
// Email:'admin@nattbi.sn'
// Email:'membre1@nattbi.sn'



use App\Config\Router;
use App\Entity\TypeUser;

require_once __DIR__ . "/vendor/autoload.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function currentUser(): ?App\Entity\User
{
    return $_SESSION['user'] ?? null;
}

function isAdmin(): bool
{
    $u = currentUser();
    return $u !== null && $u->getRole() === TypeUser::ADMIN;
}

function isMembreConnecte(): bool
{
    $u = currentUser();
    return $u !== null && $u->getRole() === TypeUser::MEMBRE;
}

$uri = ($_SERVER['REQUEST_URI']);
Router::route($uri);

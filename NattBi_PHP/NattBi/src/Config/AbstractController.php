<?php

namespace App\Config;

abstract class AbstractController
{
    protected function render(string $view, array $data = []): void
    {
        extract($data);
        require_once dirname(__DIR__) . "/Views/layout/header.partial.php";
        require_once dirname(__DIR__) . "/Views/$view.php";
        require_once dirname(__DIR__) . "/Views/layout/footer.partial.php";
    }

    protected function __construct()
    {
    }
    protected function requireRole(array $rolesAutorises): void
    {
        $user = $_SESSION['user'] ?? null;
        if ($user === null || !in_array($user->getRole()->value, $rolesAutorises, true)) {
            header("location:/security/login");
            exit;
        }
    }

    public abstract function create(): void;
    public abstract function form(): void;
    public abstract function list(): void;
}

<?php

namespace App\Config;

use App\Controller\SecurityController;
use App\Controller\MembreController;
use App\Controller\CycleController;
use App\Controller\CotisationController;

final class Router
{
    private function __construct()
    {
    }

    public static function route(string $uri): void
    {
        $uriParts=explode('/', $uri);

        $controllerName = $uriParts[1] ?? "list";
        $actionName = $uriParts[2] ?? "list";

        if ($controllerName === "") {
            header("location:/security/login");
            exit;
        }

        switch ($controllerName) {
            case 'security':
                $controller = new SecurityController();
                switch ($actionName) {
                    case 'login':
                        $controller->login();
                        break;
                    case 'logout':
                        $controller->logout();
                        break;
                    default:
                        self::notFound();
                }
                break;

            case 'membre':
                $controller = new MembreController();
                switch ($actionName) {
                    case 'create':
                        $controller->create();
                        break;
                    case 'form':
                        $controller->form();
                        break;
                    case 'list':
                        $controller->list();
                        break;
                    case 'update':
                        $controller->update();
                        break;
                    case 'delete':
                        $controller->delete();
                        break;
                    case 'profil':
                        $controller->consulterProfil();
                        break;
                    default:
                        self::notFound();
                }
                break;

            case 'cycle':
                $controller = new CycleController();
                switch ($actionName) {
                    case 'create':
                        $controller->create();
                        break;
                    case 'form':
                        $controller->form();
                        break;
                    case 'list':
                        $controller->list();
                        break;
                    case 'update':
                        $controller->update();
                        break;
                    case 'cloturer':
                        $controller->cloturerCycle();
                        break;
                    case 'mon-tour':
                        $controller->monTour();
                        break;
                    case 'dashboard':
                        $controller->dashboard();
                        break;
                    default:
                        self::notFound();
                }
                break;

            case 'cotisation':
                $controller = new CotisationController();
                switch ($actionName) {
                    case 'create':
                        $controller->create();
                        break;
                    case 'form':
                        $controller->form();
                        break;
                    case 'list':
                        $controller->list();
                        break;
                    case 'etat-paiement':
                        $controller->etatPaiement();
                        break;
                    case 'mes-cotisations':
                        $controller->mesCotisations();
                        break;
                    default:
                        self::notFound();
                }
                break;

            default:
                self::notFound();
        }
    }

    private static function notFound(): void
    {
        http_response_code(404);
        echo "Page introuvable";
    }
}

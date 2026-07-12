<?php

namespace App\Services;

use App\Entity\User;
use App\Repository\UserRepository;

class UserService
{
    private function __construct()
    {
    }

    public static function authentification(string $email, string $mdp): ?User
    {
        $user = UserRepository::getInstance()->selectByEmail($email);
        if ($user !== null && $user->checkPassword($mdp)) {
            return $user;
        }
        return null;
    }

    public static function getUserById(int $id): ?User
    {
        return UserRepository::getInstance()->selectById($id);
    }
}

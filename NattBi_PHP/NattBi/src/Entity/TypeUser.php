<?php

namespace App\Entity;

enum TypeUser: string
{
    case ADMIN = "ADMIN";
    case MEMBRE = "MEMBRE";
}

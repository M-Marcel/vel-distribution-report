<?php

declare(strict_types=1);

namespace App\Enums;

enum CategoryType: int
{
    case Distributor = 1;
    case Customer = 2;
}

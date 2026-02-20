<?php

declare(strict_types=1);

namespace App\Contracts;

interface CommissionCalculatorInterface
{
    public function calculatePercentage(int $referredDistributorCount): int;

    public function calculateCommission(float $orderTotal, int $referredDistributorCount): float;
}

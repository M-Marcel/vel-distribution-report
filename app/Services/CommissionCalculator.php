<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\CommissionCalculatorInterface;
use App\Enums\CommissionTier;

final class CommissionCalculator implements CommissionCalculatorInterface
{
    public function calculatePercentage(int $referredDistributorCount): int
    {
        return CommissionTier::fromReferredCount($referredDistributorCount)->percentage();
    }

    public function calculateCommission(float $orderTotal, int $referredDistributorCount): float
    {
        $percentage = $this->calculatePercentage($referredDistributorCount);

        return round($orderTotal * $percentage / 100, 2);
    }
}

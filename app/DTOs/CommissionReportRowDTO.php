<?php

declare(strict_types=1);

namespace App\DTOs;

final readonly class CommissionReportRowDTO
{
    public function __construct(
        public int $orderId,
        public string $invoiceNumber,
        public string $purchaserName,
        public string $distributorName,
        public int $referredDistributorCount,
        public string $orderDate,
        public int $percentage,
        public float $orderTotal,
        public float $commission,
    ) {}
}

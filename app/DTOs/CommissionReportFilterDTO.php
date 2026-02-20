<?php

declare(strict_types=1);

namespace App\DTOs;

final readonly class CommissionReportFilterDTO
{
    public function __construct(
        public ?string $distributorSearch = null,
        public ?string $dateFrom = null,
        public ?string $dateTo = null,
        public ?string $invoiceNumber = null,
        public int $perPage = 20,
    ) {}
}

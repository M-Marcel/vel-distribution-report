<?php

declare(strict_types=1);

namespace App\Contracts;

use App\DTOs\CommissionReportFilterDTO;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CommissionReportRepositoryInterface
{
    /** @return LengthAwarePaginator<int, object> */
    public function getCommissionReport(CommissionReportFilterDTO $filter): LengthAwarePaginator;

    /** @return array<int, object> */
    public function getOrderItems(int $orderId): array;
}

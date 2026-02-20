<?php

declare(strict_types=1);

namespace App\Contracts;

use App\DTOs\CommissionReportFilterDTO;
use App\DTOs\OrderItemDTO;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface CommissionReportServiceInterface
{
    /** @return LengthAwarePaginator<int, \App\DTOs\CommissionReportRowDTO> */
    public function getReport(CommissionReportFilterDTO $filter): LengthAwarePaginator;

    /** @return array<int, OrderItemDTO> */
    public function getOrderItems(int $orderId): array;
}

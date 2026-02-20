<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\CommissionCalculatorInterface;
use App\Contracts\CommissionReportRepositoryInterface;
use App\Contracts\CommissionReportServiceInterface;
use App\DTOs\CommissionReportFilterDTO;
use App\DTOs\CommissionReportRowDTO;
use App\DTOs\OrderItemDTO;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\LengthAwarePaginator as ConcretePaginator;

final class CommissionReportService implements CommissionReportServiceInterface
{
    public function __construct(
        private readonly CommissionReportRepositoryInterface $repository,
        private readonly CommissionCalculatorInterface $calculator,
    ) {}

    /** @return LengthAwarePaginator<int, CommissionReportRowDTO> */
    public function getReport(CommissionReportFilterDTO $filter): LengthAwarePaginator
    {
        /** @var ConcretePaginator<int, object> $paginator */
        $paginator = $this->repository->getCommissionReport($filter);

        $transformed = $paginator->getCollection()->map(function (object $row): CommissionReportRowDTO {
            $isEligible = $row->is_customer !== null && $row->is_distributor !== null;
            $referredCount = (int) $row->referred_distributor_count;
            $orderTotal = (float) $row->order_total;

            $percentage = $isEligible ? $this->calculator->calculatePercentage($referredCount) : 0;
            $commission = $isEligible ? $this->calculator->calculateCommission($orderTotal, $referredCount) : 0.0;

            return new CommissionReportRowDTO(
                orderId: (int) $row->order_id,
                invoiceNumber: $row->invoice_number,
                purchaserName: $row->purchaser_name,
                distributorName: $row->distributor_name ?? 'N/A',
                referredDistributorCount: $referredCount,
                orderDate: $row->order_date,
                percentage: $percentage,
                orderTotal: $orderTotal,
                commission: $commission,
            );
        });

        return new ConcretePaginator(
            $transformed,
            $paginator->total(),
            $paginator->perPage(),
            $paginator->currentPage(),
            [
                'path' => ConcretePaginator::resolveCurrentPath(),
                'query' => request()->query(),
            ],
        );
    }

    /** @return array<int, OrderItemDTO> */
    public function getOrderItems(int $orderId): array
    {
        $items = $this->repository->getOrderItems($orderId);

        return array_map(
            fn (object $item) => new OrderItemDTO(
                productSku: $item->product_sku,
                productName: $item->product_name,
                unitPrice: (float) $item->unit_price,
                quantity: (int) $item->quantity,
                lineTotal: (float) $item->line_total,
            ),
            $items,
        );
    }
}

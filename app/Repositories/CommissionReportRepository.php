<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\CommissionReportRepositoryInterface;
use App\DTOs\CommissionReportFilterDTO;
use App\Enums\CategoryType;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

final class CommissionReportRepository implements CommissionReportRepositoryInterface
{
    /** @return LengthAwarePaginator<int, object> */
    public function getCommissionReport(CommissionReportFilterDTO $filter): LengthAwarePaginator
    {
        $query = DB::table('orders')
            ->join('users as purchaser', 'purchaser.id', '=', 'orders.purchaser_id')
            ->leftJoin('users as referrer', 'referrer.id', '=', 'purchaser.referred_by')
            ->leftJoin('user_category as purchaser_category', function ($join) {
                $join->on('purchaser_category.user_id', '=', 'purchaser.id')
                    ->where('purchaser_category.category_id', '=', CategoryType::Customer->value);
            })
            ->leftJoin('user_category as referrer_category', function ($join) {
                $join->on('referrer_category.user_id', '=', 'referrer.id')
                    ->where('referrer_category.category_id', '=', CategoryType::Distributor->value);
            })
            ->select([
                'orders.id as order_id',
                'orders.invoice_number',
                'orders.order_date',
                DB::raw("CONCAT(purchaser.first_name, ' ', purchaser.last_name) as purchaser_name"),
                DB::raw("CONCAT(referrer.first_name, ' ', referrer.last_name) as distributor_name"),
                DB::raw('purchaser_category.category_id as is_customer'),
                DB::raw('referrer_category.category_id as is_distributor'),
                DB::raw('(SELECT SUM(p.price * oi.quantity) FROM order_items oi JOIN products p ON p.id = oi.product_id WHERE oi.order_id = orders.id) as order_total'),
                DB::raw('(SELECT COUNT(*) FROM users u2 JOIN user_category uc ON uc.user_id = u2.id AND uc.category_id = '.CategoryType::Distributor->value.' WHERE u2.referred_by = referrer.id AND u2.enrolled_date <= orders.order_date) as referred_distributor_count'),
            ]);

        if ($filter->distributorSearch !== null && $filter->distributorSearch !== '') {
            $search = $filter->distributorSearch;
            $query->where(function ($q) use ($search) {
                $q->where('referrer.id', '=', $search)
                    ->orWhere('referrer.first_name', 'LIKE', "%{$search}%")
                    ->orWhere('referrer.last_name', 'LIKE', "%{$search}%");
            });
        }

        if ($filter->dateFrom !== null && $filter->dateFrom !== '') {
            $query->where('orders.order_date', '>=', $filter->dateFrom);
        }

        if ($filter->dateTo !== null && $filter->dateTo !== '') {
            $query->where('orders.order_date', '<=', $filter->dateTo);
        }

        if ($filter->invoiceNumber !== null && $filter->invoiceNumber !== '') {
            $query->where('orders.invoice_number', 'LIKE', "%{$filter->invoiceNumber}%");
        }

        $query->orderBy('orders.id', 'asc');

        return $query->paginate($filter->perPage);
    }

    /** @return array<int, object> */
    public function getOrderItems(int $orderId): array
    {
        return DB::table('order_items')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->where('order_items.order_id', '=', $orderId)
            ->select([
                'products.sku as product_sku',
                'products.name as product_name',
                'products.price as unit_price',
                'order_items.quantity',
                DB::raw('(products.price * order_items.quantity) as line_total'),
            ])
            ->get()
            ->all();
    }
}

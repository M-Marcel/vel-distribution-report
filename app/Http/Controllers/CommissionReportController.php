<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Contracts\CommissionReportServiceInterface;
use App\Http\Requests\CommissionReportRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

final class CommissionReportController extends Controller
{
    public function __construct(
        private readonly CommissionReportServiceInterface $reportService,
    ) {}

    public function index(CommissionReportRequest $request): View
    {
        $report = $this->reportService->getReport($request->toDTO());

        return view('commission-report.index', [
            'report' => $report,
            'filters' => $request->validated(),
        ]);
    }

    public function orderItems(int $orderId): JsonResponse
    {
        $items = $this->reportService->getOrderItems($orderId);

        return response()->json($items);
    }
}

<?php

declare(strict_types=1);

namespace App\Providers;

use App\Contracts\CommissionCalculatorInterface;
use App\Contracts\CommissionReportRepositoryInterface;
use App\Contracts\CommissionReportServiceInterface;
use App\Repositories\CommissionReportRepository;
use App\Services\CommissionCalculator;
use App\Services\CommissionReportService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CommissionCalculatorInterface::class, CommissionCalculator::class);
        $this->app->bind(CommissionReportRepositoryInterface::class, CommissionReportRepository::class);
        $this->app->bind(CommissionReportServiceInterface::class, CommissionReportService::class);
    }

    public function boot(): void
    {
        //
    }
}

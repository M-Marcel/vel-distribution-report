<?php

declare(strict_types=1);

arch('app files use strict types')
    ->expect('App')
    ->toUseStrictTypes();

arch('controllers are final')
    ->expect('App\Http\Controllers')
    ->toBeFinal()
    ->ignoring('App\Http\Controllers\Controller');

arch('DTOs are readonly')
    ->expect('App\DTOs')
    ->toBeReadonly();

arch('services implement interfaces')
    ->expect('App\Services\CommissionCalculator')
    ->toImplement('App\Contracts\CommissionCalculatorInterface');

arch('repository implements interface')
    ->expect('App\Repositories\CommissionReportRepository')
    ->toImplement('App\Contracts\CommissionReportRepositoryInterface');

arch('no debug statements')
    ->expect(['dd', 'dump', 'ray', 'var_dump', 'print_r'])
    ->not->toBeUsed();

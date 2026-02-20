<?php

declare(strict_types=1);

use App\DTOs\CommissionReportFilterDTO;

describe('CommissionReportFilterDTO', function () {
    it('has correct defaults', function () {
        $dto = new CommissionReportFilterDTO;

        expect($dto->distributorSearch)->toBeNull()
            ->and($dto->dateFrom)->toBeNull()
            ->and($dto->dateTo)->toBeNull()
            ->and($dto->invoiceNumber)->toBeNull()
            ->and($dto->perPage)->toBe(20);
    });

    it('accepts all values', function () {
        $dto = new CommissionReportFilterDTO(
            distributorSearch: 'John',
            dateFrom: '2020-01-01',
            dateTo: '2020-12-31',
            invoiceNumber: 'ABC123',
            perPage: 50,
        );

        expect($dto->distributorSearch)->toBe('John')
            ->and($dto->dateFrom)->toBe('2020-01-01')
            ->and($dto->dateTo)->toBe('2020-12-31')
            ->and($dto->invoiceNumber)->toBe('ABC123')
            ->and($dto->perPage)->toBe(50);
    });
});

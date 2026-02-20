<?php

declare(strict_types=1);

use App\Services\CommissionCalculator;

describe('CommissionCalculator', function () {
    beforeEach(function () {
        $this->calculator = new CommissionCalculator;
    });

    describe('calculatePercentage', function () {
        it('returns 5% for 0-4 referrals', function (int $count) {
            expect($this->calculator->calculatePercentage($count))->toBe(5);
        })->with([0, 1, 2, 3, 4]);

        it('returns 10% for 5-10 referrals', function (int $count) {
            expect($this->calculator->calculatePercentage($count))->toBe(10);
        })->with([5, 10]);

        it('returns 15% for 11-20 referrals', function (int $count) {
            expect($this->calculator->calculatePercentage($count))->toBe(15);
        })->with([11, 20]);

        it('returns 20% for 21-29 referrals', function (int $count) {
            expect($this->calculator->calculatePercentage($count))->toBe(20);
        })->with([21, 29]);

        it('returns 30% for 30+ referrals', function (int $count) {
            expect($this->calculator->calculatePercentage($count))->toBe(30);
        })->with([30, 100]);
    });

    describe('calculateCommission', function () {
        it('calculates ABC4170: $60 order, 10 referrals = $6.00', function () {
            expect($this->calculator->calculateCommission(60.0, 10))->toBe(6.0);
        });

        it('calculates ABC6931: $248 order, 12 referrals = $37.20', function () {
            expect($this->calculator->calculateCommission(248.0, 12))->toBe(37.2);
        });

        it('calculates ABC23352: $138 order, 21 referrals = $27.60', function () {
            expect($this->calculator->calculateCommission(138.0, 21))->toBe(27.6);
        });

        it('calculates zero commission for zero total', function () {
            expect($this->calculator->calculateCommission(0.0, 10))->toBe(0.0);
        });

        it('rounds to 2 decimal places', function () {
            expect($this->calculator->calculateCommission(33.33, 5))->toBe(3.33);
        });
    });
});

<?php

declare(strict_types=1);

use App\Enums\CommissionTier;

describe('CommissionTier', function () {
    it('returns Tier1 for 0-4 referred distributors', function (int $count) {
        expect(CommissionTier::fromReferredCount($count))->toBe(CommissionTier::Tier1);
    })->with([0, 1, 2, 3, 4]);

    it('returns Tier2 for 5-10 referred distributors', function (int $count) {
        expect(CommissionTier::fromReferredCount($count))->toBe(CommissionTier::Tier2);
    })->with([5, 6, 7, 8, 9, 10]);

    it('returns Tier3 for 11-20 referred distributors', function (int $count) {
        expect(CommissionTier::fromReferredCount($count))->toBe(CommissionTier::Tier3);
    })->with([11, 15, 20]);

    it('returns Tier4 for 21-29 referred distributors', function (int $count) {
        expect(CommissionTier::fromReferredCount($count))->toBe(CommissionTier::Tier4);
    })->with([21, 25, 29]);

    it('returns Tier5 for 30+ referred distributors', function (int $count) {
        expect(CommissionTier::fromReferredCount($count))->toBe(CommissionTier::Tier5);
    })->with([30, 50, 100]);

    it('returns correct percentages', function (CommissionTier $tier, int $expected) {
        expect($tier->percentage())->toBe($expected);
    })->with([
        [CommissionTier::Tier1, 5],
        [CommissionTier::Tier2, 10],
        [CommissionTier::Tier3, 15],
        [CommissionTier::Tier4, 20],
        [CommissionTier::Tier5, 30],
    ]);

    it('returns correct labels', function (CommissionTier $tier) {
        expect($tier->label())->toBeString()->not->toBeEmpty();
    })->with(CommissionTier::cases());
});

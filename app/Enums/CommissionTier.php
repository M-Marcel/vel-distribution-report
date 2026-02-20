<?php

declare(strict_types=1);

namespace App\Enums;

enum CommissionTier: string
{
    case Tier1 = 'tier_1';
    case Tier2 = 'tier_2';
    case Tier3 = 'tier_3';
    case Tier4 = 'tier_4';
    case Tier5 = 'tier_5';

    public static function fromReferredCount(int $count): self
    {
        return match (true) {
            $count >= 30 => self::Tier5,
            $count >= 21 => self::Tier4,
            $count >= 11 => self::Tier3,
            $count >= 5 => self::Tier2,
            default => self::Tier1,
        };
    }

    public function percentage(): int
    {
        return match ($this) {
            self::Tier1 => 5,
            self::Tier2 => 10,
            self::Tier3 => 15,
            self::Tier4 => 20,
            self::Tier5 => 30,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Tier1 => '0-4 Referrals (5%)',
            self::Tier2 => '5-10 Referrals (10%)',
            self::Tier3 => '11-20 Referrals (15%)',
            self::Tier4 => '21-29 Referrals (20%)',
            self::Tier5 => '30+ Referrals (30%)',
        };
    }
}

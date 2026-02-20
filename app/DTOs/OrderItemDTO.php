<?php

declare(strict_types=1);

namespace App\DTOs;

final readonly class OrderItemDTO
{
    public function __construct(
        public string $productSku,
        public string $productName,
        public float $unitPrice,
        public int $quantity,
        public float $lineTotal,
    ) {}
}

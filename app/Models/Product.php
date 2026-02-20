<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

final class Product extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'sku',
        'name',
        'price',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'price' => 'float',
        ];
    }

    /** @return BelongsToMany<Order, $this> */
    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class, 'order_items')
            ->withPivot('quantity');
    }
}

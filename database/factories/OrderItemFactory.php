<?php

namespace Database\Factories;

use App\Models\Commerce\Order;
use App\Models\Commerce\OrderItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderItemFactory extends Factory
{
    protected $model = OrderItem::class;

    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'purchasable_type' => App\Models\Catalog\Track::class,
            'purchasable_id' => App\Models\Catalog\Track::factory(),
            'quantity' => 1,
            'unit_price_minor' => fake()->numberBetween(0, 500000),
            'total_minor' => fake()->numberBetween(0, 500000),
            'metadata' => [],
        ];
    }
}

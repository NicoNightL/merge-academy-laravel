<?php

namespace Database\Factories;

use App\Models\Commerce\OrderItem;
use App\Models\Commerce\Order;
use App\Models\Catalog\Track;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderItemFactory extends Factory
{
    protected $model = OrderItem::class;

    public function definition(): array
    {
        $track = Track::factory()->create();
        
        return [
            'order_id' => Order::factory(),
            'purchasable_type' => Track::class,
            'purchasable_id' => $track->id,
            'quantity' => 1,
            'unit_price' => $track->price_minor ?? fake()->numberBetween(5000, 50000),
            'total_price' => $track->price_minor ?? fake()->numberBetween(5000, 50000),
            'meta' => [],
        ];
    }
}

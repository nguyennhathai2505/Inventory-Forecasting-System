<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->words(2, true),
            'category' => $this->faker->randomElement(['Điện tử', 'Thời trang', 'Gia dụng', 'Thực phẩm', 'Sách']),
            'current_stock' => $this->faker->numberBetween(50, 500),
            'min_stock_threshold' => $this->faker->numberBetween(5, 20),
        ];
    }
}
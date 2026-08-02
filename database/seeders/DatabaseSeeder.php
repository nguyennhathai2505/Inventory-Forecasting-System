<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\SaleTransaction;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $productNames = ['Áo thun', 'Quần jean', 'Giày thể thao', 'Túi xách', 'Đồng hồ'];
        $products = [];

        foreach ($productNames as $name) {
            $products[] = Product::create([
                'name' => $name,
                'category' => 'Thời trang',
                'current_stock' => rand(200, 800),
                'min_stock_threshold' => rand(5, 20),
            ]);
        }

        // Với mỗi sản phẩm, tạo 730 ngày (2 năm)
        foreach ($products as $product) {
            $totalDays = 730;
            $startDate = Carbon::now()->subDays($totalDays);

            for ($i = 0; $i < $totalDays; $i++) {
                $currentDate = $startDate->copy()->addDays($i);
                $dayOfWeek = $currentDate->dayOfWeek;
                $month = $currentDate->month;
                $year = $currentDate->year;

                $baseQuantity = rand(5, 15);

                if ($dayOfWeek == 0 || $dayOfWeek == 6) {
                    $baseQuantity *= 1.4;
                }

                if ($month == 11 || $month == 12) {
                    $baseQuantity *= 1.6;
                }

                // Xu hướng tăng trưởng (giả định năm 2024 là năm gốc)
                $yearsFromStart = $year - 2024;
                $baseQuantity *= (1 + ($yearsFromStart * 0.15));

                $finalQuantity = (int) round($baseQuantity + rand(-2, 4));
                if ($finalQuantity < 1) $finalQuantity = 1;

                SaleTransaction::create([
                    'product_id' => $product->id,
                    'quantity' => $finalQuantity,
                    'unit_price' => rand(100, 500),
                    'sale_date' => $currentDate->toDateString(),
                ]);
            }

            // Cập nhật tồn kho hiện tại
            $product->update(['current_stock' => rand(200, 800)]);
        }
    }
}
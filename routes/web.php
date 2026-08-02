<?php
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ForecastController;

use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
// API nhẹ lấy dữ liệu JSON cho biểu đồ (sẽ dùng cho AJAX)
Route::get('/api/products/{product}/sales', [ProductController::class, 'getSalesData']);
Route::post('/api/forecast', [ForecastController::class, 'predict'])->name('forecast.predict');


Route::get('/test', function () {
    return 'OK';
});
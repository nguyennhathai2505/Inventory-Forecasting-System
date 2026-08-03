# Inventory Forecast

Hệ thống này là một ứng dụng web quản lý tồn kho và dự báo doanh số bằng Laravel kết hợp với dịch vụ Python chạy mô hình Prophet. Ứng dụng cho phép xem danh sách sản phẩm, theo dõi lịch sử bán hàng và gửi yêu cầu dự báo bán hàng trong 30 ngày tới.

## Tóm tắt hệ thống

- Giao diện web dùng Laravel Blade + Bootstrap
- Biểu đồ lịch sử bán hàng bằng Chart.js
- Dịch vụ dự báo chạy bằng FastAPI + Prophet (Python)
- Dữ liệu lưu trong cơ sở dữ liệu và liên kết giữa sản phẩm và giao dịch bán hàng
- Hỗ trợ chạy local hoặc qua Docker Compose
- Tự động huấn luyện lại mô hình mỗi 5 ngày bằng scheduler để cập nhật dữ liệu mới nhất

## Công nghệ sử dụng

- Backend: PHP 8.2, Laravel 12
- Frontend: Blade, Bootstrap 5, Vite, Chart.js, Axios
- Machine Learning service: Python 3.10, FastAPI, Prophet, pandas, SQLAlchemy
- Database: MySQL (khuyến nghị qua Docker) hoặc SQLite cho môi trường phát triển đơn giản

## Cấu trúc thư mục chính

- app/: Controllers, Models
- routes/web.php: định nghĩa route web và API
- resources/views/: giao diện Blade
- database/migrations/: schema cho products và sale_transactions
- database/seeders/: dữ liệu mẫu cho sản phẩm và giao dịch
- python-service/: dịch vụ dự báo bằng Python
- docker-compose.yml: cấu hình chạy Laravel + Python + MySQL

## Chức năng chính

1. Dashboard tổng quan sản phẩm
   - Hiển thị danh sách sản phẩm và trạng thái tồn kho
2. Trang chi tiết sản phẩm
   - Vẽ biểu đồ lịch sử bán hàng trong 90 ngày gần nhất
   - Gọi dịch vụ dự báo cho 30 ngày tới
3. Dự báo doanh số
   - Gửi dữ liệu bán hàng cho Python service
   - Trả về dự báo và cảnh báo khi sản phẩm có thể hết hàng
4. Tự động huấn luyện lại model
   - Scheduler chạy định kỳ mỗi 5 ngày để đào tạo lại mô hình trên dữ liệu mới nhất
   - Giúp hệ thống dự báo luôn cập nhật và phản ánh xu hướng bán hàng gần đây hơn

## Yêu cầu môi trường

- PHP 8.2+
- Composer
- Node.js 18+
- Python 3.10+
- MySQL 8.0 (nếu chạy bằng Docker hoặc cấu hình riêng)

## Cài đặt local

### 1. Sao chép file môi trường

```bash
cp .env.example .env
```

### 2. Cài đặt phụ thuộc PHP và Node

```bash
composer install
npm install
```

### 3. Tạo key và chạy migration

```bash
php artisan key:generate
php artisan migrate --seed
```

### 4. Chạy dịch vụ Python

```bash
cd python-service
pip install -r requirements.txt
```

Sau đó chạy:

```bash
uvicorn main:app --host 0.0.0.0 --port 8001
```

### 5. Chạy ứng dụng Laravel

Ở terminal khác:

```bash
php artisan serve
npm run dev
```

Mở trình duyệt tại:

- http://localhost:8000
- Dịch vụ dự báo chạy tại http://localhost:8001

## Cài đặt bằng Docker Compose

Nếu muốn chạy toàn bộ hệ thống bằng Docker:

```bash
docker compose up --build
```

Docker Compose sẽ khởi động 3 service:

- laravel: ứng dụng web
- python: dịch vụ dự báo
- db: MySQL

## Biến môi trường quan trọng

Đối với dịch vụ Python, cần cấu hình các biến sau:

```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=root
DB_PASSWORD=your_password
```

## API chính

- GET /products: xem danh sách sản phẩm
- GET /products/{product}: trang chi tiết sản phẩm
- GET /api/products/{product}/sales: trả về dữ liệu lịch sử bán hàng dạng JSON
- POST /api/forecast: gọi dịch vụ dự báo cho một sản phẩm

## Kiểm thử

```bash
php artisan test
```

## Ghi chú

- Hệ thống hiện đang dùng kết nối tới dịch vụ dự báo qua endpoint http://localhost:8001/predict.
- Nếu dịch vụ Python không chạy, tính năng dự báo sẽ trả về lỗi kết nối.
- Dữ liệu mẫu được tạo bởi DatabaseSeeder để bạn có thể thử nghiệm ngay.
- Scheduler trong Python service sẽ tự động chạy và huấn luyện lại model mỗi 5 ngày để cập nhật dữ liệu mới nhất.


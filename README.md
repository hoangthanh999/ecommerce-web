# 🛍️ E-Commerce Website

> Một ứng dụng thương mại điện tử hiện đại được xây dựng với Laravel 12 và Tailwind CSS.
> 
> **Sinh viên:** Hoàng Thành Hồng | **MSSV:** 2123110285

---

## 📋 Mục Lục

- [Giới thiệu](#giới-thiệu)
- [Tính năng](#tính-năng)
- [Công nghệ sử dụng](#công-nghệ-sử-dụng)
- [Cài đặt](#cài-đặt)
- [Sử dụng](#sử-dụng)
- [Cấu trúc dự án](#cấu-trúc-dự-án)
- [Các mô hình dữ liệu](#các-mô-hình-dữ-liệu)
- [API Routes](#api-routes)

---

## 🎯 Giới thiệu

Đây là một ứng dụng thương mại điện tử đầy đủ quy mô nhỏ đến trung bình, cho phép:
- **Khách hàng** duyệt, tìm kiếm sản phẩm, thêm vào giỏ hàng và đặt hàng
- **Quản trị viên** quản lý sản phẩm, danh mục, thương hiệu, đơn hàng và khách hàng

---

## ✨ Tính Năng

### Phía Khách Hàng (Client)
- ✅ Duyệt danh sách sản phẩm theo danh mục
- ✅ Tìm kiếm sản phẩm nâng cao
- ✅ Xem chi tiết sản phẩm (bao gồm nhiều hình ảnh)
- ✅ Quản lý giỏ hàng (thêm, cập nhật, xóa sản phẩm)
- ✅ Thanh toán và đặt hàng
- ✅ Theo dõi lịch sử đơn hàng
- ✅ Hệ thống xác thực tài khoản (Đăng ký, Đăng nhập, Quên mật khẩu)

### Phía Quản Trị (Admin)
- ✅ Quản lý sản phẩm (CRUD)
- ✅ Quản lý danh mục sản phẩm
- ✅ Quản lý thương hiệu
- ✅ Quản lý khách hàng
- ✅ Quản lý đơn hàng
- ✅ Bảng điều khiển thống kê
- ✅ Quản lý người dùng hệ thống

---

## 🛠️ Công Nghệ Sử Dụng

| Lớp | Công Nghệ | Phiên bản |
|-----|-----------|---------|
| **Backend** | Laravel | 12.0+ |
| **Frontend** | Tailwind CSS | 4.0+ |
| **Build Tool** | Vite | 6.2+ |
| **Database** | SQLite/MySQL | - |
| **PHP** | PHP | 8.2+ |
| **Package Manager** | Composer | - |
| **Node Package Manager** | npm | - |

---

## 📦 Cài Đặt

### Yêu Cầu Tiên Quyết
- PHP >= 8.2
- Composer
- Node.js >= 16
- npm hoặc yarn

### Các Bước Cài Đặt

#### 1. Clone Repository
```bash
cd d:\cacprojectcuatoi\FinalAssignment_2123110285_HoangThanhHong
```

#### 2. Cài đặt PHP Dependencies
```bash
composer install
```

#### 3. Cài đặt Node Dependencies
```bash
npm install
```

#### 4. Sao chép File Cấu Hình
```bash
cp .env.example .env
```

#### 5. Tạo Application Key
```bash
php artisan key:generate
```

#### 6. Cấu Hình Database
Chỉnh sửa file `.env` với thông tin database của bạn:
```env
DB_CONNECTION=sqlite
# hoặc
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce_db
DB_USERNAME=root
DB_PASSWORD=
```

#### 7. Chạy Database Migrations
```bash
php artisan migrate
```

#### 8. Seed Dữ Liệu (Tùy chọn)
```bash
php artisan db:seed
```

---

## 🚀 Sử Dụng

### Chạy Ứng Dụng

#### Development Mode
```bash
php artisan serve
```
Truy cập: [http://localhost:8000](http://localhost:8000)

#### Chạy Vite Dev Server (để theo dõi thay đổi CSS/JS)
```bash
npm run dev
```

#### Production Build
```bash
npm run build
```

### Chạy Toàn Bộ Stack (Recommended)
```bash
composer run dev
```
Lệnh này sẽ chạy:
- PHP development server
- Queue listener
- Pail logs
- Vite dev server

### Chạy Tests
```bash
composer test
```

---

## 📁 Cấu Trúc Dự Án

```
.
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── admin/              # Controllers quản trị
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── Product2Controller.php
│   │   │   │   ├── Category2Controller.php
│   │   │   │   ├── Brand2Controller.php
│   │   │   │   ├── UserController.php
│   │   │   │   ├── CustomerController.php
│   │   │   │   └── OrderController.php
│   │   │   ├── Client/             # Controllers khách hàng
│   │   │   │   ├── HomeController.php
│   │   │   │   ├── ProductController.php
│   │   │   │   ├── ProductDetailController.php
│   │   │   │   ├── CategoryController.php
│   │   │   │   └── CartController.php
│   │   │   ├── ForgotPasswordController.php
│   │   │   └── ResetPasswordController.php
│   │   ├── Middleware/             # Middleware
│   │   └── Requests/               # Form Requests
│   │
│   ├── Models/                     # Eloquent Models
│   │   ├── User.php
│   │   ├── Product.php
│   │   ├── Category.php
│   │   ├── Brand.php
│   │   ├── Order.php
│   │   ├── OrderItem.php
│   │   ├── Customer.php
│   │   ├── ProductImg.php
│   │   └── Banner.php
│   │
│   └── Providers/                  # Service Providers
│       └── AppServiceProvider.php
│
├── database/
│   ├── migrations/                 # Database Migrations
│   ├── seeders/                    # Database Seeders
│   └── factories/                  # Model Factories
│
├── resources/
│   ├── views/                      # Blade Templates
│   ├── css/                        # Tailwind CSS
│   └── js/                         # JavaScript Files
│
├── routes/
│   ├── web.php                     # Web Routes
│   └── console.php                 # Console Routes
│
├── public/
│   ├── css/                        # Compiled CSS
│   ├── js/                         # Compiled JavaScript
│   ├── images/                     # Static Images
│   ├── uploads/                    # Upload Directory
│   └── index.php                   # Entry Point
│
├── config/                         # Configuration Files
├── bootstrap/                      # Bootstrap Files
├── storage/                        # Storage Directory
├── tests/                          # Test Files
├── vendor/                         # Dependencies
├── composer.json                   # PHP Dependencies
├── package.json                    # Node Dependencies
└── .env                           # Environment Variables
```

---

## 📊 Các Mô Hình Dữ Liệu

### User
```
- id (Primary Key)
- name
- email
- password
- email_verified_at
- timestamps
```

### Product
```
- id (Primary Key)
- proname (Product Name)
- price
- image
- description
- status
- brandid (FK - Brand)
- cateid (FK - Category)
- timestamps
```

### Category
```
- cateid (Primary Key)
- catename
- timestamps
```

### Brand
```
- id (Primary Key)
- brandname
- timestamps
```

### Order
```
- id (Primary Key)
- customer_id (FK - Customer)
- total_price
- status
- timestamps
```

### OrderItem
```
- id (Primary Key)
- order_id (FK - Order)
- product_id (FK - Product)
- quantity
- price
- timestamps
```

### Customer
```
- id (Primary Key)
- name
- email
- phone
- address
- timestamps
```

### ProductImg
```
- id (Primary Key)
- product_id (FK - Product)
- image_url
- timestamps
```

### Banner
```
- id (Primary Key)
- title
- image
- link (Optional)
- timestamps
```

---

## 🛣️ API Routes

### Trang Chủ
```
GET  /                    # Trang chủ
GET  /site               # Trang chủ (alias)
```

### Sản Phẩm
```
GET  /search             # Tìm kiếm sản phẩm
GET  /product/{id}       # Chi tiết sản phẩm
GET  /category/{id}      # Sản phẩm theo danh mục
```

### Giỏ Hàng
```
GET  /cart               # Xem giỏ hàng
POST /cart/add/{id}      # Thêm sản phẩm vào giỏ
POST /cart/update/{id}   # Cập nhật số lượng
POST /cart/remove/{id}   # Xóa sản phẩm khỏi giỏ
```

### Thanh Toán
```
GET  /checkout           # Form thanh toán
POST /checkout           # Xử lý thanh toán
```

### Xác Thực
```
GET  /admin/login        # Form đăng nhập admin
POST /admin/login        # Xử lý đăng nhập
POST /admin/logout       # Đăng xuất
GET  /forgot-password    # Form quên mật khẩu
POST /reset-password     # Đặt lại mật khẩu
```

### Quản Trị (Yêu cầu đăng nhập)
```
GET  /admin/dashboard    # Bảng điều khiển
# Các route quản lý khác...
```

---

## 📝 Ghi Chú

- Ứng dụng sử dụng session-based authentication
- Giỏ hàng được lưu trữ trong session
- Hình ảnh được upload vào thư mục `public/uploads/`
- Tailwind CSS được compile qua Vite

---

## 📄 License

MIT License - xem file LICENSE để chi tiết

---

**Được tạo bởi:** Hoàng Thành Hồng (2123110285)

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

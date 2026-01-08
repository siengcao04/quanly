# 🎯 HỆ THỐNG QUẢN LÝ SẢN PHẨM

Dự án quản lý sản phẩm được xây dựng bằng **Laravel 12** và **Bootstrap 5**, với đầy đủ chức năng CRUD, phân quyền và quản lý kho hàng.

## 📋 Tính Năng Chính

### 👤 Người Dùng (User)
- ✅ Đăng ký / Đăng nhập / Đăng xuất
- ✅ Xem danh sách sản phẩm với phân trang
- ✅ Tìm kiếm sản phẩm theo tên
- ✅ Lọc theo danh mục
- ✅ Sắp xếp theo giá (tăng/giảm)
- ✅ Xem chi tiết sản phẩm
- ✅ Xem sản phẩm liên quan

### 👨‍💼 Quản Trị Viên (Admin)
- ✅ Dashboard với thống kê tổng quan
- ✅ Quản lý Danh mục (CRUD)
- ✅ Quản lý Đơn vị tính (CRUD)
- ✅ Quản lý Sản phẩm (CRUD + Soft Delete)
- ✅ Upload hình ảnh sản phẩm
- ✅ Khôi phục & xóa vĩnh viễn sản phẩm
- ✅ Cảnh báo sản phẩm sắp hết hàng
- ✅ Tự động lưu lịch sử kho hàng

## 🛠️ Công Nghệ Sử Dụng

- **Backend**: Laravel 12.x
- **Frontend**: Blade Template + Bootstrap 5.3
- **Database**: MySQL
- **Icons**: Bootstrap Icons
- **PHP**: 8.2+

## 📦 Cài Đặt

### 1. Yêu Cầu Hệ Thống
- PHP >= 8.2
- Composer
- MySQL
- XAMPP hoặc Laravel Valet

### 2. Clone Dự Án
```bash
cd c:\xampp\htdocs\test
git clone [repository-url] quanly
cd quanly
```

### 3. Cài Đặt Dependencies
```bash
composer install
```

### 4. Cấu Hình Environment
```bash
# Copy file .env.example (nếu chưa có .env)
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 5. Cấu Hình Database
Mở file `.env` và cập nhật:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quanly
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Tạo Database
```bash
# Tạo database bằng MySQL
mysql -u root -e "CREATE DATABASE quanly CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"

# Hoặc sử dụng phpMyAdmin
```

### 7. Chạy Migration & Seeder
```bash
# Chạy migrations và seeders
php artisan migrate:fresh --seed
```

### 8. Tạo Symbolic Link cho Storage
```bash
php artisan storage:link
```

### 9. Khởi Động Server
```bash
php artisan serve
```

Truy cập: **http://localhost:8000**

## 🔐 Tài Khoản Test

### Admin
- **Email**: admin@gmail.com
- **Password**: 123456

### User
- **Email**: user@gmail.com
- **Password**: 123456

## 📁 Cấu Trúc Database

### Bảng `users`
| Cột | Kiểu | Mô tả |
|-----|------|-------|
| id | bigint | Primary key |
| name | varchar(255) | Tên người dùng |
| email | varchar(255) | Email (unique) |
| password | varchar(255) | Mật khẩu (hashed) |
| role | enum('admin','user') | Vai trò |
| avatar | varchar(255) | Đường dẫn avatar |
| is_active | boolean | Trạng thái kích hoạt |

### Bảng `categories`
| Cột | Kiểu | Mô tả |
|-----|------|-------|
| id | bigint | Primary key |
| name | varchar(255) | Tên danh mục |
| slug | varchar(255) | Slug (unique) |
| description | text | Mô tả |

### Bảng `units`
| Cột | Kiểu | Mô tả |
|-----|------|-------|
| id | bigint | Primary key |
| name | varchar(255) | Tên đơn vị |
| symbol | varchar(50) | Ký hiệu |

### Bảng `products`
| Cột | Kiểu | Mô tả |
|-----|------|-------|
| id | bigint | Primary key |
| name | varchar(255) | Tên sản phẩm |
| slug | varchar(255) | Slug (unique) |
| description | text | Mô tả |
| price | decimal(15,2) | Giá |
| quantity | integer | Số lượng |
| image | varchar(255) | Đường dẫn hình ảnh |
| category_id | bigint | Foreign key (categories) |
| unit_id | bigint | Foreign key (units) |
| deleted_at | timestamp | Soft delete |

### Bảng `inventory_histories`
| Cột | Kiểu | Mô tả |
|-----|------|-------|
| id | bigint | Primary key |
| product_id | bigint | Foreign key (products) |
| user_id | bigint | Foreign key (users) |
| type | enum | nhập/xuất/điều chỉnh |
| quantity | integer | Số lượng thay đổi |
| quantity_before | integer | Số lượng trước |
| quantity_after | integer | Số lượng sau |
| note | text | Ghi chú |

## 🎨 Giao Diện

### Admin Dashboard
- Sidebar với menu điều hướng
- Cards thống kê tổng quan
- Bảng cảnh báo sản phẩm sắp hết
- Tables với pagination
- Forms với validation

### User Dashboard
- Navbar responsive
- Grid sản phẩm với cards
- Filter & Search bar
- Product detail page
- Related products

## 🔒 Bảo Mật

- ✅ Password hashing với bcrypt
- ✅ CSRF protection
- ✅ Middleware phân quyền
- ✅ Route protection
- ✅ File upload validation
- ✅ SQL injection prevention (Eloquent ORM)
- ✅ XSS protection (Blade escaping)

## 📝 Validation

Tất cả validation được hiển thị bằng **tiếng Việt**:
- ✅ Required fields
- ✅ Email format
- ✅ Unique constraints
- ✅ File type & size
- ✅ Numeric ranges
- ✅ Custom error messages

## 🚀 Tính Năng Nổi Bật

### 1. Soft Delete
Sản phẩm bị xóa sẽ vào thùng rác và có thể:
- Khôi phục lại
- Xóa vĩnh viễn

### 2. Auto Slug
Tự động tạo slug từ tên (hỗ trợ tiếng Việt có dấu)

### 3. Image Management
- Upload với preview
- Validation: type, size (max 2MB)
- Tự động xóa ảnh cũ khi cập nhật
- Lưu tại `storage/app/public/products/`

### 4. Inventory Tracking
Tự động lưu lịch sử khi:
- Thêm sản phẩm mới
- Cập nhật số lượng
- Ghi rõ người thực hiện

### 5. Low Stock Alert
Dashboard admin hiển thị cảnh báo sản phẩm có số lượng < 5

## 📚 Tài Liệu

Chi tiết về tiến độ và cấu trúc dự án: [.docs/PROGRESS.md](.docs/PROGRESS.md)

## 🔄 Routes

### Public Routes
- `GET /` - Trang chủ (redirect theo role)
- `GET /login` - Đăng nhập
- `POST /login` - Xử lý đăng nhập
- `GET /register` - Đăng ký
- `POST /register` - Xử lý đăng ký
- `POST /logout` - Đăng xuất

### Admin Routes (prefix: `/admin`)
- `GET /dashboard` - Dashboard
- `resource /categories` - CRUD Danh mục
- `resource /units` - CRUD Đơn vị
- `resource /products` - CRUD Sản phẩm
- `GET /products-trashed` - Sản phẩm đã xóa
- `POST /products/{id}/restore` - Khôi phục
- `DELETE /products/{id}/force-delete` - Xóa vĩnh viễn

### User Routes (prefix: `/user`)
- `GET /dashboard` - Danh sách sản phẩm
- `GET /products/{product}` - Chi tiết sản phẩm

## 🐛 Debug

Nếu gặp lỗi, kiểm tra:

1. **Storage permission**
   ```bash
   chmod -R 775 storage bootstrap/cache
   ```

2. **Clear cache**
   ```bash
   php artisan cache:clear
   php artisan config:clear
   php artisan view:clear
   ```

3. **Recreate database**
   ```bash
   php artisan migrate:fresh --seed
   ```

## 📞 Hỗ Trợ

Nếu có vấn đề, vui lòng:
1. Kiểm tra log: `storage/logs/laravel.log`
2. Xem tài liệu: `.docs/PROGRESS.md`
3. Kiểm tra requirements: PHP 8.2+, MySQL

## 📄 License

Dự án mã nguồn mở cho mục đích học tập.

---

**Developed with ❤️ using Laravel & Bootstrap**

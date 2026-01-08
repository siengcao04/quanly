

# ⭐ **I. CHỨC NĂNG NGƯỜI DÙNG (USER)**

## **1. Đăng ký / Đăng nhập / Đăng xuất**

* Đăng ký tài khoản (name, email, password).
* Đăng nhập bằng email + mật khẩu.
* Quên mật khẩu (reset password qua email).
* Đăng xuất.

---

## **2. Dashboard dành cho User**

* Hiển thị danh sách sản phẩm mà Admin đăng.
* Xem thông tin chi tiết sản phẩm.
* Tìm kiếm sản phẩm theo tên.
* Lọc sản phẩm theo danh mục.
* Sắp xếp theo giá tăng/giảm.

---

## **3. Xem chi tiết sản phẩm**

* Xem hình ảnh sản phẩm.
* Xem thông tin: tên, mô tả, giá, số lượng tồn, danh mục.

---

## **4. Hồ sơ cá nhân**

* Cập nhật thông tin cá nhân: tên, avatar, email (không bắt buộc), password.

---

# ⭐ **II. CHỨC NĂNG QUẢN TRỊ (ADMIN)**

(Admin có toàn quyền, User không được truy cập trang admin)

---

## **1. Quản lý tài khoản người dùng**

* Danh sách tài khoản User.
* Khóa / mở khóa tài khoản.
* Gán vai trò (Admin / User).
* Xóa tài khoản người dùng.

---

## **2. Quản lý danh mục sản phẩm (Category)**

* Thêm danh mục mới.
* Sửa thông tin danh mục.
* Xóa danh mục.
* Kiểm tra xem danh mục có sản phẩm không trước khi xóa.

---

## **3. Quản lý sản phẩm (Product)**

### 🚀 CRUD đầy đủ:

* Thêm sản phẩm:

  * tên sản phẩm
  * mô tả
  * giá
  * số lượng trong kho
  * hình ảnh (upload)
  * danh mục
* Sửa sản phẩm
* Xóa sản phẩm
* Khôi phục sản phẩm đã xóa (Soft Delete)
* Xóa vĩnh viễn (Force Delete)

### ⭐ Tính năng nâng cao (tuỳ chọn)

* Nhiều hình ảnh cho 1 sản phẩm (gallery).
* Tự động tạo slug từ tên.
* Validate nâng cao (file ảnh, giới hạn số lượng, giá phải > 0…).

---

## **4. Quản lý đơn vị tính**

* Thêm / sửa / xoá đơn vị (ví dụ: cái, hộp, bộ...).

---

## **5. Quản lý kho hàng**

* Cập nhật số lượng khi Admin thêm mới / chỉnh sửa.
* Lịch sử nhập – xuất.
* Cảnh báo sản phẩm sắp hết (số lượng < 5).

---

## **6. Thống kê – báo cáo (Dashboard của Admin)**

* Tổng số sản phẩm.
* Tổng số danh mục.
* Sản phẩm còn nhiều – còn ít.
* Số lượng người dùng theo từng vai trò.


---

## **7. Phân quyền (Role & Permission)**

### ✔ Admin:

* Truy cập trang quản trị.
* CRUD sản phẩm.
* CRUD danh mục.
* CRUD tài khoản.
* Xem thống kê.

### ✔ User:

* Chỉ xem danh sách sản phẩm.
* Không truy cập trang quản trị.

### ⭐ Framework hỗ trợ:

* Laravel Middleware
* Hoặc Laravel Permission (spatie/laravel-permission)

---

# ⭐ **III. CHỨC NĂNG HỆ THỐNG**

## **1. Gửi email thông báo (optional)**

* Email xác nhận khi đăng ký tài khoản.
* Email khi bị Admin khóa tài khoản.

## **2. Upload hình ảnh**

* Lưu ảnh vào storage/public hoặc Cloud.
* Tạo phiên bản nhỏ.

## **3. Tìm kiếm – Lọc – Sắp xếp**

* Tìm kiếm theo tên.
* Lọc theo danh mục.
* Sắp xếp sản phẩm theo:

  * giá tăng
  * giá giảm
  * số lượng

## **4. Phân trang**

* Mặc định 10 sản phẩm/trang.
* Điều chỉnh tùy nhu cầu.

---

# ⭐ **IV. CHỨC NĂNG NÂNG CAO (Gợi ý nếu muốn mở rộng)**

* API RESTful cho sản phẩm & danh mục.
* Đăng nhập bằng JWT (kết nối mobile app).
* Giao diện Admin bằng Laravel Breeze + Tailwind hoặc AdminLTE.


# quy tắc
- Luôn phản hồi bằng tiếng Việt.
- Luôn tuân theo danh sách chức năng đã liệt kê ở trên.
- Sử dụng tiếng Việt có dấu cho tất cả các thông báo, lỗi, giao diện người dùng.
- Không dùng NodeJS.
- Không cần unit test.
- Dự án sử dụng hướng tiếp cận Code-First.
- Sử dụng bootstrap5 cho giao diện admin.
- Tất cả các file hướng dẫn .md được đặt ở thư mục '.docs' trong dự án.
- Luôn kiểm tra lại tên model, tên bảng, tên cột, tên biến, tên route đã có trong dự án hay chưa sau khi hoàn thành chức năng.

#  Technical Stack

- Backend: Laravel 12.x , PHP 8.2
- Frontend: Blade Template + Bootstrap 5.3
- database: MySQL

# Tài liệu
- https://laravel.com/docs/12.x
- https://getbootstrap.com/docs/5.3/getting-started/introduction/

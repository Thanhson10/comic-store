# Comic Store Website
Website bán truyện tranh trực tuyến cho phép người dùng xem và mua truyện.
Hệ thống bao gồm giao diện người dùng và trang quản trị dành cho admin.

## Công nghệ sử dụng

Backend
- PHP

Frontend
- HTML
- CSS
- JavaScript
- Bootstrap

Database
-MySQL

Tools
- Git
- GitHub

## Chức năng chính
Người dùng

- Xem danh sách truyện
- Xem chi tiết truyện
- Tìm kiếm truyện
- Thêm truyện vào giỏ hàng
- Đặt hàng

Admin

- Quản lý truyện (CRUD)
- Quản lý danh mục
- Quản lý người dùng
- Quản lý đơn hàng
- Dashboard quản trị

## Hình ảnh hệ thống

### Trang chủ
![Home](images/home.png)

### Trang chi tiết truyện
![Detail](images/detail.png)

### Tài khoản người dùng
![Users](images/users.png)

### Dashboard Admin
![Admin](images/admin.png)

## Cài đặt project

Clone project: git clone https://github.com/Thanhson10/comic-store.git

Cài thư viện: composer install

Tạo file môi trường: cp .env.example .env

Generate key: php artisan key:generate

Chạy migration: php artisan migrate

Hoặc dùng MySQL import file bantruyen.sql

Chạy project: php artisan serve

## Tác giả

Nguyễn Hùng Thanh Sơn

Sinh viên ngành Công nghệ Thông tin
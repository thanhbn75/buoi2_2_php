Họ tên: Vũ Minh Thành
MSV: 23810310236
# Lab 3: PHP Form & MySQL (PDO) & Session

Dự án thực hành kết nối cơ sở dữ liệu và quản lý tài khoản người dùng.

## Chức năng

- Kết nối Database an toàn bằng *PDO*.
- Thêm user mới, đăng nhập và đăng xuất trang quản trị.
- Hiển thị giỏ hàng đơn giản bằng mảng trong session.

## Cài đặt

1. Import database buoi2_2_php từ câu lệnh SQL trong yêu cầu bài tập.
2. Copy thư mục vào htdocs.
3. Truy cập localhost/buoi2_2_php/register.php để đăng ký.
4. Truy cập localhost/buoi2_2_php/login.php để đăng nhập.
5. Truy cập localhost/buoi2_2_php/cart.php để sử dụng giỏ hàng.

lệnh sql:
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

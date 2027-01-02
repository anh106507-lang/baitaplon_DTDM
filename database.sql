-- 1. Bảng lưu danh sách các tiệm (mỗi tiệm là 1 tenant riêng biệt)
CREATE TABLE IF NOT EXISTS shops (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_name VARCHAR(150) NOT NULL,
    address VARCHAR(255),
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Bảng lưu tài khoản (Super Admin, Admin con của từng tiệm, Khách hàng)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NULL, -- NULL đối với super_admin, có giá trị đối với admin con & khách
    role ENUM('super_admin', 'shop_admin', 'user') DEFAULT 'user',
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE SET NULL
);

-- 3. Bảng lưu lịch hẹn gắn với cả tiệm (shop_id) và khách hàng (user_id)
CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    user_id INT NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    service_name VARCHAR(150) NOT NULL,
    booking_date DATE NOT NULL,
    booking_time TIME NOT NULL,
    status VARCHAR(50) DEFAULT 'Xác nhận',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
-- 1. Thêm thông tin Quán 1
INSERT INTO shops (shop_name, address, phone)
VALUES ('Honey Nail - Co so 1 (Ha Noi)', '123 Cau Giay, Ha Noi', '0901111111');

-- 2. Thêm tài khoản quản lý quán và 1 khách hàng của Quán 1
-- (Giả sử id của quán vừa tạo là 1)
INSERT INTO users (shop_id, role, full_name, email, phone, password)
VALUES
(1, 'shop_admin', 'Nguyen Thi Admin 1', 'admin1@honeynail.vn', '0901111111', '123456'),
(1, 'user', 'Tran Mai Linh', 'linh.tran@gmail.com', '0987654321', '123456');

-- 3. Thêm 2 lịch hẹn của khách tại Quán 1
-- (shop_id = 1, user_id = 2 là khách Tran Mai Linh)
INSERT INTO bookings (shop_id, user_id, customer_name, phone, service_name, booking_date, booking_time, status)
VALUES
(1, 2, 'Tran Mai Linh', '0987654321', 'Son gel + Ve mong nghe thuat', '2027-01-05', '14:00:00', 'Xác nhận'),
(1, 2, 'Tran Mai Linh', '0987654321', 'Cat da + Duong mong', '2027-01-10', '10:30:00', 'Chờ xử lý');

USE restaurant_db;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255),
    role ENUM('admin','staff','client')
);

CREATE TABLE danh_muc_mon (
    danh_muc_id INT AUTO_INCREMENT PRIMARY KEY,
    ten_danh_muc VARCHAR(100)
);

CREATE TABLE mon_an (
    mon_an_id INT AUTO_INCREMENT PRIMARY KEY,
    ten_mon VARCHAR(100),
    gia DECIMAL(10,2),
    mo_ta TEXT,
    danh_muc_id INT,
    anh VARCHAR(255),
    FOREIGN KEY (danh_muc_id) REFERENCES danh_muc_mon(danh_muc_id)
);

CREATE TABLE don_hang (
    don_hang_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    ngay_dat DATETIME DEFAULT CURRENT_TIMESTAMP,
    trang_thai ENUM('dang_lam','hoan_thanh') DEFAULT 'dang_lam',
    tong_tien DECIMAL(10,2),
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

<?php
require_once "config/db.php";

$p = password_hash("123", PASSWORD_DEFAULT);

$sql = "INSERT INTO users (username, password, role) VALUES
('admin', '$p', 'admin'),
('staff1', '$p', 'staff'),
('client1', '$p', 'client')";

if ($conn->query($sql)) {
    echo "Tao user thanh cong";
} else {
    echo "Loi: " . $conn->error;
}


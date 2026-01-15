<?php
$conn = new mysqli("localhost", "phpuser", "123456", "restaurant_db");
if ($conn->connect_error) {
    die("Lỗi kết nối CSDL");
}
session_start();

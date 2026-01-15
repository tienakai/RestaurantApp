<?php
require_once "../config/db.php";
if ($_SESSION['role'] != 'admin') die("Access denied");
?>
<h2>Admin</h2>
<p>CRUD users, món ăn, danh mục</p>
<p>Xem toàn bộ đơn hàng</p>
<a href="../public/logout.php">Logout</a>

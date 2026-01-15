<?php
require_once "../config/db.php";
if ($_SESSION['role'] != 'staff') die("Access denied");
?>
<h2>Staff</h2>
<p>Xem món ăn</p>
<p>Cập nhật trạng thái đơn hàng</p>
<a href="../public/logout.php">Logout</a>

<?php
require_once "../config/db.php";
if ($_SESSION['role'] != 'client') die("Access denied");
?>
<h2>Khách hàng</h2>
<p>Xem menu</p>
<p>Tạo đơn hàng</p>
<a href="../public/logout.php">Logout</a>

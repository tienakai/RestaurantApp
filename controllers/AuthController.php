<?php
require_once "../config/db.php";
require_once "../models/User.php";

$user = User::login($conn, $_POST['username']);

if ($user && password_verify($_POST['password'], $user['password'])) {
    $_SESSION['role'] = $user['role'];
    $_SESSION['user_id'] = $user['user_id'];

    if ($user['role'] == 'admin')
        header("Location: ../views/admin.php");
    elseif ($user['role'] == 'staff')
        header("Location: ../views/staff.php");
    else
        header("Location: ../views/client.php");
} else {
    echo "Sai tài khoản hoặc mật khẩu";
}

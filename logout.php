<?php
session_start(); // Bắt đầu session

// Hủy session khi người dùng đăng xuất
session_unset(); // Xóa tất cả session variables
session_destroy(); // Hủy session

// Chuyển hướng về trang index.php
header('Location: index.php');
exit();
?>

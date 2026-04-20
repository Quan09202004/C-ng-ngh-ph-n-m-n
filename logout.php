<?php
session_start(); // Bắt đầu session để có thể truy cập vào session hiện tại

// Xóa tất cả các biến session
$_SESSION = array();

// Hủy hoàn toàn session trên server
session_destroy();

// Chuyển hướng người dùng về trang chủ
header("Location: index.php");
exit();
?>
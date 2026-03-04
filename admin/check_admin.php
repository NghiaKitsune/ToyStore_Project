<?php
// admin/check_admin.php
session_start();

// 1. Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php?page=login");
    exit();
}

// 2. Kiểm tra quyền Admin (Quan trọng nhất)
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    die("<h1>403 - Forbidden</h1><p>Bạn không có quyền truy cập trang này!</p><a href='../index.php'>Về trang chủ</a>");
}

require_once '../config/database.php';
require_once '../includes/functions.php';
?>
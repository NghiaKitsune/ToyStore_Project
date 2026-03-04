<?php
// auth/logout.php
session_start();
require_once '../includes/functions.php';

// Xóa hết session
session_unset();
session_destroy();

// Quay về trang chủ
redirect('../index.php');
?>
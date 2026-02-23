<?php
session_start();

/* Chặn truy cập trái phép */
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>

<h2>Xin chào: <?php echo $_SESSION['username']; ?></h2>
<p>Vai trò: <?php echo $_SESSION['role']; ?></p>

<a href="logout.php">Đăng xuất</a>
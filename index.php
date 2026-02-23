<?php
session_start();

/* Nếu đã đăng nhập thì không cho quay lại login */
if (isset($_SESSION['username'])) {
    header("Location: home.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>
</head>
<body>

<h2>Đăng nhập hệ thống</h2>

<!-- HIỂN THỊ LỖI -->
<?php
if (isset($_GET['error'])) {
    echo "<p style='color:red'>❌ Sai tài khoản hoặc mật khẩu</p>";
}
?>

<form action="login.php" method="post">
    <select name="role">
        <option value="student">Sinh viên</option>
        <option value="teacher">Giáo viên</option>
    </select><br><br>

    <input type="text" name="username" placeholder="Tên đăng nhập" required><br><br>
    <input type="password" name="password" placeholder="Mật khẩu" required><br><br>

    <button type="submit">Đăng nhập</button>
</form>

<p>
    Chưa có tài khoản?
    <a href="register.php">Đăng ký</a>
</p>

</body>
</html>
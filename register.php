<?php
$conn = mysqli_connect("localhost", "root", "", "class_management");
if (!$conn) {
    die("Kết nối thất bại");
}

$message = "";

// XỬ LÝ KHI SUBMIT FORM
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $role = $_POST['role'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $email = $_POST['email'] ?? '';

    if ($role == '' || $username == '' || $password == '' || $email == '') {
        $message = "❌ Vui lòng nhập đầy đủ thông tin";
    } else {
        $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
        if (mysqli_num_rows($check) > 0) {
            $message = "❌ Tên đăng nhập đã tồn tại";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (role, username, password, email)
                    VALUES ('$role', '$username', '$hashed', '$email')";
            if (mysqli_query($conn, $sql)) {
                $message = "✅ Đăng ký thành công! <a href='index.php'>Đăng nhập</a>";
            } else {
                $message = "❌ Lỗi đăng ký";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký</title>
</head>
<body>

<h2>📝 Đăng ký tài khoản</h2>

<?php
if ($message != "") {
    echo "<p>$message</p>";
}
?>

<form method="post">
    <input type="text" name="username" placeholder="Tên đăng nhập" required><br><br>
    <input type="password" name="password" placeholder="Mật khẩu" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>

    <select name="role" required>
        <option value="">-- Chọn vai trò --</option>
        <option value="student">Sinh viên</option>
        <option value="teacher">Giáo viên</option>
    </select><br><br>

    <button type="submit">Đăng ký</button>
</form>

<p><a href="index.php">⬅ Quay lại đăng nhập</a></p>

</body>
</html
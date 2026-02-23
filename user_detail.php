<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "class_management");

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

if (!isset($_GET['id'])) {
    echo "Không tìm thấy người dùng";
    exit();
}

$id = intval($_GET['id']);

$sql = "SELECT id, username, fullname, email, phone, role FROM users WHERE id = $id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "Người dùng không tồn tại";
    exit();
}

$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chi tiết người dùng</title>
</head>
<body>

<h2>Thông tin chi tiết</h2>

<p><strong>Họ và tên:</strong> <?= htmlspecialchars($user['fullname']) ?></p>
<p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
<p><strong>Số điện thoại:</strong> <?= htmlspecialchars($user['phone']) ?></p>
<p><strong>Vai trò:</strong> <?= ($user['role'] == 'teacher') ? 'Giáo viên' : 'Sinh viên' ?></p>

<?php
// Hiển thị username nếu:
// 1. Giáo viên
// 2. Hoặc là chính mình
if ($_SESSION['role'] == 'teacher' || $_SESSION['user_id'] == $user['id']) {
    echo "<p><strong>Tên đăng nhập:</strong> " . htmlspecialchars($user['username']) . "</p>";
}
?>

<br>
<a href="user_list.php">⬅ Quay lại</a>

</body>
</html>

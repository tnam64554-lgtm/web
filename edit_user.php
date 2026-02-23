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

// Lấy thông tin user
$sql = "SELECT * FROM users WHERE id = $id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "Người dùng không tồn tại";
    exit();
}

$user = mysqli_fetch_assoc($result);

// 🔐 Kiểm tra quyền sửa
if ($_SESSION['role'] != 'teacher' && $_SESSION['user_id'] != $id) {
    echo "Bạn không có quyền chỉnh sửa người dùng này";
    exit();
}

// Xử lý khi submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    // Nếu là giáo viên → được sửa fullname
    if ($_SESSION['role'] == 'teacher') {
        $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
        $update = "UPDATE users 
                   SET fullname='$fullname', email='$email', phone='$phone' 
                   WHERE id=$id";
    } else {
        // Sinh viên → không sửa fullname
        $update = "UPDATE users 
                   SET email='$email', phone='$phone' 
                   WHERE id=$id";
    }

    mysqli_query($conn, $update);
    echo "<p style='color:green'>Cập nhật thành công!</p>";

    // Load lại dữ liệu mới
    $result = mysqli_query($conn, "SELECT * FROM users WHERE id = $id");
    $user = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Chỉnh sửa người dùng</title>
</head>
<body>

<h2>Chỉnh sửa thông tin</h2>

<form method="POST">

    <label>Username:</label><br>
    <input type="text" value="<?= htmlspecialchars($user['username']) ?>" disabled><br><br>

    <label>Họ và tên:</label><br>
    <?php if ($_SESSION['role'] == 'teacher'): ?>
        <input type="text" name="fullname" 
               value="<?= htmlspecialchars($user['fullname']) ?>" required>
    <?php else: ?>
        <input type="text" 
               value="<?= htmlspecialchars($user['fullname']) ?>" disabled>
    <?php endif; ?>
    <br><br>

    <label>Email:</label><br>
    <input type="email" name="email" 
           value="<?= htmlspecialchars($user['email']) ?>" required><br><br>

    <label>Số điện thoại:</label><br>
    <input type="text" name="phone" 
           value="<?= htmlspecialchars($user['phone']) ?>" required><br><br>

    <button type="submit">Cập nhật</button>

</form>

<br>
<a href="user_list.php">⬅ Quay lại</a>

</body>
</html>
<?php
session_start();
// Kết nối database
$conn = mysqli_connect("localhost", "root", "", "class_management");

// Kiểm tra đăng nhập (Chặn truy cập trái phép)
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

// Truy vấn lấy danh sách người dùng (Chỉ lấy các trường được phép hiển thị)
$sql = "SELECT id, fullname, email, phone, role FROM users";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách người dùng</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f4f4f4; }
        .btn { padding: 5px 10px; text-decoration: none; border-radius: 3px; }
        .btn-edit { background-color: #ffc107; color: black; }
    </style>
</head>
<body>
    <h2>Danh sách người dùng trên hệ thống</h2>
    <p>Xin chào, <?php echo $_SESSION['username']; ?> (<?php echo $_SESSION['role']; ?>)</p>
    <a href="home.php">Quay lại trang chủ</a>

    <table>
        <tr>
            <th>Họ và Tên</th>
            <th>Email</th>
            <th>Số điện thoại</th>
            <th>Vai trò</th>
            <th>Thao tác</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $row['fullname']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo ($row['role'] == 'teacher') ? 'Giáo viên' : 'Sinh viên'; ?></td>
            <td>
                <?php if ($_SESSION['role'] == 'teacher' || $_SESSION['username'] == $row['username']): ?>
                    <a href="edit_user.php?id=<?php echo $row['id']; ?>" class="btn btn-edit">Chỉnh sửa</a>
                <?php endif; ?>
                <a href="user_detail.php?id=<?php echo $row['id']; ?>" class="btn">Xem chi tiết</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
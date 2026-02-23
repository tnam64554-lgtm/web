<?php
session_start();

/* Chống cache */
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");

/* Chưa login hoặc sai role */
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'student') {
    header("Location: index.php");
    exit();
}

/* Kết nối database */
require_once "database.php";
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang Sinh viên</title>

    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
        }
        .container {
            width: 800px;
            margin: 60px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
        }
        ul li {
            margin: 10px 0;
        }
        a {
            text-decoration: none;
        }
        .logout {
            display: inline-block;
            margin-top: 20px;
            background: red;
            color: white;
            padding: 10px;
            border-radius: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        th {
            background-color: #f4f4f4;
        }
    </style>
</head>

<body>
<div class="container">
    <h2>Xin chào Sinh viên 👋</h2>
    <p>Tài khoản: <b><?php echo htmlspecialchars($_SESSION['username']); ?></b></p>

    <!-- DASHBOARD -->
    <ul>
        <li><a href="assignments.php">📘 Xem danh sách bài tập</a></li>
    </ul>

    <hr>

    <h3>👥 Danh sách lớp</h3>

    <?php
    // SỬA LẠI SQL CHO ĐÚNG DATABASE
    $sql = "SELECT username, email, role FROM users";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        echo "<table>";
        echo "<tr>
                <th>Tên đăng nhập</th>
                <th>Email</th>
                <th>Vai trò</th>
              </tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['username']) . "</td>";
            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
            echo "<td>" . ($row['role'] == 'teacher' ? 'Giáo viên' : 'Sinh viên') . "</td>";
            echo "</tr>";
        }

        echo "</table>";
    } else {
        echo "Chưa có thành viên nào.";
    }
    ?>

    <a class="logout" href="logout.php">Đăng xuất</a>
</div>
</body>
</html>

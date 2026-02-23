
<?php
session_start();

// Chống cache
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");

// Chưa đăng nhập hoặc không phải teacher → về login
if (!isset($_SESSION['username']) || $_SESSION['role'] != 'teacher') {
    header("Location: index.html");
    exit();
}

// Kết nối database
require_once "database.php";
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang Giáo viên</title>

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Roboto', Arial, sans-serif;
            background: #eef2f7;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 800px;
            margin: 60px auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        h2 {
            color: #28a745;
        }

        ul li {
            margin-bottom: 10px;
        }

        a.logout {
            display: inline-block;
            margin-top: 20px;
            background: #dc3545;
            color: white;
            padding: 10px 15px;
            border-radius: 4px;
            text-decoration: none;
        }

        a.logout:hover {
            background: #b52a37;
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
        <h2>Xin chào Giáo viên 👋</h2>
        <p>Tài khoản: <b><?php echo htmlspecialchars($_SESSION['username']); ?></b></p>

        <ul>
            <li>📤 <a href="add_assignment.php">Đăng bài tập</a></li>
            <li>📂 <a href="manage_assignments.php">Quản lý bài tập</a></li>
            <li>📊 <a href="view_submissions.php">Xem bài sinh viên nộp</a></li>
        </ul>

        <hr>

        <h3>👥 Danh sách sinh viên</h3>

        <?php
        $sql = "SELECT username, email FROM users WHERE role = 'student'";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            echo "<table>";
            echo "<tr>
                    <th>Tên đăng nhập</th>
                    <th>Email</th>
                  </tr>";

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                echo "</tr>";
            }

            echo "</table>";
        } else {
            echo "Chưa có sinh viên nào.";
        }
        ?>

        <a class="logout" href="logout.php">Đăng xuất</a>
    </div>
</body>
</html>
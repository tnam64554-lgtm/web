<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'student') {
    header("Location: index.php");
    exit();
}

require_once "database.php";

$sql = "SELECT * FROM assignments ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Lỗi truy vấn: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Danh sách bài tập</title>
</head>
<body>

<h2>📚 Danh sách bài tập</h2>

<!-- Thông báo -->
<?php if (isset($_GET['success'])): ?>
    <p style="color: green; font-weight: bold;">✅ Nộp bài thành công!</p>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <p style="color: red; font-weight: bold;">❌ Nộp bài thất bại!</p>
<?php endif; ?>

<hr>

<?php if (mysqli_num_rows($result) > 0): ?>

    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
            
            <!-- Tiêu đề -->
            <h3><?= htmlspecialchars($row['title']) ?></h3>

            <!-- Nếu có file bài tập -->
            <?php if (!empty($row['filename'])): ?>
                <a href="download.php?filename=<?= $row['filename'] ?>" download>
                    📥 Tải đề bài
                </a>
                <br><br>
            <?php endif; ?>

            <!-- Nút nộp bài -->
            <a href="submit.php?assignment_id=<?= $row['id'] ?>">
                📤 Nộp bài
            </a>

        </div>

    <?php endwhile; ?>

<?php else: ?>
    <p>Chưa có bài tập nào.</p>
<?php endif; ?>

<br>
<a href="logout.php">🚪 Đăng xuất</a>

</body>
</html>

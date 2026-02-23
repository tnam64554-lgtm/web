<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'teacher') {
    header("Location: index.php");
    exit();
}

require_once "database.php"; // dùng require để chết luôn nếu lỗi

$sql = "SELECT * FROM assignments";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("❌ Lỗi query: " . mysqli_error($conn));
}
?>

<h2>📋 Quản lý bài tập</h2>

<table border="1" cellpadding="8">
<tr>
    <th>ID</th>
    <th>Tiêu đề</th>
    <th>File</th>
    <th>Hành động</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['title'] ?></td>
    <td>
        <a href="files/<?= $row['filename'] ?>" download>
            <?= $row['filename'] ?>
        </a>
    </td>
    <td>
        <a href="delete_assignment.php?id=<?= $row['id'] ?>"
           onclick="return confirm('Xóa bài này?')">🗑 Xóa</a>
    </td>
</tr>
<?php } ?>
</table>

<br>
<a href="teacher.php">⬅ Quay lại</a>
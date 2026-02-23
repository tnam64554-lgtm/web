<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'teacher') {
    header("Location: index.php");
    exit();
}

require_once "database.php";

$sql = "
SELECT 
    submissions.username,
    submissions.filename,
    assignments.title
FROM submissions
JOIN assignments 
    ON submissions.assignment_id = assignments.id
ORDER BY submissions.id DESC
";

$result = mysqli_query($conn, $sql);
?>

<h2>📥 Bài sinh viên đã nộp</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Sinh viên</th>
    <th>Bài tập</th>
    <th>File</th>
    <th>Tải</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($result)) { ?>
<tr>
    <td><?= htmlspecialchars($row['username']) ?></td>
    <td>📘 <?= htmlspecialchars($row['title']) ?></td>
    <td><?= htmlspecialchars($row['filename']) ?></td>
    <td>
        <a href="uploads/<?= urlencode($row['filename']) ?>" download>
            📥 Tải
        </a>
    </td>
</tr>
<?php } ?>

</table>

<br>
<a href="teacher.php">⬅ Quay lại</a>
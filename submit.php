<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'student') {
    header("Location: index.php");
    exit();
}

require_once "database.php";

/* Kiểm tra assignment_id */
if (!isset($_GET['assignment_id']) || !is_numeric($_GET['assignment_id'])) {
    header("Location: assignments.php");
    exit();
}

$assignment_id = (int) $_GET['assignment_id'];

/* Kiểm tra assignment có tồn tại không */
$stmt = $conn->prepare("SELECT id, title FROM assignments WHERE id = ?");
$stmt->bind_param("i", $assignment_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: assignments.php");
    exit();
}

$assignment = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nộp bài</title>
</head>
<body>

<h2>📤 Nộp bài: <?= htmlspecialchars($assignment['title']) ?></h2>

<hr>

<form action="submit_process.php" method="post" enctype="multipart/form-data">
    
    <input type="hidden" name="assignment_id" value="<?= $assignment_id ?>">

    <label>Chọn file bài làm:</label>
    <br><br>

    <input type="file" name="file" required>
    <br><br>

    <button type="submit">Nộp bài</button>
</form>

<br>
<a href="assignments.php">⬅ Quay lại danh sách bài tập</a>

</body>
</html>
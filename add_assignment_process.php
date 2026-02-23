<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] != 'teacher') {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: add_assignment.php");
    exit();
}

if (!isset($_POST['title']) || !isset($_FILES['file'])) {
    die("❌ Dữ liệu không hợp lệ");
}

$conn = mysqli_connect("localhost", "root", "", "class_management");

$title = mysqli_real_escape_string($conn, $_POST['title']);

if ($_FILES['file']['error'] != 0) {
    die("❌ Lỗi upload file");
}

$fileName = time() . "_" . $_FILES['file']['name'];
$target = "files/" . $fileName;

if (!is_dir("files")) {
    mkdir("files");
}

if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
    mysqli_query($conn,
        "INSERT INTO assignments(title, filename)
         VALUES('$title', '$fileName')"
    );
    echo "✅ Đăng bài tập thành công";
} else {
    echo "❌ Upload thất bại";
}

echo '<br><a href="teacher.php">⬅ Quay lại</a>';
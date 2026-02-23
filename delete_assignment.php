<?php
session_start();

if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'teacher') {
    header("Location: index.php");
    exit();
}

require_once "database.php";

if (!isset($_GET['id'])) {
    die("❌ Thiếu ID bài tập");
}

$id = intval($_GET['id']);

// 🔹 Lấy tên file để xóa trong thư mục
$sql = "SELECT filename FROM assignments WHERE id = $id";
$result = mysqli_query($conn, $sql);

if ($row = mysqli_fetch_assoc($result)) {
    $filename = $row['filename'];
    $file_path = "files/" . $filename;

    // 🔹 Xóa file vật lý nếu tồn tại
    if (file_exists($file_path)) {
        unlink($file_path);
    }

    // 🔹 Xóa dữ liệu trong database
    $delete_sql = "DELETE FROM assignments WHERE id = $id";
    mysqli_query($conn, $delete_sql);
}

// 🔹 Quay lại trang quản lý
header("Location: manage_assignments.php");
exit();
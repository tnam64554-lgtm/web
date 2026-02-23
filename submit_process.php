<?php
session_start();
require_once "database.php";

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

if (!isset($_POST['assignment_id'])) {
    echo "❌ Thiếu ID bài tập!";
    exit();
}

$username = $_SESSION['username'];
$assignment_id = (int)$_POST['assignment_id'];

if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {

    $filename = time() . "_" . basename($_FILES['file']['name']);
    $target = "uploads/" . $filename;

    if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {

        $sql = "INSERT INTO submissions (assignment_id, username, filename)
                VALUES ('$assignment_id', '$username', '$filename')";

        if (mysqli_query($conn, $sql)) {

            echo "<h3 style='color:green;'>✅ Nộp bài thành công!</h3>";
            echo "<a href='assignments.php'>⬅ Quay lại danh sách bài tập</a>";

        } else {
            echo "<h3 style='color:red;'>❌ Lỗi khi lưu vào database!</h3>";
        }

    } else {
        echo "<h3 style='color:red;'>❌ Upload thất bại!</h3>";
    }

} else {
    echo "<h3 style='color:red;'>❌ Vui lòng chọn file để nộp!</h3>";
}
?>
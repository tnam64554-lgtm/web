<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "class_management");

// Chặn truy cập trực tiếp
if (!isset($_POST['username'], $_POST['password'], $_POST['role'])) {
    header("Location: index.php");
    exit();
}

$username = $_POST['username'];
$password = $_POST['password'];
$role     = $_POST['role'];

$sql = "SELECT * FROM users WHERE username='$username' AND role='$role'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {
    $row = mysqli_fetch_assoc($result);

    if (password_verify($password, $row['password'])) {
        $_SESSION['username'] = $row['username'];
        $_SESSION['role']     = $row['role'];

        if ($role == 'student') {
            header("Location: student.php");
        } else {
            header("Location: teacher.php");
        }
        exit();
    }
}

// Sai → quay lại login
header("Location: index.php?error=1");
exit();
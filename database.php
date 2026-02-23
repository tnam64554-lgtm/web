<?php
$conn = mysqli_connect("localhost", "root", "", "class_management");

if (!$conn) {
    die("Kết nối database thất bại: " . mysqli_connect_error());
}
?>
<?php
include "db.php";
if(!isset($_SESSION['id'])) die("Chưa login");

echo "Role: ".$_SESSION['role']."<br>";

if($_SESSION['role']=="teacher"){
  echo "<a href='add_student.php'>Thêm sinh viên</a><br>";
  echo "<a href='upload_assignment.php'>Giao bài</a><br>";
  echo "<a href='create_challenge.php'>Tạo challenge</a>";
}

if($_SESSION['role']=="student"){
  echo "<a href='view_assignments.php'>Xem bài tập</a><br>";
  echo "<a href='challenge.php'>Làm challenge</a>";
}
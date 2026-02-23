<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

if (isset($_GET['filename'])) {

    $file = basename($_GET['filename']);
    
    // ĐỔI thử giữa files và uploads nếu cần
    $filepath = "files/" . $file;

    if (!file_exists($filepath)) {
        die("File không tồn tại tại: " . $filepath);
    }

    header("Content-Description: File Transfer");
    header("Content-Type: application/octet-stream");
    header("Content-Disposition: attachment; filename=\"" . $file . "\"");
    header("Content-Length: " . filesize($filepath));
    header("Pragma: public");

    flush();
    readfile($filepath);
    exit;
}
?>
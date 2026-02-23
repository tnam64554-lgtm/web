<?php
session_start();

// Xóa toàn bộ biến session
$_SESSION = array();

// Nếu muốn xóa luôn cả cookie session thì thực hiện dòng này
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Hủy session
session_destroy();

// Chống cache
header("Cache-Control: no-store, no-cache, must-revalidate");
header("Pragma: no-cache");

// Quay về trang index.php (Sửa từ .html thành .php)
header("Location: index.php");
exit();
?>
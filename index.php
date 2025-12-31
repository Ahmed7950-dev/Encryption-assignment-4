<?php
session_start();



if (!isset($_SESSION['role'])) {
    die("Access Denied");
}

$type = $_GET['type'];

if ($type == 'admin' && $_SESSION['role'] != 'admin') {
    die("ليس لديك صلاحية للوصول لهذا التقرير");
}

if ($type == 'admin') {
    echo "Admin Report";
} else {
    echo "User Report";
}
?>

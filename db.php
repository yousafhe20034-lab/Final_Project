<?php
session_start();

// معلومات الاتصال بقاعدة البيانات
$host = "localhost";
$user = "root";
$pass = "";
$db   = "school_system";

$conn = mysqli_connect($host, $user, $pass, $db);

// التحقق من الاتصال
if (!$conn) {
    die("فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}
?>

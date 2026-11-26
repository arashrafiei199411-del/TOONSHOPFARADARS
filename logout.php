<?php
/**
 * فایل logout.php - خروج از حساب کاربری
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// پاک کردن تمام متغیرهای سشن
$_SESSION = [];

// نابود کردن سشن
session_destroy();

// بازگرداندن کاربر به صفحه اصلی
header('location: index.php');
exit();
?>
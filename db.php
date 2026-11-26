<?php
/**
 * =====================================================
 * فایل db.php - اتصال به دیتابیس
 * =====================================================
 * این فایل فقط یک بار در ابتدای هر صفحه فراخوانی می‌شود
 * و متغیر $Connection را برای سایر فایل‌ها فراهم می‌کند.
 */

// شروع ایمن سشن (برای ذخیره اطلاعات کاربر لاگین‌شده)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// اتصال به دیتابیس
$Connection = mysqli_connect('localhost', 'root', '', 'dbpaneltoonhubshop1');

// اگر اتصال برقرار نشد، اجرای کد متوقف شود
if (!$Connection) {
    die("خطا در اتصال به دیتابیس: " . mysqli_connect_error());
}

// تنظیم کاراکترست روی utf8mb4 برای پشتیبانی کامل از فارسی
mysqli_set_charset($Connection, "utf8mb4");

/**
 * تابع کمکی: امن‌سازی ورودی‌ها برای جلوگیری از SQL Injection
 * @param string $data ورودی خام
 * @return string ورودی پاک‌سازی‌شده
 */
function sanitize($data) {
    global $Connection;
    return mysqli_real_escape_string($Connection, trim($data));
}

/**
 * تابع کمکی: بررسی وضعیت لاگین کاربر
 * @return bool true اگر کاربر لاگین کرده باشد
 */
function isLoggedIn() {
    return isset($_SESSION['UserID']) && !empty($_SESSION['UserID']);
}
?>
<?php

/**
 * =====================================================
 * فایل admin.php - پنل مدیریت سایت تون‌هاب
 * =====================================================
 * دسترسی: فقط برای کاربر Arash1124 با شماره 09226489560
 * 
 * قابلیت‌ها:
 * - داشبورد با آمار کلی
 * - مدیریت محصولات (افزودن/ویرایش/حذف)
 * - مدیریت رنگ‌های محصولات
 * - مشاهده سفارش‌ها و پرداخت‌ها
 * - مشاهده کاربران
 */

require_once 'db.php';


/**
 * =====================================================
 * تابع تبدیل تاریخ میلادی به شمسی (جلالی)
 * =====================================================
 * @param string $date تاریخ میلادی (فرمت: Y-m-d H:i:s)
 * @param bool $showTime آیا ساعت هم نمایش داده شود؟
 * @return string تاریخ شمسی فرمت‌شده
 */
function toJalali($date, $showTime = true)
{
    if (empty($date)) return '—';

    $timestamp = strtotime($date);
    if (!$timestamp) return '—';

    // محاسبه تاریخ شمسی
    $gy = (int)date('Y', $timestamp); // سال میلادی
    $gm = (int)date('m', $timestamp); // ماه میلادی
    $gd = (int)date('d', $timestamp); // روز میلادی

    $g_d_m = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];

    $gy2 = ($gm > 2) ? ($gy + 1) : $gy;
    $g_days = 355666 + (365 * $gy) + ((int)(($gy2 + 3) / 4)) - ((int)(($gy2 + 99) / 100)) + ((int)(($gy2 + 399) / 400)) + $gd + $g_d_m[$gm - 1];

    $jy = -1595 + (33 * ((int)($g_days / 12053)));
    $g_days %= 12053;
    $jy += 4 * ((int)($g_days / 1461));
    $g_days %= 1461;

    if ($g_days > 365) {
        $jy += (int)(($g_days - 1) / 365);
        $g_days = ($g_days - 1) % 365;
    }

    if ($g_days < 186) {
        $jm = 1 + (int)($g_days / 31);
        $jd = 1 + ($g_days % 31);
    } else {
        $jm = 7 + (int)(($g_days - 186) / 30);
        $jd = 1 + (($g_days - 186) % 30);
    }

    // نام ماه‌های شمسی
    $monthNames = [
        1 => 'فروردین',
        2 => 'اردیبهشت',
        3 => 'خرداد',
        4 => 'تیر',
        5 => 'مرداد',
        6 => 'شهریور',
        7 => 'مهر',
        8 => 'آبان',
        9 => 'آذر',
        10 => 'دی',
        11 => 'بهمن',
        12 => 'اسفند'
    ];

    // نام روزهای هفته
    $dayNames = ['یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنجشنبه', 'جمعه', 'شنبه'];
    $dayOfWeek = $dayNames[date('w', $timestamp)];

    // فرمت‌سازی نتیجه
    $result = sprintf('%d %s %d', $jd, $monthNames[$jm], $jy);

    if ($showTime) {
        $result .= ' - ' . date('H:i', $timestamp);
    }

    return $result;
}

/**
 * تابع تبدیل تاریخ میلادی به شمسی با نام روز هفته
 * @param string $date تاریخ میلادی
 * @return string تاریخ کامل شمسی با روز هفته
 */
function toJalaliFull($date)
{
    if (empty($date)) return '—';

    $timestamp = strtotime($date);
    if (!$timestamp) return '—';

    $dayNames = ['یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنجشنبه', 'جمعه', 'شنبه'];
    $dayOfWeek = $dayNames[date('w', $timestamp)];

    return $dayOfWeek . '، ' . toJalali($date, true);
}




// ===== بررسی دسترسی مدیر =====
if (!isset($_SESSION['IsAdmin']) || $_SESSION['IsAdmin'] !== true) {
    // اگر کاربر مدیر نیست، به صفحه اصلی هدایت شود
    header('Location: index.php');
    exit();
}

$adminName = $_SESSION['FullName'] ?? 'مدیر';

// ===== تابع کمکی: دریافت آمار =====
function getStats($conn)
{
    $stats = [];

    $stats['products'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tblProducts"))['total'];
    $stats['orders'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tblOrders"))['total'];
    $stats['users'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tblUsers"))['total'];
    $stats['pending_orders'] = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tblOrders WHERE Status='pending'"))['total'];

    return $stats;
}

$stats = getStats($Connection);

// ===== پردازش درخواست‌های AJAX =====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json; charset=utf-8');
    $action = $_POST['action'];
    $response = ['success' => false, 'message' => ''];

    try {
        switch ($action) {
            // ---------- افزودن محصول جدید ----------
            case 'add_product':
                $name = sanitize($_POST['name']);
                $price = sanitize($_POST['price']);
                $color = sanitize($_POST['color']);
                $image = sanitize($_POST['image']);

                $query = "INSERT INTO `tblProducts` (`Name`, `Price`, `MainColor`, `Image`) 
                          VALUES ('$name', '$price', '$color', '$image')";

                if (mysqli_query($Connection, $query)) {
                    $response = ['success' => true, 'message' => 'محصول با موفقیت اضافه شد', 'id' => mysqli_insert_id($Connection)];
                } else {
                    $response['message'] = 'خطا: ' . mysqli_error($Connection);
                }
                break;

            // ---------- ویرایش محصول ----------
            case 'update_product':
                $id = (int)$_POST['id'];
                $name = sanitize($_POST['name']);
                $price = sanitize($_POST['price']);
                $color = sanitize($_POST['color']);
                $image = sanitize($_POST['image']);

                $query = "UPDATE `tblProducts` SET `Name`='$name', `Price`='$price', `MainColor`='$color', `Image`='$image' WHERE `ProductID`=$id";

                if (mysqli_query($Connection, $query)) {
                    $response = ['success' => true, 'message' => 'محصول با موفقیت ویرایش شد'];
                } else {
                    $response['message'] = 'خطا: ' . mysqli_error($Connection);
                }
                break;

            // ---------- حذف محصول ----------
            case 'delete_product':
                $id = (int)$_POST['id'];

                // ابتدا رنگ‌های محصول را حذف کن
                mysqli_query($Connection, "DELETE FROM `tblProductVariants` WHERE `ProductID`=$id");
                // سپس خود محصول
                $query = "DELETE FROM `tblProducts` WHERE `ProductID`=$id";

                if (mysqli_query($Connection, $query)) {
                    $response = ['success' => true, 'message' => 'محصول با موفقیت حذف شد'];
                } else {
                    $response['message'] = 'خطا: ' . mysqli_error($Connection);
                }
                break;

            // ---------- افزودن رنگ به محصول ----------
            case 'add_variant':
                $productId = (int)$_POST['product_id'];
                $color = sanitize($_POST['color']);
                $colorName = sanitize($_POST['color_name']);
                $image = sanitize($_POST['image']);

                $query = "INSERT INTO `tblProductVariants` (`ProductID`, `Color`, `ColorName`, `Image`) 
                          VALUES ('$productId', '$color', '$colorName', '$image')";

                if (mysqli_query($Connection, $query)) {
                    $response = ['success' => true, 'message' => 'رنگ با موفقیت اضافه شد'];
                } else {
                    $response['message'] = 'خطا: ' . mysqli_error($Connection);
                }
                break;

            // ---------- حذف رنگ ----------
            case 'delete_variant':
                $id = (int)$_POST['id'];
                if (mysqli_query($Connection, "DELETE FROM `tblProductVariants` WHERE `VariantID`=$id")) {
                    $response = ['success' => true, 'message' => 'رنگ حذف شد'];
                }
                break;

            // ---------- تغییر وضعیت سفارش ----------
            case 'update_order_status':
                $id = (int)$_POST['id'];
                $status = sanitize($_POST['status']);

                if (mysqli_query($Connection, "UPDATE `tblOrders` SET `Status`='$status' WHERE `OrderID`=$id")) {
                    $response = ['success' => true, 'message' => 'وضعیت سفارش به‌روز شد'];
                }
                break;

            // ---------- ثبت پرداخت دستی ----------
            case 'add_payment':
                $userId = (int)$_POST['user_id'];
                $amount = sanitize($_POST['amount']);
                $orderIds = sanitize($_POST['order_ids']);
                $method = sanitize($_POST['method']);

                $query = "INSERT INTO `tblPayments` (`UserID`, `OrderIDs`, `Amount`, `Status`, `PaymentMethod`) 
                          VALUES ('$userId', '$orderIds', '$amount', 'success', '$method')";

                if (mysqli_query($Connection, $query)) {
                    // به‌روزرسانی وضعیت سفارش‌ها
                    $orderIdsArray = explode(',', $orderIds);
                    foreach ($orderIdsArray as $oid) {
                        $oid = (int)$oid;
                        mysqli_query($Connection, "UPDATE `tblOrders` SET `Status`='paid' WHERE `OrderID`=$oid");
                    }
                    $response = ['success' => true, 'message' => 'پرداخت با موفقیت ثبت شد'];
                }
                break;

            default:
                $response['message'] = 'عملیات نامعتبر';
        }
    } catch (Exception $e) {
        $response['message'] = 'خطای سیستمی: ' . $e->getMessage();
    }

    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit();
}

// ===== دریافت داده‌ها برای نمایش =====
$products = mysqli_query($Connection, "SELECT * FROM `tblProducts` ORDER BY `ProductID` DESC");
$orders = mysqli_query($Connection, "
    SELECT o.*, u.FullName, u.PhoneNumber 
    FROM `tblOrders` o 
    LEFT JOIN `tblUsers` u ON o.UserID = u.UserID 
    ORDER BY o.CreatedAt DESC
");
$users = mysqli_query($Connection, "SELECT * FROM `tblUsers` ORDER BY `UserID` DESC");
$payments = mysqli_query($Connection, "
    SELECT p.*, u.FullName 
    FROM `tblPayments` p 
    LEFT JOIN `tblUsers` u ON p.UserID = u.UserID 
    ORDER BY p.CreatedAt DESC
");
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پنل مدیریت - تون‌هاب</title>
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet" />

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Vazirmatn', sans-serif;
            background: #f3f4f6;
            direction: rtl;
            min-height: 100vh;
        }

        /* ===== سایدبار ===== */
        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #1f2937 0%, #111827 100%);
            color: white;
            padding: 25px 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
        }

        .sidebar-header {
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .sidebar-title {
            font-size: 20px;
            font-weight: 700;
            background: linear-gradient(90deg, #ec4899, #a855f7);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sidebar-subtitle {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 5px;
        }

        .nav-menu {
            list-style: none;
            padding: 0 12px;
        }

        .nav-item {
            margin-bottom: 4px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #d1d5db;
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.2s;
            cursor: pointer;
            font-size: 14px;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: white;
        }

        .nav-link.active {
            background: linear-gradient(90deg, #ec4899, #a855f7);
            color: white;
            box-shadow: 0 4px 12px rgba(236, 72, 153, 0.3);
        }

        .nav-icon {
            font-size: 18px;
            width: 24px;
            text-align: center;
        }

        .sidebar-footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 15px 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 10px;
            background: rgba(239, 68, 68, 0.15);
            color: #fca5a5;
            border: 1px solid rgba(239, 68, 68, 0.3);
            border-radius: 8px;
            cursor: pointer;
            font-family: inherit;
            font-size: 14px;
            transition: all 0.2s;
            text-decoration: none;
        }

        .logout-btn:hover {
            background: rgba(239, 68, 68, 0.25);
            color: white;
        }

        /* ===== محتوای اصلی ===== */
        .main-content {
            flex: 1;
            margin-right: 260px;
            padding: 30px;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .page-title {
            font-size: 26px;
            font-weight: 700;
            color: #1f2937;
        }

        .welcome-text {
            font-size: 14px;
            color: #6b7280;
            margin-top: 4px;
        }

        /* ===== کارت‌های آمار ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 22px;
            border-radius: 14px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border-right: 4px solid;
            transition: transform 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
        }

        .stat-card.pink {
            border-color: #ec4899;
        }

        .stat-card.purple {
            border-color: #a855f7;
        }

        .stat-card.blue {
            border-color: #3b82f6;
        }

        .stat-card.orange {
            border-color: #f97316;
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .stat-icon {
            font-size: 28px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: #1f2937;
        }

        .stat-label {
            font-size: 13px;
            color: #6b7280;
        }

        /* ===== بخش‌های پنل ===== */
        .section {
            display: none;
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .section.active {
            display: block;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f3f4f6;
            flex-wrap: wrap;
            gap: 12px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 700;
            color: #1f2937;
        }

        /* ===== دکمه‌ها ===== */
        .btn {
            padding: 10px 18px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }

        .btn-primary {
            background: linear-gradient(90deg, #ec4899, #a855f7);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(236, 72, 153, 0.3);
        }

        .btn-success {
            background: #10b981;
            color: white;
        }

        .btn-success:hover {
            background: #059669;
        }

        .btn-danger {
            background: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .btn-warning {
            background: #f59e0b;
            color: white;
        }

        .btn-warning:hover {
            background: #d97706;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }

        /* ===== جدول ===== */
        .table-wrapper {
            overflow-x: auto;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px 15px;
            text-align: right;
            border-bottom: 1px solid #f3f4f6;
            font-size: 14px;
        }

        th {
            background: #f9fafb;
            font-weight: 700;
            color: #374151;
            font-size: 13px;
        }

        tr:hover {
            background: #f9fafb;
        }

        .color-dot {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: inline-block;
            border: 2px solid white;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
            vertical-align: middle;
        }

        .product-thumb {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            object-fit: cover;
            background: #f3f4f6;
        }

        /* ===== بج وضعیت ===== */
        .badge {
            padding: 4px 10px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 700;
            display: inline-block;
        }

        .badge-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-paid {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-shipped {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-success {
            background: #d1fae5;
            color: #065f46;
        }

        /* ===== مودال ===== */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .modal-overlay.active {
            display: flex;
            animation: fadeIn 0.2s;
        }

        .modal {
            background: white;
            border-radius: 16px;
            padding: 25px;
            width: 100%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideUp 0.3s;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #f3f4f6;
        }

        .modal-title {
            font-size: 18px;
            font-weight: 700;
            color: #1f2937;
        }

        .modal-close {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #f3f4f6;
            border: none;
            cursor: pointer;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }

        .form-input,
        .form-select {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            transition: border-color 0.2s;
        }

        .form-input:focus,
        .form-select:focus {
            outline: none;
            border-color: #ec4899;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        /* ===== پیام موفقیت ===== */
        .toast {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: #10b981;
            color: white;
            padding: 12px 24px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3);
            z-index: 2000;
            display: none;
            animation: slideDown 0.3s;
        }

        .toast.error {
            background: #ef4444;
        }

        @keyframes slideDown {
            from {
                transform: translate(-50%, -100%);
            }

            to {
                transform: translate(-50%, 0);
            }
        }

        /* ===== ریسپانسیو ===== */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                position: relative;
                height: auto;
            }

            .main-content {
                margin-right: 0;
                padding: 15px;
            }

            .admin-layout {
                flex-direction: column;
            }

            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <div class="admin-layout">
        <!-- ===== سایدبار ===== -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-title">🎛️ پنل مدیریت</div>
                <div class="sidebar-subtitle">تون‌هاب شاپ</div>
            </div>

            <ul class="nav-menu">
                <li class="nav-item">
                    <a class="nav-link active" data-section="dashboard">
                        <span class="nav-icon">📊</span>
                        <span>داشبورد</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-section="products">
                        <span class="nav-icon">👕</span>
                        <span>محصولات</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-section="orders">
                        <span class="nav-icon">🛍️</span>
                        <span>سفارش‌ها</span>
                        <?php if ($stats['pending_orders'] > 0): ?>
                            <span style="background:#ef4444; color:white; padding:2px 8px; border-radius:9999px; font-size:11px; margin-right:auto;">
                                <?= $stats['pending_orders'] ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-section="payments">
                        <span class="nav-icon">💳</span>
                        <span>پرداخت‌ها</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-section="users">
                        <span class="nav-icon">👥</span>
                        <span>کاربران</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php" target="_blank">
                        <span class="nav-icon">🌐</span>
                        <span>مشاهده سایت</span>
                    </a>
                </li>
            </ul>

            <div class="sidebar-footer">
                <a href="logout.php" class="logout-btn" onclick="return confirm('آیا می‌خواهید خارج شوید؟');">
                    <span>🚪</span>
                    <span>خروج از حساب</span>
                </a>
            </div>
        </aside>

        <!-- ===== محتوای اصلی ===== -->
        <main class="main-content">

            <!-- هدر صفحه -->
            <div class="page-header">
                <div>
                    <h1 class="page-title" id="pageTitle">داشبورد</h1>
                    <div class="welcome-text">خوش آمدید، <?= htmlspecialchars($adminName) ?> 👋</div>
                </div>
                <div style="color:#6b7280; font-size:13px;">
                    📅 <?= toJalaliFull(date('Y-m-d H:i:s')) ?>
                </div>
            </div>

            <!-- ========== بخش داشبورد ========== -->
            <section class="section active" id="section-dashboard">
                <div class="stats-grid">
                    <div class="stat-card pink">
                        <div class="stat-header">
                            <span class="stat-icon">👕</span>
                        </div>
                        <div class="stat-value"><?= $stats['products'] ?></div>
                        <div class="stat-label">محصول فعال</div>
                    </div>

                    <div class="stat-card purple">
                        <div class="stat-header">
                            <span class="stat-icon">🛍️</span>
                        </div>
                        <div class="stat-value"><?= $stats['orders'] ?></div>
                        <div class="stat-label">کل سفارش‌ها</div>
                    </div>

                    <div class="stat-card blue">
                        <div class="stat-header">
                            <span class="stat-icon">👥</span>
                        </div>
                        <div class="stat-value"><?= $stats['users'] ?></div>
                        <div class="stat-label">کاربران ثبت‌نام‌شده</div>
                    </div>

                    <div class="stat-card orange">
                        <div class="stat-header">
                            <span class="stat-icon">⏳</span>
                        </div>
                        <div class="stat-value"><?= $stats['pending_orders'] ?></div>
                        <div class="stat-label">سفارش در انتظار</div>
                    </div>
                </div>

                <div style="background: linear-gradient(135deg, #fdf2f8 0%, #faf5ff 100%); padding: 25px; border-radius: 14px; border: 2px solid #fbcfe8;">
                    <h3 style="color: #1f2937; margin-bottom: 12px; font-size: 18px;">💡 راهنمای سریع</h3>
                    <ul style="color: #4b5563; line-height: 2; font-size: 14px; padding-right: 20px;">
                        <li>برای افزودن محصول جدید، به بخش <strong>محصولات</strong> بروید</li>
                        <li>برای مشاهده و تغییر وضعیت سفارش‌ها، به بخش <strong>سفارش‌ها</strong> بروید</li>
                        <li>برای ثبت پرداخت دستی، از بخش <strong>پرداخت‌ها</strong> استفاده کنید</li>
                        <li>لیست تمام کاربران در بخش <strong>کاربران</strong> قابل مشاهده است</li>
                    </ul>
                </div>
            </section>

            <!-- ========== بخش محصولات ========== -->
            <section class="section" id="section-products">
                <div class="section-header">
                    <h2 class="section-title">👕 مدیریت محصولات</h2>
                    <button class="btn btn-primary" onclick="openProductModal()">
                        <span>➕</span>
                        <span>افزودن محصول جدید</span>
                    </button>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>تصویر</th>
                                <th>نام محصول</th>
                                <th>قیمت</th>
                                <th>رنگ اصلی</th>
                                <th>تعداد رنگ</th>
                                <th>عملیات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($product = mysqli_fetch_assoc($products)):
                                $variantsCount = mysqli_fetch_assoc(mysqli_query($Connection, "SELECT COUNT(*) as c FROM tblProductVariants WHERE ProductID={$product['ProductID']}"))['c'];
                            ?>
                                <tr>
                                    <td>#<?= $product['ProductID'] ?></td>
                                    <td><img src="<?= htmlspecialchars($product['Image']) ?>" class="product-thumb" alt=""></td>
                                    <td><strong><?= htmlspecialchars($product['Name']) ?></strong></td>
                                    <td style="color:#ec4899; font-weight:700;"><?= htmlspecialchars($product['Price']) ?> تومان</td>
                                    <td><span class="color-dot" style="background-color: <?= htmlspecialchars($product['MainColor']) ?>"></span></td>
                                    <td><?= $variantsCount ?> رنگ</td>
                                    <td>
                                        <button class="btn btn-sm btn-warning" onclick="editProduct(<?= $product['ProductID'] ?>, '<?= htmlspecialchars($product['Name'], ENT_QUOTES) ?>', '<?= htmlspecialchars($product['Price'], ENT_QUOTES) ?>', '<?= htmlspecialchars($product['MainColor'], ENT_QUOTES) ?>', '<?= htmlspecialchars($product['Image'], ENT_QUOTES) ?>')">✏️ ویرایش</button>
                                        <button class="btn btn-sm btn-danger" onclick="deleteProduct(<?= $product['ProductID'] ?>)">🗑️ حذف</button>
                                        <button class="btn btn-sm btn-success" onclick="openVariantModal(<?= $product['ProductID'] ?>, '<?= htmlspecialchars($product['Name'], ENT_QUOTES) ?>')">🎨 رنگ‌ها</button>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- ========== بخش سفارش‌ها ========== -->
            <section class="section" id="section-orders">
                <div class="section-header">
                    <h2 class="section-title">🛍️ سفارش‌های کاربران</h2>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>شناسه</th>
                                <th>خریدار</th>
                                <th>موبایل</th>
                                <th>محصول</th>
                                <th>رنگ</th>
                                <th>تعداد</th>
                                <th>قیمت</th>
                                <th>وضعیت</th>
                                <th>تاریخ</th>
                                <th>عملیات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($order = mysqli_fetch_assoc($orders)):
                                $statusInfo = [
                                    'pending' => ['text' => 'در انتظار', 'class' => 'badge-pending'],
                                    'paid' => ['text' => 'پرداخت‌شده', 'class' => 'badge-paid'],
                                    'shipped' => ['text' => 'ارسال‌شده', 'class' => 'badge-shipped'],
                                    'cancelled' => ['text' => 'لغوشده', 'class' => 'badge-cancelled']
                                ][$order['Status']] ?? ['text' => 'نامشخص', 'class' => 'badge-pending'];
                            ?>
                                <tr>
                                    <td>#<?= $order['OrderID'] ?></td>
                                    <td><?= htmlspecialchars($order['FullName'] ?? '—') ?></td>
                                    <td dir="ltr"><?= htmlspecialchars($order['PhoneNumber'] ?? '—') ?></td>
                                    <td><?= htmlspecialchars($order['ProductName']) ?></td>
                                    <td><span class="color-dot" style="background-color: <?= htmlspecialchars($order['Color']) ?>"></span></td>
                                    <td><?= $order['Quantity'] ?></td>
                                    <td style="color:#ec4899; font-weight:700;"><?= htmlspecialchars($order['Price']) ?></td>
                                    <td><span class="badge <?= $statusInfo['class'] ?>"><?= $statusInfo['text'] ?></span></td>
                                    <td style="font-size:12px; color:#6b7280;"><?= toJalali($order['CreatedAt'], true) ?></td>
                                    <td>
                                        <select onchange="updateOrderStatus(<?= $order['OrderID'] ?>, this.value)" style="padding:5px; border-radius:6px; border:1px solid #e5e7eb; font-family:inherit; font-size:12px;">
                                            <option value="pending" <?= $order['Status'] === 'pending' ? 'selected' : '' ?>>در انتظار</option>
                                            <option value="paid" <?= $order['Status'] === 'paid' ? 'selected' : '' ?>>پرداخت‌شده</option>
                                            <option value="shipped" <?= $order['Status'] === 'shipped' ? 'selected' : '' ?>>ارسال‌شده</option>
                                            <option value="cancelled" <?= $order['Status'] === 'cancelled' ? 'selected' : '' ?>>لغوشده</option>
                                        </select>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- ========== بخش پرداخت‌ها ========== -->
            <section class="section" id="section-payments">
                <div class="section-header">
                    <h2 class="section-title">💳 پرداخت‌ها</h2>
                    <button class="btn btn-primary" onclick="openPaymentModal()">
                        <span>➕</span>
                        <span>ثبت پرداخت دستی</span>
                    </button>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>شناسه</th>
                                <th>کاربر</th>
                                <th>مبلغ</th>
                                <th>روش پرداخت</th>
                                <th>وضعیت</th>
                                <th>تاریخ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($payments) > 0):
                                while ($payment = mysqli_fetch_assoc($payments)): ?>
                                    <tr>
                                        <td>#<?= $payment['PaymentID'] ?></td>
                                        <td><?= htmlspecialchars($payment['FullName'] ?? '—') ?></td>
                                        <td style="color:#ec4899; font-weight:700;"><?= htmlspecialchars($payment['Amount']) ?> تومان</td>
                                        <td><?= htmlspecialchars($payment['PaymentMethod'] ?? '—') ?></td>
                                        <td><span class="badge badge-success">موفق</span></td>
                                        <td style="font-size:12px; color:#6b7280;"><?= toJalali($payment['CreatedAt'], true) ?></td>
                                    </tr>
                                <?php endwhile;
                            else: ?>
                                <tr>
                                    <td colspan="6" style="text-align:center; padding:40px; color:#6b7280;">
                                        هنوز پرداختی ثبت نشده است
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- ========== بخش کاربران ========== -->
            <section class="section" id="section-users">
                <div class="section-header">
                    <h2 class="section-title">👥 کاربران ثبت‌نام‌شده</h2>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>نام و نام خانوادگی</th>
                                <th>شماره موبایل</th>
                                <th>تاریخ ثبت‌نام</th>
                                <th>تعداد سفارش</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($user = mysqli_fetch_assoc($users)):
                                $userOrders = mysqli_fetch_assoc(mysqli_query($Connection, "SELECT COUNT(*) as c FROM tblOrders WHERE UserID={$user['UserID']}"))['c'];
                            ?>
                                <tr>
                                    <td>#<?= $user['UserID'] ?></td>
                                    <td><strong><?= htmlspecialchars($user['FullName']) ?></strong></td>
                                    <td dir="ltr"><?= htmlspecialchars($user['PhoneNumber']) ?></td>
                                    <td style="font-size:12px; color:#6b7280;"><?= toJalali($user['CreatedAt'], false) ?></td>
                                    <td><?= $userOrders ?> سفارش</td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </section>

        </main>
    </div>

    <!-- ===== مودال افزودن/ویرایش محصول ===== -->
    <div class="modal-overlay" id="productModal">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title" id="productModalTitle">افزودن محصول جدید</h3>
                <button class="modal-close" onclick="closeModal('productModal')">✕</button>
            </div>
            <form id="productForm">
                <input type="hidden" name="action" id="productAction" value="add_product">
                <input type="hidden" name="id" id="productId">

                <div class="form-group">
                    <label class="form-label">نام محصول *</label>
                    <input type="text" name="name" id="productName" class="form-input" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">قیمت (تومان) *</label>
                        <input type="text" name="price" id="productPrice" class="form-input" placeholder="مثال: ۴۵۰,۰۰۰" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">رنگ اصلی *</label>
                        <input type="color" name="color" id="productColor" class="form-input" style="height:42px;" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">آدرس تصویر *</label>
                    <input type="text" name="image" id="productImage" class="form-input" placeholder="img/13.png.webp" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">
                    💾 ذخیره محصول
                </button>
            </form>
        </div>
    </div>

    <!-- ===== مودال مدیریت رنگ‌ها ===== -->
    <div class="modal-overlay" id="variantModal">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title">🎨 رنگ‌های محصول: <span id="variantProductName"></span></h3>
                <button class="modal-close" onclick="closeModal('variantModal')">✕</button>
            </div>

            <form id="variantForm" style="margin-bottom:20px; padding-bottom:20px; border-bottom:2px solid #f3f4f6;">
                <input type="hidden" name="action" value="add_variant">
                <input type="hidden" name="product_id" id="variantProductId">

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">نام رنگ *</label>
                        <input type="text" name="color_name" id="variantColorName" class="form-input" placeholder="مثال: آبی" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">کد رنگ *</label>
                        <input type="color" name="color" id="variantColor" class="form-input" style="height:42px;" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">آدرس تصویر *</label>
                    <input type="text" name="image" id="variantImage" class="form-input" placeholder="img/13.png.webp" required>
                </div>

                <button type="submit" class="btn btn-success" style="width:100%; justify-content:center;">
                    ➕ افزودن رنگ
                </button>
            </form>

            <div id="variantsList"></div>
        </div>
    </div>

    <!-- ===== مودال ثبت پرداخت ===== -->
    <div class="modal-overlay" id="paymentModal">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title">💳 ثبت پرداخت دستی</h3>
                <button class="modal-close" onclick="closeModal('paymentModal')">✕</button>
            </div>
            <form id="paymentForm">
                <input type="hidden" name="action" value="add_payment">

                <div class="form-group">
                    <label class="form-label">شناسه کاربر (UserID) *</label>
                    <input type="number" name="user_id" id="paymentUserId" class="form-input" required>
                </div>

                <div class="form-group">
                    <label class="form-label">مبلغ پرداختی (تومان) *</label>
                    <input type="text" name="amount" id="paymentAmount" class="form-input" placeholder="مثال: ۴۵۰,۰۰۰" required>
                </div>

                <div class="form-group">
                    <label class="form-label">شناسه سفارش‌ها (با کاما جدا کنید) *</label>
                    <input type="text" name="order_ids" id="paymentOrderIds" class="form-input" placeholder="مثال: 1,2,3" required>
                    <div style="font-size:11px; color:#6b7280; margin-top:4px;">
                        این سفارش‌ها به صورت خودکار "پرداخت‌شده" می‌شوند
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">روش پرداخت</label>
                    <select name="method" id="paymentMethod" class="form-select">
                        <option value="کارت به کارت">کارت به کارت</option>
                        <option value="درگاه بانکی">درگاه بانکی</option>
                        <option value="پرداخت در محل">پرداخت در محل</option>
                        <option value="سایر">سایر</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">
                    💾 ثبت پرداخت
                </button>
            </form>
        </div>
    </div>

    <!-- ===== Toast پیام ===== -->
    <div class="toast" id="toast"></div>

    <script>
        // ===== ناوبری بین بخش‌ها =====
        document.querySelectorAll('.nav-link[data-section]').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();

                // حذف active از همه
                document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
                document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));

                // اضافه کردن active به مورد انتخابی
                this.classList.add('active');
                const sectionId = 'section-' + this.dataset.section;
                document.getElementById(sectionId).classList.add('active');

                // تغییر عنوان صفحه
                const titles = {
                    'dashboard': 'داشبورد',
                    'products': 'مدیریت محصولات',
                    'orders': 'سفارش‌های کاربران',
                    'payments': 'پرداخت‌ها',
                    'users': 'کاربران'
                };
                document.getElementById('pageTitle').textContent = titles[this.dataset.section] || '';
            });
        });

        // ===== نمایش Toast =====
        function showToast(message, isError = false) {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.className = 'toast' + (isError ? ' error' : '');
            toast.style.display = 'block';
            setTimeout(() => {
                toast.style.display = 'none';
            }, 3000);
        }

        // ===== ارسال فرم با AJAX =====
        async function submitForm(formId) {
            const form = document.getElementById(formId);
            const formData = new FormData(form);

            try {
                const response = await fetch('admin.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                if (result.success) {
                    showToast('✅ ' + result.message);
                    closeModal(formId.replace('Form', 'Modal'));
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showToast('❌ ' + result.message, true);
                }
            } catch (error) {
                showToast('❌ خطا در ارتباط با سرور', true);
            }
        }

        document.getElementById('productForm').addEventListener('submit', e => {
            e.preventDefault();
            submitForm('productForm');
        });

        document.getElementById('variantForm').addEventListener('submit', e => {
            e.preventDefault();
            submitForm('variantForm');
        });

        document.getElementById('paymentForm').addEventListener('submit', e => {
            e.preventDefault();
            submitForm('paymentForm');
        });

        // ===== مدیریت مودال‌ها =====
        function openProductModal() {
            document.getElementById('productModalTitle').textContent = 'افزودن محصول جدید';
            document.getElementById('productAction').value = 'add_product';
            document.getElementById('productForm').reset();
            document.getElementById('productId').value = '';
            document.getElementById('productModal').classList.add('active');
        }

        function editProduct(id, name, price, color, image) {
            document.getElementById('productModalTitle').textContent = 'ویرایش محصول';
            document.getElementById('productAction').value = 'update_product';
            document.getElementById('productId').value = id;
            document.getElementById('productName').value = name;
            document.getElementById('productPrice').value = price;
            document.getElementById('productColor').value = color;
            document.getElementById('productImage').value = image;
            document.getElementById('productModal').classList.add('active');
        }

        function openVariantModal(productId, productName) {
            document.getElementById('variantProductId').value = productId;
            document.getElementById('variantProductName').textContent = productName;
            document.getElementById('variantForm').reset();
            loadVariants(productId);
            document.getElementById('variantModal').classList.add('active');
        }

        function openPaymentModal() {
            document.getElementById('paymentForm').reset();
            document.getElementById('paymentModal').classList.add('active');
        }

        function closeModal(id) {
            document.getElementById(id).classList.remove('active');
        }

        // بارگذاری رنگ‌های محصول
        async function loadVariants(productId) {
            // برای سادگی، از یک درخواست جداگانه استفاده می‌کنیم
            // در نسخه واقعی می‌توانید از admin_api.php استفاده کنید
        }

        // حذف محصول
        async function deleteProduct(id) {
            if (!confirm('آیا از حذف این محصول مطمئن هستید؟')) return;

            const formData = new FormData();
            formData.append('action', 'delete_product');
            formData.append('id', id);

            try {
                const response = await fetch('admin.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                if (result.success) {
                    showToast('✅ ' + result.message);
                    setTimeout(() => location.reload(), 1000);
                } else {
                    showToast('❌ ' + result.message, true);
                }
            } catch (error) {
                showToast('❌ خطا', true);
            }
        }

        // به‌روزرسانی وضعیت سفارش
        async function updateOrderStatus(orderId, status) {
            const formData = new FormData();
            formData.append('action', 'update_order_status');
            formData.append('id', orderId);
            formData.append('status', status);

            try {
                const response = await fetch('admin.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();

                if (result.success) {
                    showToast('✅ وضعیت سفارش به‌روز شد');
                } else {
                    showToast('❌ ' + result.message, true);
                }
            } catch (error) {
                showToast('❌ خطا', true);
            }
        }

        // بستن مودال با کلیک روی پس‌زمینه
        document.querySelectorAll('.modal-overlay').forEach(overlay => {
            overlay.addEventListener('click', function(e) {
                if (e.target === this) {
                    this.classList.remove('active');
                }
            });
        });
    </script>

</body>

</html>
<?php
/**
 * =====================================================
 * فایل panel.php - پنل کاربری
 * =====================================================
 * قابلیت‌ها:
 * - نمایش اطلاعات شخصی کاربر (نام و شماره موبایل)
 * - نمایش لیست تمام سفارش‌های ثبت‌شده
 * - نمایش وضعیت هر سفارش (در انتظار / پرداخت‌شده / ارسال‌شده)
 * - دکمه خروج از حساب
 * - طراحی ریسپانسیو و هماهنگ با بقیه سایت
 */

// ۱. اتصال به دیتابیس و بررسی وضعیت لاگین
require_once 'db.php';

// اگر کاربر لاگین نکرده باشد، به صفحه ورود هدایت می‌شود
if (!isLoggedIn()) {
    header('Location: loginQwen.php');
    exit();
}

$userId = (int)$_SESSION['UserID'];

// ۲. دریافت اطلاعات کاربر از دیتابیس
$userQuery = "SELECT `FullName`, `phoneNumber` FROM `tblUsers` WHERE `UserID` = $userId LIMIT 1";
$userResult = mysqli_query($Connection, $userQuery);
$userData = mysqli_fetch_assoc($userResult);

if (!$userData) {
    session_destroy();
    header('Location: loginQwen.php');
    exit();
}

$userFullName = $userData['FullName'];
$userPhone = $userData['phoneNumber'] ?? '';

// ۳. دریافت تمام سفارش‌های کاربر، مرتب‌شده بر اساس جدیدترین
$ordersQuery = "SELECT * FROM `tblOrders` WHERE `UserID` = $userId ORDER BY `CreatedAt` DESC";
$ordersResult = mysqli_query($Connection, $ordersQuery);
$orders = [];

if ($ordersResult) {
    while ($row = mysqli_fetch_assoc($ordersResult)) {
        $orders[] = $row;
    }
}

/**
 * تابع کمکی: تبدیل وضعیت سفارش به متن و رنگ فارسی
 * @param string $status وضعیت سفارش (pending, paid, shipped, cancelled)
 * @return array شامل متن و کلاس رنگی
 */
function getOrderStatusInfo($status) {
    switch ($status) {
        case 'pending':
            return ['text' => 'در انتظار بررسی', 'class' => 'status-pending', 'icon' => '⏳'];
        case 'paid':
            return ['text' => 'پرداخت شده', 'class' => 'status-paid', 'icon' => '💳'];
        case 'shipped':
            return ['text' => 'ارسال شده', 'class' => 'status-shipped', 'icon' => '🚚'];
        case 'cancelled':
            return ['text' => 'لغو شده', 'class' => 'status-cancelled', 'icon' => '❌'];
        default:
            return ['text' => 'نامشخص', 'class' => 'status-pending', 'icon' => '❓'];
    }
}

/**
 * تابع کمکی: تبدیل تاریخ میلادی به فرمت فارسی خوانا
 * @param string $date تاریخ میلادی
 * @return string تاریخ فارسی
 */
function formatPersianDate($date) {
    if (empty($date)) return '—';
    $timestamp = strtotime($date);
    return date('Y/m/d - H:i', $timestamp);
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>پنل کاربری - تون‌هاب</title>
    
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet" />
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body { 
            font-family: 'Vazirmatn', sans-serif; 
            background: linear-gradient(135deg, #fdf2f8 0%, #faf5ff 50%, #eff6ff 100%); 
            padding: 20px; 
            direction: rtl; 
            min-height: 100vh;
        }
        
        .panel-wrapper {
            max-width: 900px;
            margin: 30px auto;
        }
        
        /* ===== هدر پنل ===== */
        .panel-header {
            background: white;
            padding: 20px 25px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .panel-title {
            font-size: 22px;
            font-weight: 700;
            color: #1f2937;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .panel-title::before {
            content: '';
            width: 4px;
            height: 28px;
            background: linear-gradient(to bottom, #ec4899, #a855f7);
            border-radius: 2px;
        }
        
        .header-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 10px 18px;
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: none;
        }
        
        .btn-primary {
            background: linear-gradient(to right, #ec4899, #a855f7);
            color: white;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(236, 72, 153, 0.3);
        }
        
        .btn-outline {
            background: white;
            color: #4b5563;
            border: 2px solid #e5e7eb;
        }
        .btn-outline:hover {
            border-color: #ec4899;
            color: #ec4899;
        }
        
        .btn-danger {
            background: #fef2f2;
            color: #dc2626;
            border: 2px solid #fecaca;
        }
        .btn-danger:hover {
            background: #fee2e2;
        }
        
        /* ===== کارت‌های اطلاعات ===== */
        .info-card {
            background: white;
            padding: 25px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            margin-bottom: 20px;
        }
        
        .info-card-title {
            font-size: 16px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding-bottom: 12px;
            border-bottom: 2px solid #f3f4f6;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .info-item {
            background: #f9fafb;
            padding: 15px;
            border-radius: 10px;
            border-right: 3px solid #ec4899;
        }
        
        .info-label {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 15px;
            font-weight: 700;
            color: #1f2937;
            word-break: break-word;
        }
        
        /* ===== آمار سریع ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 12px;
            margin-bottom: 20px;
        }
        
        .stat-card {
            background: white;
            padding: 18px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
            text-align: center;
        }
        
        .stat-icon {
            font-size: 28px;
            margin-bottom: 8px;
        }
        
        .stat-value {
            font-size: 22px;
            font-weight: 700;
            color: #1f2937;
        }
        
        .stat-label {
            font-size: 12px;
            color: #6b7280;
            margin-top: 4px;
        }
        
        /* ===== لیست سفارشات ===== */
        .orders-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        
        .order-card {
            background: white;
            border-radius: 12px;
            padding: 18px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
            border: 1px solid #f3f4f6;
            transition: all 0.2s;
        }
        
        .order-card:hover {
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            transform: translateY(-2px);
        }
        
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            flex-wrap: wrap;
            gap: 10px;
            padding-bottom: 12px;
            border-bottom: 1px dashed #e5e7eb;
        }
        
        .order-id {
            font-size: 13px;
            color: #6b7280;
        }
        
        .order-id strong {
            color: #1f2937;
            font-size: 15px;
        }
        
        .order-date {
            font-size: 12px;
            color: #9ca3af;
        }
        
        /* ===== بج وضعیت ===== */
        .status-badge {
            padding: 6px 14px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }
        .status-paid {
            background: #dbeafe;
            color: #1e40af;
        }
        .status-shipped {
            background: #d1fae5;
            color: #065f46;
        }
        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }
        
        /* ===== جزئیات محصول ===== */
        .order-body {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }
        
        .product-info {
            flex: 1;
            min-width: 200px;
        }
        
        .product-name {
            font-size: 15px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 4px;
        }
        
        .product-meta {
            font-size: 12px;
            color: #6b7280;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .product-meta span {
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        
        .color-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: 2px solid white;
            box-shadow: 0 1px 2px rgba(0,0,0,0.2);
            display: inline-block;
        }
        
        .order-price {
            text-align: left;
            min-width: 120px;
        }
        
        .price-value {
            font-size: 16px;
            font-weight: 700;
            color: #ec4899;
        }
        
        .price-qty {
            font-size: 12px;
            color: #6b7280;
        }
        
        /* ===== آدرس سفارش ===== */
        .order-address {
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid #f3f4f6;
            font-size: 12px;
            color: #6b7280;
            display: flex;
            align-items: flex-start;
            gap: 6px;
        }
        
        .order-address strong {
            color: #4b5563;
        }
        
        /* ===== حالت خالی ===== */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
        }
        
        .empty-icon {
            font-size: 70px;
            margin-bottom: 15px;
            opacity: 0.6;
        }
        
        .empty-title {
            font-size: 20px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 8px;
        }
        
        .empty-desc {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 25px;
            line-height: 1.7;
        }
        
        /* ===== فوتر ===== */
        .panel-footer {
            text-align: center;
            padding: 20px;
            color: #6b7280;
            font-size: 13px;
        }
        
        /* ===== ریسپانسیو ===== */
        @media (max-width: 640px) {
            body { padding: 12px; }
            .panel-header { padding: 15px; }
            .panel-title { font-size: 18px; }
            .info-card { padding: 18px; }
            .order-card { padding: 14px; }
            .order-body { flex-direction: column; align-items: flex-start; }
            .order-price { text-align: right; width: 100%; }
        }
    </style>
</head>
<body>

    <div class="panel-wrapper">
        
        <!-- ===== هدر پنل ===== -->
        <div class="panel-header">
            <div class="panel-title">پنل کاربری</div>
            <div class="header-actions">
                <a href="index.php" class="btn btn-primary">
                    🏠 بازگشت به فروشگاه
                </a>
                <a href="logout.php" class="btn btn-danger" onclick="return confirm('آیا مطمئن هستید که می‌خواهید از حساب خود خارج شوید؟');">
                    🚪 خروج
                </a>
            </div>
        </div>

        <!-- ===== آمار سریع ===== -->
        <?php if (count($orders) > 0): ?>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">📦</div>
                <div class="stat-value"><?= count($orders) ?></div>
                <div class="stat-label">کل سفارش‌ها</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">⏳</div>
                <div class="stat-value">
                    <?= count(array_filter($orders, fn($o) => $o['Status'] === 'pending')) ?>
                </div>
                <div class="stat-label">در انتظار</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🚚</div>
                <div class="stat-value">
                    <?= count(array_filter($orders, fn($o) => $o['Status'] === 'shipped')) ?>
                </div>
                <div class="stat-label">ارسال شده</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">✅</div>
                <div class="stat-value">
                    <?= count(array_filter($orders, fn($o) => $o['Status'] === 'paid')) ?>
                </div>
                <div class="stat-label">پرداخت شده</div>
            </div>
        </div>
        <?php endif; ?>

        <!-- ===== اطلاعات شخصی ===== -->
        <div class="info-card">
            <div class="info-card-title">
                <span>👤</span>
                <span>اطلاعات شخصی</span>
            </div>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">نام و نام خانوادگی</div>
                    <div class="info-value"><?= htmlspecialchars($userFullName, ENT_QUOTES, 'UTF-8') ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">شماره موبایل</div>
                    <div class="info-value" dir="ltr"><?= htmlspecialchars($userPhone, ENT_QUOTES, 'UTF-8') ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label">شناسه کاربری</div>
                    <div class="info-value">#<?= $userId ?></div>
                </div>
            </div>
        </div>

        <!-- ===== لیست سفارشات ===== -->
        <?php if (count($orders) > 0): ?>
            <div class="info-card">
                <div class="info-card-title">
                    <span>🛍️</span>
                    <span>سفارش‌های من</span>
                </div>
                
                <div class="orders-list">
                    <?php foreach ($orders as $order): 
                        $statusInfo = getOrderStatusInfo($order['Status']);
                    ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div>
                                <div class="order-id">
                                    سفارش <strong>#<?= $order['OrderID'] ?></strong>
                                </div>
                                <div class="order-date">
                                    📅 <?= formatPersianDate($order['CreatedAt']) ?>
                                </div>
                            </div>
                            <span class="status-badge <?= $statusInfo['class'] ?>">
                                <span><?= $statusInfo['icon'] ?></span>
                                <span><?= $statusInfo['text'] ?></span>
                            </span>
                        </div>
                        
                        <div class="order-body">
                            <div class="product-info">
                                <div class="product-name"><?= htmlspecialchars($order['ProductName']) ?></div>
                                <div class="product-meta">
                                    <span>
                                        <span class="color-dot" style="background-color: <?= htmlspecialchars($order['Color']) ?>"></span>
                                        رنگ: <?= htmlspecialchars($order['Color']) ?>
                                    </span>
                                    <span>📦 تعداد: <?= (int)$order['Quantity'] ?></span>
                                </div>
                            </div>
                            <div class="order-price">
                                <div class="price-value"><?= htmlspecialchars($order['Price']) ?> تومان</div>
                            </div>
                        </div>
                        
                        <?php if (!empty($order['Address'])): ?>
                        <div class="order-address">
                            <span>📍</span>
                            <span>
                                <strong>آدرس:</strong>
                                <?= htmlspecialchars($order['Address']) ?>
                                <?php if (!empty($order['PostalCode'])): ?>
                                    | کد پستی: <span dir="ltr"><?= htmlspecialchars($order['PostalCode']) ?></span>
                                <?php endif; ?>
                            </span>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php else: ?>
            <!-- حالت خالی: کاربر هنوز سفارشی ثبت نکرده -->
            <div class="empty-state">
                <div class="empty-icon">🛒</div>
                <div class="empty-title">هنوز سفارشی ثبت نکرده‌اید</div>
                <div class="empty-desc">
                    با اولین خرید خود از تون‌هاب، سفارش‌های شما در این صفحه نمایش داده خواهند شد.<br>
                    همین حالا محصولات ما را مشاهده کنید!
                </div>
                <a href="index.php" class="btn btn-primary">
                    🛍️ مشاهده محصولات
                </a>
            </div>
        <?php endif; ?>

        <!-- ===== فوتر ===== -->
        <div class="panel-footer">
            © ۱۴۰۴ تون‌هاب شاپ — تمامی حقوق محفوظ است.
        </div>
        
    </div>

</body>
</html>
<?php
/**
 * =====================================================
 * فایل checkout.php - صفحه نهایی ثبت سفارش (نسخه کامل)
 * =====================================================
 * قابلیت‌ها:
 * - نمایش اطلاعات کاربر از دیتابیس
 * - نمایش جمع تعداد و جمع مبلغ محصولات
 * - فرم آدرس کامل و کد پستی
 * - ذخیره کامل سفارش در دیتابیس
 */

// ۱. اتصال به دیتابیس و بررسی وضعیت لاگین
require_once 'db.php';

// اگر کاربر لاگین نکرده باشد، به صفحه ورود هدایت می‌شود
if (!isLoggedIn()) {
    header('Location: loginQwen.php');
    exit();
}

$userId = (int)$_SESSION['UserID'];
$userName = $_SESSION['FullName'] ?? 'کاربر';

// ۲. دریافت اطلاعات کامل کاربر از دیتابیس
$userQuery = "SELECT `FullName`, `phoneNumber` FROM `tblUsers` WHERE `UserID` = $userId LIMIT 1";
$userResult = mysqli_query($Connection, $userQuery);
$userData = mysqli_fetch_assoc($userResult);

// اگر کاربر در دیتابیس پیدا نشد (حالت غیرعادی)
if (!$userData) {
    session_destroy();
    header('Location: loginQwen.php');
    exit();
}

$userFullName = $userData['FullName'];
$userPhone = $userData['phoneNumber'] ?? '';

// ۳. پردازش درخواست ثبت سفارش (AJAX)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawData = file_get_contents('php://input');
    $requestData = json_decode($rawData, true);

    $response = ['success' => false, 'message' => ''];

    if (empty($requestData['cart']) || !is_array($requestData['cart'])) {
        $response['message'] = 'سبد خرید خالی است.';
    } elseif (empty($requestData['address']) || empty($requestData['postalCode'])) {
        $response['message'] = 'لطفاً آدرس و کد پستی را کامل وارد کنید.';
    } elseif (!preg_match('/^\d{10}$/', $requestData['postalCode'])) {
        $response['message'] = 'کد پستی باید دقیقاً ۱۰ رقم باشد.';
    } else {
        $cartData = $requestData['cart'];
        $address = sanitize($requestData['address']);
        $postalCode = sanitize($requestData['postalCode']);
        $successCount = 0;

        // ثبت هر آیتم سبد خرید به عنوان یک سفارش جداگانه
        foreach ($cartData as $item) {
            $productId = (int)($item['id'] ?? 0);
            $productName = sanitize($item['name'] ?? 'محصول نامشخص');
            $color = sanitize($item['color'] ?? 'نامشخص');
            $quantity = (int)($item['quantity'] ?? 1);
            $price = sanitize($item['price'] ?? '۰');

            $query = "INSERT INTO `tblOrders` 
                      (`UserID`, `PhoneNumber`, `ProductID`, `ProductName`, `Color`, `Quantity`, `Price`, `Address`, `PostalCode`, `Status`) 
                      VALUES 
                      ('$userId', '$userPhone', '$productId', '$productName', '$color', '$quantity', '$price', '$address', '$postalCode', 'pending')";
            
            if (mysqli_query($Connection, $query)) {
                $successCount++;
            }
        }

        if ($successCount === count($cartData)) {
            $response = ['success' => true, 'message' => 'سفارش شما با موفقیت ثبت شد!'];
        } else {
            $response['message'] = 'خطا در ثبت برخی از اقلام سفارش. لطفاً با پشتیبانی تماس بگیرید.';
        }
    }

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit();
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تکمیل خرید - تون‌هاب</title>
    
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
        
        .checkout-wrapper {
            max-width: 600px;
            margin: 30px auto;
        }
        
        .checkout-container { 
            background: white; 
            padding: 30px; 
            border-radius: 20px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.08); 
            margin-bottom: 20px;
        }
        
        .page-title { 
            text-align: center; 
            color: #1f2937; 
            margin-bottom: 25px; 
            font-size: 24px; 
            position: relative;
            padding-bottom: 15px;
        }
        .page-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            right: 50%;
            transform: translateX(50%);
            width: 60px;
            height: 3px;
            background: linear-gradient(to right, #ec4899, #a855f7);
            border-radius: 9999px;
        }
        
        /* ===== بخش اطلاعات کاربر ===== */
        .user-info-box { 
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); 
            border: 1px solid #bbf7d0; 
            border-radius: 12px; 
            padding: 18px; 
            margin-bottom: 20px; 
        }
        .user-info-title {
            font-size: 13px;
            color: #166534;
            font-weight: 700;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .user-info-row { 
            display: flex; 
            align-items: center; 
            gap: 10px; 
            font-size: 14px;
            color: #1f2937;
            margin-bottom: 8px;
        }
        .user-info-row:last-child { margin-bottom: 0; }
        .user-info-label { color: #6b7280; min-width: 70px; }
        .user-info-value { font-weight: 600; color: #1f2937; }
        
        /* ===== بخش فرم آدرس ===== */
        .form-section-title {
            font-size: 15px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .form-group { margin-bottom: 15px; }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }
        .form-label .required { color: #ef4444; }
        .form-input {
            width: 100%;
            padding: 12px 14px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
            color: #1f2937;
            transition: all 0.2s;
            background: #f9fafb;
        }
        .form-input:focus {
            outline: none;
            border-color: #ec4899;
            background: white;
            box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.1);
        }
        .form-input.error {
            border-color: #ef4444;
            background: #fef2f2;
        }
        textarea.form-input {
            resize: vertical;
            min-height: 90px;
            line-height: 1.7;
        }
        .form-hint {
            font-size: 12px;
            color: #6b7280;
            margin-top: 4px;
        }
        .form-error {
            font-size: 12px;
            color: #ef4444;
            margin-top: 4px;
            display: none;
        }
        .form-error.show { display: block; }
        
        /* ===== بخش خلاصه سفارش ===== */
        .order-summary { 
            background: #f9fafb;
            border-radius: 12px;
            padding: 15px;
            max-height: 280px; 
            overflow-y: auto; 
            margin-bottom: 15px;
        }
        .order-summary::-webkit-scrollbar { width: 6px; }
        .order-summary::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }
        
        .order-item { 
            display: flex; 
            justify-content: space-between; 
            align-items: center;
            padding: 10px 0; 
            border-bottom: 1px solid #e5e7eb; 
        }
        .order-item:last-child { border-bottom: none; }
        .item-name { font-weight: 700; color: #1f2937; font-size: 14px; }
        .item-details { font-size: 12px; color: #6b7280; margin-top: 3px; }
        .item-price { color: #ec4899; font-weight: 700; font-size: 14px; }
        
        /* ===== بخش جمع کل ===== */
        .totals-box {
            background: linear-gradient(135deg, #fdf2f8 0%, #faf5ff 100%);
            border: 2px solid #fbcfe8;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
        }
        .total-row { 
            display: flex; 
            justify-content: space-between; 
            padding: 8px 0; 
            font-size: 14px;
            color: #4b5563;
        }
        .total-row.grand-total {
            border-top: 2px dashed #e5e7eb;
            margin-top: 8px;
            padding-top: 12px;
            font-size: 16px;
            font-weight: 700;
            color: #1f2937;
        }
        .total-row.grand-total .total-value {
            color: #ec4899;
            font-size: 18px;
        }
        .total-label { display: flex; align-items: center; gap: 6px; }
        .total-value { font-weight: 700; }
        
        /* ===== دکمه تایید ===== */
        .btn-confirm { 
            width: 100%; 
            padding: 16px; 
            background: linear-gradient(to right, #ec4899, #a855f7); 
            color: white; 
            border: none; 
            border-radius: 12px; 
            font-size: 16px; 
            font-weight: 700; 
            font-family: inherit;
            cursor: pointer; 
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        .btn-confirm:hover:not(:disabled) { 
            opacity: 0.95; 
            transform: translateY(-2px); 
            box-shadow: 0 10px 20px rgba(236, 72, 153, 0.3); 
        }
        .btn-confirm:disabled { 
            background: #d1d5db; 
            cursor: not-allowed; 
            transform: none; 
        }
        
        .empty-cart-msg { text-align: center; color: #6b7280; padding: 30px 0; }
        .empty-cart-msg a { color: #ec4899; text-decoration: none; font-weight: 700; }
        
        .loading-spinner { 
            display: none; 
            width: 22px; 
            height: 22px; 
            border: 3px solid rgba(255,255,255,0.3); 
            border-radius: 50%; 
            border-top-color: white; 
            animation: spin 0.8s linear infinite; 
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* ===== پیام موفقیت ===== */
        .success-view { 
            text-align: center; 
            padding: 40px 20px; 
            display: none; 
        }
        .success-icon { 
            width: 90px; 
            height: 90px; 
            background: linear-gradient(135deg, #10b981, #059669); 
            color: white; 
            border-radius: 50%; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            margin: 0 auto 20px; 
            font-size: 45px;
            animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3);
        }
        @keyframes popIn { from { transform: scale(0); } to { transform: scale(1); } }
        .success-title { color: #166534; margin-bottom: 12px; font-size: 22px; }
        .success-desc { color: #4b5563; margin-bottom: 30px; line-height: 1.8; font-size: 14px; }
        
        .back-link { 
            display: inline-block; 
            margin-top: 15px; 
            color: #6b7280; 
            text-decoration: none; 
            font-size: 14px; 
            transition: color 0.2s; 
        }
        .back-link:hover { color: #ec4899; }
        
        /* ===== ریسپانسیو ===== */
        @media (max-width: 640px) {
            .checkout-container { padding: 20px; }
            .page-title { font-size: 20px; }
        }
    </style>
</head>
<body>

    <div class="checkout-wrapper">
        <!-- ===== فرم اصلی چک‌اوت ===== -->
        <div class="checkout-container" id="checkoutForm">
            <h2 class="page-title">تکمیل خرید</h2>
            
            <!-- اطلاعات کاربر از دیتابیس -->
            <div class="user-info-box">
                <div class="user-info-title">
                    <span>👤</span>
                    <span>اطلاعات خریدار</span>
                </div>
                <div class="user-info-row">
                    <span class="user-info-label">نام:</span>
                    <span class="user-info-value"><?= htmlspecialchars($userFullName, ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="user-info-row">
                    <span class="user-info-label">موبایل:</span>
                    <span class="user-info-value" dir="ltr"><?= htmlspecialchars($userPhone, ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            </div>

            <!-- فرم آدرس و کد پستی -->
            <div class="form-section-title">
                <span>📍</span>
                <span>آدرس ارسال سفارش</span>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="addressInput">
                    آدرس کامل <span class="required">*</span>
                </label>
                <textarea 
                    id="addressInput" 
                    class="form-input" 
                    placeholder="استان، شهر، خیابان، کوچه، پلاک، واحد..."
                    rows="3"
                ></textarea>
                <div class="form-hint">لطفاً آدرس دقیق و کامل را وارد کنید.</div>
                <div class="form-error" id="addressError">لطفاً آدرس کامل را وارد کنید (حداقل ۱۰ کاراکتر).</div>
            </div>

            <div class="form-group">
                <label class="form-label" for="postalCodeInput">
                    کد پستی <span class="required">*</span>
                </label>
                <input 
                    type="text" 
                    id="postalCodeInput" 
                    class="form-input" 
                    placeholder="مثال: 1234567890"
                    maxlength="10"
                    inputmode="numeric"
                    pattern="\d{10}"
                />
                <div class="form-hint">کد پستی ۱۰ رقمی (فقط اعداد)</div>
                <div class="form-error" id="postalCodeError">کد پستی باید دقیقاً ۱۰ رقم باشد.</div>
            </div>

            <!-- خلاصه سفارش -->
            <div class="form-section-title" style="margin-top: 25px;">
                <span>🛒</span>
                <span>خلاصه سفارش</span>
            </div>
            
            <div id="orderSummary" class="order-summary">
                <p style="text-align:center; color:#6b7280; padding: 20px 0;">در حال بارگذاری سبد خرید...</p>
            </div>

            <!-- جمع کل -->
            <div class="totals-box" id="totalsBox" style="display:none;">
                <div class="total-row">
                    <span class="total-label">📦 تعداد کل اقلام:</span>
                    <span class="total-value" id="totalItemsCount">0 عدد</span>
                </div>
                <div class="total-row">
                    <span class="total-label">🏷️ مجموع مبلغ:</span>
                    <span class="total-value" id="totalPriceSum">0 تومان</span>
                </div>
            </div>

            <button type="button" class="btn-confirm" id="confirmOrderBtn">
                <span id="btnText">✓ تایید و ثبت نهایی سفارش</span>
                <div class="loading-spinner" id="btnSpinner"></div>
            </button>
            
            <div style="text-align: center;">
                <a href="index.php" class="back-link">← بازگشت به فروشگاه</a>
            </div>
        </div>

        <!-- ===== پیام موفقیت ===== -->
        <div class="checkout-container success-view" id="successView">
            <div class="success-icon">✓</div>
            <h2 class="success-title">سفارش شما با موفقیت ثبت شد!</h2>
            <p class="success-desc">
                کد پیگیری سفارش شما در پنل کاربری قابل مشاهده است.<br>
                تیم پشتیبانی تون‌هاب به زودی برای هماهنگی ارسال با شما تماس خواهد گرفت.
            </p>
            <a href="index.php" class="btn-confirm" style="text-decoration: none; max-width: 300px; margin: 0 auto;">
                بازگشت به صفحه اصلی
            </a>
            <br>
            <a href="index.php" class="back-link">مشاهده محصولات بیشتر</a>
        </div>
    </div>

    <!-- ===== منطق جاوااسکریپت ===== -->
    <script>
        const CART_STORAGE_KEY = 'toonhub_cart';

        /**
         * تبدیل اعداد فارسی/عربی به انگلیسی
         * مثال: "۴۵۰,۰۰۰" → 450000
         */
        function persianToEnglishNumber(str) {
            if (!str) return 0;
            const persianDigits = ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'];
            const arabicDigits = ['٠','١','٢','٣','٤','٥','٦','٧','٨','٩'];
            
            let result = String(str);
            
            // جایگزینی اعداد فارسی
            persianDigits.forEach((digit, index) => {
                result = result.replace(new RegExp(digit, 'g'), index);
            });
            
            // جایگزینی اعداد عربی
            arabicDigits.forEach((digit, index) => {
                result = result.replace(new RegExp(digit, 'g'), index);
            });
            
            // حذف کاما و فاصله
            result = result.replace(/[,،\s]/g, '');
            
            const num = parseInt(result, 10);
            return isNaN(num) ? 0 : num;
        }

        /**
         * فرمت کردن عدد به صورت فارسی با کاما
         * مثال: 450000 → "۴۵۰,۰۰۰"
         */
        function formatPersianNumber(num) {
            if (num === 0) return '۰';
            const englishStr = num.toLocaleString('en-US');
            const persianDigits = ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'];
            return englishStr.replace(/\d/g, d => persianDigits[d]);
        }

        // دریافت سبد خرید از LocalStorage
        function getCart() {
            try {
                const stored = localStorage.getItem(CART_STORAGE_KEY);
                return stored ? JSON.parse(stored) : [];
            } catch (e) {
                return [];
            }
        }

        // نمایش خلاصه سفارش + محاسبه جمع
        function renderOrderSummary() {
            const cart = getCart();
            const summaryDiv = document.getElementById('orderSummary');
            const confirmBtn = document.getElementById('confirmOrderBtn');
            const totalsBox = document.getElementById('totalsBox');

            if (cart.length === 0) {
                summaryDiv.innerHTML = `
                    <div class="empty-cart-msg">
                        <div style="font-size: 40px; margin-bottom: 10px;">🛒</div>
                        سبد خرید شما خالی است.<br>
                        <a href="index.php">بازگشت به فروشگاه و انتخاب محصول</a>
                    </div>`;
                confirmBtn.style.display = 'none';
                totalsBox.style.display = 'none';
                return;
            }

            let html = '';
            let totalItems = 0;
            let totalPrice = 0;
            
            cart.forEach(item => {
                const qty = parseInt(item.quantity) || 1;
                const unitPrice = persianToEnglishNumber(item.price);
                const itemTotal = unitPrice * qty;
                
                totalItems += qty;
                totalPrice += itemTotal;
                
                html += `
                    <div class="order-item">
                        <div style="flex: 1;">
                            <div class="item-name">${item.name}</div>
                            <div class="item-details">
                                ${qty} عدد × ${item.price} تومان
                                ${item.variantName ? '| رنگ: ' + item.variantName : ''}
                            </div>
                        </div>
                        <div class="item-price">${formatPersianNumber(itemTotal)}</div>
                    </div>
                `;
            });

            summaryDiv.innerHTML = html;
            
            // نمایش جمع کل
            document.getElementById('totalItemsCount').textContent = formatPersianNumber(totalItems) + ' عدد';
            document.getElementById('totalPriceSum').textContent = formatPersianNumber(totalPrice) + ' تومان';
            totalsBox.style.display = 'block';
        }

        // اعتبارسنجی فرم
        function validateForm() {
            const address = document.getElementById('addressInput').value.trim();
            const postalCode = document.getElementById('postalCodeInput').value.trim();
            const addressError = document.getElementById('addressError');
            const postalCodeError = document.getElementById('postalCodeError');
            const addressInput = document.getElementById('addressInput');
            const postalCodeInput = document.getElementById('postalCodeInput');
            
            let isValid = true;
            
            // بررسی آدرس
            if (address.length < 10) {
                addressError.classList.add('show');
                addressInput.classList.add('error');
                isValid = false;
            } else {
                addressError.classList.remove('show');
                addressInput.classList.remove('error');
            }
            
            // بررسی کد پستی (دقیقاً ۱۰ رقم)
            if (!/^\d{10}$/.test(postalCode)) {
                postalCodeError.classList.add('show');
                postalCodeInput.classList.add('error');
                isValid = false;
            } else {
                postalCodeError.classList.remove('show');
                postalCodeInput.classList.remove('error');
            }
            
            return isValid ? { address, postalCode } : null;
        }

        // حذف کلاس error هنگام تایپ کاربر
        document.getElementById('addressInput').addEventListener('input', function() {
            this.classList.remove('error');
            document.getElementById('addressError').classList.remove('show');
        });
        document.getElementById('postalCodeInput').addEventListener('input', function() {
            // فقط اعداد را قبول کن
            this.value = this.value.replace(/\D/g, '');
            this.classList.remove('error');
            document.getElementById('postalCodeError').classList.remove('show');
        });

        // ارسال سفارش به سرور
        document.getElementById('confirmOrderBtn').addEventListener('click', async function() {
            const cart = getCart();
            if (cart.length === 0) return;

            // اعتبارسنجی فرم
            const formData = validateForm();
            if (!formData) {
                // اسکرول به اولین فیلد دارای خطا
                const firstError = document.querySelector('.form-input.error');
                if (firstError) firstError.focus();
                return;
            }

            const btn = this;
            const btnText = document.getElementById('btnText');
            const btnSpinner = document.getElementById('btnSpinner');

            // حالت لودینگ
            btn.disabled = true;
            btnText.style.display = 'none';
            btnSpinner.style.display = 'block';

            try {
                const response = await fetch('checkout.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json; charset=utf-8' },
                    body: JSON.stringify({
                        cart: cart,
                        address: formData.address,
                        postalCode: formData.postalCode
                    })
                });

                const result = await response.json();

                if (result.success) {
                    // پاک کردن سبد خرید
                    localStorage.removeItem(CART_STORAGE_KEY);
                    
                    // نمایش پیام موفقیت
                    document.getElementById('checkoutForm').style.display = 'none';
                    document.getElementById('successView').style.display = 'block';
                    
                    // اسکرول به بالای صفحه
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                } else {
                    alert('⚠️ خطا: ' + result.message);
                    btn.disabled = false;
                    btnText.style.display = 'block';
                    btnSpinner.style.display = 'none';
                }
            } catch (error) {
                console.error('Error:', error);
                alert('⚠️ خطا در برقراری ارتباط با سرور. لطفاً دوباره تلاش کنید.');
                btn.disabled = false;
                btnText.style.display = 'block';
                btnSpinner.style.display = 'none';
            }
        });

        // اجرای اولیه
        renderOrderSummary();
    </script>
</body>
</html>
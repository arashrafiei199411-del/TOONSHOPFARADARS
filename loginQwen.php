<?php
// ۱. فعال‌سازی نمایش خطاها (برای اطمینان در محیط توسعه)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ۲. شروع ایمن سشن
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


// اگر مدیر قبلاً لاگین کرده باشد، مستقیم به پنل مدیریت برود
if (isset($_SESSION['IsAdmin']) && $_SESSION['IsAdmin'] === true) {
    header('location: admin.php');
    exit();
}



// ۳. اگر کاربر قبلاً لاگین کرده باشد، او را مستقیماً هدایت می‌کنیم
if (isset($_SESSION['UserID'])) {
    header('location: index.php'); // هدایت به فایل مدنظر شما
    exit();
}

// ۴. اتصال به دیتابیس جدید شما
$Connection = mysqli_connect('localhost', 'root', '', 'dbpaneltoonhubshop1');

if (!$Connection) {
    die("<h3 style='color:red; text-align:center; margin-top:50px;'>خطا در اتصال به دیتابیس: " . mysqli_connect_error() . "</h3>");
}

// تنظیم کاراکترست برای پشتیبانی کامل از زبان فارسی
mysqli_set_charset($Connection, "utf8mb4");

$Errors = [];
$FullName = '';
$PhoneNumber = '';
$redirectUrl = ''; // متغیر برای ذخیره آدرس انتقال پس از موفقیت

// ۵. پردازش فرم ارسالی
if (isset($_POST['Submit'])) {
    // دریافت و پاکسازی ورودی‌ها
    $FullName = trim(mysqli_real_escape_string($Connection, $_POST['FullName']));
    $PhoneNumber = trim(mysqli_real_escape_string($Connection, $_POST['PhoneNumber']));

    // اعتبارسنجی نام
    if (empty($FullName)) {
        $Errors[] = 'لطفاً نام و نام خانوادگی خود را وارد کنید.';
    }

    // اعتبارسنجی شماره موبایل (الگوی استاندارد ایران)
    if (empty($PhoneNumber)) {
        $Errors[] = 'لطفاً شماره موبایل خود را وارد کنید.';
    } elseif (!preg_match('/^09[0-9]{9}$/', $PhoneNumber)) {
        $Errors[] = 'شماره موبایل معتبر نیست. (مثال: 09123456789)';
    }

    // اگر خطایی وجود نداشت، عملیات دیتابیس را انجام می‌دهیم
    if (empty($Errors)) {
        // جستجوی کاربر بر اساس شماره موبایل (نام ستون دقیقاً PhoneNumber است)
        $SelectQuery = "SELECT `UserID`, `FullName` FROM `tblUsers` WHERE `PhoneNumber` = '$PhoneNumber'";
        $Select = mysqli_query($Connection, $SelectQuery);

        if (!$Select) {
            $Errors[] = "خطای دیتابیس در جستجو: " . mysqli_error($Connection);
        } else {
            $ResultSelect = mysqli_fetch_assoc($Select);

            if ($ResultSelect) {
                // حالت اول: کاربر قبلاً ثبت‌نام کرده است -> ورود خودکار
                $_SESSION['UserID'] = $ResultSelect['UserID'];
                $_SESSION['FullName'] = $ResultSelect['FullName'];
            } else {
                // حالت دوم: کاربر جدید است -> ثبت‌نام در دیتابیس
                $InsertQuery = "INSERT INTO `tblUsers` (`FullName`, `PhoneNumber`) VALUES ('$FullName', '$PhoneNumber')";
                if (mysqli_query($Connection, $InsertQuery)) {
                    $_SESSION['UserID'] = mysqli_insert_id($Connection);
                    $_SESSION['FullName'] = $FullName;
                } else {
                    $Errors[] = "خطا در ثبت نام: " . mysqli_error($Connection);
                }
            }

            // اگر همه چیز موفقیت‌آمیز بود، آدرس انتقال را تنظیم می‌کنیم
            if (empty($Errors)) {
                // ===== تشخیص مدیر سایت =====
                $adminName = 'Arash1124';
                $adminPhone = '09226489560';

                if ($FullName === $adminName && $PhoneNumber === $adminPhone) {
                    // کاربر مدیر است → ذخیره در سشن و هدایت به پنل مدیریت
                    $_SESSION['IsAdmin'] = true;
                    $redirectUrl = 'admin.php';
                } else {
                    // کاربر عادی است → هدایت به صفحه اصلی
                    $_SESSION['IsAdmin'] = false;
                    $redirectUrl = 'index.php';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ورود / ثبت‌نام</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background-color: #f8f9fa;
            font-family: Tahoma, 'Segoe UI', sans-serif;
        }

        .form-signin {
            max-width: 380px;
            padding: 30px;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            width: 100%;
        }

        .form-signin img {
            width: 70px;
            height: 70px;
            object-fit: contain;
            margin-bottom: 15px;
        }

        .error-message {
            background-color: #fff5f5;
            color: #c53030;
            border: 1px solid #feb2b2;
            padding: 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 20px;
        }

        .btn-primary {
            background-color: #0d6efd;
            border: none;
            font-weight: bold;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
        }
    </style>
</head>

<body>
    <main class="form-signin">
        <!-- لوگوی سایت (در صورت نیاز از کامنت خارج کنید و آدرس عکس را بدهید) -->
        <img class="d-block mx-auto" src="img/1_nobg.png.webp" alt="Logo">

        <h3 class="h4 mb-4 fw-normal text-center">ثبت‌نام سریع</h3>

        <!-- نمایش خطاها -->
        <?php if (count($Errors) >= 1): ?>
            <div class="error-message">
                <ul class="mb-0 pe-3">
                    <?php foreach ($Errors as $Error): ?>
                        <li><?= htmlspecialchars($Error, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- فرم ورود / ثبت نام -->
        <form action="" method="post">
            <div class="form-floating mb-3">
                <input type="text" name="FullName" class="form-control" id="floatingFullName" placeholder="نام و نام خانوادگی" value="<?= htmlspecialchars($FullName, ENT_QUOTES, 'UTF-8'); ?>" required>
                <label for="floatingFullName">نام و نام خانوادگی</label>
            </div>

            <div class="form-floating mb-4">
                <input type="tel" name="PhoneNumber" class="form-control" id="floatingPhone" placeholder="09123456789" pattern="09[0-9]{9}" value="<?= htmlspecialchars($PhoneNumber, ENT_QUOTES, 'UTF-8'); ?>" required>
                <label for="floatingPhone">شماره موبایل</label>
            </div>

            <button class="btn btn-primary w-100 py-2 mb-2" type="submit" name="Submit">
                ادامه فرآیند خرید
            </button>

            <p class="text-center text-muted small mb-0">
                با وارد کردن نام و شماره موبایل، به صورت خودکار ثبت‌نام می‌شوید.
            </p>
        </form>
    </main>

    <!-- ================= مودال موفقیت ================= -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered"> <!-- modal-dialog-centered برای وسط‌چین شدن عمودی -->
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title text-success fw-bold" id="successModalLabel">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-check-circle-fill me-2" viewBox="0 0 16 16" style="vertical-align: -4px;">
                            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z" />
                        </svg>
                        عملیات موفقیت‌آمیز
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <p class="fs-5 mb-2">ورود / ثبت‌نام شما با موفقیت انجام شد.</p>
                    <p class="text-muted small">در حال انتقال به صفحه بعد...</p>
                    <!-- اسپینر لودینگ کوچک -->
                    <div class="spinner-border text-primary spinner-border-sm" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ================================================= -->



    <!-- اسکریپت مدیریت مودال و انتقال -->
    <?php if (!empty($redirectUrl)): ?>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // ۱. ساخت نمونه‌ای از مودال و نمایش آن
                var successModal = new bootstrap.Modal(document.getElementById('successModal'));
                successModal.show();

                // ۲. تنظیم تایمر برای انتقال پس از ۲.۵ ثانیه (۲۵۰۰ میلی‌ثانیه)
                setTimeout(function() {
                    window.location.href = "<?= htmlspecialchars($redirectUrl, ENT_QUOTES, 'UTF-8'); ?>";
                }, 2500);
            });
        </script>
        <!-- اسکریپت‌های بوت‌استرپ (برای کار کردن مودال الزامی است) -->
        <script src="js/bootstrap.bundle.min.js"></script>
    <?php endif; ?>

</body>

</html>
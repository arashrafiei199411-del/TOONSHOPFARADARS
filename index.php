<?php
/**
 * =====================================================
 * فایل index.php - صفحه اصلی فروشگاه
 * =====================================================
 * شامل: هیرو (کاروسل) + بخش محصولات
 */

// اتصال به دیتابیس و تعریف توابع کمکی
require_once 'db.php';

// ===== آرایه محصولات =====
// در آینده می‌توانید این آرایه را از دیتابیس بخوانید
$PRODUCTS = [
    ['id'=>1,'name'=>'کاپشن خرسی','price'=>'۴۵۰,۰۰۰','color'=>'#3B82F6','image'=>'img/13.png.webp',
     'variants'=>[
        ['color'=>'#3B82F6','name'=>'آبی','image'=>'img/13.png.webp'],
        ['color'=>'#EC4899','name'=>'صورتی','image'=>'img/24_nobg.png.webp'],
        ['color'=>'#10B981','name'=>'سبز','image'=>'img/22_nobg.png.webp'],
        ['color'=>'#F97316','name'=>'نارنجی','image'=>'img/23_nobg.png.webp']
     ]],
    ['id'=>2,'name'=>'کاپشن بچگانه','price'=>'۳۸۰,۰۰۰','color'=>'#EC4899','image'=>'img/14.png.webp',
     'variants'=>[
        ['color'=>'#EC4899','name'=>'صورتی','image'=>'img/14.png.webp'],
        ['color'=>'#A855F7','name'=>'بنفش','image'=>'img/25_nobg.png.webp'],
        ['color'=>'#EF4444','name'=>'قرمز','image'=>'img/33_nobg.png.webp']
     ]],
    ['id'=>3,'name'=>'کاپشن اسپایدرمن','price'=>'۵۲۰,۰۰۰','color'=>'#EF4444','image'=>'img/15.png.webp',
     'variants'=>[
        ['color'=>'#EF4444','name'=>'قرمز','image'=>'img/29_nobg.png.webp'],
        ['color'=>'#3B82F6','name'=>'آبی','image'=>'img/28_nobg.png.webp'],
        ['color'=>'#1F2937','name'=>'مشکی','image'=>'img/30_nobg.png.webp']
     ]],
    ['id'=>4,'name'=>'کاپشن گلی','price'=>'۴۲۰,۰۰۰','color'=>'#06B6D4','image'=>'img/16.png.webp',
     'variants'=>[
        ['color'=>'#06B6D4','name'=>'فیروزه‌ای','image'=>'img/16.png.webp'],
        ['color'=>'#EAB308','name'=>'زرد','image'=>'img/26_nobg.png.webp'],
        ['color'=>'#EC4899','name'=>'صورتی','image'=>'img/14.png.webp']
     ]],
    ['id'=>5,'name'=>'کاپشن اسپرت','price'=>'۳۹۰,۰۰۰','color'=>'#EAB308','image'=>'img/33_nobg.png.webp',
     'variants'=>[
        ['color'=>'#EAB308','name'=>'زرد','image'=>'img/33_nobg.png.webp'],
        ['color'=>'#10B981','name'=>'سبز','image'=>'img/27_nobg.png.webp'],
        ['color'=>'#3B82F6','name'=>'آبی','image'=>'img/13.png.webp'],
        ['color'=>'#EF4444','name'=>'قرمز','image'=>'img/15.png.webp']
     ]],
    ['id'=>6,'name'=>'کاپشن زمستانی','price'=>'۴۸۰,۰۰۰','color'=>'#A855F7','image'=>'img/22_nobg.png.webp',
     'variants'=>[
        ['color'=>'#A855F7','name'=>'بنفش','image'=>'img/22_nobg.png.webp'],
        ['color'=>'#1F2937','name'=>'مشکی','image'=>'img/31_nobg.png.webp'],
        ['color'=>'#EC4899','name'=>'صورتی','image'=>'img/14.png.webp']
     ]],
    ['id'=>7,'name'=>'کاپشن طبیعت','price'=>'۴۱۰,۰۰۰','color'=>'#10B981','image'=>'img/34_nobg.png.webp',
     'variants'=>[
        ['color'=>'#10B981','name'=>'سبز','image'=>'img/34_nobg.png.webp'],
        ['color'=>'#EAB308','name'=>'زرد','image'=>'img/29_nobg.png.webp'],
        ['color'=>'#F97316','name'=>'نارنجی','image'=>'img/26_nobg.png.webp']
     ]],
    ['id'=>8,'name'=>'کاپشن پاییزی','price'=>'۴۴۰,۰۰۰','color'=>'#F97316','image'=>'img/30_nobg.png.webp',
     'variants'=>[
        ['color'=>'#F97316','name'=>'نارنجی','image'=>'img/30_nobg.png.webp'],
        ['color'=>'#EAB308','name'=>'زرد','image'=>'img/29_nobg.png.webp'],
        ['color'=>'#EF4444','name'=>'قرمز','image'=>'img/27_nobg.png.webp']
     ]],
    ['id'=>9,'name'=>'کاپشن کلاسیک','price'=>'۵۰۰,۰۰۰','color'=>'#1F2937','image'=>'img/25_nobg.png.webp',
     'variants'=>[
        ['color'=>'#1F2937','name'=>'مشکی','image'=>'img/25_nobg.png.webp'],
        ['color'=>'#3B82F6','name'=>'آبی','image'=>'img/27_nobg.png.webp'],
        ['color'=>'#A855F7','name'=>'بنفش','image'=>'img/28_nobg.png.webp'],
        ['color'=>'#10B981','name'=>'سبز','image'=>'img/29_nobg.png.webp']
     ]]
];

// تبدیل آرایه محصولات به JSON برای استفاده در JavaScript
$productsJson = json_encode($PRODUCTS, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
?>
<?php require_once 'header.php'; ?>

<!-- ===== بخش هیرو (کاروسل تصاویر) ===== -->
<section class="hero" id="heroSection">
    <div class="hero-inner">
        <div class="grain" id="grainLayer"></div>
        <div class="carousel" id="heroCarousel"><!-- آیتم‌ها توسط JS ساخته می‌شوند --></div>
        <div class="nav-container">
            <div class="nav-buttons">
                <button type="button" class="nav-btn" id="nextBtn" title="بعدی">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 12H5"/><path d="M12 19l-7-7 7-7"/>
                    </svg>
                </button>
                <button type="button" class="nav-btn" id="prevBtn" title="قبلی">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14"/><path d="M12 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- ===== بخش محصولات ===== -->
<section class="products-section">
    <div class="products-container">
        <div class="section-header">
            <h2 class="section-title">محصولات ویژه</h2>
            <p class="section-subtitle">بهترین کاپشن‌های کودکانه با کیفیت عالی</p>
            <div class="section-divider"></div>
            <p class="section-hint">روی هر محصول کلیک کن تا رنگ‌های مختلف را ببینی!</p>
        </div>

        <div class="products-grid" id="productsGrid">
            <?php foreach ($PRODUCTS as $product): ?>
            <div class="product-card" data-id="<?= $product['id'] ?>">
                <div class="product-image-wrap" style="background-color: <?= $product['color'] ?>20;">
                    <img src="<?= $product['image'] ?>" alt="<?= htmlspecialchars($product['name']) ?>" loading="lazy" />
                </div>
                <div class="product-info">
                    <h3 class="product-name"><?= htmlspecialchars($product['name']) ?></h3>
                    <div class="product-price-row">
                        <span class="product-price" style="color: <?= $product['color'] ?>"><?= $product['price'] ?></span>
                        <span class="product-currency">تومان</span>
                    </div>
                    <?php if (count($product['variants']) > 1): ?>
                    <div class="color-dots-row">
                        <?php foreach (array_slice($product['variants'], 0, 4) as $v): ?>
                            <div class="color-dot-mini" style="background-color: <?= $v['color'] ?>" title="<?= $v['name'] ?>"></div>
                        <?php endforeach; ?>
                        <?php if (count($product['variants']) > 4): ?>
                            <span class="color-dots-more">+<?= count($product['variants']) - 4 ?></span>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                    <button type="button" class="add-btn" style="background-color: <?= $product['color'] ?>" data-id="<?= $product['id'] ?>">
                        مشاهده و خرید
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== مودال جزئیات محصول ===== -->
<div class="modal-overlay" id="productModalOverlay"></div>
<div class="modal-wrapper" id="productModalWrapper">
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title">جزئیات محصول</h2>
            <button type="button" class="modal-close" id="closeProductModal" title="بستن">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>
        <div class="modal-scroll">
            <div class="modal-image-wrap" id="modalImageWrap">
                <img id="modalProductImage" src="" alt="" />
                <div class="modal-image-badge">
                    <div class="modal-image-badge-dot" id="modalVariantDot"></div>
                    <span id="modalVariantName"></span>
                </div>
            </div>
            <div class="modal-body">
                <h3 class="modal-product-name" id="modalProductName"></h3>
                <div class="modal-price-row">
                    <span class="modal-price" id="modalProductPrice"></span>
                    <span class="modal-currency">تومان</span>
                </div>
                <div class="modal-colors-row" id="modalColorsRow"></div>
                <button type="button" class="modal-add-btn" id="modalAddToCartBtn">
                    افزودن به سبد خرید
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ===== داده‌های محصولات برای JavaScript ===== -->
<script id="productsData" type="application/json"><?= $productsJson ?></script>

<!-- ===== کشوی سبد خرید ===== -->
<?php require_once 'cart.php'; ?>

<!-- ===== فوتر سایت ===== -->
<?php require_once 'footer.php'; ?>
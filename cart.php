<?php
/**
 * =====================================================
 * فایل cart.php - کشوی سبد خرید
 * =====================================================
 * این فایل در انتهای index.php include می‌شود.
 * محتوای داخل آن توسط JavaScript پر می‌شود.
 */
?>

<!-- پس‌زمینه تیره وقتی سبد باز است -->
<div class="cart-overlay" id="cartOverlay"></div>

<!-- خود کشوی سبد -->
<div class="cart-drawer" id="cartDrawer">
    <!-- هدر سبد -->
    <div class="cart-header">
        <div class="cart-header-title">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
            </svg>
            <h2>سبد خرید</h2>
            <span class="cart-count-badge" id="cartCountBadge">0</span>
        </div>
        <button type="button" class="modal-close" id="closeCartBtn" title="بستن">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
        </button>
    </div>

    <!-- لیست آیتم‌ها (توسط JS پر می‌شود) -->
    <div class="cart-items" id="cartItemsContainer">
        <!-- حالت خالی -->
        <div class="cart-empty" id="cartEmptyState">
            <div class="cart-empty-icon">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                </svg>
            </div>
            <p style="color:#6b7280; font-size:18px; margin-bottom:8px;">سبد خرید خالی است</p>
            <p style="color:#9ca3af; font-size:14px;">محصولات مورد علاقه خود را اضافه کنید</p>
        </div>
    </div>

    <!-- فوتر سبد -->
    <div class="cart-footer" id="cartFooter" style="display:none;">
        <div class="cart-total-row">
            <span class="cart-total-label">تعداد کل:</span>
            <span class="cart-total-value" id="cartTotalCount">0 محصول</span>
        </div>
        <button type="button" class="cart-clear-btn" id="clearCartBtn">پاک کردن سبد</button>
        <!-- اگر کاربر لاگین نیست، به loginQwen.php برود -->
        <a href="<?= isLoggedIn() ? 'checkout.php' : 'loginQwen.php' ?>" class="cart-checkout-btn" id="checkoutBtn">
            تکمیل خرید و ثبت مشخصات
        </a>
    </div>
</div>
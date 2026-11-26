/**
 * =====================================================
 * فایل main.js - تمام منطق تعاملی سایت
 * =====================================================
 * شامل: کاروسل هیرو، مودال محصولات، سبد خرید، انیمیشن‌ها
 * 
 * این فایل کاملاً مستقل است و به هیچ کتابخانه خارجی نیاز ندارد.
 */

'use strict';

/* =========================================
   بخش ۱: دریافت داده محصولات از PHP
   ========================================= */
// آرایه محصولات از طریق تگ <script type="application/json"> در index.php ارسال شده است
const PRODUCTS = JSON.parse(document.getElementById('productsData').textContent);

/* =========================================
   بخش ۲: تعریف تصاویر هیرو (کاروسل)
   ========================================= */
const HERO_IMAGES = [
    { src: 'img/20.png',         bg: '#E5E7EB', name: 'کاراکتر ۱' },
    { src: 'img/19.png',         bg: '#DBEAFE', name: 'کاراکتر ۲' },
    { src: 'img/18.png',         bg: '#FEF3C7', name: 'کاراکتر ۳' },
    { src: 'img/17.png',         bg: '#F3F4F6', name: 'کاراکتر ۴' },
    { src: 'img/26_nobg.png',    bg: '#FCE7F3', name: 'کاراکتر ۵' },
    { src: 'img/25_nobg.png',    bg: '#D1FAE5', name: 'کاراکتر ۶' },
    { src: 'img/24_nobg.png',    bg: '#FEF9C3', name: 'کاراکتر ۷' },
    { src: 'img/23_nobg.png',    bg: '#E0E7FF', name: 'کاراکتر ۸' },
    { src: 'img/22_nobg.png',    bg: '#FEE2E2', name: 'کاراکتر ۹' },
    { src: 'img/21_nobg.png',    bg: '#CCFBF1', name: 'کاراکتر ۱۰' },
];
const TOTAL_CHARACTERS = HERO_IMAGES.length;

/* =========================================
   بخش ۳: پیش‌لود کردن تصاویر (جلوگیری از لگ)
   ========================================= */
HERO_IMAGES.forEach(img => {
    const preload = new Image();
    preload.src = img.src;
});

/* =========================================
   بخش ۴: گرین (افکت نویز روی هیرو)
   ========================================= */
const GRAIN_SVG = `data:image/svg+xml,${encodeURIComponent(`<svg xmlns='http://www.w3.org/2000/svg' width='200' height='200'><filter id='n'><feTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/></filter><rect width='200' height='200' filter='url(#n)' opacity='0.08'/></svg>`)}`;

function applyGrainBackground() {
    const grain = document.getElementById('grainLayer');
    if (grain) grain.style.backgroundImage = `url("${GRAIN_SVG}")`;
}

/* =========================================
   بخش ۵: کاروسل هیرو (3D Carousel)
   ========================================= */
let activeIndex = 0;
let isAnimating = false;
let isMobile = window.innerWidth < 640;

// ساخت عناصر کاروسل در DOM
function buildCarousel() {
    const carousel = document.getElementById('heroCarousel');
    if (!carousel) return;
    
    carousel.innerHTML = ''; // پاک کردن محتوای قبلی
    
    HERO_IMAGES.forEach((img, idx) => {
        const item = document.createElement('div');
        item.className = 'carousel-item';
        item.dataset.index = idx;
        
        const imgEl = document.createElement('img');
        imgEl.src = img.src;
        imgEl.alt = img.name;
        imgEl.draggable = false;
        
        item.appendChild(imgEl);
        carousel.appendChild(item);
    });
    
    updateCarousel();
}

// محاسبه استایل هر آیتم بر اساس موقعیتش نسبت به آیتم فعال
function getItemStyle(idx) {
    const diff = (idx - activeIndex + TOTAL_CHARACTERS) % TOTAL_CHARACTERS;
    const s = isMobile;
    const isLeft = diff > 5;
    const distance = isLeft ? TOTAL_CHARACTERS - diff : diff;
    
    let scale, blur, opacity, zIndex, left, height, bottom;
    
    if (distance === 0) {
        scale = s ? 1.15 : 1.5; blur = 0; opacity = 1; zIndex = 50;
        left = '50%'; height = s ? '55%' : '88%'; bottom = s ? '20%' : '0%';
    } else if (distance === 1) {
        scale = s ? 0.85 : 1.0; blur = 1; opacity = 0.9; zIndex = 40;
        left = isLeft ? (s ? '15%' : '22%') : (s ? '85%' : '78%');
        height = s ? '40%' : '60%'; bottom = s ? '25%' : '8%';
    } else if (distance === 2) {
        scale = s ? 0.65 : 0.75; blur = 2; opacity = 0.75; zIndex = 30;
        left = isLeft ? (s ? '8%' : '12%') : (s ? '92%' : '88%');
        height = s ? '28%' : '42%'; bottom = s ? '28%' : '10%';
    } else if (distance === 3) {
        scale = s ? 0.5 : 0.55; blur = 3; opacity = 0.6; zIndex = 20;
        left = isLeft ? (s ? '3%' : '5%') : (s ? '97%' : '95%');
        height = s ? '20%' : '30%'; bottom = s ? '30%' : '12%';
    } else if (distance === 4) {
        scale = 0.4; blur = 4; opacity = 0.45; zIndex = 10;
        left = '50%'; height = s ? '15%' : '22%'; bottom = s ? '32%' : '14%';
    } else {
        scale = 0.3; blur = 6; opacity = 0; zIndex = 1;
        left = '50%'; height = '10%'; bottom = '35%';
    }
    
    return {
        transform: `translateX(-50%) scale(${scale})`,
        filter: `blur(${blur}px)`,
        opacity, zIndex, left, height, bottom
    };
}

// اعمال استایل‌ها به همه آیتم‌ها + تغییر پس‌زمینه هیرو
function updateCarousel() {
    const items = document.querySelectorAll('.carousel-item');
    items.forEach((item, idx) => {
        Object.assign(item.style, getItemStyle(idx));
    });
    
    // تغییر رنگ پس‌زمینه هیرو با افکت نرم
    const hero = document.getElementById('heroSection');
    if (hero) {
        hero.style.backgroundColor = HERO_IMAGES[activeIndex].bg;
        hero.style.transition = 'background-color 650ms cubic-bezier(0.4,0,0.2,1)';
    }
}

// ناوبری کاروسل (بعدی/قبلی)
function navigate(direction) {
    if (isAnimating) return;
    isAnimating = true;
    
    activeIndex = direction === 'next'
        ? (activeIndex + 1) % TOTAL_CHARACTERS
        : (activeIndex + TOTAL_CHARACTERS - 1) % TOTAL_CHARACTERS;
    
    updateCarousel();
    
    setTimeout(() => { isAnimating = false; }, 650);
}

// تشخیص موبایل هنگام تغییر اندازه پنجره
let resizeTimer;
window.addEventListener('resize', () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => {
        isMobile = window.innerWidth < 640;
        updateCarousel();
    }, 100);
});

/* =========================================
   بخش ۶: سبد خرید (localStorage)
   ========================================= */
const CART_STORAGE_KEY = 'toonhub_cart';

// خواندن سبد از localStorage
function getCart() {
    try {
        const stored = localStorage.getItem(CART_STORAGE_KEY);
        return stored ? JSON.parse(stored) : [];
    } catch (e) {
        console.warn('خطا در خواندن سبد خرید:', e);
        return [];
    }
}

// ذخیره سبد در localStorage
function saveCart(cart) {
    localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(cart));
    updateCartUI();
}

// افزودن محصول به سبد
function addToCart(product) {
    const cart = getCart();
    // شناسه منحصر‌به‌فرد: ترکیب ID محصول + نام رنگ
    const key = `${product.id}-${product.variantName || ''}`;
    const existing = cart.find(item => item.key === key);
    
    if (existing) {
        existing.quantity += 1;
    } else {
        cart.push({ ...product, key, quantity: 1 });
    }
    
    saveCart(cart);
}

// حذف محصول از سبد
function removeFromCart(key) {
    const cart = getCart().filter(item => item.key !== key);
    saveCart(cart);
}

// پاک کردن کل سبد
function clearCart() {
    saveCart([]);
}

// محاسبه تعداد کل آیتم‌ها
function getTotalItems() {
    return getCart().reduce((sum, item) => sum + item.quantity, 0);
}

/* =========================================
   بخش ۷: به‌روزرسانی رابط کاربری سبد خرید
   ========================================= */
function updateCartUI() {
    const cart = getCart();
    const totalItems = getTotalItems();
    
    // به‌روزرسانی badge روی دکمه سبد
    const badge = document.getElementById('cartBadge');
    if (badge) {
        badge.textContent = totalItems;
        badge.style.display = totalItems > 0 ? 'flex' : 'none';
    }
    
    // به‌روزرسانی badge در هدر سبد
    const countBadge = document.getElementById('cartCountBadge');
    if (countBadge) countBadge.textContent = totalItems;
    
    // نمایش یا پنهان کردن حالت خالی
    const emptyState = document.getElementById('cartEmptyState');
    const footer = document.getElementById('cartFooter');
    const container = document.getElementById('cartItemsContainer');
    
    if (cart.length === 0) {
        if (emptyState) emptyState.style.display = 'flex';
        if (footer) footer.style.display = 'none';
        // حذف آیتم‌های قبلی
        if (container) {
            container.querySelectorAll('.cart-item').forEach(el => el.remove());
        }
    } else {
        if (emptyState) emptyState.style.display = 'none';
        if (footer) footer.style.display = 'block';
        
        // رندر آیتم‌ها
        if (container) {
            container.querySelectorAll('.cart-item').forEach(el => el.remove());
            
            cart.forEach(item => {
                const itemEl = document.createElement('div');
                itemEl.className = 'cart-item';
                itemEl.innerHTML = `
                    <div class="cart-item-image" style="background-color: ${item.color}20;">
                        <img src="${item.image}" alt="${item.name}" loading="lazy" />
                    </div>
                    <div class="cart-item-info">
                        <h4 class="cart-item-name">${item.name}</h4>
                        ${item.variantName ? `
                        <div class="cart-item-variant">
                            <div class="cart-item-variant-dot" style="background-color: ${item.color}"></div>
                            <span class="cart-item-variant-text">رنگ: ${item.variantName}</span>
                        </div>` : ''}
                        <p class="cart-item-price" style="color: ${item.color}">
                            ${item.price} <span class="cart-item-price-currency">تومان</span>
                        </p>
                        <div class="cart-item-actions">
                            <span class="cart-item-qty">تعداد: ${item.quantity}</span>
                            <button type="button" class="cart-item-remove" data-key="${item.key}" title="حذف">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="3 6 5 6 21 6"/>
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                `;
                container.appendChild(itemEl);
            });
        }
        
        // به‌روزرسانی تعداد کل
        const totalCount = document.getElementById('cartTotalCount');
        if (totalCount) totalCount.textContent = `${totalItems} محصول`;
    }
}

/* =========================================
   بخش ۸: باز و بسته کردن کشوی سبد
   ========================================= */
function openCart() {
    document.getElementById('cartOverlay')?.classList.add('active');
    document.getElementById('cartDrawer')?.classList.add('active');
    document.body.classList.add('modal-open');
}

function closeCart() {
    document.getElementById('cartOverlay')?.classList.remove('active');
    document.getElementById('cartDrawer')?.classList.remove('active');
    document.body.classList.remove('modal-open');
}

/* =========================================
   بخش ۹: مودال جزئیات محصول
   ========================================= */
let currentModalProduct = null;
let selectedVariantIdx = 0;

function openProductModal(productId) {
    const product = PRODUCTS.find(p => p.id === parseInt(productId));
    if (!product) return;
    
    currentModalProduct = product;
    selectedVariantIdx = 0;
    
    renderModalContent();
    
    document.getElementById('productModalOverlay')?.classList.add('active');
    document.getElementById('productModalWrapper')?.classList.add('active');
    document.body.classList.add('modal-open');
}

function closeProductModal() {
    document.getElementById('productModalOverlay')?.classList.remove('active');
    document.getElementById('productModalWrapper')?.classList.remove('active');
    document.body.classList.remove('modal-open');
    currentModalProduct = null;
}

function renderModalContent() {
    if (!currentModalProduct) return;
    
    const variant = currentModalProduct.variants[selectedVariantIdx];
    
    // تصویر محصول
    const img = document.getElementById('modalProductImage');
    if (img) {
        img.src = variant.image;
        img.alt = `${currentModalProduct.name} - ${variant.name}`;
        // ری‌استارت انیمیشن fade
        img.style.animation = 'none';
        void img.offsetWidth;
        img.style.animation = 'imageFade 0.3s ease-out';
    }
    
    // رنگ پس‌زمینه تصویر
    const wrap = document.getElementById('modalImageWrap');
    if (wrap) wrap.style.backgroundColor = variant.color + '15';
    
    // بج رنگ انتخابی
    const dot = document.getElementById('modalVariantDot');
    if (dot) dot.style.backgroundColor = variant.color;
    const name = document.getElementById('modalVariantName');
    if (name) name.textContent = variant.name;
    
    // نام و قیمت
    const productName = document.getElementById('modalProductName');
    if (productName) productName.textContent = currentModalProduct.name;
    const price = document.getElementById('modalProductPrice');
    if (price) {
        price.textContent = currentModalProduct.price;
        price.style.color = variant.color;
    }
    
    // ردیف انتخاب رنگ
    const colorsRow = document.getElementById('modalColorsRow');
    if (colorsRow) {
        colorsRow.innerHTML = '';
        currentModalProduct.variants.forEach((v, idx) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'color-selector' + (selectedVariantIdx === idx ? ' selected-ring' : '');
            btn.style.backgroundColor = v.color;
            btn.style.color = v.color;
            btn.title = v.name;
            btn.dataset.idx = idx;
            
            if (selectedVariantIdx === idx) {
                btn.innerHTML = `<div class="color-selector-inner-check">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="20 6 9 17 4 12"/>
                    </svg>
                </div>`;
            }
            
            colorsRow.appendChild(btn);
        });
    }
    
    // ریست دکمه افزودن
    const addBtn = document.getElementById('modalAddToCartBtn');
    if (addBtn) {
        addBtn.textContent = 'افزودن به سبد خرید';
        addBtn.style.backgroundColor = variant.color;
    }
}

/* =========================================
   بخش ۱۰: ثبت رویدادها (Event Delegation)
   ========================================= */
document.addEventListener('DOMContentLoaded', () => {
    // --- ۱۰.۱ راه‌اندازی اولیه ---
    applyGrainBackground();
    buildCarousel();
    updateCartUI();
    
    // --- ۱۰.۲ دکمه‌های کاروسل ---
    document.getElementById('nextBtn')?.addEventListener('click', () => navigate('next'));
    document.getElementById('prevBtn')?.addEventListener('click', () => navigate('prev'));
    
    // --- ۱۰.۳ باز کردن سبد خرید ---
    document.getElementById('openCartBtn')?.addEventListener('click', openCart);
    document.getElementById('closeCartBtn')?.addEventListener('click', closeCart);
    document.getElementById('cartOverlay')?.addEventListener('click', closeCart);
    
    // --- ۱۰.۴ پاک کردن سبد ---
    document.getElementById('clearCartBtn')?.addEventListener('click', () => {
        if (confirm('آیا مطمئن هستید که می‌خواهید سبد خرید را خالی کنید؟')) {
            clearCart();
        }
    });
    
    // --- ۱۰.۵ حذف آیتم از سبد (Event Delegation) ---
    document.getElementById('cartItemsContainer')?.addEventListener('click', (e) => {
        const removeBtn = e.target.closest('.cart-item-remove');
        if (removeBtn) {
            const key = removeBtn.dataset.key;
            removeFromCart(key);
        }
    });
    
    // --- ۱۰.۶ باز کردن مودال محصول (Event Delegation) ---
    document.getElementById('productsGrid')?.addEventListener('click', (e) => {
        const card = e.target.closest('.product-card');
        const btn = e.target.closest('.add-btn');
        if (card || btn) {
            const target = card || btn.closest('.product-card');
            const productId = target.dataset.id;
            openProductModal(productId);
        }
    });
    
    // --- ۱۰.۷ بستن مودال محصول ---
    document.getElementById('closeProductModal')?.addEventListener('click', closeProductModal);
    document.getElementById('productModalOverlay')?.addEventListener('click', closeProductModal);
    
    // --- ۱۰.۸ انتخاب رنگ در مودال (Event Delegation) ---
    document.getElementById('modalColorsRow')?.addEventListener('click', (e) => {
        const selector = e.target.closest('.color-selector');
        if (selector) {
            selectedVariantIdx = parseInt(selector.dataset.idx);
            renderModalContent();
        }
    });
    
    // --- ۱۰.۹ افزودن به سبد از مودال ---
    document.getElementById('modalAddToCartBtn')?.addEventListener('click', () => {
        if (!currentModalProduct) return;
        
        const variant = currentModalProduct.variants[selectedVariantIdx];
        const cartItem = {
            id: currentModalProduct.id,
            name: `${currentModalProduct.name} - ${variant.name}`,
            price: currentModalProduct.price,
            color: variant.color,
            image: variant.image,
            variantName: variant.name
        };
        
        addToCart(cartItem);
        
        // نمایش پیام موفقیت با انیمیشن
        const btn = document.getElementById('modalAddToCartBtn');
        btn.textContent = '✓ اضافه شد به سبد!';
        btn.style.backgroundColor = '#10B981';
        btn.style.animation = 'pulse 0.4s ease';
        
        setTimeout(() => {
            closeProductModal();
        }, 1200);
    });
    
    // --- ۱۰.۱۰ بستن با کلید Escape ---
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeProductModal();
            closeCart();
        }
    });
    
    // --- ۱۰.۱۱ اسکرول نرم به بخش محصولات ---
    // (اختیاری - می‌توانید بعداً اضافه کنید)
});
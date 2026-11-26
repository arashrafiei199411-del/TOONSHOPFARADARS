<?php

/**
 * =====================================================
 * فایل header.php - بخش بالای همه صفحات (نسخه اصلاح‌شده)
 * =====================================================
 * تغییرات:
 * - حذف نمایش نام کاربر
 * - حذف دکمه خروج
 * - اضافه شدن دکمه پنل کاربری
 * - هر ۳ دکمه در سمت چپ بالا
 * - حذف پس‌زمینه سفید بالای صفحه
 */
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0 , maximum-scale=5.0" />
    <title>تون‌هاب - فروشگاه لباس کودک</title>

    <!-- فونت وزیرمتن برای زبان فارسی -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet" />

    <style>
        /* ===== ریست و پایه ===== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0 !important;
            padding: 0 !important;
            overflow-x: hidden;
        }
        body {
            font-family: 'Vazirmatn', 'Inter', sans-serif;
            direction: rtl;
            -webkit-font-smoothing: antialiased;
            background: transparent;
            /* حذف پس‌زمینه سفید پیش‌فرض */
        }

        body.modal-open {
            overflow: hidden;
        }

        img {
            max-width: 100%;
            display: block;
        }

        button,
        a {
            font-family: inherit;
            cursor: pointer;
            border: none;
            background: none;
            text-decoration: none;
            color: inherit;
        }

        /* ===== لوگو ===== */
        .logo-wrap {
            position: absolute;
            top: 16px;
            right: 16px;
            z-index: 60;
            display: flex;
            align-items: center;
        }

        @media (min-width: 640px) {
            .logo-wrap {
                top: 24px;
                right: 24px;
            }
        }

        .logo-img {
            width: 140px;
            height: auto;
            filter: drop-shadow(0 4px 12px rgba(0, 0, 0, 0.25));
            transition: transform 200ms ease;
        }

        .logo-img:hover {
            transform: scale(1.05);
        }

        @media (min-width: 640px) {
            .logo-img {
                width: 180px;
            }
        }

        @media (min-width: 1024px) {
            .logo-img {
                width: 200px;
            }
        }

        /* ===== دکمه‌های بالا (سبد + ورود + پنل) - سمت چپ ===== */
        .top-actions {
            position: fixed;
            top: 24px;
            left: 16px;
            z-index: 70;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        @media (min-width: 640px) {
            .top-actions {
                left: 32px;
            }
        }

        .action-btn {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: white;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #374151;
            transition: transform 200ms, box-shadow 200ms;
            position: relative;
            flex-shrink: 0;
        }

        .action-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 15px 25px -3px rgba(0, 0, 0, 0.15);
        }

        /* استایل مخصوص دکمه پنل کاربری (گرادیانت) */
        .action-btn.panel-btn {
            background: linear-gradient(135deg, #ec4899, #a855f7);
            color: white;
            box-shadow: 0 10px 20px rgba(236, 72, 153, 0.3);
        }

        .action-btn.panel-btn:hover {
            box-shadow: 0 15px 30px rgba(236, 72, 153, 0.45);
        }

        .cart-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #ec4899;
            color: white;
            font-size: 12px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 6px rgba(236, 72, 153, 0.4);
        }

        /* ===== هیرو ===== */
        .hero {
            position: relative;
            width: 100%;
            overflow: hidden;
        }

        .hero-inner {
            position: relative;
            width: 100%;
            height: 100vh;
            overflow: hidden;
        }

        .grain {
            position: absolute;
            inset: 0;
            pointer-events: none;
            z-index: 50;
            background-size: 200px 200px;
            background-repeat: repeat;
            opacity: 0.4;
        }

        .carousel {
            position: absolute;
            inset: 0;
            z-index: 3;
        }

        .carousel-item {
            position: absolute;
            aspect-ratio: 0.6 / 1;
            will-change: transform, filter, opacity;
            transition: transform 650ms cubic-bezier(0.4, 0, 0.2, 1),
                filter 650ms cubic-bezier(0.4, 0, 0.2, 1),
                opacity 650ms cubic-bezier(0.4, 0, 0.2, 1),
                left 650ms cubic-bezier(0.4, 0, 0.2, 1),
                bottom 650ms cubic-bezier(0.4, 0, 0.2, 1),
                height 650ms cubic-bezier(0.4, 0, 0.2, 1);
        }

        .carousel-item img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: bottom center;
        }

        .nav-container {
            position: absolute;
            bottom: 24px;
            right: 16px;
            z-index: 60;
            max-width: 320px;
        }

        @media (min-width: 640px) {
            .nav-container {
                bottom: 80px;
                right: 96px;
            }
        }

        .nav-buttons {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-direction: row-reverse;
        }

        .nav-btn {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #374151;
            border: 2px solid #374151;
            background: transparent;
            transition: transform 150ms, background-color 150ms;
        }

        @media (min-width: 640px) {
            .nav-btn {
                width: 64px;
                height: 64px;
            }
        }

        .nav-btn:hover {
            transform: scale(1.08);
            background-color: rgba(0, 0, 0, 0.08);
        }

        /* ===== بخش محصولات ===== */
        .products-section {
            background: linear-gradient(135deg, #fdf2f8 0%, #faf5ff 50%, #eff6ff 100%);
            padding: 48px 12px;
            position: relative;
        }

        @media (min-width: 640px) {
            .products-section {
                padding: 80px 32px;
            }
        }

        .products-container {
            max-width: 1280px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 40px;
        }

        @media (min-width: 640px) {
            .section-header {
                margin-bottom: 64px;
            }
        }

        .section-title {
            font-size: 30px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 12px;
        }

        @media (min-width: 640px) {
            .section-title {
                font-size: 48px;
                margin-bottom: 16px;
            }
        }

        .section-subtitle {
            font-size: 16px;
            color: #4b5563;
        }

        @media (min-width: 640px) {
            .section-subtitle {
                font-size: 18px;
            }
        }

        .section-divider {
            width: 80px;
            height: 4px;
            background: linear-gradient(to right, #ec4899, #a855f7);
            margin: 16px auto 0;
            border-radius: 9999px;
        }

        @media (min-width: 640px) {
            .section-divider {
                width: 96px;
                margin-top: 24px;
            }
        }

        .section-hint {
            font-size: 12px;
            color: #6b7280;
            margin-top: 16px;
        }

        @media (min-width: 640px) {
            .section-hint {
                font-size: 14px;
            }
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        @media (min-width: 1024px) {
            .products-grid {
                grid-template-columns: repeat(3, 1fr);
                gap: 32px;
            }
        }

        .product-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            transition: transform 300ms, box-shadow 300ms;
            cursor: pointer;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .product-image-wrap {
            position: relative;
            height: 160px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        @media (min-width: 640px) {
            .product-image-wrap {
                height: 224px;
            }
        }

        .product-image-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-info {
            padding: 12px;
        }

        @media (min-width: 640px) {
            .product-info {
                padding: 20px;
            }
        }

        .product-name {
            font-size: 14px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 8px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        @media (min-width: 640px) {
            .product-name {
                font-size: 18px;
                margin-bottom: 12px;
            }
        }

        .product-price-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        @media (min-width: 640px) {
            .product-price-row {
                margin-bottom: 16px;
            }
        }

        .product-price {
            font-size: 16px;
            font-weight: 700;
        }

        @media (min-width: 640px) {
            .product-price {
                font-size: 24px;
            }
        }

        .product-currency {
            font-size: 12px;
            color: #6b7280;
        }

        @media (min-width: 640px) {
            .product-currency {
                font-size: 14px;
            }
        }

        .color-dots-row {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 12px;
        }

        .color-dot-mini {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 2px solid white;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .color-dots-more {
            font-size: 12px;
            color: #6b7280;
            margin-right: 4px;
        }

        .add-btn {
            width: 100%;
            padding: 8px 12px;
            border-radius: 12px;
            color: white;
            font-weight: 600;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: opacity 200ms;
        }

        .add-btn:hover {
            opacity: 0.9;
        }

        @media (min-width: 640px) {
            .add-btn {
                padding: 12px 16px;
                font-size: 16px;
            }
        }

        /* ===== انیمیشن‌ها ===== */
        @keyframes modalSlideUp {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.97);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes imageFade {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.15);
            }
        }

        /* ===== مودال محصول ===== */
        .modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 100;
            background: rgba(0, 0, 0, 0.6);
            backdrop-filter: blur(6px);
            animation: fadeIn 0.25s ease-out;
            display: none;
        }

        .modal-overlay.active {
            display: block;
        }

        .modal-wrapper {
            position: fixed;
            inset: 0;
            z-index: 101;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            pointer-events: none;
        }

        .modal-wrapper.active {
            display: flex;
        }

        .modal-content {
            position: relative;
            width: 100%;
            max-width: 500px;
            max-height: 90vh;
            background: white;
            border-radius: 24px;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
            animation: modalSlideUp 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            overflow: hidden;
            pointer-events: auto;
            display: flex;
            flex-direction: column;
        }

        .modal-scroll {
            flex: 1;
            overflow-y: auto;
            scrollbar-width: none;
        }

        .modal-scroll::-webkit-scrollbar {
            display: none;
        }

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px;
            border-bottom: 1px solid #f3f4f6;
            flex-shrink: 0;
        }

        .modal-title {
            font-size: 18px;
            font-weight: 700;
            color: #1f2937;
        }

        .modal-close {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #374151;
            transition: background-color 150ms;
        }

        .modal-close:hover {
            background: #e5e7eb;
        }

        .modal-image-wrap {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 16px;
            min-height: 400px;
            max-height: 480px;
            background: linear-gradient(180deg, transparent 0%, rgba(255, 255, 255, 0.3) 100%);
        }

        .modal-image-wrap img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            animation: imageFade 0.3s ease-out;
            filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.1));
        }

        .modal-image-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(4px);
            padding: 6px 12px;
            border-radius: 9999px;
            font-size: 14px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .modal-image-badge-dot {
            width: 16px;
            height: 16px;
            border-radius: 50%;
            border: 2px solid white;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .modal-body {
            padding: 20px;
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(16px);
            border-top: 1px solid rgba(255, 255, 255, 0.5);
        }

        .modal-product-name {
            font-size: 20px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 4px;
        }

        .modal-price-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 16px;
        }

        .modal-price {
            font-size: 24px;
            font-weight: 700;
        }

        .modal-currency {
            font-size: 14px;
            color: #6b7280;
        }

        .modal-colors-row {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .color-selector {
            position: relative;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 200ms;
            cursor: pointer;
        }

        .color-selector:hover {
            transform: scale(1.2);
        }

        .color-selector.selected-ring {
            box-shadow: 0 0 0 2px white, 0 0 0 4px currentColor, 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .color-selector-inner-check {
            color: white;
            filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.4));
        }

        .modal-add-btn {
            width: 100%;
            padding: 16px;
            border-radius: 12px;
            color: white;
            font-weight: 700;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: transform 200ms, opacity 200ms, box-shadow 200ms;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .modal-add-btn:hover {
            transform: scale(1.02);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.35);
        }

        /* ===== کشوی سبد خرید ===== */
        .cart-overlay {
            position: fixed;
            inset: 0;
            z-index: 100;
            background: rgba(0, 0, 0, 0.5);
            transition: opacity 300ms;
            opacity: 0;
            pointer-events: none;
        }

        .cart-overlay.active {
            opacity: 1;
            pointer-events: auto;
        }

        .cart-drawer {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: min(420px, 90vw);
            background: white;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            display: flex;
            flex-direction: column;
            transition: transform 300ms ease-out;
            z-index: 101;
            transform: translateX(-100%);
        }

        .cart-drawer.active {
            transform: translateX(0);
        }

        .cart-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        .cart-header-title {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .cart-header-title h2 {
            font-size: 20px;
            font-weight: 700;
            color: #1f2937;
        }

        .cart-count-badge {
            background: #ec4899;
            color: white;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 8px;
            border-radius: 9999px;
        }

        .cart-items {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
        }

        .cart-empty {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            text-align: center;
        }

        .cart-empty-icon {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }

        .cart-item {
            display: flex;
            gap: 12px;
            padding: 12px;
            background: #f9fafb;
            border-radius: 12px;
            margin-bottom: 12px;
        }

        .cart-item-image {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .cart-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .cart-item-info {
            flex: 1;
            min-width: 0;
        }

        .cart-item-name {
            font-weight: 700;
            color: #1f2937;
            font-size: 14px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .cart-item-variant {
            display: flex;
            align-items: center;
            gap: 4px;
            margin-top: 4px;
        }

        .cart-item-variant-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: 1px solid white;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .cart-item-variant-text {
            font-size: 12px;
            color: #6b7280;
        }

        .cart-item-price {
            font-size: 14px;
            margin-top: 4px;
        }

        .cart-item-price-currency {
            font-size: 12px;
            color: #6b7280;
        }

        .cart-item-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 8px;
        }

        .cart-item-qty {
            font-size: 12px;
            color: #6b7280;
        }

        .cart-item-remove {
            color: #ef4444;
            padding: 6px;
            border-radius: 8px;
            transition: background-color 150ms;
        }

        .cart-item-remove:hover {
            background: #fef2f2;
        }

        .cart-footer {
            border-top: 1px solid #e5e7eb;
            padding: 20px;
        }

        .cart-total-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .cart-total-label {
            color: #4b5563;
        }

        .cart-total-value {
            font-weight: 700;
            color: #1f2937;
        }

        .cart-clear-btn {
            width: 100%;
            padding: 10px;
            border-radius: 12px;
            color: #4b5563;
            font-weight: 600;
            font-size: 14px;
            border: 2px solid #e5e7eb;
            margin-bottom: 12px;
            transition: background-color 150ms;
        }

        .cart-clear-btn:hover {
            background: #f9fafb;
        }

        .cart-checkout-btn {
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            color: white;
            font-weight: 700;
            font-size: 16px;
            background: linear-gradient(to right, #ec4899, #a855f7);
            transition: opacity 200ms, transform 200ms;
            display: block;
            text-align: center;
        }

        .cart-checkout-btn:hover {
            opacity: 0.9;
            transform: scale(1.02);
        }

        .no-image-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .no-image-text {
            font-size: 12px;
            color: #9ca3af;
        }

        /* ===== فوتر ===== */
        .site-footer {
            background: #0a0a0f;
            color: #e5e7eb;
            position: relative;
            overflow: hidden;
        }

        .site-footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, #ec4899, #a855f7, #3b82f6, #06b6d4, #ec4899);
            background-size: 200% 100%;
            animation: footerGradient 4s linear infinite;
        }

        @keyframes footerGradient {
            0% {
                background-position: 0% 0%;
            }

            100% {
                background-position: 200% 0%;
            }
        }

        .footer-glow-1 {
            position: absolute;
            top: -100px;
            right: -100px;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(236, 72, 153, 0.15) 0%, transparent 70%);
            pointer-events: none;
        }

        .footer-glow-2 {
            position: absolute;
            bottom: -150px;
            left: -100px;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(59, 130, 246, 0.12) 0%, transparent 70%);
            pointer-events: none;
        }

        .footer-container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 60px 20px 30px;
            position: relative;
            z-index: 1;
        }

        @media (min-width: 640px) {
            .footer-container {
                padding: 80px 32px 40px;
            }
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 40px;
            margin-bottom: 50px;
        }

        @media (min-width: 640px) {
            .footer-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1024px) {
            .footer-grid {
                grid-template-columns: 1.5fr 1fr 1fr 1.2fr;
                gap: 30px;
            }
        }

        .footer-col-title {
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 700;
            color: white;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 12px;
        }

        .footer-col-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            right: 0;
            width: 40px;
            height: 3px;
            background: linear-gradient(90deg, #ec4899, #a855f7);
            border-radius: 2px;
        }

        .footer-brand-logo {
            width: 160px;
            margin-bottom: 16px;
            filter: drop-shadow(0 0 20px rgba(236, 72, 153, 0.3));
        }

        @media (min-width: 640px) {
            .footer-brand-logo {
                width: 180px;
            }
        }

        .footer-brand-desc {
            font-size: 14px;
            line-height: 1.8;
            color: #9ca3af;
            margin-bottom: 20px;
        }

        .footer-social-row {
            display: flex;
            gap: 12px;
        }

        .footer-social-btn {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #d1d5db;
            transition: all 200ms ease;
        }

        .footer-social-btn:hover {
            background: linear-gradient(135deg, #ec4899, #a855f7);
            border-color: transparent;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(236, 72, 153, 0.4);
        }

        .footer-links-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .footer-link {
            color: #9ca3af;
            font-size: 14px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 200ms ease;
            position: relative;
            padding-right: 0;
        }

        .footer-link::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ec4899, #a855f7);
            opacity: 0;
            transition: all 200ms ease;
        }

        .footer-link:hover {
            color: white;
            padding-right: 12px;
        }

        .footer-link:hover::before {
            opacity: 1;
        }

        .footer-contact-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 16px;
            color: #9ca3af;
            font-size: 14px;
            line-height: 1.6;
        }

        .footer-contact-icon {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            border-radius: 10px;
            background: rgba(236, 72, 153, 0.1);
            border: 1px solid rgba(236, 72, 153, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ec4899;
        }

        .footer-phone-link {
            color: white;
            font-weight: 700;
            font-size: 16px;
            font-family: 'Inter', sans-serif;
            direction: ltr;
            display: inline-block;
            text-decoration: none;
            transition: color 200ms;
        }

        .footer-phone-link:hover {
            color: #ec4899;
        }

        .footer-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            margin-bottom: 24px;
        }

        .footer-bottom {
            display: flex;
            flex-direction: column;
            gap: 12px;
            align-items: center;
            text-align: center;
        }

        @media (min-width: 768px) {
            .footer-bottom {
                flex-direction: row;
                justify-content: space-between;
                text-align: right;
            }
        }

        .footer-copyright {
            font-size: 13px;
            color: #6b7280;
        }

        .footer-copyright strong {
            background: linear-gradient(90deg, #ec4899, #a855f7);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
        }

        .footer-bottom-links {
            display: flex;
            gap: 20px;
            font-size: 13px;
        }

        .footer-bottom-link {
            color: #6b7280;
            text-decoration: none;
            transition: color 200ms;
        }

        .footer-bottom-link:hover {
            color: #ec4899;
        }



        /* ===== دکمه‌های چت شناور - باز شدن به سمت راست ===== */
        .chat-fab-container {
            position: fixed;
            bottom: 8px;
            left: 8px;
            z-index: 90;
            display: flex;
            flex-direction: column;
            /* ✅ تغییر به row-reverse */
            align-items: center;
            gap: 10px;
        }

        /* ===== ریسپانسیو موبایل ===== */
        @media (max-width: 639px) {
            .chat-fab-container {
                bottom: 10px;
                left: 10px;
                gap: 8px;
                flex-direction: row;
                /* باز شدن به سمت چپ در موبایل */
            }

            .chat-fab-main {
                width: 50px;
                height: 50px;
            }

            .chat-fab-link {
                width: 42px;
                height: 42px;
            }

            .chat-fab-label {
                display: none;
                /* مخفی کردن متن در موبایل */
            }
        }

        /* دکمه اصلی چت */
        .chat-fab-main {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ec4899, #a855f7);
            color: white;
            border: none;
            cursor: pointer;
            box-shadow: 0 10px 25px rgba(236, 72, 153, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            z-index: 2;
        }

        .chat-fab-main:hover {
            transform: scale(1.1) rotate(90deg);
            box-shadow: 0 15px 35px rgba(236, 72, 153, 0.5);
        }

        .chat-fab-main.active {
            transform: rotate(135deg);
            background: linear-gradient(135deg, #ef4444, #dc2626);
        }

        /* پالس انیمیشن روی دکمه اصلی */
        .chat-fab-main::before {
            content: '';
            position: absolute;
            inset: -4px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ec4899, #a855f7);
            opacity: 0.4;
            z-index: -1;
            animation: chatPulse 2s ease-out infinite;
        }

        .chat-fab-main.active::before {
            animation: none;
            opacity: 0;
        }

        @keyframes chatPulse {
            0% {
                transform: scale(1);
                opacity: 0.4;
            }

            100% {
                transform: scale(1.6);
                opacity: 0;
            }
        }

        /* دکمه‌های اپلیکیشن‌ها */
        .chat-fab-item {
            display: flex;
            align-items: center;
            gap: 10px;
            opacity: 0;
            transform: translateY(20px) scale(0.5);
            pointer-events: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .chat-fab-container.open .chat-fab-item {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }

        .chat-fab-container.open .chat-fab-item:nth-child(2) {
            transition-delay: 0.05s;
        }

        .chat-fab-container.open .chat-fab-item:nth-child(3) {
            transition-delay: 0.1s;
        }

        .chat-fab-container.open .chat-fab-item:nth-child(4) {
            transition-delay: 0.15s;
        }

        .chat-fab-link {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
            transition: all 0.2s;
            flex-shrink: 0;
        }

        .chat-fab-link:hover {
            transform: scale(1.15) translateY(-3px);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.25);
        }

        /* رنگ‌های اختصاصی هر اپلیکیشن */
        .chat-fab-whatsapp {
            background: linear-gradient(135deg, #25D366, #128C7E);
        }

        .chat-fab-bale {
            background: linear-gradient(135deg, #00B4D8, #0077B6);
        }

        .chat-fab-rubika {
            background: linear-gradient(135deg, #E91E63, #9C27B0);
        }

        /* لیبل کنار دکمه */
        .chat-fab-label {
            background: white;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #1f2937;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            white-space: nowrap;
            opacity: 0;
            transform: translateX(-10px);
            transition: all 0.3s;
        }

        .chat-fab-container.open .chat-fab-label {
            opacity: 1;
            transform: translateX(0);
        }


        /* جلوگیری از تغییر خودکار اندازه متن در موبایل */
        html {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
            text-size-adjust: 100%;
        }


        /* ===== بزرگ‌تر کردن متن‌ها در موبایل ===== */
        @media (max-width: 639px) {
            * {
                font-size: revert;
                /* بازگشت به اندازه پیش‌فرض */
            }

            body {
                font-size: 16px;
            }

            /* افزایش 20% برای همه متن‌ها */
            p,
            span,
            a,
            button,
            input,
            label,
            h1,
            h2,
            h3,
            h4,
            h5,
            h6 {
                font-size: inherit;
            }
        }
    </style>
</head>

<body>
    <!-- ===== لوگو (بالا راست) ===== -->
    <div class="logo-wrap">
        <img class="logo-img" src="img/1_nobg.png.webp" alt="TOON HUB SHOP" draggable="false" />
    </div>

    <!-- ===== دکمه‌های بالا (سمت چپ بالا) ===== -->
    <div class="top-actions">
        <?php if (isLoggedIn()): ?>
            <!-- اگر کاربر لاگین کرده باشد: دکمه پنل کاربری -->
            <a href="panel.php" class="action-btn panel-btn" title="پنل کاربری">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                    <circle cx="12" cy="7" r="4" />
                </svg>
            </a>
        <?php else: ?>
            <!-- اگر کاربر لاگین نکرده باشد: دکمه ورود -->
            <a href="loginQwen.php" class="action-btn" title="ورود / ثبت‌نام">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                    <circle cx="12" cy="7" r="4" />
                </svg>
            </a>
        <?php endif; ?>

        <!-- دکمه سبد خرید (همیشه نمایش داده می‌شود) -->
        <button type="button" id="openCartBtn" class="action-btn" title="سبد خرید">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="9" cy="21" r="1" />
                <circle cx="20" cy="21" r="1" />
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6" />
            </svg>
            <span class="cart-badge" id="cartBadge" style="display:none;">0</span>
        </button>
    </div>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    <title>{{ $title ?? 'La Tienda de Mi Abue' }}</title>
    @include('partials.favicons')
    <link rel="preload" href="{{ asset('fonts/inter-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/space-grotesk-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" type="text/css" href="{{ asset('brand/accelera-tokens.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('wolmart/assets/vendor/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('wolmart/assets/vendor/animate/animate.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('wolmart/assets/vendor/magnific-popup/magnific-popup.min.css') }}">
    <link rel="stylesheet" href="{{ asset('wolmart/assets/vendor/swiper/swiper-bundle.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('wolmart/assets/css/demo1.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('wolmart/assets/css/custom-brand.css') }}">
    <style>
        :root {
            --store-ink: #0E1A2B;
            --store-muted: #0E1A2B;
            --store-line: #DCE4EE;
            --store-warm: #3FA9F5;
            --store-warm-deep: #1673D1;
            --store-surface: #FFFFFF;
            --store-soft: #F5F9FD;
            --store-dark: #0E1A2B;
            --store-button-hover: #0F5FB0;
            --store-radius: 22px;
        }
        body.storefront-shell {
            background: var(--store-surface);
            color: var(--store-ink);
            font-family: var(--ac-font-body);
        }
        h1, h2, h3, h4, h5, h6,
        .store-footer__title {
            font-family: var(--ac-font-display);
        }
        blockquote,
        .store-topbar__message {
            font-family: var(--ac-font-display);
        }
        .storefront-shell .page-wrapper {
            background: transparent;
        }
        .store-topbar {
            border-bottom: 1px solid rgba(14, 26, 43, 0.12);
            background: var(--store-soft);
            font-size: 1.3rem;
        }
        .store-topbar__inner,
        .store-header-main__inner,
        .store-header-nav__inner {
            display: flex;
            align-items: center;
            gap: 2rem;
            min-height: 100%;
        }
        .store-topbar__inner {
            min-height: 4.4rem;
        }
        .store-topbar__inner {
            justify-content: space-between;
        }
        .store-topbar__message {
            flex: 1 1 44rem;
            min-width: 0;
            display: inline-flex;
            align-items: center;
            padding: .8rem 1.4rem;
            border: 1px solid rgba(14, 26, 43, 0.14);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.72);
            box-shadow: 0 12px 24px rgba(14, 26, 43, 0.08);
            color: var(--store-muted);
            font-size: 1.5rem;
            font-weight: 500;
            line-height: 1.3;
        }
        .store-topbar__nav {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 2rem;
            flex: 0 1 auto;
            min-width: 0;
            margin-left: auto;
        }
        .store-topbar__meta {
            margin-left: 0;
            flex-wrap: nowrap;
            gap: 1.2rem;
            white-space: nowrap;
        }
        .store-topbar__meta form {
            margin: 0;
        }
        .store-topbar__meta-button {
            border: 0;
            padding: 0;
            background: transparent;
            color: var(--store-ink);
            font: inherit;
            font-weight: 700;
            cursor: pointer;
        }
        .store-topbar__meta-button:hover {
            color: var(--store-warm-deep);
        }
        .store-topbar__links,
        .store-topbar__meta,
        .store-header-actions,
        .store-primary-nav {
            display: flex;
            align-items: center;
            gap: 1.6rem;
            flex-wrap: nowrap;
        }
        .store-topbar__links {
            gap: 1.4rem;
            white-space: nowrap;
        }
        .store-topbar a,
        .store-header-nav a,
        .store-footer a {
            color: var(--store-ink);
        }
        .store-topbar a:hover,
        .store-header-nav a:hover,
        .store-footer a:hover {
            color: var(--store-warm-deep);
        }
        .store-header-main {
            background: var(--store-surface);
            box-shadow: 0 16px 34px rgba(14, 26, 43, 0.08);
        }
        .store-header-main__inner {
            min-height: 10.4rem;
            padding: 1.6rem 0;
        }
        .store-brand-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 16rem;
        }
        .store-search-shell {
            flex: 1 1 42rem;
            display: flex;
            align-items: stretch;
            overflow: hidden;
            border: 1px solid var(--store-line);
            border-radius: 999px;
            background: var(--store-surface);
        }
        .store-search-shell select,
        .store-search-shell input {
            border: 0;
            background: transparent;
            height: 5.2rem;
            color: var(--store-ink);
        }
        .store-search-shell select {
            width: 15rem;
            padding: 0 1.6rem;
            border-right: 1px solid var(--store-line);
        }
        .store-search-shell input {
            flex: 1;
            padding: 0 1.8rem;
        }
        .store-search-shell button {
            min-width: 14rem;
            border: 0;
            background: var(--store-warm-deep);
            color: #FFFFFF;
            font-weight: 700;
        }
        .store-search-shell button:hover {
            background: var(--store-button-hover);
        }
        .store-header-actions {
            margin-left: auto;
            gap: 1rem;
        }
        .store-header-action {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 4.8rem;
            height: 4.8rem;
            border-radius: 50%;
            background: var(--store-soft);
            color: var(--store-muted);
            font-size: 2rem;
            border: 1px solid var(--store-line);
        }
        .store-header-user {
            width: auto;
            min-width: 4.8rem;
            padding: 0 1.6rem;
            gap: 0.8rem;
            border-radius: 999px;
            font-size: 1.3rem;
            font-weight: 700;
        }
        .store-header-user__name {
            max-width: 11rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .store-header-action__badge {
            position: absolute;
            top: -0.4rem;
            right: -0.2rem;
            min-width: 2rem;
            height: 2rem;
            padding: 0 0.5rem;
            border-radius: 999px;
            background: var(--store-warm-deep);
            color: #FFFFFF;
            font-size: 1.1rem;
            font-weight: 700;
            line-height: 2rem;
            text-align: center;
        }
        .store-header-nav {
            background: var(--store-surface);
            color: var(--store-muted);
            border-top: 1px solid rgba(14, 26, 43, 0.08);
            border-bottom: 1px solid rgba(14, 26, 43, 0.08);
        }
        .store-header-nav__inner {
            min-height: 5.8rem;
            justify-content: space-between;
        }
        .store-primary-nav a,
        .store-primary-nav button {
            color: var(--store-muted);
            font-size: 1.4rem;
            font-weight: 700;
            letter-spacing: 0.02em;
        }
        .store-primary-nav .is-active {
            color: var(--store-warm-deep);
        }
        .store-header-nav__meta {
            display: flex;
            align-items: center;
            gap: 1.4rem;
            color: rgba(14, 26, 43, 0.72);
            font-size: 1.25rem;
        }
        .store-mobile-tools {
            padding: 1.6rem 0 0;
            background: var(--store-surface);
        }
        .store-mobile-search {
            display: flex;
            border: 1px solid var(--store-line);
            border-radius: 999px;
            overflow: hidden;
            background: var(--store-surface);
        }
        .store-mobile-search input {
            border: 0;
            height: 4.8rem;
            padding: 0 1.6rem;
        }
        .store-mobile-search .btn {
            min-width: 5.2rem;
            border: 0;
            border-left: 1px solid var(--store-line);
            background: var(--store-warm-deep);
            color: #FFFFFF;
        }
        .store-mobile-nav {
            display: flex;
            gap: 0.8rem;
            overflow-x: auto;
            padding: 1.2rem 0 0.4rem;
        }
        .store-mobile-nav a {
            white-space: nowrap;
            padding: 0.9rem 1.4rem;
            border-radius: 999px;
            background: var(--store-soft);
            color: var(--store-dark);
            font-weight: 700;
        }
        .store-mobile-nav .is-active {
            background: var(--store-warm-deep);
            color: #FFFFFF;
        }
        .store-content-flash {
            margin-top: 1.6rem;
        }
        .btn,
        button,
        input,
        select,
        textarea {
            font-family: var(--ac-font-body);
        }
        .btn-primary,
        .btn-dark,
        .btn-cart,
        .btn-rounded.btn-primary {
            background: #1673D1;
            border-color: #1673D1;
            color: #FFFFFF;
        }
        .btn-primary:hover,
        .btn-dark:hover,
        .btn-cart:hover,
        .btn-rounded.btn-primary:hover {
            background: #0F5FB0;
            border-color: #0F5FB0;
            color: #FFFFFF;
        }
        .btn-outline,
        .btn-default {
            border-color: var(--store-line);
            color: #0E1A2B;
            background: #FFFFFF;
        }
        .btn-outline:hover,
        .btn-default:hover {
            border-color: #1673D1;
            color: #1673D1;
            background: #F5F9FD;
        }
        .page-header,
        .breadcrumb-nav {
            background: #F5F9FD;
        }
        .page-title,
        .title {
            color: #0E1A2B;
            font-family: var(--ac-font-display);
        }
        .product-market-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 2rem;
        }
        .product-wrap--editorial .product {
            position: relative;
            display: flex;
            flex-direction: column;
            height: 100%;
            border: 1px solid var(--store-line);
            border-radius: 20px;
            background: #FFFFFF;
            box-shadow: none;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .product-wrap--editorial .product:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 30px rgba(14, 26, 43, 0.08);
        }
        .product-wrap--editorial .product-media {
            margin: 0;
            background: #FFFFFF;
            border-radius: 20px 20px 0 0;
            overflow: hidden;
            aspect-ratio: 1 / 1;
            position: relative;
        }
        .product-wrap--editorial .product-media > a,
        .product-wrap--editorial .product-media img {
            display: block;
            width: 100%;
            height: 100%;
        }
        .product-wrap--editorial .product-media img {
            object-fit: cover;
        }
        .product-wrap--editorial .product-label-group {
            position: absolute;
            top: 1.2rem;
            left: 1.2rem;
            z-index: 2;
        }
        .product-wrap--editorial .product-card__top-actions {
            position: absolute;
            top: 1.2rem;
            right: 1.2rem;
            z-index: 2;
        }
        .product-wrap--editorial .product-details {
            display: flex;
            flex: 1;
            flex-direction: column;
            gap: 0.8rem;
            padding: 1.2rem 0 0;
            background: #FFFFFF;
        }
        .product-wrap--editorial .product-cat a {
            color: #0E1A2B;
            font-size: 1.15rem;
            letter-spacing: 0.04em;
        }
        .product-wrap--editorial .product-name {
            font-family: var(--ac-font-display);
            margin: 0;
            font-size: 1.6rem;
            line-height: 1.35;
        }
        .product-wrap--editorial .product-name a {
            color: #0E1A2B;
            display: -webkit-box;
            overflow: hidden;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            line-clamp: 2;
        }
        .product-wrap--editorial .product-pa-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-top: auto;
        }
        .product-wrap--editorial .product-price-wrap {
            display: flex;
            align-items: baseline;
            gap: 0.6rem;
            flex-wrap: wrap;
        }
        .product-wrap--editorial .product-price {
            color: #1673D1;
            font-family: var(--ac-font-display);
            font-weight: 800;
            font-size: 1.7rem;
            line-height: 1;
        }
        .product-wrap--editorial .old-price {
            color: rgba(28, 42, 58, 0.55);
            font-size: 1.25rem;
            text-decoration: line-through;
        }
        .product-wrap--editorial .product-card__meta {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
            color: #0E1A2B;
            font-size: 1.2rem;
        }
        .product-wrap--editorial .product-card__meta span {
            position: relative;
        }
        .product-wrap--editorial .product-card__meta span + span::before {
            content: "";
            display: inline-block;
            width: 0.4rem;
            height: 0.4rem;
            margin-right: 0.8rem;
            border-radius: 50%;
            background: #1673D1;
            vertical-align: middle;
        }
        .product-wrap--editorial .btn-product-icon,
        .product-wrap--editorial .product-action-horizontal .btn-product-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 4.2rem;
            height: 4.2rem;
            border-radius: 50%;
            background: #1673D1;
            color: #FFFFFF;
            border-color: #1673D1;
        }
        .product-wrap--editorial .product-card__cart-form {
            flex: 0 0 auto;
        }
        .product-wrap--editorial .btn-product-icon:hover,
        .product-wrap--editorial .product-action-horizontal .btn-product-icon:hover {
            background: #0F5FB0;
            border-color: #0F5FB0;
            color: #FFFFFF;
        }
        .product-label-group .product-label,
        .product-label {
            border-radius: 999px;
            color: #FFFFFF;
            font-weight: 700;
        }
        .product-label.label-discount,
        .product-label--sale {
            background: #1673D1;
        }
        .product-label.label-new,
        .product-label--new {
            background: #3FA9F5;
        }
        .product-label.label-featured,
        .product-label--featured {
            background: #0E1A2B;
        }
        .wishlist-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 2rem;
        }
        .wishlist-card {
            position: relative;
        }
        .wishlist-card__remove {
            position: absolute;
            top: 1.2rem;
            left: 1.2rem;
            z-index: 3;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 3.8rem;
            height: 3.8rem;
            border: 1px solid var(--store-line);
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.94);
            color: #0E1A2B;
        }
        .wishlist-title {
            margin-bottom: 2rem;
            font-family: var(--ac-font-display);
            color: #0E1A2B;
        }
        .wishlist-empty {
            padding: 3rem;
            border: 1px solid var(--store-line);
            border-radius: 24px;
            background: #FFFFFF;
            text-align: center;
        }
        @media (max-width: 1399px) {
            .product-market-grid,
            .wishlist-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }
        @media (max-width: 991px) {
            .product-market-grid,
            .wishlist-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }
        @media (max-width: 767px) {
            .product-market-grid,
            .wishlist-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 1.6rem;
            }
            .product-wrap--editorial .product-name {
                font-size: 1.45rem;
            }
        }
        @media (max-width: 479px) {
            .product-market-grid,
            .wishlist-grid {
                grid-template-columns: 1fr 1fr;
                gap: 1.2rem;
            }
            .product-wrap--editorial .product-details {
                padding-top: 1rem;
            }
        }
        .store-footer {
            padding: 6rem 0 0;
            background: var(--store-dark);
            border-top: 0;
            color: var(--store-soft);
        }
        .store-footer__main {
            display: grid;
            grid-template-columns: 1.35fr 1fr 1fr 1fr;
            gap: 2.4rem;
            padding-bottom: 3.2rem;
        }
        .store-footer__card,
        .store-footer__links {
            padding: 2.6rem;
            border: 1px solid rgba(245, 249, 253, 0.14);
            border-radius: var(--store-radius);
            background: rgba(245, 249, 253, 0.05);
        }
        .store-footer__title {
            margin-bottom: 1.6rem;
            font-size: 1.7rem;
            font-weight: 700;
            color: var(--store-soft);
        }
        .store-footer__links ul {
            margin: 0;
            padding: 0;
            list-style: none;
        }
        .store-footer__links li + li {
            margin-top: 1rem;
        }
        .store-footer__meta {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 1.2rem;
            padding: 2.4rem 0;
            border-top: 1px solid rgba(245, 249, 253, 0.12);
            border-bottom: 1px solid rgba(245, 249, 253, 0.12);
        }
        .store-footer__meta-item {
            color: rgba(245, 249, 253, 0.76);
            font-size: 1.3rem;
        }
        .store-footer__meta-item strong {
            display: block;
            margin-bottom: 0.6rem;
            color: var(--store-soft);
            font-size: 1.35rem;
        }
        .store-footer__bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.6rem;
            padding: 2rem 0 3rem;
            color: rgba(245, 249, 253, 0.76);
            font-size: 1.3rem;
        }
        .store-footer a,
        .store-footer .widget-about-call,
        .store-footer .widget-about-desc,
        .store-footer .copyright {
            color: var(--store-soft);
        }
        .store-footer a:hover {
            color: var(--store-warm);
        }
        .store-footer .social-icon {
            border-color: rgba(245, 249, 253, 0.2);
            background: rgba(245, 249, 253, 0.08);
            color: var(--store-soft);
        }
        .store-footer__bottom-links {
            display: flex;
            align-items: center;
            gap: 1.4rem;
            flex-wrap: wrap;
        }
        @media (max-width: 1199px) {
            .store-footer__main {
                grid-template-columns: 1fr 1fr;
            }
            .store-footer__meta {
                grid-template-columns: 1fr 1fr;
            }
        }
        @media (max-width: 991px) {
            .store-topbar__inner,
            .store-header-main__inner {
                flex-wrap: wrap;
            }
            .store-topbar__message {
                flex-basis: 100%;
                width: 100%;
                border-radius: 2rem;
            }
            .store-header-main__inner {
                align-items: center;
                justify-content: space-between;
            }
            .store-brand-link {
                min-width: 0;
                flex: 0 1 auto;
            }
            .store-search-shell {
                order: 3;
                flex: 1 1 100%;
                width: 100%;
            }
            .store-header-actions {
                margin-left: 0;
                flex: 1 1 auto;
                justify-content: flex-end;
            }
            .store-primary-nav {
                overflow-x: auto;
                padding-bottom: .4rem;
            }
        }
        @media (max-width: 767px) {
            .store-topbar__links,
            .store-topbar__meta,
            .store-header-nav {
                display: none;
            }
            .store-topbar__nav {
                display: none;
            }
            .store-header-main__inner {
                gap: 1.2rem;
            }
            .store-brand-link {
                min-width: 12rem;
            }
            .store-search-shell {
                order: 4;
                flex: 1 1 100%;
                width: 100%;
                border-radius: 2rem;
                flex-wrap: wrap;
            }
            .store-search-shell select {
                display: none;
            }
            .store-search-shell input,
            .store-search-shell button {
                min-height: 4.8rem;
            }
            .store-search-shell button {
                width: 100%;
                min-width: 0;
                border-top: 1px solid var(--store-line);
            }
            .store-header-main__inner {
                gap: 1rem;
                align-items: center;
            }
            .store-header-actions {
                width: 100%;
                justify-content: space-between;
            }
            .store-header-user {
                flex: 1 1 auto;
                justify-content: center;
            }
            .store-header-action:not(.store-header-user) {
                width: 4.4rem;
                height: 4.4rem;
            }
            .store-footer__main,
            .store-footer__meta,
            .store-footer__bottom {
                grid-template-columns: 1fr;
                display: grid;
            }
            .store-footer__card,
            .store-footer__links {
                padding: 2rem;
            }
            .store-footer__bottom-links {
                gap: 1rem;
            }
        }
        @media (max-width: 479px) {
            .store-topbar__message {
                padding: .9rem 1.1rem;
                font-size: 1.35rem;
            }
            .store-header-user__name {
                max-width: 8rem;
            }
            .product-market-grid,
            .wishlist-grid {
                grid-template-columns: 1fr;
            }
            .product-wrap--editorial .product-pa-wrapper {
                flex-direction: column;
                align-items: stretch;
            }
            .product-wrap--editorial .product-card__cart-form {
                width: 100%;
            }
            .product-wrap--editorial .product-card__cart-form .btn-product-icon {
                width: 100%;
                border-radius: var(--ac-radius-s);
            }
        }

        /* ===== Capa Accelera: tipografía, forma y componentes (ver public/brand/accelera-tokens.css) ===== */
        :root {
            --store-muted: var(--ac-text-soft);
            --store-radius: var(--ac-radius);
        }
        body.storefront-shell {
            background: var(--ac-mist);
            font-family: var(--ac-font-body);
            font-size: 1.6rem;
            line-height: 1.55;
        }
        .storefront-shell h1, .storefront-shell h2, .storefront-shell h3,
        .storefront-shell h4, .storefront-shell h5, .storefront-shell h6,
        .storefront-shell .title {
            font-family: var(--ac-font-display);
            font-weight: 700;
            letter-spacing: -0.01em;
            color: var(--ac-ink);
        }
        .storefront-shell a { text-underline-offset: 0.2em; }
        .storefront-shell :focus-visible {
            outline: 3px solid var(--ac-blue);
            outline-offset: 3px;
        }
        .store-footer :focus-visible,
        .store-topbar :focus-visible { outline-color: var(--ac-cyan-soft); }

        /* Barra superior: noche de Accelera */
        .store-topbar {
            background: var(--ac-abyss);
            border-bottom: 1px solid var(--ac-glass-line);
            color: var(--ac-white);
        }
        .store-topbar a,
        .store-topbar .store-topbar__meta-button { color: var(--ac-white); }
        .store-topbar a:hover,
        .store-topbar .store-topbar__meta-button:hover { color: var(--ac-cyan-soft); text-decoration: underline; }
        .store-topbar__message {
            border-color: var(--ac-glass-line);
            background: var(--ac-glass);
            box-shadow: none;
            color: var(--ac-on-dark-soft);
            font-family: var(--ac-font-body);
            font-size: 1.4rem;
        }
        .store-header-main { border-bottom: 1px solid var(--ac-line); }
        .store-header-nav { border-bottom: 1px solid var(--ac-line); }
        .store-primary-nav a,
        .store-primary-nav button {
            color: var(--ac-ink);
            font-family: var(--ac-font-body);
            font-weight: 600;
        }
        .store-primary-nav a:hover,
        .store-primary-nav .is-active { color: var(--ac-blue-strong); }
        .store-header-nav__meta { color: var(--ac-text-soft); }

        /* Buscador y controles */
        .store-search-shell,
        .store-mobile-search {
            border: 1px solid var(--ac-control-line);
            border-radius: var(--ac-radius-s);
            overflow: hidden;
        }
        .store-search-shell button,
        .store-mobile-search .btn {
            border-radius: 0;
            background: var(--ac-blue);
            font-weight: 600;
        }
        .store-search-shell button:hover,
        .store-mobile-search .btn:hover { background: var(--ac-blue-strong); }
        .store-header-action { background: var(--ac-tint); color: var(--ac-ink); }
        .store-header-action:hover { background: var(--ac-blue); color: var(--ac-white); }
        .store-mobile-nav a { border-radius: var(--ac-radius-s); background: var(--ac-tint); color: var(--ac-ink); }
        .store-mobile-nav .is-active { background: var(--ac-blue); color: var(--ac-white); }

        /* Botones (.btn de Accelera) */
        .storefront-shell .btn {
            min-height: 4.4rem;
            border-radius: var(--ac-radius-s);
            font-family: var(--ac-font-body);
            font-weight: 600;
            letter-spacing: 0;
            text-transform: none;
        }
        .storefront-shell .btn-rounded { border-radius: var(--ac-radius-s); }
        .storefront-shell .btn-primary {
            background: var(--ac-blue);
            border-color: var(--ac-blue);
            color: var(--ac-white);
        }
        .storefront-shell .btn-primary:hover,
        .storefront-shell .btn-primary:focus {
            background: var(--ac-blue-strong);
            border-color: var(--ac-blue-strong);
            color: var(--ac-white);
        }
        .storefront-shell .btn-default,
        .storefront-shell .btn-outline {
            background: var(--ac-white);
            border-color: var(--ac-blue);
            color: var(--ac-blue-strong);
        }
        .storefront-shell .btn-default:hover,
        .storefront-shell .btn-outline:hover {
            background: var(--ac-tint);
            border-color: var(--ac-blue);
            color: var(--ac-blue-strong);
        }
        @media (prefers-reduced-motion: no-preference) {
            .storefront-shell .btn { transition: background-color .15s, transform .15s; }
            .storefront-shell .btn:hover { transform: translateY(-1px); }
        }

        /* Formularios */
        .storefront-shell .form-control,
        .storefront-shell input[type="text"], .storefront-shell input[type="email"],
        .storefront-shell input[type="tel"], .storefront-shell input[type="password"],
        .storefront-shell input[type="number"], .storefront-shell input[type="search"],
        .storefront-shell select, .storefront-shell textarea {
            border-color: var(--ac-control-line);
            border-radius: var(--ac-radius-s);
            color: var(--ac-ink);
            font-family: var(--ac-font-body);
        }
        .storefront-shell .store-search-shell input,
        .storefront-shell .store-search-shell select,
        .storefront-shell .store-mobile-search input { border: 0; border-radius: 0; }
        .storefront-shell .form-control:focus,
        .storefront-shell input:focus, .storefront-shell select:focus, .storefront-shell textarea:focus {
            border-color: var(--ac-blue);
        }
        .storefront-shell label { color: var(--ac-ink); font-weight: 600; }

        /* Tarjetas */
        .product-wrap--editorial .product {
            border: 1px solid var(--ac-line);
            border-radius: var(--ac-radius);
            box-shadow: var(--ac-shadow-card);
        }
        .product-wrap--editorial .product-media { border-radius: var(--ac-radius) var(--ac-radius) 0 0; }
        .product-wrap--editorial .product:hover { box-shadow: var(--ac-shadow-lift); }
        .product-wrap--editorial .product-name a { font-family: var(--ac-font-display); font-weight: 600; }
        .product-wrap--editorial .product-price { color: var(--ac-blue-strong); font-family: var(--ac-font-display); }
        .product-wrap--editorial .old-price { color: var(--ac-text-soft); }
        .product-label { border-radius: var(--ac-radius-s); font-weight: 700; }
        .product-label--sale { background: var(--ac-blue-strong); }
        .product-label--new { background: var(--ac-cyan); color: var(--ac-ink); }
        .breadcrumb-nav { background: transparent; border: 0; border-radius: 0; box-shadow: none; }
        .breadcrumb-nav .breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .4rem .8rem;
            margin: 0;
            padding: 0;
            list-style: none;
            color: var(--ac-text-soft);
            font-size: 1.4rem;
        }
        .breadcrumb-nav .breadcrumb li { display: inline-flex; align-items: center; gap: .8rem; }
        .breadcrumb-nav .breadcrumb li + li::before { content: "›"; color: var(--ac-text-soft); }
        .breadcrumb-nav .breadcrumb a { color: var(--ac-blue-strong); }

        /* Pie: noche de Accelera */
        .store-footer {
            background: var(--ac-aurora);
            border-top: 1px solid var(--ac-glass-line);
            color: var(--ac-on-dark-soft);
        }
        .store-footer__card,
        .store-footer__links {
            border-color: var(--ac-glass-line);
            background: var(--ac-glass);
        }
        .store-footer .store-footer__title,
        .store-footer__meta-item strong { color: var(--ac-white); font-family: var(--ac-font-display); }
        .store-footer__meta-item,
        .store-footer__bottom,
        .store-footer .widget-about-desc,
        .store-footer .copyright { color: var(--ac-on-dark-soft); }
        .store-footer a { color: var(--ac-white); }
        .store-footer a:hover { color: var(--ac-cyan-soft); text-decoration: underline; }
        .store-footer .social-icon { border-color: var(--ac-glass-line); background: var(--ac-glass); color: var(--ac-white); }
    </style>
    @stack('styles')
</head>
{{-- Sin la clase "home": en Wolmart esa clase abre un popup de newsletter que esta tienda no tiene. --}}
<body class="storefront-shell">
<div class="page-wrapper">
    <header class="storefront-header">
        <div class="store-topbar">
            <div class="container">
                <div class="store-topbar__inner">
                    <div class="store-topbar__message">Bienvenido a La Tienda de Mi Abue</div>
                    <div class="store-topbar__nav">
                        <nav class="store-topbar__links" aria-label="Accesos rápidos">
                            <a href="{{ route('store.home') }}">Inicio</a>
                            <a href="{{ route('store.shop') }}">Catalogo</a>
                            <a href="{{ route('store.stores.index') }}">Emprendedores</a>
                            <a href="{{ route('store.entrepreneur') }}">Quiero ser emprendedor</a>
                            <a href="{{ route('admin.login') }}">Backoffice emprendedores</a>
                        </nav>
                        <div class="store-topbar__meta">
                            @if($currentStoreUser)
                                <span>Hola, {{ $currentStoreUser->first_name ?: $currentStoreUser->name }}</span>
                                <a href="{{ route('store.account.orders.index') }}">Mis pedidos</a>
                                <form method="POST" action="{{ route('store.logout') }}">
                                    @csrf
                                    <button type="submit" class="store-topbar__meta-button">Salir</button>
                                </form>
                            @else
                                <a href="{{ route('store.login') }}">Acceso clientes</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="store-header-main">
            <div class="container">
                <div class="store-header-main__inner">
                    <a href="{{ route('store.home') }}" class="store-brand-link">
                        @include('partials.brand-logo', ['variant' => 'header'])
                    </a>

                    <form method="GET" action="{{ route('store.shop') }}" class="store-search-shell">
                        <div>
                            <select name="category" aria-label="Filtrar por categoría">
                                <option value="">Catálogo</option>
                                @foreach($headerCategories as $category)
                                    <option value="{{ $category->slug }}" @selected(request('category') == $category->slug)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar productos, categorías o tiendas">
                        <button type="submit">Buscar</button>
                    </form>

                    <div class="store-header-actions">
                        <a href="{{ $currentStoreUser ? route('store.account.orders.index') : route('store.login') }}" class="store-header-action store-header-user" aria-label="{{ $currentStoreUser ? 'Mis pedidos' : 'Acceso clientes' }}">
                            <i class="w-icon-user"></i>
                            <span class="store-header-user__name">{{ $currentStoreUser ? ($currentStoreUser->first_name ?: 'Mi cuenta') : 'Clientes' }}</span>
                        </a>
                        <a href="{{ route('store.wishlist.index') }}" class="store-header-action" aria-label="Favoritos">
                            <i class="w-icon-heart"></i>
                            @if(($wishlistCount ?? 0) > 0)
                                <span class="store-header-action__badge">{{ $wishlistCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('store.cart.index') }}" class="store-header-action" aria-label="Carrito">
                            <i class="w-icon-cart"></i>
                            @if(($cartCount ?? 0) > 0)
                                <span class="store-header-action__badge">{{ $cartCount }}</span>
                            @endif
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="store-mobile-tools d-md-none">
            <div class="container">
                <form method="GET" action="{{ route('store.shop') }}" class="store-mobile-search">
                    <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Buscar productos o tiendas">
                    <button class="btn" type="submit" aria-label="Buscar"><i class="w-icon-search"></i></button>
                </form>
                <nav class="store-mobile-nav" aria-label="Navegación móvil">
                    <a href="{{ route('store.home') }}" class="{{ request()->routeIs('store.home') ? 'is-active' : '' }}">Inicio</a>
                    <a href="{{ route('store.shop') }}" class="{{ request()->routeIs('store.shop') ? 'is-active' : '' }}">Catalogo</a>
                    <a href="{{ route('store.stores.index') }}" class="{{ request()->routeIs('store.stores.*', 'store.store.show') ? 'is-active' : '' }}">Emprendedores</a>
                    <a href="{{ route('store.entrepreneur') }}" class="{{ request()->routeIs('store.entrepreneur') ? 'is-active' : '' }}">Quiero ser emprendedor</a>
                    <a href="{{ route('store.wishlist.index') }}" class="{{ request()->routeIs('store.wishlist.*') ? 'is-active' : '' }}">Favoritos</a>
                    <a href="{{ route('store.cart.index') }}" class="{{ request()->routeIs('store.cart.*') ? 'is-active' : '' }}">Carrito</a>
                    <a href="{{ route('store.checkout.index') }}" class="{{ request()->routeIs('store.checkout.*') ? 'is-active' : '' }}">Finalizar Compra</a>
                    <a href="{{ route('store.login') }}" class="{{ request()->routeIs('store.login', 'store.register') ? 'is-active' : '' }}">Clientes</a>
                    <a href="{{ route('admin.login') }}">Backoffice</a>
                </nav>
            </div>
        </div>

        <div class="store-header-nav">
            <div class="container">
                <div class="store-header-nav__inner">
                    <nav class="store-primary-nav" aria-label="Navegación principal">
                        <a href="{{ route('store.home') }}" class="{{ request()->routeIs('store.home') ? 'is-active' : '' }}">Inicio</a>
                        <a href="{{ route('store.shop') }}" class="{{ request()->routeIs('store.shop', 'store.product.*') ? 'is-active' : '' }}">Catalogo</a>
                        <a href="{{ route('store.stores.index') }}" class="{{ request()->routeIs('store.stores.*', 'store.store.show') ? 'is-active' : '' }}">Emprendedores</a>
                        <a href="{{ route('store.entrepreneur') }}" class="{{ request()->routeIs('store.entrepreneur') ? 'is-active' : '' }}">Quiero ser emprendedor</a>
                        <a href="{{ route('store.wishlist.index') }}" class="{{ request()->routeIs('store.wishlist.*') ? 'is-active' : '' }}">Favoritos</a>
                        <a href="{{ route('store.cart.index') }}" class="{{ request()->routeIs('store.cart.*') ? 'is-active' : '' }}">Carrito</a>
                        <a href="{{ route('store.checkout.index') }}" class="{{ request()->routeIs('store.checkout.*') ? 'is-active' : '' }}">Finalizar Compra</a>
                    </nav>
                    <div class="store-header-nav__meta">
                        <span>Pago seguro con ePayco</span>
                        <span>Entrega nacional</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    @if (session('status'))
        <div class="container store-content-flash"><div class="alert alert-success">{{ session('status') }}</div></div>
    @endif

    @if (session('error'))
        <div class="container store-content-flash"><div class="alert alert-danger" role="alert">{{ session('error') }}</div></div>
    @endif

    @yield('content')

    @php
        $footerColumns = [
            [
                'title' => 'Empresa',
                'links' => [
                    ['label' => 'Inicio', 'url' => route('store.home')],
                    ['label' => 'Tienda', 'url' => route('store.shop')],
                    ['label' => 'Tiendas', 'url' => route('store.stores.index')],
                    ['label' => 'Quiero ser emprendedor', 'url' => route('store.entrepreneur')],
                    ['label' => 'Favoritos', 'url' => route('store.wishlist.index')],
                    ['label' => 'Carrito', 'url' => route('store.cart.index')],
                    ['label' => 'Checkout', 'url' => route('store.checkout.index')],
                    ['label' => 'Backoffice emprendedores', 'url' => route('admin.login')],
                    ['label' => 'Quiero ser emprendedor', 'url' => route('store.entrepreneur')],
                ],
            ],
            [
                'title' => 'Mi cuenta',
                'links' => [
                    ['label' => 'Mis favoritos', 'url' => route('store.wishlist.index')],
                    ['label' => 'Ver carrito', 'url' => route('store.cart.index')],
                    ['label' => 'Finalizar compra', 'url' => route('store.checkout.index')],
                    ['label' => $currentStoreUser ? 'Mis pedidos' : 'Acceso clientes', 'url' => $currentStoreUser ? route('store.account.orders.index') : route('store.login')],
                    ['label' => 'Crear cuenta', 'url' => route('store.register')],
                    ['label' => 'Seguir comprando', 'url' => route('store.shop')],
                    ['label' => 'Llamar soporte', 'url' => 'tel:0000000000'],
                    ['label' => 'Escribir por correo', 'url' => 'mailto:soporte@latiendademiabue.com'],
                ],
            ],
            [
                'title' => 'Servicio al cliente',
                'links' => [
                    ['label' => 'Métodos de pago', 'url' => route('store.checkout.index')],
                    ['label' => 'Envíos', 'url' => route('store.shop')],
                    ['label' => 'Cambios y devoluciones', 'url' => route('store.shop')],
                    ['label' => 'Centro de ayuda', 'url' => 'mailto:soporte@latiendademiabue.com'],
                    ['label' => 'Soporte 24/7', 'url' => 'tel:0000000000'],
                    ['label' => 'Términos de compra', 'url' => route('store.shop')],
                ],
            ],
        ];

        $footerGroups = [
            [
                'title' => 'Categorías populares',
                'links' => collect($headerCategories ?? [])->take(6)->map(fn ($category) => [
                    'label' => $category->name,
                    'url' => route('store.shop', ['category' => $category->slug]),
                ])->all(),
            ],
            [
                'title' => 'Compra rápida',
                'links' => [
                    ['label' => 'Inicio', 'url' => route('store.home')],
                    ['label' => 'Tienda', 'url' => route('store.shop')],
                    ['label' => 'Tiendas', 'url' => route('store.stores.index')],
                    ['label' => 'Favoritos', 'url' => route('store.wishlist.index')],
                    ['label' => 'Carrito', 'url' => route('store.cart.index')],
                    ['label' => 'Checkout', 'url' => route('store.checkout.index')],
                ],
            ],
            [
                'title' => 'Atención y ayuda',
                'links' => [
                    ['label' => 'Soporte telefónico', 'url' => 'tel:0000000000'],
                    ['label' => 'Correo de soporte', 'url' => 'mailto:soporte@latiendademiabue.com'],
                    ['label' => 'Métodos de pago', 'url' => route('store.checkout.index')],
                    ['label' => 'Envíos y entregas', 'url' => route('store.shop')],
                    ['label' => 'Cambios y devoluciones', 'url' => route('store.shop')],
                ],
            ],
            [
                'title' => 'Explora más',
                'links' => [
                    ['label' => 'Nuevos productos', 'url' => route('store.shop')],
                    ['label' => 'Destacados', 'url' => route('store.shop')],
                    ['label' => 'Compra segura', 'url' => route('store.checkout.index')],
                    ['label' => 'Regalos y favoritos', 'url' => route('store.wishlist.index')],
                    ['label' => 'Backoffice emprendedores', 'url' => route('admin.login')],
                    ['label' => 'Quiero ser emprendedor', 'url' => route('store.entrepreneur')],
                ],
            ],
        ];
    @endphp

    <footer class="store-footer mt-10">
        <div class="container">
            <div class="store-footer__main">
                <div class="store-footer__card">
                    <a href="{{ route('store.home') }}" class="logo-footer mb-4 d-inline-flex">
                        @include('partials.brand-logo', ['variant' => 'footer'])
                    </a>
                    <h4 class="store-footer__title">¿Tienes preguntas? Te atendemos 24/7</h4>
                    <a href="tel:0000000000" class="widget-about-call">000 000 0000</a>
                    <p class="widget-about-desc">Un ecommerce cercano con navegación clara, catálogo organizado y un checkout pensado para comprar con confianza.</p>
                    <div class="social-icons social-icons-colored">
                        <a href="#" class="social-icon social-facebook w-icon-facebook" aria-label="Facebook"></a>
                        <a href="#" class="social-icon social-twitter w-icon-twitter" aria-label="Twitter"></a>
                        <a href="#" class="social-icon social-instagram fab fa-instagram" aria-label="Instagram"></a>
                    </div>
                </div>

                @foreach($footerColumns as $column)
                    <div class="store-footer__links">
                        <h3 class="store-footer__title">{{ $column['title'] }}</h3>
                        <ul>
                            @foreach($column['links'] as $link)
                                <li><a href="{{ $link['url'] }}">{{ $link['label'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>

            <div class="store-footer__meta">
                @foreach($footerGroups as $group)
                    <div class="store-footer__meta-item">
                        <strong>{{ $group['title'] }}</strong>
                        <span>{{ collect($group['links'])->pluck('label')->take(4)->implode(' · ') }}</span>
                    </div>
                @endforeach
            </div>

            <div class="store-footer__bottom">
                <p class="copyright mb-0">© {{ now()->year }} La Tienda de Mi Abue. Una experiencia de compra inspirada en cercanía, orden y confianza.</p>
                <div class="store-footer__bottom-links">
                    <a href="{{ route('store.shop') }}">Catálogo</a>
                    <a href="{{ route('store.wishlist.index') }}">Favoritos</a>
                    <a href="{{ route('store.checkout.index') }}">Pago seguro</a>
                    <a href="{{ route('store.entrepreneur') }}">Quiero ser emprendedor</a>
                    <a href="{{ route('admin.login') }}">Backoffice emprendedores</a>
                </div>
            </div>
        </div>
    </footer>
</div>
<script src="{{ asset('wolmart/assets/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('wolmart/assets/vendor/swiper/swiper-bundle.min.js') }}"></script>
<script src="{{ asset('wolmart/assets/vendor/magnific-popup/jquery.magnific-popup.min.js') }}"></script>
{{-- main.js de Wolmart necesita este botón; sin él su inicialización se detiene con un error. --}}
<a id="scroll-top" class="scroll-top" href="#top" title="Volver arriba" aria-label="Volver arriba" role="button"><i class="w-icon-angle-up" aria-hidden="true"></i></a>
<script src="{{ asset('wolmart/assets/js/main.min.js') }}"></script>
@stack('scripts')
</body>
</html>

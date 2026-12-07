@php
    $pageTitle = $pageTitle ?? $breadcrumb ?? 'Dashboard';
    $pageDescription = $pageDescription ?? 'Gestiona catalogo, clientes, pedidos y operación diaria del ecommerce desde el backoffice de emprendedores.';
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    <title>{{ $title ?? $pageTitle.' | Backoffice Emprendedores | La Tienda de Mi Abue' }}</title>
    @include('partials.favicons')
    <link rel="preload" href="{{ asset('fonts/inter-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/space-grotesk-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" type="text/css" href="{{ asset('brand/accelera-tokens.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('wolmart/assets/vendor/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('wolmart/assets/css/style.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('wolmart/assets/css/custom-brand.css') }}">
    <style>
        :root {
            --admin-bg: #f5f9fd;
            --admin-surface: #ffffff;
            --admin-surface-alt: #f6fafe;
            --admin-border: rgba(15, 95, 176, 0.14);
            --admin-border-strong: rgba(15, 95, 176, 0.24);
            --admin-primary: #0f5fb0;
            --admin-primary-strong: #0e1a2b;
            --admin-accent: #1673d1;
            --admin-text: #0e1a2b;
            --admin-muted: #4a5a6d;
            --admin-success: #2f7d4d;
            --admin-warning: #b27b21;
            --admin-danger: #a94848;
            --admin-shadow: 0 24px 60px rgba(15, 95, 176, 0.10);
            --admin-radius-xl: 32px;
            --admin-radius-lg: 24px;
            --admin-radius-md: 18px;
            --admin-radius-sm: 14px;
        }

        body.admin-body {
            min-height: 100vh;
            margin: 0;
            color: var(--admin-text);
            font-family: var(--ac-font-body);
            background:
                radial-gradient(circle at top left, rgba(22, 115, 209, 0.16), transparent 34%),
                radial-gradient(circle at top right, rgba(15, 95, 176, 0.12), transparent 30%),
                linear-gradient(180deg, #f8fbfe 0%, var(--admin-bg) 100%);
        }

        .admin-shell {
            min-height: 100vh;
            padding: 2.4rem;
        }

        .admin-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 2rem;
            padding: 1.8rem 2.4rem;
            margin-bottom: 2.2rem;
            background: rgba(255, 255, 255, 0.88);
            border: 1px solid var(--admin-border);
            border-radius: var(--admin-radius-xl);
            box-shadow: var(--admin-shadow);
            backdrop-filter: blur(14px);
        }

        .admin-brand {
            display: flex;
            align-items: center;
            gap: 1.4rem;
            color: inherit;
            text-decoration: none;
        }

        .admin-brand-copy strong {
            display: block;
            margin-bottom: .2rem;
            color: var(--admin-primary-strong);
            font-size: 2rem;
            font-weight: 700;
        }

        .admin-brand-copy span,
        .admin-brand-copy small {
            display: block;
            color: var(--admin-muted);
        }

        .admin-topbar-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .admin-pill,
        .admin-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .7rem;
            min-height: 4.6rem;
            padding: 1rem 1.8rem;
            border: 1px solid var(--admin-border-strong);
            border-radius: 999px;
            background: #fff;
            color: var(--admin-primary-strong);
            font-size: 1.4rem;
            font-weight: 700;
            line-height: 1;
            text-decoration: none;
            transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
        }

        .admin-pill:hover,
        .admin-btn:hover {
            transform: translateY(-1px);
            color: var(--admin-primary-strong);
            box-shadow: 0 16px 30px rgba(15, 95, 176, 0.10);
        }

        .admin-pill--primary,
        .admin-btn--primary {
            border-color: transparent;
            background: linear-gradient(135deg, var(--admin-primary) 0%, var(--admin-accent) 100%);
            color: #fff;
        }

        .admin-pill-form {
            margin: 0;
        }

        .admin-btn--secondary {
            background: var(--admin-surface-alt);
        }

        .admin-btn--danger {
            color: var(--admin-danger);
            border-color: rgba(169, 72, 72, 0.24);
            background: #fff7f7;
        }

        .admin-workspace {
            display: grid;
            grid-template-columns: 280px minmax(0, 1fr);
            gap: 2.2rem;
            align-items: start;
        }

        .admin-sidebar-card,
        .admin-panel {
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid var(--admin-border);
            border-radius: var(--admin-radius-lg);
            box-shadow: var(--admin-shadow);
            backdrop-filter: blur(12px);
        }

        .admin-sidebar-card {
            position: sticky;
            top: 2.4rem;
            padding: 2.4rem 1.8rem;
        }

        .admin-sidebar-card small {
            display: block;
            margin-bottom: .8rem;
            color: var(--admin-muted);
            font-size: 1.2rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .admin-sidebar-nav {
            display: grid;
            gap: .7rem;
        }

        .admin-sidebar-link {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.2rem 1.4rem;
            border-radius: 16px;
            color: var(--admin-text);
            text-decoration: none;
            font-size: 1.5rem;
            font-weight: 700;
            transition: background .18s ease, color .18s ease, transform .18s ease;
        }

        .admin-sidebar-link:hover {
            background: var(--admin-surface-alt);
            transform: translateX(2px);
            color: var(--admin-primary-strong);
        }

        .admin-sidebar-link.is-active {
            background: linear-gradient(135deg, rgba(15, 95, 176, 0.12), rgba(22, 115, 209, 0.18));
            color: var(--admin-primary-strong);
        }

        .admin-sidebar-link i {
            width: 2rem;
            text-align: center;
            color: var(--admin-accent);
        }

        .admin-main {
            min-width: 0;
        }

        .admin-page-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1.8rem;
            margin-bottom: 1.8rem;
            padding: 2.6rem 2.8rem;
            background: linear-gradient(135deg, rgba(15, 95, 176, 0.94), rgba(22, 115, 209, 0.88));
            border-radius: var(--admin-radius-xl);
            color: #fff;
            box-shadow: 0 24px 50px rgba(15, 95, 176, 0.16);
        }

        .admin-page-head h1 {
            margin: .2rem 0 .8rem;
            color: #fff;
            font-family: var(--ac-font-display);
            font-size: clamp(2.8rem, 3vw, 4.4rem);
            line-height: 1.05;
        }

        .admin-page-head p {
            margin: 0;
            max-width: 68rem;
            color: rgba(255, 255, 255, 0.88);
            font-size: 1.5rem;
        }

        .admin-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: .8rem;
            padding: .7rem 1.2rem;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.10);
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.2rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .admin-page-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .admin-page-actions .admin-btn {
            border-color: rgba(255, 255, 255, 0.18);
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
        }

        .admin-page-actions .admin-btn--primary {
            background: #fff;
            color: var(--admin-primary-strong);
        }

        .admin-flash,
        .admin-errors {
            margin-bottom: 1.6rem;
            padding: 1.4rem 1.8rem;
            border-radius: 18px;
            font-size: 1.4rem;
            font-weight: 600;
        }

        .admin-flash {
            border: 1px solid rgba(47, 125, 77, 0.18);
            background: rgba(47, 125, 77, 0.09);
            color: var(--admin-success);
        }

        .admin-errors {
            border: 1px solid rgba(169, 72, 72, 0.18);
            background: rgba(169, 72, 72, 0.08);
            color: var(--admin-danger);
        }

        .admin-errors ul {
            margin: .8rem 0 0 1.8rem;
        }

        .admin-errors li + li {
            margin-top: .4rem;
        }

        .admin-stats-grid,
        .admin-grid-2,
        .admin-grid-3,
        .admin-grid-4 {
            display: grid;
            gap: 1.6rem;
        }

        .admin-stats-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
            margin-bottom: 1.8rem;
        }

        .admin-grid-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .admin-grid-3 {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .admin-grid-4 {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .admin-stat-card {
            position: relative;
            overflow: hidden;
            padding: 2rem;
            border-radius: var(--admin-radius-lg);
            background: rgba(255, 255, 255, 0.94);
            border: 1px solid var(--admin-border);
            box-shadow: var(--admin-shadow);
        }

        .admin-stat-card::after {
            content: '';
            position: absolute;
            inset: auto -2rem -3rem auto;
            width: 9rem;
            height: 9rem;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(22, 115, 209, 0.16), transparent 72%);
        }

        .admin-stat-label {
            display: block;
            margin-bottom: .8rem;
            color: var(--admin-muted);
            font-size: 1.3rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .admin-stat-value {
            display: block;
            margin-bottom: .5rem;
            color: var(--admin-primary-strong);
            font-family: var(--ac-font-display);
            font-size: 3.4rem;
            line-height: 1;
        }

        .admin-stat-help {
            color: var(--admin-muted);
            font-size: 1.35rem;
        }

        .admin-stat-card--enhanced {
            display: grid;
            gap: 1rem;
        }

        .admin-stat-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1.2rem;
        }

        .admin-stat-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 4.8rem;
            height: 4.8rem;
            border-radius: 18px;
            background: linear-gradient(135deg, rgba(15, 95, 176, 0.12), rgba(22, 115, 209, 0.18));
            color: var(--admin-accent);
            font-size: 1.9rem;
        }

        .admin-stat-trend {
            display: inline-flex;
            align-items: center;
            gap: .6rem;
            font-size: 1.3rem;
            font-weight: 700;
        }

        .admin-stat-trend--up {
            color: #19a974;
        }

        .admin-stat-trend--down {
            color: #d9534f;
        }

        .admin-stat-trend--neutral {
            color: var(--admin-muted);
        }

        .admin-panel {
            padding: 2rem;
        }

        .admin-panel + .admin-panel {
            margin-top: 1.6rem;
        }

        .admin-section-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1.2rem;
            margin-bottom: 1.6rem;
        }

        .admin-section-head h2,
        .admin-section-head h3,
        .admin-panel h2,
        .admin-panel h3 {
            margin: 0;
            color: var(--admin-primary-strong);
            font-family: var(--ac-font-display);
            font-size: 2.6rem;
            line-height: 1.1;
        }

        .admin-section-head p,
        .admin-panel > p {
            margin: .6rem 0 0;
            color: var(--admin-muted);
            font-size: 1.4rem;
        }

        .admin-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.4rem;
            margin-bottom: 1.4rem;
            flex-wrap: wrap;
        }

        .admin-toolbar-copy h2 {
            margin: 0;
        }

        .admin-toolbar-copy p {
            margin: .5rem 0 0;
            color: var(--admin-muted);
        }

        .admin-filter-panel {
            padding: 1.6rem;
            border: 1px solid var(--admin-border);
            border-radius: 20px;
            background: #f8fbfe;
        }

        .admin-filter-accordion {
            border: 1px solid var(--admin-border);
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.92);
            overflow: hidden;
        }

        .admin-filter-summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.2rem;
            padding: 1.4rem 1.6rem;
            cursor: pointer;
            list-style: none;
            background: #f4f9fe;
        }

        .admin-filter-summary::-webkit-details-marker {
            display: none;
        }

        .admin-filter-summary::after {
            content: '\f078';
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            color: var(--admin-accent);
            transition: transform .18s ease;
        }

        .admin-filter-accordion[open] .admin-filter-summary::after {
            transform: rotate(180deg);
        }

        .admin-filter-summary__title {
            color: var(--admin-primary-strong);
            font-size: 1.45rem;
            font-weight: 800;
        }

        .admin-filter-summary__meta {
            color: var(--admin-muted);
            font-size: 1.25rem;
            font-weight: 700;
            margin-left: auto;
        }

        .admin-filter-actions {
            display: flex;
            align-items: end;
            gap: .8rem;
            flex-wrap: wrap;
        }

        .admin-table-wrap {
            overflow: auto;
            border: 1px solid var(--admin-border);
            border-radius: 20px;
        }

        .admin-table {
            width: 100%;
            min-width: 72rem;
            margin: 0;
            border-collapse: collapse;
            background: #fff;
        }

        .admin-table th,
        .admin-table td {
            padding: 1.4rem 1.6rem;
            border-bottom: 1px solid rgba(15, 95, 176, 0.08);
            vertical-align: top;
            font-size: 1.4rem;
        }

        .admin-table th {
            color: var(--admin-primary-strong);
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            background: #f4f9fe;
        }

        .admin-table tbody tr:hover {
            background: #fbfdff;
        }

        .admin-muted {
            color: var(--admin-muted);
        }

        .admin-status {
            display: inline-flex;
            align-items: center;
            gap: .6rem;
            padding: .55rem 1rem;
            border-radius: 999px;
            font-size: 1.2rem;
            font-weight: 700;
            letter-spacing: .03em;
            text-transform: uppercase;
        }

        .admin-status--pending,
        .admin-status--processing {
            color: var(--admin-warning);
            background: rgba(178, 123, 33, 0.12);
        }

        .admin-status--paid,
        .admin-status--completed,
        .admin-status--approved,
        .admin-status--active {
            color: var(--admin-success);
            background: rgba(47, 125, 77, 0.12);
        }

        .admin-status--shipped,
        .admin-status--featured {
            color: #2d6a99;
            background: rgba(45, 106, 153, 0.12);
        }

        .admin-status--cancelled,
        .admin-status--rejected,
        .admin-status--inactive {
            color: var(--admin-danger);
            background: rgba(169, 72, 72, 0.10);
        }

        .admin-actions {
            display: flex;
            align-items: center;
            gap: .8rem;
            flex-wrap: wrap;
        }

        .admin-link {
            color: var(--admin-accent);
            font-weight: 700;
            text-decoration: none;
        }

        .admin-link:hover {
            color: var(--admin-primary-strong);
        }

        .admin-action-icons {
            display: inline-flex;
            align-items: center;
            gap: .55rem;
            flex-wrap: wrap;
        }

        .admin-icon-action {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 3.6rem;
            height: 3.6rem;
            border: 1px solid var(--admin-border);
            border-radius: 999px;
            background: #f8fbfe;
            color: var(--admin-accent);
            font-size: 1.45rem;
            text-decoration: none;
            transition: transform .18s ease, color .18s ease, border-color .18s ease, background .18s ease, box-shadow .18s ease;
        }

        .admin-icon-action:hover,
        .admin-icon-action:focus-visible {
            color: var(--admin-primary-strong);
            border-color: rgba(15, 95, 176, 0.28);
            background: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 12px 20px rgba(15, 95, 176, 0.10);
            outline: none;
        }

        .admin-icon-action--danger {
            color: var(--admin-danger);
            background: #fff8f8;
        }

        .admin-icon-action--danger:hover,
        .admin-icon-action--danger:focus-visible {
            color: #8d2f2f;
            border-color: rgba(169, 72, 72, 0.26);
        }

        .admin-icon-action::after {
            content: attr(data-tooltip);
            position: absolute;
            left: 50%;
            bottom: calc(100% + .9rem);
            transform: translateX(-50%) translateY(.4rem);
            padding: .55rem .8rem;
            border-radius: 999px;
            background: rgba(46, 62, 79, 0.96);
            color: #fff;
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: .02em;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity .18s ease, transform .18s ease;
            z-index: 20;
        }

        .admin-icon-action::before {
            content: '';
            position: absolute;
            left: 50%;
            bottom: calc(100% + .35rem);
            width: .75rem;
            height: .75rem;
            background: rgba(46, 62, 79, 0.96);
            transform: translateX(-50%) rotate(45deg);
            opacity: 0;
            pointer-events: none;
            transition: opacity .18s ease, transform .18s ease;
            z-index: 19;
        }

        .admin-icon-action:hover::after,
        .admin-icon-action:hover::before,
        .admin-icon-action:focus-visible::after,
        .admin-icon-action:focus-visible::before {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        .admin-pagination {
            margin-top: 1.6rem;
        }

        .admin-kv {
            display: grid;
            gap: 1.2rem;
        }

        .admin-kv-item {
            padding: 1.4rem 1.6rem;
            border: 1px solid var(--admin-border);
            border-radius: 18px;
            background: #fff;
        }

        .admin-kv-label {
            display: block;
            margin-bottom: .45rem;
            color: var(--admin-muted);
            font-size: 1.2rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .admin-kv-value {
            display: block;
            color: var(--admin-primary-strong);
            font-size: 1.5rem;
            font-weight: 700;
        }

        .admin-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 1.4rem;
        }

        .admin-field {
            margin-bottom: 1.4rem;
        }

        .admin-field label {
            display: block;
            margin-bottom: .7rem;
            color: var(--admin-primary-strong);
            font-size: 1.35rem;
            font-weight: 700;
        }

        .admin-field .form-control,
        .admin-field textarea,
        .admin-field select {
            min-height: 4.8rem;
            border: 1px solid var(--admin-border-strong);
            border-radius: 16px;
            background: #fff;
            box-shadow: none;
            color: var(--admin-text);
        }

        .admin-field textarea.form-control {
            min-height: 12rem;
            padding-top: 1.2rem;
        }

        .admin-field small {
            display: block;
            margin-top: .6rem;
            color: var(--admin-muted);
        }

        .admin-field .form-control.is-invalid,
        .admin-field textarea.is-invalid,
        .admin-field select.is-invalid {
            border-color: rgba(169, 72, 72, 0.42);
            background: rgba(169, 72, 72, 0.05);
            box-shadow: 0 0 0 4px rgba(169, 72, 72, 0.08);
        }

        .admin-field-error {
            margin-top: .7rem;
            color: var(--admin-danger) !important;
            font-size: 1.25rem;
            font-weight: 700;
            line-height: 1.45;
        }

        .admin-checkbox-row {
            display: flex;
            align-items: center;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .admin-checkbox {
            display: inline-flex;
            align-items: center;
            gap: .7rem;
            color: var(--admin-text);
            font-size: 1.4rem;
            font-weight: 600;
        }

        .admin-list {
            display: grid;
            gap: 1rem;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .admin-list li {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1.2rem;
            padding: 1.3rem 1.4rem;
            border: 1px solid var(--admin-border);
            border-radius: 16px;
            background: #fff;
        }

        .admin-empty {
            padding: 2.4rem;
            border: 1px dashed var(--admin-border-strong);
            border-radius: 22px;
            background: #f8fbfe;
            color: var(--admin-muted);
            text-align: center;
        }

        .admin-image-preview {
            width: 100%;
            max-width: 18rem;
            border-radius: 20px;
            border: 1px solid var(--admin-border);
            background: #fff;
        }

        .admin-gallery-manager {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(13rem, 1fr));
            gap: 1rem;
        }

        .admin-gallery-manager--pending {
            margin-top: 1rem;
        }

        .admin-gallery-card {
            display: grid;
            gap: .8rem;
            padding: 1rem;
            border: 1px solid var(--admin-border);
            border-radius: 18px;
            background: #fbfdff;
        }

        .admin-gallery-thumb {
            width: 100%;
            aspect-ratio: 1 / 1;
            object-fit: cover;
            border-radius: 14px;
            border: 1px solid rgba(15, 95, 176, 0.10);
            background: #fff;
        }

        .admin-gallery-caption {
            display: block;
            color: var(--admin-muted);
            font-size: 1.15rem;
            line-height: 1.4;
            word-break: break-word;
        }

        .admin-gallery-remove {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 3rem;
            padding: .65rem 1rem;
            border: 1px solid rgba(169, 72, 72, 0.22);
            border-radius: 999px;
            background: #fff7f7;
            color: var(--admin-danger);
            font-size: 1.2rem;
            font-weight: 700;
            transition: background .18s ease, color .18s ease, transform .18s ease;
        }

        .admin-gallery-remove:hover {
            background: #fff0f0;
            color: #8d2f2f;
            transform: translateY(-1px);
        }

        .admin-hero-media {
            display: flex;
            align-items: flex-start;
            gap: 1.6rem;
            flex-wrap: wrap;
        }

        .admin-hero-media img {
            width: 14rem;
            height: 14rem;
            object-fit: cover;
            border-radius: 24px;
            border: 1px solid var(--admin-border);
            background: #fff;
        }

        .admin-meta-row {
            display: flex;
            align-items: center;
            gap: .8rem;
            flex-wrap: wrap;
            margin-top: .9rem;
        }

        .admin-separator {
            margin: 1.8rem 0;
            border-top: 1px solid var(--admin-border);
        }

        .admin-summary-box {
            padding: 1.8rem;
            border-radius: 20px;
            background: linear-gradient(180deg, #f5f9fe 0%, #fff 100%);
            border: 1px solid var(--admin-border);
        }

        .admin-summary-box strong {
            color: var(--admin-primary-strong);
        }

        .admin-order-items td .form-control,
        .admin-order-items td select {
            min-width: 11rem;
        }

        .admin-order-items .admin-row-total {
            min-width: 10rem;
            font-weight: 700;
            color: var(--admin-primary-strong);
        }

        .admin-helper {
            color: var(--admin-muted);
            font-size: 1.3rem;
        }

        .admin-stack {
            display: grid;
            gap: 1.6rem;
        }

        .admin-price {
            color: var(--admin-primary-strong);
            font-size: 2.1rem;
            font-weight: 700;
        }

        .admin-subtitle {
            margin: 0;
            color: var(--admin-muted);
            font-size: 1.4rem;
        }

        @media (max-width: 1199px) {
            .admin-stats-grid,
            .admin-grid-4 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 991px) {
            .admin-shell {
                padding: 1.6rem;
            }

            .admin-workspace {
                grid-template-columns: 1fr;
            }

            .admin-sidebar-card {
                position: static;
            }

            .admin-page-head,
            .admin-topbar {
                padding: 1.8rem;
            }

            .admin-topbar,
            .admin-page-head {
                flex-direction: column;
                align-items: stretch;
            }

            .admin-brand {
                width: 100%;
                min-width: 0;
            }

            .admin-topbar-actions {
                width: 100%;
                justify-content: flex-start;
            }

            .admin-form-grid,
            .admin-grid-3,
            .admin-grid-2 {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 767px) {
            .admin-stats-grid,
            .admin-grid-4 {
                grid-template-columns: 1fr;
            }

            .admin-brand {
                align-items: flex-start;
            }

            .admin-shell {
                padding: 1rem;
            }

            .admin-topbar,
            .admin-page-head,
            .admin-sidebar-card,
            .admin-panel,
            .admin-stat-card {
                border-radius: 20px;
            }

            .admin-page-head h1 {
                font-size: clamp(2.2rem, 9vw, 3.2rem);
            }

            .admin-panel {
                padding: 1.4rem;
            }

            .admin-table {
                min-width: 60rem;
            }

            .admin-table th,
            .admin-table td {
                padding: 1.1rem 1.2rem;
                font-size: 1.3rem;
            }

            .admin-page-actions,
            .admin-topbar-actions {
                width: 100%;
                justify-content: stretch;
            }

            .admin-page-actions .admin-btn,
            .admin-topbar-actions .admin-pill,
            .admin-topbar-actions .admin-btn {
                width: 100%;
            }
        }
        @media (max-width: 479px) {
            .admin-brand {
                flex-direction: column;
            }

            .admin-brand-copy strong {
                font-size: 1.7rem;
            }

            .admin-filter-summary {
                align-items: flex-start;
                flex-wrap: wrap;
            }
        }
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        /* ===== Capa Accelera: backoffice (ver public/brand/accelera-tokens.css) ===== */
        :root {
            --admin-bg: var(--ac-mist);
            --admin-surface-alt: var(--ac-tint);
            --admin-border: var(--ac-line);
            --admin-border-strong: #c5d2e1;
            --admin-primary: var(--ac-blue);
            --admin-primary-strong: var(--ac-ink);
            --admin-accent: var(--ac-blue);
            --admin-text: var(--ac-ink);
            --admin-muted: var(--ac-text-soft);
            --admin-success: var(--ac-success);
            --admin-warning: var(--ac-warning);
            --admin-danger: var(--ac-danger);
            --admin-shadow: var(--ac-shadow-card);
            --admin-radius-xl: var(--ac-radius);
            --admin-radius-lg: var(--ac-radius);
            --admin-radius-md: 14px;
            --admin-radius-sm: var(--ac-radius-s);
        }
        body.admin-body {
            background: var(--ac-wash), var(--ac-mist);
            font-size: 1.6rem;
            line-height: 1.55;
        }
        body.admin-body h1, body.admin-body h2, body.admin-body h3, body.admin-body h4 {
            font-family: var(--ac-font-display);
            letter-spacing: -0.01em;
        }
        body.admin-body :focus-visible { outline: 3px solid var(--ac-blue); outline-offset: 3px; }
        .admin-sidebar-card :focus-visible,
        .admin-page-head :focus-visible { outline-color: var(--ac-cyan-soft); }
        .admin-sidebar-card,
        .admin-panel { backdrop-filter: none; background: var(--ac-white); }

        /* Barra lateral: noche de Accelera */
        .admin-sidebar-card {
            background: var(--ac-abyss);
            border-color: var(--ac-glass-line);
            box-shadow: 0 22px 44px -20px var(--ac-glow);
        }
        .admin-sidebar-card small { color: var(--ac-on-dark-soft); }
        .admin-sidebar-link { border-radius: var(--ac-radius-s); color: var(--ac-white); font-weight: 600; }
        .admin-sidebar-link i { color: var(--ac-cyan); }
        .admin-sidebar-link:hover { background: var(--ac-glass-line); color: var(--ac-white); }
        .admin-sidebar-link.is-active {
            background: var(--ac-glass-line);
            color: var(--ac-white);
            box-shadow: inset 3px 0 0 var(--ac-cyan);
        }

        /* Cabecera de página: aurora */
        .admin-page-head {
            background: var(--ac-aurora);
            border: 1px solid var(--ac-glass-line);
            box-shadow: 0 22px 44px -20px var(--ac-glow);
        }
        .admin-page-head p { color: var(--ac-on-dark-soft); }

        /* Botones (.btn de Accelera) */
        .admin-btn {
            min-height: 4.4rem;
            border-radius: var(--ac-radius-s);
            border-color: var(--ac-blue);
            color: var(--ac-blue-strong);
            font-family: var(--ac-font-body);
            font-weight: 600;
        }
        .admin-btn:hover { background: var(--ac-tint); color: var(--ac-blue-strong); }
        .admin-btn--primary { background: var(--ac-blue); border-color: var(--ac-blue); color: var(--ac-white); }
        .admin-btn--primary:hover { background: var(--ac-blue-strong); color: var(--ac-white); }
        .admin-btn--danger { color: var(--ac-danger); border-color: var(--ac-danger); background: var(--ac-white); }
        .admin-page-actions .admin-btn { border-color: var(--ac-cyan-soft); background: transparent; color: var(--ac-white); }
        .admin-page-actions .admin-btn:hover { background: rgb(255 255 255 / 0.1); color: var(--ac-white); }
        .admin-page-actions .admin-btn--primary { border-color: var(--ac-blue); background: var(--ac-blue); color: var(--ac-white); }
        .admin-page-actions .admin-btn--primary:hover { background: var(--ac-blue-strong); }

        .admin-topbar .admin-btn,
        .admin-topbar-actions .admin-btn,
        .admin-topbar-actions > * { border-radius: var(--ac-radius-s); }

        /* Estados con texto AA sobre su tinte */
        .admin-status { border-radius: var(--ac-radius-s); }
        .admin-status--pending, .admin-status--processing { background: #fdf3dc; }
        .admin-status--paid, .admin-status--completed, .admin-status--approved, .admin-status--active { background: #e2f5ea; }
        .admin-status--shipped, .admin-status--featured { color: var(--ac-blue-strong); background: var(--ac-tint); }
        .admin-status--cancelled, .admin-status--rejected, .admin-status--inactive { background: #fdebee; }

        /* Formularios */
        .admin-body input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),
        .admin-body select,
        .admin-body textarea {
            border-color: var(--ac-control-line);
            border-radius: var(--ac-radius-s);
            color: var(--ac-ink);
            font-family: var(--ac-font-body);
        }
    </style>
    @stack('styles')
</head>
<body class="admin-body">
@php
    $navigation = [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'fas fa-chart-pie'],
        ['label' => 'Categorias', 'route' => 'admin.categories.index', 'icon' => 'fas fa-tags'],
        ['label' => 'Productos', 'route' => 'admin.products.index', 'icon' => 'fas fa-box-open'],
        ['label' => ($currentAdminIsSuperAdmin ?? false) ? 'Tiendas' : 'Mi tienda', 'route' => 'admin.stores.index', 'icon' => 'fas fa-store'],
        ['label' => 'Pedidos', 'route' => 'admin.orders.index', 'icon' => 'fas fa-shopping-bag'],
        ['label' => 'Comision por venta', 'route' => 'admin.sale-commissions.index', 'icon' => 'fas fa-percent'],
        ['label' => 'Clientes', 'route' => 'admin.customers.index', 'icon' => 'fas fa-users'],
    ];

    if ($currentAdminIsSuperAdmin ?? false) {
        $navigation[] = ['label' => 'Suscripciones', 'route' => 'admin.entrepreneur-subscriptions.index', 'icon' => 'fas fa-file-signature'];
    }
@endphp
<div class="admin-shell page-wrapper">{{-- page-wrapper: main.js de Wolmart cuelga aquí sus avisos emergentes --}}
    <header class="admin-topbar">
        <a href="{{ route('admin.dashboard') }}" class="admin-brand">
            @include('partials.brand-logo', ['variant' => 'header'])
            <span class="admin-brand-copy">
                <strong>Backoffice emprendedores</strong>
                <span>La Tienda de Mi Abue</span>
                <small>Operación, catálogo y seguimiento diario</small>
            </span>
        </a>
        <div class="admin-topbar-actions">
            <span class="admin-pill">{{ $currentAdminUser->email ?? session('admin_user_email') }}</span>
            @if($currentAdminStore ?? null)
                <span class="admin-pill">{{ $currentAdminStore->name }}</span>
            @endif
            <a href="{{ route('store.home') }}" class="admin-pill">Ver tienda</a>
            <a href="{{ route('admin.products.create') }}" class="admin-pill admin-pill--primary">Nuevo producto</a>
            <form method="POST" action="{{ route('admin.logout') }}" class="admin-pill-form">
                @csrf
                <button type="submit" class="admin-pill">Cerrar sesión</button>
            </form>
        </div>
    </header>

    <div class="admin-workspace">
        <aside class="admin-sidebar">
            <div class="admin-sidebar-card">
                <small>Gestion</small>
                <nav class="admin-sidebar-nav">
                    @foreach($navigation as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            class="admin-sidebar-link {{ request()->routeIs(str_replace('.index', '.*', $item['route'])) || request()->routeIs($item['route']) ? 'is-active' : '' }}"
                        >
                            <i class="{{ $item['icon'] }}"></i>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>
        </aside>

        <main class="admin-main">
            <section class="admin-page-head">
                <div>
                    <span class="admin-eyebrow">Backoffice emprendedores / {{ $breadcrumb ?? 'Dashboard' }}</span>
                    <h1>{{ $pageTitle }}</h1>
                    <p>{{ $pageDescription }}</p>
                </div>
                @hasSection('page_actions')
                    <div class="admin-page-actions">
                        @yield('page_actions')
                    </div>
                @endif
            </section>

            @if (session('status'))
                <div class="admin-flash">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="admin-errors">
                    <strong>Hay datos por corregir.</strong>
                    <div>Revisa los mensajes marcados debajo de cada campo para completar la tienda correctamente.</div>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
<script src="{{ asset('wolmart/assets/vendor/jquery/jquery.min.js') }}"></script>
{{-- main.js de Wolmart necesita este botón; sin él su inicialización se detiene con un error. --}}
<a id="scroll-top" class="scroll-top" href="#top" title="Volver arriba" aria-label="Volver arriba" role="button"><i class="w-icon-angle-up" aria-hidden="true"></i></a>
<script src="{{ asset('wolmart/assets/js/main.min.js') }}"></script>
@stack('scripts')
</body>
</html>

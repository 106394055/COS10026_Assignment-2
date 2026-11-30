<?php
// Start the shared authentication session BEFORE any HTML output.
// This initializes session state only; protected pages still enforce permissions.
require_once __DIR__ . "/auth.php";
?>
<!DOCTYPE html>
<!-- Filename: header.inc | Author: Do Vu Khanh Quynh | Description: Shared HTML head and top site header -->
<html lang="en" <?php echo isset($htmlClass) ? ' class="' . $htmlClass . '"' : ''; ?>>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'VinFast Careers'; ?></title>
    <meta name="description" content="<?php echo isset($pageDescription) ? $pageDescription : 'Explore careers and opportunities at VinFast.'; ?>">
    <?php if (isset($pageAuthor)): ?>
        <meta name="author" content="<?php echo $pageAuthor; ?>">
    <?php endif; ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="styles/style.css?v=2">
    <link rel="icon" href="images/Home/Vinfast_logo.png?v=2" type="image/png">
    <?php if (isset($extraHead)) echo $extraHead; ?>

    <!-- Shared My Account dropdown styling; does not change other page layouts. -->
    <style>
    .site-header { position: relative; z-index: 100; }
    .site-nav .vf-account { position: relative; }
    .site-nav .vf-account__toggle {
        display: inline-flex; align-items: center; justify-content: center; gap: 9px;
        min-height: 46px; padding: 10px 20px; border: 0; border-radius: 999px;
        background: #0b3dba; color: #fff; font: inherit; font-weight: 750;
        cursor: pointer; user-select: none; white-space: nowrap;
        box-shadow: 0 5px 14px rgba(10, 42, 110, 0.14);
    }
    .site-nav .vf-account__toggle::-webkit-details-marker { display: none; }
    .site-nav .vf-account__toggle::marker { content: ''; }
    .site-nav .vf-account__toggle:hover { background: #083396; }
    .site-nav .vf-account__toggle:focus-visible {
        outline: 3px solid #8ab7ff; outline-offset: 3px;
    }
    .site-nav .vf-account__chevron { transition: transform .15s ease; }
    .site-nav .vf-account[open] .vf-account__chevron { transform: rotate(180deg); }
    .site-nav .vf-account__menu {
        position: absolute; right: 0; top: calc(100% + 10px); z-index: 200;
        width: min(320px, 92vw); padding: 18px; border: 1px solid #d9e4f6;
        border-radius: 16px; background: #fff; color: #0a1f4d;
        box-shadow: 0 18px 50px rgba(7, 27, 68, .2);
    }
    .site-nav .vf-account__hint {
        margin: 0 0 6px; color: #64748b; font-size: .74rem;
        font-weight: 700; letter-spacing: .04em; text-transform: uppercase;
    }
    .site-nav .vf-account__name {
        margin: 0 0 5px; overflow-wrap: anywhere; font-size: 1.07rem;
        font-weight: 800; color: #0a1f4d;
    }
    .site-nav .vf-account__role {
        margin: 0 0 13px; color: #526582; font-size: .84rem;
    }
    .site-nav .vf-account__divider {
        margin: 12px 0; border: 0; border-top: 1px solid #e3eaf6;
    }
    .site-nav a.vf-account__link,
    .site-nav .vf-account__unavailable {
        display: flex; justify-content: space-between; align-items: center;
        width: 100%; min-height: 42px; padding: 10px 12px; margin: 0 0 4px;
        border: 0; border-radius: 9px; font-size: .9rem; line-height: 1.3;
        text-decoration: none; text-align: left;
    }
    .site-nav a.vf-account__link { color: #0b4fd4; font-weight: 700; }
    .site-nav a.vf-account__link:hover,
    .site-nav a.vf-account__link:focus-visible { background: #eaf2ff; color: #063fae; }
    .site-nav .vf-account__unavailable { color: #61718a; background: #f4f7fc; }
    .site-nav .vf-account__unavailable small {
        color: #718198; font-size: .72rem; white-space: nowrap; margin-left: 10px;
    }
    .site-nav .vf-account__logout { margin: 0; }
    .site-nav .vf-account__signout {
        width: 100%; padding: 11px 12px; border: 1px solid #d9e4f6;
        border-radius: 9px; background: #fff; color: #ad2436;
        font: inherit; font-size: .9rem; font-weight: 750;
        text-align: left; cursor: pointer;
    }
    .site-nav .vf-account__signout:hover,
    .site-nav .vf-account__signout:focus-visible { background: #fff2f2; }
    @media (max-width: 600px) {
        .site-nav .vf-account__menu { right: auto; left: 0; width: min(320px, 88vw); }
    }
    @media (prefers-reduced-motion: reduce) {
        .site-nav .vf-account__chevron { transition: none; }
    }
    </style>
</head>

<body<?php echo isset($bodyClass) ? ' class="' . $bodyClass . '"' : ''; ?>>
    <?php if (isset($wrapperClass)): ?>
        <div class="<?php echo $wrapperClass; ?>">
        <?php endif; ?>

        <!-- Skip link for Accessibility -->
        <a class="skip-link" href="#main">Skip to main content</a>

        <!-- Header -->
        <header class="site-header">
            <div class="container site-header__inner">
                <a class="site-brand" href="index.php">
                    <img src="images/Home/Vinfast_logo.png" alt="VinFast Logo" width="83" height="66">
                    <span class="site-brand__wordmark">VINFAST</span>
                </a>
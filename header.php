<?php
require_once 'config.php';
require_once 'database.php';
require_once __DIR__ . '/assets/ai-editor/auth.php';
require_once __DIR__ . '/assets/ai-editor/theme.php';
$bervasPageScope = $bervasPageScope ?? 'home';
$bervasVisibleCopy = bervas_theme_copy($bervasHomepage ?? bervas_theme_page_settings());

// Open the editor session before sending any page markup, even with PHP buffering off.
header('Cache-Control: private, no-store');
header('Vary: Cookie', false);
$bervasEditorAuthenticated = bervas_ai_logged_in();
$bervasEditorOpen = $bervasEditorAuthenticated
    && in_array(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), ['/', '/index.php'], true);
?><!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="description" content="Bervas Marine Services Limited — diesel bunker supply, fresh water supply, ship-to-ship operations and marine security in Nigeria.">
<title><?= htmlspecialchars(($pageTitle ?? 'Marine Services & Vessel Support') . ' | Bervas Marine', ENT_QUOTES, 'UTF-8') ?></title>
<link rel="icon" href="assets/images/logo.png"><link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/bervas-modern.css?v=20261201">
<link id="bervas-theme-stylesheet" rel="stylesheet" href="/assets/ai-editor/theme-css.php">
<?php if ($bervasEditorAuthenticated): ?><link rel="stylesheet" href="/assets/ai-editor/assets/editor.css?v=2026120106"><?php endif; ?>
</head><body><a class="skip-link" href="#maincontent">Skip to content</a>
<div class="topbar"><div class="wrap topbar-inner"><span>MARITIME SERVICES · OIL & GAS · GENERAL SUPPLIES</span><div><a href="mailto:info@bervasmarine.com">info@bervasmarine.com</a><span class="top-divider">/</span><a href="tel:+2348033579601">0803 357 9601</a></div></div></div>
<header class="site-header"><div class="wrap nav-wrap"><a class="brand" href="index.php" aria-label="Bervas Marine home"><span class="brand-mark">⚓</span><span><strong>BERVAS <em>MARINE</em></strong><small>SERVICES LIMITED</small></span></a>
<button class="menu-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false">☰</button><nav class="site-nav" aria-label="Main navigation"><a href="index.php">Home</a><a href="about.php">About Us</a><a href="services.php">Our Services</a><a href="about.php#approach">Our Approach</a><a href="contact.php">Contact</a><a class="btn btn-orange nav-cta" href="contact.php">Request a Quote <span aria-hidden="true">↗</span></a></nav></div></header>
<?php
$bervasPublicLayout = $bervasPageScope !== 'home' && $bervasPageScope !== ''
    ? (bervas_theme_page_settings()[$bervasPageScope . '_blocks'] ?? null) : null;
if ($bervasPublicLayout !== null) ob_start();
?>

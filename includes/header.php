<?php
/**
 * TEPTENG IT Solutions — Shared Header
 * Includes HTML head, meta tags, navbar, and language switcher
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../lang/lang.php';

// Page defaults
$pageTitle = isset($pageTitle) ? $pageTitle . ' | ' . SITE_NAME : SITE_NAME . ' — ' . SITE_TAGLINE;
$pageDescription = $pageDescription ?? 'TEPTENG IT Solutions — Your trusted partner for network installation, CCTV, PC repair, and networking equipment in Cambodia.';
$pageKeywords = $pageKeywords ?? 'IT support, network installation, MikroTik, TP-Link, Ubiquiti, UniFi, CCTV, PC repair, Cambodia';
$currentPage = $currentPage ?? '';
$ogType = $ogType ?? 'website';
$pageUrl = $pageUrl ?? ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https' ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? 'localhost') . ($_SERVER['REQUEST_URI'] ?? '/'));
if (empty($pageImage)) {
    $logoSetting = getSetting('site_logo', '');
    $pageImage = uploadedFileExists($logoSetting)
        ? (str_starts_with($logoSetting, 'http') ? $logoSetting : SITE_URL . '/assets/uploads/' . $logoSetting)
        : SITE_URL . '/assets/images/favicon-180.png';
}
?>
<!DOCTYPE html>
<html lang="<?= htmlLang() ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= e($pageDescription) ?>">
  <meta name="keywords" content="<?= e($pageKeywords) ?>">
  <meta name="author" content="TEPTENG IT Solutions">
  
  <!-- Open Graph & Social Share -->
  <meta property="og:title" content="<?= e($pageTitle) ?>">
  <meta property="og:description" content="<?= e($pageDescription) ?>">
  <meta property="og:type" content="<?= e($ogType) ?>">
  <meta property="og:url" content="<?= e($pageUrl) ?>">
  <meta property="og:image" content="<?= e($pageImage) ?>">
  <meta property="og:site_name" content="<?= SITE_NAME ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($pageTitle) ?>">
  <meta name="twitter:description" content="<?= e($pageDescription) ?>">
  <meta name="twitter:image" content="<?= e($pageImage) ?>">
  
  <title><?= e($pageTitle) ?></title>
  
  <!-- Favicon (Profile Photo) -->
  <link rel="icon" type="image/png" sizes="32x32" href="<?= BASE_URL ?>/assets/images/favicon-32.png">
  <link rel="apple-touch-icon" sizes="180x180" href="<?= BASE_URL ?>/assets/images/favicon-180.png">
  
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Kantumruy+Pro:wght@300;400;500;600;700&family=Noto+Sans+SC:wght@300;400;500;700&display=swap" rel="stylesheet">
  
  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  
  <!-- Custom CSS -->
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=<?= time() ?>">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/responsive.css?v=<?= time() ?>">
  
  <!-- Language-specific font override -->
  <?php if (currentLang() === 'km'): ?>
  <style>body, .navbar, .footer-main, h1,h2,h3,h4,h5,h6,p,a,button,input,textarea,select { font-family: 'Kantumruy Pro', sans-serif !important; }</style>
  <?php elseif (currentLang() === 'zh'): ?>
  <style>body, .navbar, .footer-main, h1,h2,h3,h4,h5,h6,p,a,button,input,textarea,select { font-family: 'Noto Sans SC', 'Inter', sans-serif !important; }</style>
  <?php endif; ?>
  
  <?php if (isset($extraCSS)) echo $extraCSS; ?>
</head>
<body class="<?= langBodyClass() ?>">
  
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-tepteng fixed-top" id="mainNavbar">
    <div class="container">
      <?php
        $navLogo = getSetting('site_logo', '');
        $navName = getSetting('site_name_short', getSetting('site_name', 'TEPTENG'));
      ?>
      <a class="navbar-brand navbar-brand-tepteng" href="<?= BASE_URL ?>/">
        <?php if ($navLogo): ?>
          <img src="<?= e(uploadedFileUrl($navLogo)) ?>" alt="<?= e($navName) ?>" style="height:36px;width:auto;object-fit:contain;">
        <?php else: ?>
          <div class="brand-icon">
            <i class="bi bi-hdd-network"></i>
          </div>
        <?php endif; ?>
        <?= e($navName) ?>
      </a>
      
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      
      <div class="collapse navbar-collapse" id="navbarMain">
        <ul class="navbar-nav ms-auto me-3 align-items-lg-center">
          <li class="nav-item">
            <a class="nav-link <?= $currentPage === 'home' ? 'active' : '' ?>" href="<?= BASE_URL ?>/"><?= __('nav.home') ?></a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $currentPage === 'about' ? 'active' : '' ?>" href="<?= BASE_URL ?>/about.php"><?= __('nav.about') ?></a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $currentPage === 'services' ? 'active' : '' ?>" href="<?= BASE_URL ?>/services.php"><?= __('nav.services') ?></a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $currentPage === 'shop' ? 'active' : '' ?>" href="<?= BASE_URL ?>/shop.php"><?= __('nav.shop') ?></a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $currentPage === 'portfolio' ? 'active' : '' ?>" href="<?= BASE_URL ?>/portfolio.php"><?= __('nav.portfolio') ?></a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $currentPage === 'blog' ? 'active' : '' ?>" href="<?= BASE_URL ?>/blog.php"><?= __('nav.blog') ?></a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $currentPage === 'contact' ? 'active' : '' ?>" href="<?= BASE_URL ?>/contact.php"><?= __('nav.contact') ?></a>
          </li>
        </ul>
        <div class="d-flex align-items-center gap-2">
          <!-- Language Switcher -->
          <?php
            $flagSvgs = [
              'en' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 60 30" width="22" height="15" style="border-radius:3px;box-shadow:0 1px 3px rgba(0,0,0,0.2);flex-shrink:0;"><clipPath id="s"><path d="M0,0 v30 h60 v-30 z"/></clipPath><clipPath id="t"><path d="M30,15 h30 v15 z v15 h-30 z h-30 v-15 z v-15 h30 z"/></clipPath><g clip-path="url(#s)"><path d="M0,0 v30 h60 v-30 z" fill="#012169"/><path d="M0,0 L60,30 M60,0 L0,30" stroke="#fff" stroke-width="6"/><path d="M0,0 L60,30 M60,0 L0,30" clip-path="url(#t)" stroke="#C8102E" stroke-width="4"/><path d="M30,0 v30 M0,15 h60" stroke="#fff" stroke-width="10"/><path d="M30,0 v30 M0,15 h60" stroke="#C8102E" stroke-width="6"/></g></svg>',
              'km' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 60 40" width="22" height="15" style="border-radius:3px;box-shadow:0 1px 3px rgba(0,0,0,0.2);flex-shrink:0;"><rect width="60" height="40" fill="#032EA1"/><rect y="10" width="60" height="20" fill="#E00025"/><path d="M20,27 h20 v-2 h-2 v-4 h-2 v-3 l-2,-2 l-2,2 v3 h-1 v-5 l-1,-2 l-1,2 v5 h-1 v-3 l-2,-2 l-2,2 v3 h-2 v4 h-2 z" fill="#fff"/></svg>',
              'zh' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 60 40" width="22" height="15" style="border-radius:3px;box-shadow:0 1px 3px rgba(0,0,0,0.2);flex-shrink:0;"><rect width="60" height="40" fill="#DE2910"/><polygon points="10,4 11.8,9.5 17.5,9.5 12.9,12.9 14.6,18.4 10,15 5.4,18.4 7.1,12.9 2.5,9.5 8.2,9.5" fill="#FFDE00"/><circle cx="20" cy="6" r="1.4" fill="#FFDE00"/><circle cx="23" cy="10" r="1.4" fill="#FFDE00"/><circle cx="23" cy="15" r="1.4" fill="#FFDE00"/><circle cx="20" cy="19" r="1.4" fill="#FFDE00"/></svg>',
            ];
          ?>
          <div class="dropdown lang-switcher">
            <button class="btn btn-lang dropdown-toggle d-inline-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="<?= __('lang.current') ?>">
              <?= $flagSvgs[currentLang()] ?? $flagSvgs['en'] ?>
              <span class="lang-code"><?= strtoupper(currentLang()) ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-lg-end lang-dropdown">
              <li>
                <a class="dropdown-item d-flex align-items-center gap-2 <?= currentLang() === 'en' ? 'active' : '' ?>" href="<?= langUrl('en') ?>">
                  <?= $flagSvgs['en'] ?> <span><?= __('lang.en') ?></span>
                </a>
              </li>
              <li>
                <a class="dropdown-item d-flex align-items-center gap-2 <?= currentLang() === 'km' ? 'active' : '' ?>" href="<?= langUrl('km') ?>">
                  <?= $flagSvgs['km'] ?> <span><?= __('lang.km') ?></span>
                </a>
              </li>
              <li>
                <a class="dropdown-item d-flex align-items-center gap-2 <?= currentLang() === 'zh' ? 'active' : '' ?>" href="<?= langUrl('zh') ?>">
                  <?= $flagSvgs['zh'] ?> <span><?= __('lang.zh') ?></span>
                </a>
              </li>
            </ul>
          </div>
          
          <a href="<?= BASE_URL ?>/contact.php" class="btn btn-nav-cta ms-1">
            <i class="bi bi-chat-dots"></i> <?= __('nav.get_quote') ?>
          </a>
        </div>
      </div>
    </div>
  </nav>
  
  <!-- Flash Messages -->
  <?php if ($flash = getFlash()): ?>
  <div class="container" style="margin-top: 80px;">
    <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show" role="alert">
      <?= e($flash['message']) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  </div>
  <?php endif; ?>

<?php
/**
 * TEPTENG Admin — Header / Topbar
 */
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/auth.php';

requireAdmin();

$user = currentUser();
$adminPageTitle = $adminPageTitle ?? 'Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title><?= e($adminPageTitle) ?> — TEPTENG Admin</title>
  
  <link rel="icon" type="image/png" sizes="32x32" href="<?= BASE_URL ?>/assets/images/favicon-32.png">
  <link rel="apple-touch-icon" sizes="180x180" href="<?= BASE_URL ?>/assets/images/favicon-180.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=<?= filemtime(__DIR__.'/../../assets/css/style.css') ?>">
  <link rel="stylesheet" href="<?= BASE_URL ?>/admin/assets/admin.css?v=<?= filemtime(__DIR__.'/../assets/admin.css') ?>">
  <?php if (isset($extraAdminCSS)) echo $extraAdminCSS; ?>
</head>
<body>
  
<div class="admin-wrapper">
  
  <div class="sidebar-overlay" id="sidebarOverlay"></div>
  <?php include __DIR__ . '/sidebar.php'; ?>
  
  <div class="admin-main">
    <div class="admin-topbar">
      <div class="topbar-left">
        <button class="sidebar-toggle" id="sidebarToggle">
          <i class="bi bi-list"></i>
        </button>
        <h1 class="page-title"><?= e($adminPageTitle) ?></h1>
      </div>
      <div class="topbar-right">
        <a href="<?= BASE_URL ?>/" target="_blank" class="btn btn-sm btn-outline-secondary" title="View Website">
          <i class="bi bi-box-arrow-up-right"></i>
        </a>
        <div class="admin-user-menu">
          <div class="admin-user-avatar">
            <?php
              $logo = getSetting('site_logo','');
              if ($logo): ?>
              <img src="<?= UPLOADS_URL ?>/<?= e($logo) ?>" alt="<?= e($user['name'] ?? 'Admin') ?>" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
            <?php else: ?>
              <?= strtoupper(substr($user['name'] ?? 'A', 0, 1)) ?>
            <?php endif; ?>
          </div>
          <span class="d-none d-md-inline"><?= e($user['name'] ?? 'Admin') ?></span>
        </div>
      </div>
    </div>
    
    <div class="admin-content">
      
      <!-- Flash Messages -->
      <?php if ($flash = getFlash()): ?>
      <div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show" role="alert">
        <?= e($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
      <?php endif; ?>

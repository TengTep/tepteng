<?php
/**
 * TEPTENG Admin — 3D Cyber-Glass Sidebar Navigation
 * Ultra-Modern 3D Squircle Micro-App Badges & Real-Time Counters
 */
$adminPage = $adminPage ?? '';
$user = $user ?? currentUser();

// Resolve Store Logo from Site Settings
$siteLogo = getSetting('site_logo', '');
if (!empty($siteLogo) && file_exists(UPLOADS_PATH . $siteLogo)) {
    $userAvatar = UPLOADS_URL . '/' . e($siteLogo);
} else {
    $userAvatar = BASE_URL . '/assets/images/favicon-180.png';
}

// Fetch live database counters for active badges
try {
    $productCount = (int)(dbQueryOne("SELECT COUNT(*) as c FROM products WHERE status = 'active'")['c'] ?? 0);
    $msgCount = (int)(dbQueryOne("SELECT COUNT(*) as c FROM contact_messages WHERE is_read = 0")['c'] ?? 0);
    $blogCount = (int)(dbQueryOne("SELECT COUNT(*) as c FROM blog_posts WHERE status = 'published'")['c'] ?? 0);
    $portCount = (int)(dbQueryOne("SELECT COUNT(*) as c FROM portfolio WHERE status = 'published'")['c'] ?? 0);
} catch (Exception $e) {
    $productCount = $msgCount = $blogCount = $portCount = 0;
}
?>
<aside class="admin-sidebar" id="adminSidebar">
  
  <!-- 3D Profile & Brand Identity Card -->
  <div class="admin-sidebar-brand-card">
    <div class="admin-brand-avatar-3d">
      <img src="<?= $userAvatar ?>" alt="<?= e($user['name'] ?? 'Admin') ?>">
      <span class="avatar-live-pulse" title="System Online"></span>
    </div>
    <div class="admin-brand-info">
      <div class="d-flex align-items-center gap-2">
        <span class="admin-brand-title">TEPTENG</span>
        <span class="admin-brand-badge-pro">PRO</span>
      </div>
      <div class="admin-brand-role">
        <i class="bi bi-shield-fill-check text-emerald"></i>
        <span><?= e(ucfirst($user['role'] ?? 'Admin')) ?> Console</span>
      </div>
    </div>
  </div>
  
  <!-- Navigation Menu Suite -->
  <nav class="admin-nav">
    
    <!-- SECTION 1: CORE -->
    <div class="admin-nav-label">Main</div>
    <a href="<?= BASE_URL ?>/admin/" class="admin-nav-item <?= $adminPage === 'dashboard' ? 'active' : '' ?>">
      <span class="nav-icon-3d icon-theme-dashboard">
        <i class="bi bi-grid-1x2-fill"></i>
      </span>
      <span class="nav-item-title">Dashboard</span>
    </a>
    
    <!-- SECTION 2: SHOP & COMMERCE -->
    <div class="admin-nav-label">Shop & Catalog</div>
    <a href="<?= BASE_URL ?>/admin/products.php" class="admin-nav-item <?= $adminPage === 'products' ? 'active' : '' ?>">
      <span class="nav-icon-3d icon-theme-products">
        <i class="bi bi-box-seam-fill"></i>
      </span>
      <span class="nav-item-title">Products</span>
      <?php if ($productCount > 0): ?>
        <span class="nav-counter-pill"><?= $productCount ?></span>
      <?php endif; ?>
    </a>
    
    <a href="<?= BASE_URL ?>/admin/categories.php" class="admin-nav-item <?= $adminPage === 'categories' ? 'active' : '' ?>">
      <span class="nav-icon-3d icon-theme-categories">
        <i class="bi bi-folder-fill"></i>
      </span>
      <span class="nav-item-title">Categories</span>
    </a>
    
    <a href="<?= BASE_URL ?>/admin/brands.php" class="admin-nav-item <?= $adminPage === 'brands' ? 'active' : '' ?>">
      <span class="nav-icon-3d icon-theme-brands">
        <i class="bi bi-tag-fill"></i>
      </span>
      <span class="nav-item-title">Brands</span>
    </a>
    
    <!-- SECTION 3: CUSTOMER SUPPORT -->
    <div class="admin-nav-label">Support & Inquiries</div>
    <a href="<?= BASE_URL ?>/admin/tickets.php" class="admin-nav-item <?= $adminPage === 'tickets' ? 'active' : '' ?>">
      <span class="nav-icon-3d icon-theme-tickets">
        <i class="bi bi-ticket-detailed-fill"></i>
      </span>
      <span class="nav-item-title">Service Tickets</span>
    </a>
    
    <a href="<?= BASE_URL ?>/admin/messages.php" class="admin-nav-item <?= $adminPage === 'messages' ? 'active' : '' ?>">
      <span class="nav-icon-3d icon-theme-messages">
        <i class="bi bi-chat-dots-fill"></i>
      </span>
      <span class="nav-item-title">Contact Messages</span>
      <?php if ($msgCount > 0): ?>
        <span class="nav-counter-pill badge-alert"><?= $msgCount ?></span>
      <?php endif; ?>
    </a>
    
    <!-- SECTION 4: CONTENT & SHOWCASE -->
    <div class="admin-nav-label">Content CMS</div>
    <a href="<?= BASE_URL ?>/admin/banners.php" class="admin-nav-item <?= $adminPage === 'banners' ? 'active' : '' ?>">
      <span class="nav-icon-3d icon-theme-banners">
        <i class="bi bi-images"></i>
      </span>
      <span class="nav-item-title">Banners & Ads</span>
    </a>
    
    <a href="<?= BASE_URL ?>/admin/services-manage.php" class="admin-nav-item <?= $adminPage === 'services' ? 'active' : '' ?>">
      <span class="nav-icon-3d icon-theme-services">
        <i class="bi bi-tools"></i>
      </span>
      <span class="nav-item-title">IT Services</span>
    </a>
    
    <a href="<?= BASE_URL ?>/admin/blog-posts.php" class="admin-nav-item <?= $adminPage === 'blog' ? 'active' : '' ?>">
      <span class="nav-icon-3d icon-theme-blog">
        <i class="bi bi-journal-richtext"></i>
      </span>
      <span class="nav-item-title">Blog Articles</span>
      <?php if ($blogCount > 0): ?>
        <span class="nav-counter-pill"><?= $blogCount ?></span>
      <?php endif; ?>
    </a>
    
    <a href="<?= BASE_URL ?>/admin/portfolio-manage.php" class="admin-nav-item <?= $adminPage === 'portfolio' ? 'active' : '' ?>">
      <span class="nav-icon-3d icon-theme-portfolio">
        <i class="bi bi-patch-check-fill"></i>
      </span>
      <span class="nav-item-title">Portfolio & Certs</span>
      <?php if ($portCount > 0): ?>
        <span class="nav-counter-pill"><?= $portCount ?></span>
      <?php endif; ?>
    </a>
    
    <a href="<?= BASE_URL ?>/admin/testimonials.php" class="admin-nav-item <?= $adminPage === 'testimonials' ? 'active' : '' ?>">
      <span class="nav-icon-3d icon-theme-testimonials">
        <i class="bi bi-chat-quote-fill"></i>
      </span>
      <span class="nav-item-title">Testimonials</span>
    </a>
    
    <!-- SECTION 5: SYSTEM & SECURITY -->
    <div class="admin-nav-label">System & Security</div>
    <a href="<?= BASE_URL ?>/admin/users.php" class="admin-nav-item <?= $adminPage === 'users' ? 'active' : '' ?>">
      <span class="nav-icon-3d icon-theme-users">
        <i class="bi bi-people-fill"></i>
      </span>
      <span class="nav-item-title">Users & Roles</span>
    </a>
    
    <a href="<?= BASE_URL ?>/admin/settings.php" class="admin-nav-item <?= $adminPage === 'settings' ? 'active' : '' ?>">
      <span class="nav-icon-3d icon-theme-settings">
        <i class="bi bi-gear-wide-connected"></i>
      </span>
      <span class="nav-item-title">System Settings</span>
    </a>
    
    <!-- SECTION 6: QUICK ACTIONS -->
    <div class="admin-nav-label">Quick Actions</div>
    <a href="<?= BASE_URL ?>/" class="admin-nav-item" target="_blank">
      <span class="nav-icon-3d icon-theme-website">
        <i class="bi bi-box-arrow-up-right"></i>
      </span>
      <span class="nav-item-title">View Live Website</span>
    </a>
    
    <a href="<?= BASE_URL ?>/admin/logout.php" class="admin-nav-item nav-item-logout">
      <span class="nav-icon-3d icon-theme-logout">
        <i class="bi bi-power"></i>
      </span>
      <span class="nav-item-title">Sign Out</span>
    </a>
    
  </nav>

  <!-- Sidebar Footer Version Tag -->
  <div class="admin-sidebar-footer">
    <div class="d-flex align-items-center justify-content-between">
      <small style="color:rgba(255,255,255,0.35);font-size:0.72rem;font-weight:600;">TEPTENG OS v2.5</small>
      <span class="badge" style="background:rgba(16,185,129,0.15);color:#34D399;font-size:0.68rem;border:1px solid rgba(16,185,129,0.3);">Protected</span>
    </div>
  </div>

</aside>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

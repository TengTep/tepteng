<?php
/**
 * TEPTENG Admin — Site Settings (with Logo Upload)
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$adminPage = 'settings';
$adminPageTitle = 'Site Settings';

// Handle save
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['_csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid security token. Please try again.');
        header('Location: ' . BASE_URL . '/admin/settings.php');
        exit;
    }
    try {
        $pdo = getDB();
        
        // Handle logo upload using real MIME validation
        if (isset($_FILES['site_logo']) && $_FILES['site_logo']['error'] === UPLOAD_ERR_OK) {
            $logoName = uploadFile($_FILES['site_logo']);
            if ($logoName) {
                $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value, setting_group) VALUES ('site_logo', ?, 'general') ON DUPLICATE KEY UPDATE setting_value = ?");
                $stmt->execute([$logoName, $logoName]);
            }
        }

        // Handle founder photo upload (About page 3D showcase) using real MIME validation
        if (isset($_FILES['founder_photo']) && $_FILES['founder_photo']['error'] === UPLOAD_ERR_OK) {
            $photoName = uploadFile($_FILES['founder_photo']);
            if ($photoName) {
                $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value, setting_group) VALUES ('founder_photo', ?, 'about') ON DUPLICATE KEY UPDATE setting_value = ?");
                $stmt->execute([$photoName, $photoName]);
            }
        }
        
        // Save all text settings using UPSERT (insert or update)
        if (!empty($_POST['settings'])) {
            $stmt = $pdo->prepare(
                "INSERT INTO site_settings (setting_key, setting_value, setting_group)
                 VALUES (?, ?, ?)
                 ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), setting_group = VALUES(setting_group)"
            );
            foreach ($_POST['settings'] as $key => $value) {
                $trimmedKey = trim($key);
                $group = 'general';
                if (str_starts_with($trimmedKey, 'bakong_') || str_starts_with($trimmedKey, 'bank_') || str_starts_with($trimmedKey, 'payment_')) {
                    $group = 'payment';
                } elseif (str_starts_with($trimmedKey, 'site_telegram') || str_starts_with($trimmedKey, 'site_facebook') || str_starts_with($trimmedKey, 'site_whatsapp')) {
                    $group = 'social';
                } elseif (str_starts_with($trimmedKey, 'site_phone') || str_starts_with($trimmedKey, 'site_email') || str_starts_with($trimmedKey, 'site_address')) {
                    $group = 'contact';
                } elseif (str_starts_with($trimmedKey, 'currency_')) {
                    $group = 'shop';
                } elseif (str_starts_with($trimmedKey, 'hero_')) {
                    $group = 'homepage';
                } elseif (str_starts_with($trimmedKey, 'founder_')) {
                    $group = 'about';
                }
                $stmt->execute([$trimmedKey, trim($value), $group]);
            }
        }

        setFlash('success', 'Settings updated successfully!');
    } catch (Exception $e) {
        setFlash('danger', 'Error updating settings: ' . $e->getMessage());
    }
    header('Location: ' . BASE_URL . '/admin/settings.php');
    exit;
}

// Fetch all settings
$settings = [];
$allSettings = [];
try {
    $rows = dbQuery("SELECT * FROM site_settings ORDER BY setting_group, id");
    foreach ($rows as $r) {
        $settings[$r['setting_group']][] = $r;
        $allSettings[$r['setting_key']] = $r['setting_value'];
    }
} catch (Exception $e) {}

$currentLogo = $allSettings['site_logo'] ?? '';

require_once __DIR__ . '/includes/header.php';
?>

<form method="POST" enctype="multipart/form-data">
  <?= csrfField() ?>
  <!-- Page Hero Banner -->
  <div class="admin-page-hero">
    <div class="admin-hero-left">
      <div class="admin-hero-icon-3d icon-theme-settings">
        <i class="bi bi-gear-wide-connected"></i>
      </div>
      <div>
        <h2 class="admin-hero-title">
          System & Brand Configuration
          <span class="badge bg-success" style="font-size:0.75rem;"><i class="bi bi-shield-check"></i> Enterprise Mode</span>
        </h2>
        <p class="admin-hero-subtitle">Manage official store branding, contact details, social links, and portal telemetry</p>
      </div>
    </div>
    <div>
      <button type="submit" class="btn btn-admin-primary px-4">
        <i class="bi bi-cloud-arrow-up-fill"></i> Save Changes
      </button>
    </div>
  </div>

  <!-- Logo & Branding Card -->
  <div class="admin-card mb-4">
    <div class="admin-card-header">
      <h5><i class="bi bi-palette2 text-primary"></i> Brand Identity & Store Logos</h5>
      <span class="badge bg-light text-dark border">Main Identity</span>
    </div>
    <div class="admin-card-body with-padding">
      <div class="row g-4 align-items-center">
        <div class="col-md-3">
          <div class="logo-display-card text-center">
            <?php if ($currentLogo): ?>
              <img src="<?= UPLOADS_URL ?>/<?= e($currentLogo) ?>" alt="Current Logo" 
                   style="max-height:85px; max-width:210px; object-fit:contain; filter:drop-shadow(0 4px 6px rgba(0,0,0,0.06));">
              <div class="badge bg-success mt-3" style="font-size:0.72rem;"><i class="bi bi-check-circle"></i> Active Logo</div>
            <?php else: ?>
              <div style="width:110px;height:75px;background:linear-gradient(135deg,#10B981,#06B6D4);border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto;box-shadow:0 6px 16px rgba(16,185,129,0.3);">
                <i class="bi bi-hdd-network text-white" style="font-size:2.2rem;"></i>
              </div>
              <div class="badge bg-secondary mt-3" style="font-size:0.72rem;">Default Symbol</div>
            <?php endif; ?>
          </div>
        </div>
        <div class="col-md-9">
          <div class="mb-3">
            <label class="form-label fw-bold">Upload High-Resolution Logo</label>
            <input type="file" class="form-control" name="site_logo" accept="image/jpeg,image/png,image/webp,image/svg+xml">
            <div class="form-text text-muted" style="font-size:0.8rem;">
              <i class="bi bi-info-circle"></i> Recommended: Transparent SVG or PNG (horizontal layout, min height 80px). Used in header navigation, footer, and invoices.
            </div>
          </div>
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-bold">Company / Store Name (Full)</label>
              <input type="text" class="form-control" name="settings[site_name]" 
                     value="<?= e($allSettings['site_name'] ?? 'TEPTENG IT Solutions') ?>" 
                     placeholder="e.g. TEPTENG IT Solutions">
              <div class="form-text text-muted" style="font-size:0.76rem;">Appears in browser title & SEO metadata.</div>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-bold">Navbar Short Brand Name</label>
              <input type="text" class="form-control" name="settings[site_name_short]" 
                     value="<?= e($allSettings['site_name_short'] ?? 'TEPTENG') ?>" 
                     placeholder="e.g. TEPTENG">
              <div class="form-text text-muted" style="font-size:0.76rem;">Rendered beside logo on mobile & desktop headers.</div>
            </div>
            <div class="col-md-12">
              <label class="form-label fw-bold">Primary Brand Tagline</label>
              <input type="text" class="form-control" name="settings[site_tagline]" 
                     value="<?= e($allSettings['site_tagline'] ?? 'Your Trusted IT Partner') ?>" 
                     placeholder="e.g. Your Trusted IT Partner">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- About Page: Founder 3D Photo & Bio Card -->
  <?php
    $founderPhoto = $allSettings['founder_photo'] ?? '';
    $founderPhotoUrl = ($founderPhoto && file_exists(UPLOADS_PATH . $founderPhoto))
        ? UPLOADS_URL . '/' . $founderPhoto
        : BASE_URL . '/assets/images/founder-rack.jpg';
    $founderStyle = $allSettings['founder_style'] ?? 'clean';
  ?>
  <div class="admin-card mb-4">
    <div class="admin-card-header">
      <h5><i class="bi bi-person-badge text-success"></i> About Page — Founder 3D Photo &amp; Bio</h5>
      <span class="badge bg-light text-dark border">About Page</span>
    </div>
    <div class="admin-card-body with-padding">
      <div class="row g-4 align-items-center">
        <div class="col-md-3 text-center">
          <img src="<?= e($founderPhotoUrl) ?>" alt="Founder Photo"
               style="width:100%; max-width:200px; height:220px; object-fit:cover; object-position:center 15%; border-radius:14px; border:2px solid #E2E8F0; box-shadow:0 8px 20px rgba(0,0,0,0.08);">
          <div class="mt-2">
            <label class="form-label small fw-bold mb-1">Change Photo</label>
            <input type="file" class="form-control form-control-sm" name="founder_photo" accept="image/jpeg,image/png,image/webp">
          </div>
        </div>
        <div class="col-md-9">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label fw-bold" style="font-size:0.86rem;">Founder Name</label>
              <input type="text" class="form-control" name="settings[founder_name]" value="<?= e($allSettings['founder_name'] ?? 'TEP TENG') ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold" style="font-size:0.86rem;">Role / Title</label>
              <input type="text" class="form-control" name="settings[founder_role]" value="<?= e($allSettings['founder_role'] ?? 'Founder & Lead Network Engineer') ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold" style="font-size:0.86rem;">Badge Text</label>
              <input type="text" class="form-control" name="settings[founder_badge]" value="<?= e($allSettings['founder_badge'] ?? 'CCNA Certified • Founder') ?>">
            </div>
            <div class="col-md-8">
              <label class="form-label fw-bold" style="font-size:0.86rem;">Short Bio</label>
              <textarea class="form-control" name="settings[founder_bio]" rows="2"><?= e($allSettings['founder_bio'] ?? 'Hands-on network & infrastructure specialist in Cambodia — from structured fiber & Cat6 rack cabling to MikroTik Core Routing, UniFi wireless, and CCTV security systems.') ?></textarea>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold" style="font-size:0.86rem;">3D Motion Style</label>
              <select class="form-select" name="settings[founder_style]">
                <option value="clean" <?= $founderStyle === 'clean' ? 'selected' : '' ?>>Clean 3D Levitating Frame</option>
                <option value="cyber" <?= $founderStyle === 'cyber' ? 'selected' : '' ?>>3D Cyber-Glass Glow</option>
                <option value="orbital" <?= $founderStyle === 'orbital' ? 'selected' : '' ?>>3D Orbital Rings</option>
                <option value="isometric" <?= $founderStyle === 'isometric' ? 'selected' : '' ?>>3D Isometric Layered Depth</option>
                <option value="aurora" <?= $founderStyle === 'aurora' ? 'selected' : '' ?>>3D Neon Aurora Halo</option>
              </select>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Categorized Settings Grid -->
  <div class="row g-4 mb-4">
    <?php
    $skipKeys = ['site_name', 'site_tagline', 'site_logo', 'site_name_short', 'founder_photo', 'founder_name', 'founder_role', 'founder_badge', 'founder_bio', 'founder_style'];
    foreach ($settings as $group => $items):
        if ($group === 'payment' || $group === 'about') continue; // Handled in dedicated cards above
        $filteredItems = array_filter($items, fn($item) => !in_array($item['setting_key'], $skipKeys));
        if (empty($filteredItems)) continue;
        
        $groupIcon = match($group) {
            'contact' => 'bi-telephone-inbound text-info',
            'social' => 'bi-share text-warning',
            'store' => 'bi-shop text-success',
            default => 'bi-sliders text-primary'
        };
    ?>
    <div class="col-lg-6">
      <div class="admin-card h-100">
        <div class="admin-card-header text-capitalize">
          <h5><i class="bi <?= $groupIcon ?>"></i> <?= e($group) ?> Preferences</h5>
          <span class="badge bg-light text-dark border"><?= count($filteredItems) ?> Keys</span>
        </div>
        <div class="admin-card-body with-padding">
          <?php foreach ($filteredItems as $item): ?>
          <div class="mb-3">
            <label class="form-label text-capitalize fw-bold" style="font-size:0.86rem;color:#1E293B;">
              <?= str_replace('_', ' ', str_replace('site_', '', e($item['setting_key']))) ?>
            </label>
            <?php if (strlen($item['setting_value'] ?? '') > 90): ?>
              <textarea class="form-control" name="settings[<?= e($item['setting_key']) ?>]" rows="3"><?= e($item['setting_value']) ?></textarea>
            <?php else: ?>
              <input type="text" class="form-control" name="settings[<?= e($item['setting_key']) ?>]" value="<?= e($item['setting_value']) ?>">
            <?php endif; ?>
            <div class="form-text text-muted" style="font-size:0.75rem;">Config identifier: <code><?= e($item['setting_key']) ?></code></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  
  <div class="d-flex justify-content-end mb-4">
    <button type="submit" class="btn btn-admin-primary px-5 py-2" style="font-size:0.95rem;">
      <i class="bi bi-cloud-arrow-up-fill"></i> Save All Settings
    </button>
  </div>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

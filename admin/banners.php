<?php
/**
 * TEPTENG Admin — Banners Management
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$adminPage = 'banners';
$adminPageTitle = 'Homepage Banners';

// Handle Delete — POST + CSRF only
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!verifyCsrfToken($_POST['_csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid security token.');
    } else {
        $id = (int)$_POST['delete_id'];
        try {
            $banner = dbQueryOne("SELECT image FROM banners WHERE id = ?", [$id]);
            if ($banner && $banner['image'] && !str_starts_with($banner['image'], 'http') && file_exists(UPLOADS_PATH . $banner['image'])) {
                unlink(UPLOADS_PATH . $banner['image']);
            }
            dbExecute("DELETE FROM banners WHERE id = ?", [$id]);
            setFlash('success', 'Banner deleted!');
        } catch (Exception $e) {
            setFlash('danger', 'Error deleting banner.');
        }
    }
    header('Location: ' . BASE_URL . '/admin/banners.php');
    exit;
}

try {
    $banners = dbQuery("SELECT * FROM banners ORDER BY sort_order ASC, id DESC");
} catch (Exception $e) {
    $banners = [];
}
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Hero Banner -->
<div class="admin-page-hero">
  <div class="admin-hero-left">
    <div class="admin-hero-icon-3d icon-theme-banners">
      <i class="bi bi-images"></i>
    </div>
    <div>
      <h2 class="admin-hero-title">
        Hero & Marketing Banners
        <span class="badge bg-secondary" style="font-size:0.75rem;"><?= count($banners) ?> Slides</span>
      </h2>
      <p class="admin-hero-subtitle">Curate homepage promotional slides, seasonal campaigns, and featured IT service callouts</p>
    </div>
  </div>
  <div>
    <a href="<?= BASE_URL ?>/admin/banner-form.php" class="btn btn-admin-primary">
      <i class="bi bi-plus-lg"></i> Add Banner
    </a>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <h5><i class="bi bi-display text-primary"></i> Live Sliders & Promos</h5>
    <span class="badge bg-light text-dark border"><?= count($banners) ?> Active Slides</span>
  </div>
  <div class="admin-card-body">
    
    <?php if (!empty($banners)): ?>
    <div class="table-responsive">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Banner Preview</th>
            <th>Title & Heading</th>
            <th>Target Link</th>
            <th>Sort Order</th>
            <th>Visibility</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($banners as $b): ?>
          <tr>
            <td style="width: 140px;">
              <div class="admin-thumb-3d thumb-lg" style="width: 110px; height: 58px; border-radius: 10px;">
                <?php if ($b['image']): ?>
                  <img src="<?= e(uploadedFileUrl($b['image'])) ?>" alt="Banner">
                <?php else: ?>
                  <i class="bi bi-image text-muted" style="font-size:1.5rem;"></i>
                <?php endif; ?>
              </div>
            </td>
            <td>
              <strong style="color:#0F172A;font-size:0.92rem;"><?= e($b['title']) ?></strong>
              <?php if($b['subtitle']): ?><br><small class="text-muted"><?= e($b['subtitle']) ?></small><?php endif; ?>
            </td>
            <td>
              <?php if ($b['link']): ?>
                <span class="code-chip"><i class="bi bi-link-45deg"></i> <?= e($b['link']) ?></span>
              <?php else: ?>
                <span class="text-muted" style="font-size:0.8rem;">None</span>
              <?php endif; ?>
            </td>
            <td><span class="badge bg-light text-dark border"><?= $b['sort_order'] ?></span></td>
            <td>
              <span class="badge <?= $b['is_active'] ? 'bg-success' : 'bg-secondary' ?>">
                <span class="status-dot <?= $b['is_active'] ? 'active' : 'inactive' ?>"></span>
                <?= $b['is_active'] ? 'Active' : 'Hidden' ?>
              </span>
            </td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <a href="<?= BASE_URL ?>/admin/banner-form.php?id=<?= $b['id'] ?>" class="btn-admin-icon btn-edit" title="Edit Banner"><i class="bi bi-pencil"></i></a>
                <form method="POST" class="d-inline" onsubmit="return confirm('Delete this banner?')">
                  <?= csrfField() ?>
                  <input type="hidden" name="delete_id" value="<?= $b['id'] ?>">
                  <button type="submit" class="btn-admin-icon btn-delete" title="Delete Banner"><i class="bi bi-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
    <div class="admin-empty-state">
      <i class="bi bi-images"></i>
      <h5>No banners found</h5>
      <p class="text-muted">Add some banners to display on your homepage slider.</p>
      <a href="<?= BASE_URL ?>/admin/banner-form.php" class="btn btn-admin-primary mt-3">Add First Banner</a>
    </div>
    <?php endif; ?>
    
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

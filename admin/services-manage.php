<?php
/**
 * TEPTENG Admin — Services Management
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$adminPage = 'services';
$adminPageTitle = 'Services';

// Handle Delete — POST + CSRF only
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!verifyCsrfToken($_POST['_csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid security token.');
    } else {
        $id = (int)$_POST['delete_id'];
        try {
            dbExecute("DELETE FROM services WHERE id = ?", [$id]);
            setFlash('success', 'Service deleted!');
        } catch (Exception $e) {
            setFlash('danger', 'Error deleting service. It may be linked to existing tickets.');
        }
    }
    header('Location: ' . BASE_URL . '/admin/services-manage.php');
    exit;
}

try {
    $services = dbQuery("SELECT * FROM services ORDER BY sort_order ASC, name ASC");
} catch (Exception $e) {
    $services = [];
}
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Hero Banner -->
<div class="admin-page-hero">
  <div class="admin-hero-left">
    <div class="admin-hero-icon-3d icon-theme-services">
      <i class="bi bi-tools"></i>
    </div>
    <div>
      <h2 class="admin-hero-title">
        IT Services & SLA Catalog
        <span class="badge bg-secondary" style="font-size:0.75rem;"><?= count($services) ?> Offerings</span>
      </h2>
      <p class="admin-hero-subtitle">Manage Tier 1-3 network solutions, on-site support packages, CCTV engineering, and billing models</p>
    </div>
  </div>
  <div>
    <a href="<?= BASE_URL ?>/admin/service-form.php" class="btn btn-admin-primary">
      <i class="bi bi-plus-lg"></i> Add Service
    </a>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <h5><i class="bi bi-hdd-rack text-success"></i> Service Solutions Registry</h5>
    <span class="badge bg-light text-dark border"><?= count($services) ?> Total Packages</span>
  </div>
  <div class="admin-card-body">
    
    <?php if (!empty($services)): ?>
    <div class="table-responsive">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Icon</th>
            <th>Service Name & Scope</th>
            <th>Billing Model</th>
            <th>Base Rate</th>
            <th>Sort</th>
            <th>Visibility</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($services as $s): ?>
          <tr>
            <td>
              <div class="nav-icon-3d icon-theme-services" style="width: 40px; height: 40px; font-size: 1.15rem;">
                <i class="bi <?= e($s['icon'] ?? 'bi-gear-wide-connected') ?>"></i>
              </div>
            </td>
            <td>
              <strong style="color:#0F172A;font-size:0.92rem;"><?= e($s['name']) ?></strong>
              <div class="text-muted" style="font-size:0.8rem; max-width:320px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                <?= e($s['description']) ?>
              </div>
            </td>
            <td><span class="badge bg-secondary text-capitalize"><?= e($s['price_type']) ?></span></td>
            <td><strong style="color:#0F172A;"><?= $s['base_price'] ? formatPrice($s['base_price']) : '<span class="text-muted">Custom Quote</span>' ?></strong></td>
            <td><span class="badge bg-light text-dark border"><?= $s['sort_order'] ?></span></td>
            <td>
              <span class="badge <?= $s['is_active'] ? 'bg-success' : 'bg-secondary' ?>">
                <span class="status-dot <?= $s['is_active'] ? 'active' : 'inactive' ?>"></span>
                <?= $s['is_active'] ? 'Active' : 'Hidden' ?>
              </span>
            </td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <a href="<?= BASE_URL ?>/admin/service-form.php?id=<?= $s['id'] ?>" class="btn-admin-icon btn-edit" title="Edit Service"><i class="bi bi-pencil"></i></a>
                <form method="POST" class="d-inline" onsubmit="return confirm('Delete this service?')">
                  <?= csrfField() ?>
                  <input type="hidden" name="delete_id" value="<?= $s['id'] ?>">
                  <button type="submit" class="btn-admin-icon btn-delete" title="Delete Service"><i class="bi bi-trash"></i></button>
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
      <i class="bi bi-tools"></i>
      <h5>No services found</h5>
      <a href="<?= BASE_URL ?>/admin/service-form.php" class="btn btn-admin-primary mt-3">Add First Service</a>
    </div>
    <?php endif; ?>
    
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

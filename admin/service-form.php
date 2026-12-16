<?php
/**
 * TEPTENG Admin — Service Form (Updated with long_description & features)
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$adminPage = 'services';
$adminPageTitle = 'Add/Edit Service';

$id = (int)($_GET['id'] ?? 0);
$service = null;

if ($id) {
    $service = dbQueryOne("SELECT * FROM services WHERE id = ?", [$id]);
    if (!$service) {
        header('Location: ' . BASE_URL . '/admin/services-manage.php'); exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['_csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid security token. Please try again.');
        header('Location: ' . BASE_URL . '/admin/services-manage.php');
        exit;
    }
    $name            = trim($_POST['name'] ?? '');
    $description     = trim($_POST['description'] ?? '');
    $longDescription = trim($_POST['long_description'] ?? '');
    $features        = trim($_POST['features'] ?? '');
    $icon            = trim($_POST['icon'] ?? 'bi-gear');
    $priceType       = $_POST['price_type'] ?? 'quote';
    $basePrice       = (float)($_POST['base_price'] ?? 0);
    $sortOrder       = (int)($_POST['sort_order'] ?? 0);
    $isActive        = isset($_POST['is_active']) ? 1 : 0;

    try {
        if ($id) {
            dbExecute(
                "UPDATE services SET name=?, slug=?, description=?, long_description=?, features=?, icon=?, price_type=?, base_price=?, sort_order=?, is_active=? WHERE id=?",
                [$name, slugify($name), $description, $longDescription, $features, $icon, $priceType, $basePrice, $sortOrder, $isActive, $id]
            );
            setFlash('success', 'Service updated successfully!');
        } else {
            dbExecute(
                "INSERT INTO services (name, slug, description, long_description, features, icon, price_type, base_price, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                [$name, slugify($name), $description, $longDescription, $features, $icon, $priceType, $basePrice, $sortOrder, $isActive]
            );
            setFlash('success', 'Service added successfully!');
        }
        header('Location: ' . BASE_URL . '/admin/services-manage.php'); exit;
    } catch (Exception $e) {
        setFlash('danger', 'Error saving service: ' . $e->getMessage());
    }
}
require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
  <div class="col-lg-9">
    <div class="admin-card">
      <div class="admin-card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-tools me-2"></i><?= $id ? 'Edit' : 'Add' ?> Service</h5>
        <a href="<?= BASE_URL ?>/admin/services-manage.php" class="btn btn-sm btn-outline-secondary">
          <i class="bi bi-arrow-left"></i> Back
        </a>
      </div>
      <div class="admin-card-body">

        <form method="POST">
          <?= csrfField() ?>

          <!-- Row 1: Name + Icon -->
          <div class="row g-3 mb-3">
            <div class="col-md-8">
              <label class="form-label fw-bold">Service Name *</label>
              <input type="text" class="form-control" name="name" required
                     value="<?= e($service['name'] ?? '') ?>" placeholder="e.g. Network Installation">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold">Icon Class (Bootstrap Icons)</label>
              <div class="input-group">
                <span class="input-group-text fs-5"><i class="<?= e($service['icon'] ?? 'bi-gear') ?>" id="iconPreview"></i></span>
                <input type="text" class="form-control" name="icon" id="iconInput"
                       value="<?= e($service['icon'] ?? 'bi-gear') ?>" placeholder="e.g. bi-router">
              </div>
              <div class="form-text">Find icons at <a href="https://icons.getbootstrap.com/" target="_blank">Bootstrap Icons</a></div>
            </div>
          </div>

          <!-- Short Description -->
          <div class="mb-3">
            <label class="form-label fw-bold">
              Short Description
              <span class="badge bg-secondary fw-normal ms-1">Card / Homepage</span>
            </label>
            <textarea class="form-control" name="description" rows="2"
                      placeholder="Brief one-line description shown on cards..."><?= e($service['description'] ?? '') ?></textarea>
          </div>

          <!-- Full Description -->
          <div class="mb-3">
            <label class="form-label fw-bold">
              Full Description
              <span class="badge bg-primary fw-normal ms-1">Services Page Detail</span>
            </label>
            <textarea class="form-control" name="long_description" rows="4"
                      placeholder="Detailed paragraph shown on the Services page next to the service animation..."><?= e($service['long_description'] ?? '') ?></textarea>
          </div>

          <!-- Feature Bullet Points -->
          <div class="mb-4">
            <label class="form-label fw-bold">
              Feature Bullet Points
              <span class="badge bg-success fw-normal ms-1">✓ Checklist on Services Page</span>
            </label>
            <textarea class="form-control font-monospace" name="features" rows="6"
                      placeholder="MikroTik RouterOS configuration (VLAN, firewall, QoS, VPN)&#10;Ubiquiti UniFi controller setup and AP deployment&#10;Structured cabling (Cat6/Cat6a) and rack installation&#10;Network security and bandwidth management"><?= e($service['features'] ?? '') ?></textarea>
            <div class="form-text">
              <i class="bi bi-info-circle-fill text-info"></i>
              <strong>One feature per line.</strong> Each line appears as a green ✓ bullet on the Services page.
            </div>
          </div>

          <!-- Price & Sort -->
          <div class="row g-3 mb-4">
            <div class="col-md-4">
              <label class="form-label fw-bold">Price Type</label>
              <select class="form-select" name="price_type">
                <option value="quote"  <?= ($service['price_type'] ?? '') === 'quote'  ? 'selected' : '' ?>>Custom Quote</option>
                <option value="fixed"  <?= ($service['price_type'] ?? '') === 'fixed'  ? 'selected' : '' ?>>Fixed Price</option>
                <option value="hourly" <?= ($service['price_type'] ?? '') === 'hourly' ? 'selected' : '' ?>>Hourly Rate</option>
              </select>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold">Base Price ($)</label>
              <input type="number" step="0.01" class="form-control" name="base_price"
                     value="<?= e($service['base_price'] ?? '0.00') ?>" placeholder="0.00">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold">Sort Order</label>
              <input type="number" class="form-control" name="sort_order"
                     value="<?= e($service['sort_order'] ?? '0') ?>" placeholder="1">
              <div class="form-text">Lower number = shown first</div>
            </div>
          </div>

          <div class="form-check form-switch fs-5 mb-4">
            <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active"
                   <?= (!isset($service) || $service['is_active']) ? 'checked' : '' ?>>
            <label class="form-check-label fs-6 ms-2" for="is_active">Active (Show on website)</label>
          </div>

          <hr class="my-4">
          <button type="submit" class="btn btn-admin-primary w-100">
            <i class="bi bi-save"></i> Save Service
          </button>

        </form>
      </div>
    </div>
  </div>
</div>

<script>
document.getElementById('iconInput').addEventListener('input', function() {
    document.getElementById('iconPreview').className = this.value;
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

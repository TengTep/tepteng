<?php
/**
 * TEPTENG Admin — Products Management
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$adminPage = 'products';
$adminPageTitle = 'Products';


// Handle delete — POST + CSRF only
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!verifyCsrfToken($_POST['_csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid security token.');
    } else {
        try {
            dbExecute("DELETE FROM products WHERE id = ?", [(int)$_POST['delete_id']]);
            setFlash('success', 'Product deleted successfully.');
        } catch (Exception $e) {
            setFlash('danger', 'Failed to delete product.');
        }
    }
    header('Location: ' . BASE_URL . '/admin/products.php');
    exit;
}

// Fetch products
$search = trim($_GET['q'] ?? '');
$where = "1=1";
$params = [];
if ($search) {
    $where .= " AND (p.name LIKE ? OR p.sku LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

try {
    $products = dbQuery("
        SELECT p.*, b.name as brand_name, c.name as category_name 
        FROM products p 
        LEFT JOIN brands b ON p.brand_id = b.id 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE $where 
        ORDER BY p.created_at DESC
    ", $params);
} catch (Exception $e) {
    $products = [];
}
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Hero Banner -->
<div class="admin-page-hero">
  <div class="admin-hero-left">
    <div class="admin-hero-icon-3d icon-theme-products">
      <i class="bi bi-box-seam"></i>
    </div>
    <div>
      <h2 class="admin-hero-title">
        Product Catalog
        <span class="badge bg-secondary" style="font-size:0.75rem;"><?= count($products) ?> Total</span>
      </h2>
      <p class="admin-hero-subtitle">Manage hardware inventory, SKUs, pricing, and live catalog visibility</p>
    </div>
  </div>
  <div class="d-flex gap-3 align-items-center flex-wrap">
    <form method="GET" class="d-flex gap-2">
      <div class="input-group">
        <span class="input-group-text bg-white border-end-0" style="border-radius:12px 0 0 12px; border-color:#CBD5E1;">
          <i class="bi bi-search text-muted"></i>
        </span>
        <input type="text" class="form-control border-start-0" name="q" placeholder="Search product or SKU..." value="<?= e($search) ?>" style="border-radius:0 12px 12px 0; min-width:220px;">
      </div>
      <?php if ($search): ?>
        <a href="<?= BASE_URL ?>/admin/products.php" class="btn btn-outline-secondary" style="border-radius:12px;"><i class="bi bi-x-lg"></i></a>
      <?php endif; ?>
    </form>
    <a href="<?= BASE_URL ?>/admin/product-form.php" class="btn btn-admin-primary">
      <i class="bi bi-plus-lg"></i> Add Product
    </a>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-body">
    <?php if (!empty($products)): ?>
    <div class="table-responsive">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Product</th>
            <th>SKU</th>
            <th>Category</th>
            <th>Brand</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Status</th>
            <th class="text-end" style="width:130px;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($products as $p): ?>
          <tr>
            <td>
              <div class="d-flex align-items-center gap-3">
                <div class="admin-thumb-3d">
                  <?php if (!empty($p['image'])): ?>
                    <img src="<?= UPLOADS_URL ?>/<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>">
                  <?php else: ?>
                    <i class="bi bi-box-seam text-muted" style="font-size:1.15rem;"></i>
                  <?php endif; ?>
                </div>
                <div>
                  <div class="d-flex align-items-center gap-1">
                    <strong style="font-size:0.92rem;color:#0F172A;"><?= e(truncate($p['name'], 32)) ?></strong>
                    <?php if ($p['is_featured']): ?>
                      <i class="bi bi-star-fill text-warning" style="font-size:0.75rem;" title="Featured"></i>
                    <?php endif; ?>
                  </div>
                  <small class="text-muted">ID: #<?= $p['id'] ?></small>
                </div>
              </div>
            </td>
            <td><span class="code-chip"><?= e($p['sku'] ?? 'N/A') ?></span></td>
            <td><span class="badge bg-secondary"><?= e($p['category_name'] ?? 'Uncategorized') ?></span></td>
            <td><span class="badge bg-light text-dark border"><?= e($p['brand_name'] ?? 'Generic') ?></span></td>
            <td>
              <strong style="color:#0F172A;"><?= formatPrice($p['price']) ?></strong>
              <?php if ($p['sale_price']): ?>
                <br><small class="text-danger fw-bold"><i class="bi bi-tag-fill"></i> <?= formatPrice($p['sale_price']) ?></small>
              <?php endif; ?>
            </td>
            <td><?= stockBadge($p['stock_qty'], $p['low_stock_threshold']) ?></td>
            <td>
              <span class="badge <?= $p['status'] === 'active' ? 'bg-success' : ($p['status'] === 'draft' ? 'bg-secondary' : 'bg-warning text-dark') ?>">
                <span class="status-dot <?= $p['status'] === 'active' ? 'active' : ($p['status'] === 'draft' ? 'inactive' : 'pending') ?>"></span>
                <?= ucfirst($p['status']) ?>
              </span>
            </td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <a href="<?= BASE_URL ?>/product.php?id=<?= $p['id'] ?>" target="_blank" class="btn-admin-icon btn-view-admin" title="View in Store"><i class="bi bi-eye"></i></a>
                <a href="<?= BASE_URL ?>/admin/product-form.php?id=<?= $p['id'] ?>" class="btn-admin-icon btn-edit" title="Edit"><i class="bi bi-pencil"></i></a>
                <form method="POST" class="d-inline" onsubmit="return confirm('Delete this product?')">
                  <?= csrfField() ?>
                  <input type="hidden" name="delete_id" value="<?= $p['id'] ?>">
                  <button type="submit" class="btn-admin-icon btn-delete" title="Delete"><i class="bi bi-trash"></i></button>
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
      <i class="bi bi-box-seam"></i>
      <h5>No Products Found</h5>
      <p>Start by adding your first product or clear search filter.</p>
      <a href="<?= BASE_URL ?>/admin/product-form.php" class="btn btn-admin-primary mt-2"><i class="bi bi-plus-lg"></i> Add Product</a>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

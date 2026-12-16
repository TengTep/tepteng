<?php
/**
 * TEPTENG Admin — Brand Management
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$adminPage = 'brands';
$adminPageTitle = 'Brands';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $brandId = (int)($_POST['id'] ?? 0);
    
    if ($action === 'add' && $name) {
        try { dbExecute("INSERT INTO brands (name, slug) VALUES (?, ?)", [$name, slugify($name)]); setFlash('success', 'Brand added!'); }
        catch (Exception $e) { setFlash('danger', 'Error: ' . $e->getMessage()); }
    } elseif ($action === 'edit' && $brandId && $name) {
        try { dbExecute("UPDATE brands SET name = ?, slug = ? WHERE id = ?", [$name, slugify($name), $brandId]); setFlash('success', 'Brand updated!'); }
        catch (Exception $e) { setFlash('danger', 'Error: ' . $e->getMessage()); }
    }
    header('Location: ' . BASE_URL . '/admin/brands.php'); exit;
}

if (isset($_POST['delete_id'])) {
    if (!verifyCsrfToken($_POST['_csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid security token.');
    } else {
        try { dbExecute("DELETE FROM brands WHERE id = ?", [(int)$_POST['delete_id']]); setFlash('success', 'Brand deleted!'); }
        catch (Exception $e) { setFlash('danger', 'Cannot delete: brand may be in use.'); }
    }
    header('Location: ' . BASE_URL . '/admin/brands.php'); exit;
}

try { $brands = dbQuery("SELECT b.*, COUNT(p.id) as product_count FROM brands b LEFT JOIN products p ON b.id = p.brand_id GROUP BY b.id ORDER BY b.name ASC"); } catch (Exception $e) { $brands = []; }
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Hero Banner -->
<div class="admin-page-hero">
  <div class="admin-hero-left">
    <div class="admin-hero-icon-3d icon-theme-brands">
      <i class="bi bi-tag"></i>
    </div>
    <div>
      <h2 class="admin-hero-title">
        Hardware Brands
        <span class="badge bg-secondary" style="font-size:0.75rem;"><?= count($brands) ?> Vendors</span>
      </h2>
      <p class="admin-hero-subtitle">Manage certified IT equipment manufacturers, network vendors, and hardware makers</p>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-4">
    <div class="admin-form-card">
      <div class="form-card-header">
        <div class="nav-icon-3d icon-theme-brands" style="width:30px;height:30px;font-size:0.85rem;">
          <i class="bi bi-plus-lg"></i>
        </div>
        <h6>Add Manufacturer / Brand</h6>
      </div>
      <form method="POST">
        <input type="hidden" name="action" value="add">
        <div class="mb-3">
          <label class="form-label">Brand Name</label>
          <input type="text" class="form-control" name="name" required placeholder="e.g. Cisco Systems, Ubiquiti">
          <div class="form-text text-muted" style="font-size:0.78rem;">Slug will be created automatically.</div>
        </div>
        <button type="submit" class="btn btn-admin-primary w-100"><i class="bi bi-plus-lg"></i> Add Brand</button>
      </form>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="admin-card">
      <div class="admin-card-header">
        <h5><i class="bi bi-tags text-warning"></i> Registered Manufacturers</h5>
        <span class="badge bg-light text-dark border"><?= count($brands) ?> Brands</span>
      </div>
      <div class="admin-card-body">
        <?php if (!empty($brands)): ?>
        <div class="table-responsive">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Brand Name</th>
                <th>Slug</th>
                <th>Products</th>
                <th class="text-end" style="width:110px;">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($brands as $b): ?>
              <tr>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div class="nav-icon-3d icon-theme-brands" style="width:32px;height:32px;font-size:0.9rem;">
                      <i class="bi bi-tag-fill"></i>
                    </div>
                    <strong style="color:#0F172A;font-size:0.92rem;"><?= e($b['name']) ?></strong>
                  </div>
                </td>
                <td><span class="code-chip"><?= e($b['slug']) ?></span></td>
                <td>
                  <span class="badge bg-info">
                    <i class="bi bi-box-seam"></i> <?= $b['product_count'] ?> products
                  </span>
                </td>
                <td class="text-end">
                  <div class="d-inline-flex gap-1">
                    <button class="btn-admin-icon btn-edit" onclick="editBrand(<?= $b['id'] ?>, '<?= e($b['name']) ?>')" title="Edit"><i class="bi bi-pencil"></i></button>
                    <form method="POST" class="d-inline" onsubmit="return confirm('Delete this brand?')">
                      <?= csrfField() ?>
                      <input type="hidden" name="delete_id" value="<?= $b['id'] ?>">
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
        <div class="admin-empty-state"><i class="bi bi-tag"></i><h5>No brands yet</h5><p>Add your first manufacturer on the left.</p></div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="editBrandModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <form method="POST">
    <input type="hidden" name="action" value="edit">
    <input type="hidden" name="id" id="editBrandId">
    <div class="modal-header"><h5 class="modal-title">Edit Brand</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <label class="form-label">Brand Name</label>
      <input type="text" class="form-control" name="name" id="editBrandName" required>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      <button type="submit" class="btn btn-admin-primary">Save Changes</button>
    </div>
  </form>
</div></div></div>

<script>
function editBrand(id, name) {
  document.getElementById('editBrandId').value = id;
  document.getElementById('editBrandName').value = name;
  new bootstrap.Modal(document.getElementById('editBrandModal')).show();
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

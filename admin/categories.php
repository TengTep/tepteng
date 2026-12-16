<?php
/**
 * TEPTENG Admin — Category Management
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$adminPage = 'categories';
$adminPageTitle = 'Categories';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $catId = (int)($_POST['id'] ?? 0);
    
    if ($action === 'add' && $name) {
        try {
            dbExecute("INSERT INTO categories (name, slug, sort_order) VALUES (?, ?, ?)", [$name, slugify($name), 0]);
            setFlash('success', 'Category added!');
        } catch (Exception $e) { setFlash('danger', 'Error: ' . $e->getMessage()); }
    } elseif ($action === 'edit' && $catId && $name) {
        try {
            dbExecute("UPDATE categories SET name = ?, slug = ? WHERE id = ?", [$name, slugify($name), $catId]);
            setFlash('success', 'Category updated!');
        } catch (Exception $e) { setFlash('danger', 'Error: ' . $e->getMessage()); }
    }
    header('Location: ' . BASE_URL . '/admin/categories.php'); exit;
}

if (isset($_POST['delete_id'])) {
    if (!verifyCsrfToken($_POST['_csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid security token.');
    } else {
        try {
            dbExecute("DELETE FROM categories WHERE id = ?", [(int)$_POST['delete_id']]);
            setFlash('success', 'Category deleted!');
        } catch (Exception $e) { setFlash('danger', 'Cannot delete: category may be in use.'); }
    }
    header('Location: ' . BASE_URL . '/admin/categories.php'); exit;
}

try { $categories = dbQuery("SELECT c.*, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON c.id = p.category_id GROUP BY c.id ORDER BY c.sort_order ASC, c.name ASC"); } catch (Exception $e) { $categories = []; }
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Hero Banner -->
<div class="admin-page-hero">
  <div class="admin-hero-left">
    <div class="admin-hero-icon-3d icon-theme-categories">
      <i class="bi bi-folder2"></i>
    </div>
    <div>
      <h2 class="admin-hero-title">
        Product Categories
        <span class="badge bg-secondary" style="font-size:0.75rem;"><?= count($categories) ?> Groups</span>
      </h2>
      <p class="admin-hero-subtitle">Organize store hardware, networking appliances, and software packages</p>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-4">
    <div class="admin-form-card">
      <div class="form-card-header">
        <div class="nav-icon-3d icon-theme-categories" style="width:30px;height:30px;font-size:0.85rem;">
          <i class="bi bi-plus-lg"></i>
        </div>
        <h6>Create New Category</h6>
      </div>
      <form method="POST">
        <input type="hidden" name="action" value="add">
        <div class="mb-3">
          <label class="form-label">Category Name</label>
          <input type="text" class="form-control" name="name" required placeholder="e.g. Fiber Optics & Cables">
          <div class="form-text text-muted" style="font-size:0.78rem;">Slug will be generated automatically.</div>
        </div>
        <button type="submit" class="btn btn-admin-primary w-100"><i class="bi bi-plus-lg"></i> Add Category</button>
      </form>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="admin-card">
      <div class="admin-card-header">
        <h5><i class="bi bi-folder2-open text-primary"></i> Catalog Hierarchies</h5>
        <span class="badge bg-light text-dark border"><?= count($categories) ?> Categories</span>
      </div>
      <div class="admin-card-body">
        <?php if (!empty($categories)): ?>
        <div class="table-responsive">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Category</th>
                <th>Slug</th>
                <th>Products</th>
                <th>Status</th>
                <th class="text-end" style="width:110px;">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($categories as $cat): ?>
              <tr>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div class="nav-icon-3d icon-theme-categories" style="width:32px;height:32px;font-size:0.9rem;">
                      <i class="bi bi-folder2"></i>
                    </div>
                    <strong style="color:#0F172A;font-size:0.92rem;"><?= e($cat['name']) ?></strong>
                  </div>
                </td>
                <td><span class="code-chip"><?= e($cat['slug']) ?></span></td>
                <td>
                  <span class="badge bg-info">
                    <i class="bi bi-box-seam"></i> <?= $cat['product_count'] ?> items
                  </span>
                </td>
                <td>
                  <span class="badge <?= $cat['is_active'] ? 'bg-success' : 'bg-secondary' ?>">
                    <span class="status-dot <?= $cat['is_active'] ? 'active' : 'inactive' ?>"></span>
                    <?= $cat['is_active'] ? 'Active' : 'Hidden' ?>
                  </span>
                </td>
                <td class="text-end">
                  <div class="d-inline-flex gap-1">
                    <button class="btn-admin-icon btn-edit" onclick="editCategory(<?= $cat['id'] ?>, '<?= e($cat['name']) ?>')" title="Edit"><i class="bi bi-pencil"></i></button>
                    <form method="POST" class="d-inline" onsubmit="return confirm('Delete this category?')">
                      <?= csrfField() ?>
                      <input type="hidden" name="delete_id" value="<?= $cat['id'] ?>">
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
        <div class="admin-empty-state"><i class="bi bi-folder"></i><h5>No categories yet</h5><p>Add a new category on the left.</p></div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <form method="POST">
    <input type="hidden" name="action" value="edit">
    <input type="hidden" name="id" id="editCatId">
    <div class="modal-header"><h5 class="modal-title">Edit Category</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <label class="form-label">Category Name</label>
      <input type="text" class="form-control" name="name" id="editCatName" required>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      <button type="submit" class="btn btn-admin-primary">Save Changes</button>
    </div>
  </form>
</div></div></div>

<script>
function editCategory(id, name) {
  document.getElementById('editCatId').value = id;
  document.getElementById('editCatName').value = name;
  new bootstrap.Modal(document.getElementById('editCategoryModal')).show();
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

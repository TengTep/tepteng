<?php
/**
 * TEPTENG Admin — Portfolio Add/Edit Form
 */
$adminPage = 'portfolio';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$entryId = (int)($_GET['id'] ?? 0);
$entry = null; $isEdit = false;
if ($entryId) {
    try { $entry = dbQueryOne("SELECT * FROM portfolio WHERE id = ?", [$entryId]); $isEdit = (bool)$entry; }
    catch (Exception $e) {}
}
$adminPageTitle = $isEdit ? 'Edit Project' : 'Add Project';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['_csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid security token.');
        header('Location: ' . BASE_URL . '/admin/portfolio-manage.php');
        exit;
    }
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $clientName = trim($_POST['client_name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $projectDate = $_POST['project_date'] ?? null;
    $status = ($_POST['status'] ?? 'published') === 'published' ? 'published' : 'draft';
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
    $slug = slugify($title);
    
    $beforeImage = $entry['before_image'] ?? null;
    $afterImage = $entry['after_image'] ?? null;
    if (isset($_FILES['before_image']) && $_FILES['before_image']['error'] === UPLOAD_ERR_OK) {
        $uploaded = uploadFile($_FILES['before_image'], 'portfolio');
        if ($uploaded) $beforeImage = $uploaded;
    }
    if (isset($_FILES['after_image']) && $_FILES['after_image']['error'] === UPLOAD_ERR_OK) {
        $uploaded = uploadFile($_FILES['after_image'], 'portfolio');
        if ($uploaded) $afterImage = $uploaded;
    }
    
    try {
        if ($isEdit) {
            dbExecute("UPDATE portfolio SET title=?, slug=?, description=?, before_image=?, after_image=?, client_name=?, project_date=?, category=?, is_featured=?, status=? WHERE id=?",
                [$title, $slug, $description, $beforeImage, $afterImage, $clientName, $projectDate ?: null, $category, $isFeatured, $status, $entryId]);
            setFlash('success', 'Project updated!');
        } else {
            dbExecute("INSERT INTO portfolio (title, slug, description, before_image, after_image, client_name, project_date, category, is_featured, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                [$title, $slug, $description, $beforeImage, $afterImage, $clientName, $projectDate ?: null, $category, $isFeatured, $status]);
            setFlash('success', 'Project added!');
        }
        header('Location: ' . BASE_URL . '/admin/portfolio-manage.php'); exit;
    } catch (Exception $e) { setFlash('danger', 'Error: ' . $e->getMessage()); }
}

require_once __DIR__ . '/includes/header.php';
?>

<a href="<?= BASE_URL ?>/admin/portfolio-manage.php" class="text-muted mb-4 d-inline-block"><i class="bi bi-arrow-left"></i> Back to Portfolio</a>

<form method="POST" enctype="multipart/form-data">
  <?= csrfField() ?>
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="admin-form-card">
        <div class="mb-3">
          <label class="form-label">Project Title *</label>
          <input type="text" class="form-control" name="title" required value="<?= e($entry['title'] ?? '') ?>">
        </div>
        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label class="form-label">Client Name</label>
            <input type="text" class="form-control" name="client_name" value="<?= e($entry['client_name'] ?? '') ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label">Category</label>
            <input type="text" class="form-control" name="category" value="<?= e($entry['category'] ?? '') ?>" placeholder="e.g. Network">
          </div>
          <div class="col-md-3">
            <label class="form-label">Project Date</label>
            <input type="date" class="form-control" name="project_date" value="<?= e($entry['project_date'] ?? '') ?>">
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label">Description</label>
          <textarea class="form-control" name="description" rows="5"><?= e($entry['description'] ?? '') ?></textarea>
        </div>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label">Before Image</label>
            <input type="file" class="form-control" name="before_image" accept="image/*">
            <?php if ($entry['before_image'] ?? false): ?><small class="text-muted">Current: <?= e($entry['before_image']) ?></small><?php endif; ?>
          </div>
          <div class="col-md-6">
            <label class="form-label">After Image</label>
            <input type="file" class="form-control" name="after_image" accept="image/*">
            <?php if ($entry['after_image'] ?? false): ?><small class="text-muted">Current: <?= e($entry['after_image']) ?></small><?php endif; ?>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="admin-form-card mb-4">
        <h6 class="fw-bold mb-3">Status</h6>
        <select class="form-select mb-3" name="status">
          <option value="published" <?= ($entry['status'] ?? 'published') === 'published' ? 'selected' : '' ?>>Published</option>
          <option value="draft" <?= ($entry['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
        </select>
        <div class="form-check mb-3">
          <input class="form-check-input" type="checkbox" name="is_featured" id="featured" <?= ($entry['is_featured'] ?? 0) ? 'checked' : '' ?>>
          <label class="form-check-label" for="featured">Featured Project</label>
        </div>
        <div class="d-grid gap-2">
          <button type="submit" class="btn btn-admin-primary"><i class="bi bi-check-lg"></i> <?= $isEdit ? 'Update' : 'Save' ?> Project</button>
          <a href="<?= BASE_URL ?>/admin/portfolio-manage.php" class="btn btn-outline-secondary">Cancel</a>
        </div>
      </div>
    </div>
  </div>
</form>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

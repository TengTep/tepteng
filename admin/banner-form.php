<?php
/**
 * TEPTENG Admin — Banner Form
 */
$adminPage = 'banners';
$adminPageTitle = 'Add/Edit Banner';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$id = (int)($_GET['id'] ?? 0);
$banner = null;

if ($id) {
    $banner = dbQueryOne("SELECT * FROM banners WHERE id = ?", [$id]);
    if (!$banner) {
        header('Location: ' . BASE_URL . '/admin/banners.php'); exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['_csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid security token. Please try again.');
        header('Location: ' . BASE_URL . '/admin/banners.php');
        exit;
    }
    $title = trim($_POST['title'] ?? '');
    $subtitle = trim($_POST['subtitle'] ?? '');
    $buttonText = trim($_POST['button_text'] ?? '');
    $link = trim($_POST['link'] ?? '');
    $sortOrder = (int)($_POST['sort_order'] ?? 0);
    $isActive = isset($_POST['is_active']) ? 1 : 0;
    
    $imageName = $banner['image'] ?? '';
    
    // Handle image upload using real MIME validation
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploaded = uploadFile($_FILES['image']);
        if ($uploaded) {
            $imageName = $uploaded;
        }
    }
    
    if (!$imageName && !$id) {
        setFlash('danger', 'An image is required for new banners.');
    } else {
        try {
            if ($id) {
                dbExecute("UPDATE banners SET title=?, subtitle=?, button_text=?, link=?, image=?, sort_order=?, is_active=? WHERE id=?", 
                          [$title, $subtitle, $buttonText, $link, $imageName, $sortOrder, $isActive, $id]);
                setFlash('success', 'Banner updated successfully!');
            } else {
                dbExecute("INSERT INTO banners (title, subtitle, button_text, link, image, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)", 
                          [$title, $subtitle, $buttonText, $link, $imageName, $sortOrder, $isActive]);
                setFlash('success', 'Banner added successfully!');
            }
            header('Location: ' . BASE_URL . '/admin/banners.php'); exit;
        } catch (Exception $e) {
            setFlash('danger', 'Error saving banner: ' . $e->getMessage());
        }
    }
}
require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="admin-card">
      <div class="admin-card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><?= $id ? 'Edit' : 'Add' ?> Banner</h5>
        <a href="<?= BASE_URL ?>/admin/banners.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
      </div>
      <div class="admin-card-body">
        
        <form method="POST" enctype="multipart/form-data">
          <?= csrfField() ?>
          
          <div class="mb-4">
            <label class="form-label fw-bold">Banner Image *</label>
            <?php if ($banner && $banner['image']): ?>
              <div class="mb-2">
                <img src="<?= UPLOADS_URL ?>/<?= e($banner['image']) ?>" alt="Banner" class="img-thumbnail" style="max-height: 150px;">
              </div>
            <?php endif; ?>
            <input type="file" class="form-control" name="image" accept="image/jpeg,image/png,image/webp" <?= $id ? '' : 'required' ?>>
            <div class="form-text">Recommended size: 1920x800px. Max 2MB. (JPG, PNG, WEBP)</div>
          </div>
          
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label">Title</label>
              <input type="text" class="form-control" name="title" value="<?= e($banner['title'] ?? '') ?>" placeholder="Main heading">
            </div>
            <div class="col-md-6">
              <label class="form-label">Subtitle</label>
              <input type="text" class="form-control" name="subtitle" value="<?= e($banner['subtitle'] ?? '') ?>" placeholder="Secondary text">
            </div>
          </div>
          
          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <label class="form-label">Button Text</label>
              <input type="text" class="form-control" name="button_text" value="<?= e($banner['button_text'] ?? '') ?>" placeholder="e.g. Shop Now">
            </div>
            <div class="col-md-6">
              <label class="form-label">Link (URL)</label>
              <input type="text" class="form-control" name="link" value="<?= e($banner['link'] ?? '') ?>" placeholder="e.g. /shop.php">
            </div>
          </div>
          
          <div class="row g-3 mb-4 align-items-end">
            <div class="col-md-6">
              <label class="form-label">Sort Order</label>
              <input type="number" class="form-control" name="sort_order" value="<?= e($banner['sort_order'] ?? '0') ?>">
            </div>
            <div class="col-md-6">
              <div class="form-check form-switch fs-5">
                <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" <?= (!isset($banner) || $banner['is_active']) ? 'checked' : '' ?>>
                <label class="form-check-label fs-6 ms-2" for="is_active">Active</label>
              </div>
            </div>
          </div>
          
          <hr class="my-4">
          <button type="submit" class="btn btn-admin-primary w-100"><i class="bi bi-save"></i> Save Banner</button>
          
        </form>
        
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

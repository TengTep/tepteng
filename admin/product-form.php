<?php
/**
 * TEPTENG Admin — Product Add/Edit Form
 * Supports Primary Cover Image & Multiple Gallery Photos Upload
 */
$adminPage = 'products';

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = null;
$isEdit = false;

if ($productId) {
    try {
        $product = dbQueryOne("SELECT * FROM products WHERE id = ?", [$productId]);
        $isEdit = (bool)$product;
    } catch (Exception $e) {}
}

$adminPageTitle = $isEdit ? 'Edit Product' : 'Add Product';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['_csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid security token.');
        header('Location: ' . BASE_URL . '/admin/products.php');
        exit;
    }
    $name = trim($_POST['name'] ?? '');
    $sku = trim($_POST['sku'] ?? '');
    $categoryId = (int)($_POST['category_id'] ?? 0) ?: null;
    $brandId = (int)($_POST['brand_id'] ?? 0) ?: null;
    $price = (float)($_POST['price'] ?? 0);
    $salePrice = !empty($_POST['sale_price']) ? (float)$_POST['sale_price'] : null;
    $stockQty = (int)($_POST['stock_qty'] ?? 0);
    $lowStockThreshold = (int)($_POST['low_stock_threshold'] ?? 5);
    $shortDesc = trim($_POST['short_description'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = in_array($_POST['status'] ?? '', ['active', 'inactive', 'draft']) ? $_POST['status'] : 'active';
    $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
    $slug = slugify($name);
    
    // Handle primary cover image upload
    $imageName = $product['image'] ?? null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploaded = uploadFile($_FILES['image'], 'products');
        if ($uploaded) $imageName = $uploaded;
    }
    
    // Handle multiple gallery photos upload
    $existingGallery = isset($_POST['existing_gallery']) && is_array($_POST['existing_gallery']) 
        ? array_values(array_filter($_POST['existing_gallery'])) 
        : [];
        
    $newGallery = [];
    if (isset($_FILES['gallery'])) {
        $newGallery = uploadMultipleFiles($_FILES['gallery'], 'products');
    }
    
    $combinedGallery = array_values(array_unique(array_merge($existingGallery, $newGallery)));
    $galleryJson = !empty($combinedGallery) ? json_encode($combinedGallery) : null;
    
    try {
        if ($isEdit) {
            dbExecute("
                UPDATE products SET name=?, slug=?, sku=?, category_id=?, brand_id=?, price=?, sale_price=?,
                stock_qty=?, low_stock_threshold=?, short_description=?, description=?, image=?, gallery=?, status=?, is_featured=?
                WHERE id=?
            ", [$name, $slug, $sku, $categoryId, $brandId, $price, $salePrice, $stockQty, $lowStockThreshold, $shortDesc, $description, $imageName, $galleryJson, $status, $isFeatured, $productId]);
            setFlash('success', 'Product updated successfully with photos!');
        } else {
            dbExecute("
                INSERT INTO products (name, slug, sku, category_id, brand_id, price, sale_price, stock_qty, low_stock_threshold, short_description, description, image, gallery, status, is_featured)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ", [$name, $slug, $sku, $categoryId, $brandId, $price, $salePrice, $stockQty, $lowStockThreshold, $shortDesc, $description, $imageName, $galleryJson, $status, $isFeatured]);
            setFlash('success', 'Product added successfully with photos!');
        }
        header('Location: ' . BASE_URL . '/admin/products.php');
        exit;
    } catch (Exception $e) {
        setFlash('danger', 'Error saving product: ' . $e->getMessage());
    }
}

// Fetch categories and brands for dropdowns
try {
    $categories = dbQuery("SELECT id, name FROM categories WHERE is_active = 1 ORDER BY sort_order ASC");
    $brands = dbQuery("SELECT id, name FROM brands WHERE is_active = 1 ORDER BY name ASC");
} catch (Exception $e) {
    $categories = $brands = [];
}

// Parse existing gallery photos
$currentGallery = [];
if (!empty($product['gallery'])) {
    $decoded = json_decode($product['gallery'], true);
    if (is_array($decoded)) {
        $currentGallery = $decoded;
    } elseif (is_string($product['gallery'])) {
        $currentGallery = array_filter(array_map('trim', explode(',', $product['gallery'])));
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="mb-4">
  <a href="<?= BASE_URL ?>/admin/products.php" class="text-muted" style="font-size:0.9rem;">
    <i class="bi bi-arrow-left"></i> Back to Products
  </a>
</div>

<form method="POST" enctype="multipart/form-data" id="productForm">
  <?= csrfField() ?>
  <div class="row g-4">
    <!-- Main Info -->
    <div class="col-lg-8">
      <div class="admin-form-card mb-4">
        <h6 class="mb-3 fw-bold">Product Information</h6>
        <div class="mb-3">
          <label for="name" class="form-label">Product Name *</label>
          <input type="text" class="form-control" id="name" name="name" required value="<?= e($product['name'] ?? '') ?>">
        </div>
        <div class="row g-3 mb-3">
          <div class="col-md-6">
            <label for="sku" class="form-label">SKU</label>
            <input type="text" class="form-control" id="sku" name="sku" value="<?= e($product['sku'] ?? '') ?>" placeholder="e.g. MT-HAP-AC3">
          </div>
          <div class="col-md-3">
            <label for="category_id" class="form-label">Category</label>
            <select class="form-select" id="category_id" name="category_id">
              <option value="">Select...</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat['id'] ?>" <?= ($product['category_id'] ?? '') == $cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-3">
            <label for="brand_id" class="form-label">Brand</label>
            <select class="form-select" id="brand_id" name="brand_id">
              <option value="">Select...</option>
              <?php foreach ($brands as $brand): ?>
                <option value="<?= $brand['id'] ?>" <?= ($product['brand_id'] ?? '') == $brand['id'] ? 'selected' : '' ?>><?= e($brand['name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="mb-3">
          <label for="short_description" class="form-label">Short Description</label>
          <input type="text" class="form-control" id="short_description" name="short_description" value="<?= e($product['short_description'] ?? '') ?>" maxlength="500">
        </div>
        <div class="mb-3">
          <label for="description" class="form-label">Full Description</label>
          <textarea class="form-control" id="description" name="description" rows="6"><?= e($product['description'] ?? '') ?></textarea>
        </div>
      </div>
      
      <!-- Pricing & Stock -->
      <div class="admin-form-card mb-4">
        <h6 class="mb-3 fw-bold">Pricing & Inventory</h6>
        <div class="row g-3">
          <div class="col-md-3">
            <label for="price" class="form-label">Price ($) *</label>
            <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" required value="<?= $product['price'] ?? '' ?>">
          </div>
          <div class="col-md-3">
            <label for="sale_price" class="form-label">Sale Price ($)</label>
            <input type="number" class="form-control" id="sale_price" name="sale_price" step="0.01" min="0" value="<?= $product['sale_price'] ?? '' ?>">
          </div>
          <div class="col-md-3">
            <label for="stock_qty" class="form-label">Stock Quantity *</label>
            <input type="number" class="form-control" id="stock_qty" name="stock_qty" min="0" required value="<?= $product['stock_qty'] ?? 0 ?>">
          </div>
          <div class="col-md-3">
            <label for="low_stock_threshold" class="form-label">Low Stock Alert</label>
            <input type="number" class="form-control" id="low_stock_threshold" name="low_stock_threshold" min="0" value="<?= $product['low_stock_threshold'] ?? 5 ?>">
          </div>
        </div>
      </div>

      <!-- Multiple Gallery Photos -->
      <div class="admin-form-card">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <h6 class="mb-0 fw-bold"><i class="bi bi-images me-1 text-primary"></i> Multiple Gallery Photos</h6>
          <span class="badge bg-primary px-3 py-2" id="galleryCountBadge"><?= count($currentGallery) ?> Photos</span>
        </div>
        <p class="text-muted small mb-3">Upload multiple additional photos (side angles, ports, packaging, and setup views) to display in the interactive product gallery.</p>

        <!-- Gallery Drag & Drop Click Zone -->
        <div class="gallery-upload-dropzone p-4 text-center mb-3" style="border: 2px dashed #94A3B8; border-radius: 12px; background: #F8FAFC; cursor: pointer; transition: all 0.2s ease;" onclick="document.getElementById('galleryInput').click();" ondragover="event.preventDefault(); this.style.borderColor='var(--primary)';" ondragleave="this.style.borderColor='#94A3B8';" ondrop="handleDrop(event);">
          <i class="bi bi-cloud-arrow-up-fill" style="font-size: 2.5rem; color: var(--primary);"></i>
          <h6 class="mt-2 mb-1 fw-bold text-dark">Click or Drop Multiple Photos Here</h6>
          <small class="text-muted d-block">Select multiple JPG, PNG, or WebP files at once (hold Ctrl / Shift to pick multiple)</small>
        </div>
        <input type="file" id="galleryInput" name="gallery[]" multiple accept="image/*" class="d-none" onchange="handleGalleryFiles(this.files)">

        <!-- Existing Photos Grid -->
        <div class="mb-2">
          <label class="form-label fw-bold small text-uppercase text-muted">Current Gallery Photos</label>
        </div>
        <div class="row g-3" id="galleryGrid">
          <?php if (!empty($currentGallery)): ?>
            <?php foreach ($currentGallery as $gIndex => $gImg): ?>
              <?php if ($gImg && file_exists(UPLOADS_PATH . $gImg)): ?>
              <div class="col-4 col-sm-3 position-relative gallery-item-wrap" id="gallery_item_<?= $gIndex ?>">
                <div style="position:relative;border-radius:10px;overflow:hidden;border:1.5px solid #CBD5E1;background:#F1F5F9;aspect-ratio:1;box-shadow:0 2px 6px rgba(0,0,0,0.06);">
                  <img src="<?= UPLOADS_URL ?>/<?= e($gImg) ?>" style="width:100%;height:100%;object-fit:cover;" alt="Gallery photo">
                  <input type="hidden" name="existing_gallery[]" value="<?= e($gImg) ?>">
                  <button type="button" class="btn btn-danger btn-sm rounded-circle position-absolute top-0 end-0 m-1 p-0 d-flex align-items-center justify-content-center" style="width:24px;height:24px;font-size:12px;box-shadow:0 2px 5px rgba(0,0,0,0.3);" onclick="this.closest('.gallery-item-wrap').remove(); updateGalleryCount();" title="Remove Photo">
                    <i class="bi bi-trash-fill"></i>
                  </button>
                  <span class="position-absolute bottom-0 start-0 m-1 px-1 rounded text-white" style="background:rgba(0,0,0,0.6);font-size:0.65rem;">Saved</span>
                </div>
              </div>
              <?php endif; ?>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="col-12 text-muted small fst-italic mb-2" id="noExistingGalleryMsg">No additional gallery photos uploaded yet.</div>
          <?php endif; ?>
        </div>

        <!-- Newly Selected Photos Preview Grid -->
        <div id="newGallerySection" class="mt-3" style="display:none;">
          <label class="form-label fw-bold small text-uppercase text-success">New Photos to be Uploaded (<span id="newCount">0</span>)</label>
          <div class="row g-3" id="newGalleryPreviewGrid"></div>
        </div>
      </div>
    </div>
    
    <!-- Sidebar -->
    <div class="col-lg-4">
      <!-- Status -->
      <div class="admin-form-card mb-4">
        <h6 class="mb-3 fw-bold">Status</h6>
        <div class="mb-3">
          <select class="form-select" name="status">
            <option value="active" <?= ($product['status'] ?? '') === 'active' ? 'selected' : '' ?>>Active</option>
            <option value="draft" <?= ($product['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
            <option value="inactive" <?= ($product['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
          </select>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="checkbox" id="is_featured" name="is_featured" <?= ($product['is_featured'] ?? 0) ? 'checked' : '' ?>>
          <label class="form-check-label" for="is_featured">Featured Product</label>
        </div>
      </div>
      
      <!-- Primary Cover Image -->
      <div class="admin-form-card mb-4">
        <h6 class="mb-3 fw-bold">Primary Cover Image</h6>
        <div class="image-upload-wrapper">
          <label class="image-upload-zone" for="imageInput" style="display:block;">
            <i class="bi bi-cloud-arrow-up d-block"></i>
            <p>Click to upload cover image</p>
            <small class="text-muted">JPG, PNG, WebP (max 5MB)</small>
          </label>
          <input type="file" id="imageInput" name="image" accept="image/*" class="image-upload-input d-none">
          <?php if ($product['image'] ?? false): ?>
            <img src="<?= UPLOADS_URL ?>/<?= e($product['image']) ?>" class="image-preview" alt="Current image">
          <?php else: ?>
            <img src="" class="image-preview" style="display:none;" alt="Preview">
          <?php endif; ?>
        </div>
      </div>
      
      <!-- Actions -->
      <div class="d-grid gap-2">
        <button type="submit" class="btn btn-admin-primary py-2 fw-bold">
          <i class="bi bi-check-lg me-1"></i> <?= $isEdit ? 'Update Product & Photos' : 'Save Product & Photos' ?>
        </button>
        <a href="<?= BASE_URL ?>/admin/products.php" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </div>
  </div>
</form>

<script>
function updateGalleryCount() {
  const existingCount = document.querySelectorAll('.gallery-item-wrap').length;
  const newCount = document.querySelectorAll('.new-gallery-item-wrap').length;
  const total = existingCount + newCount;
  const badge = document.getElementById('galleryCountBadge');
  if (badge) badge.textContent = total + ' Photos';
  
  const msg = document.getElementById('noExistingGalleryMsg');
  if (msg) {
    msg.style.display = existingCount === 0 ? 'block' : 'none';
  }
}

function handleGalleryFiles(files) {
  const previewGrid = document.getElementById('newGalleryPreviewGrid');
  const section = document.getElementById('newGallerySection');
  const newCount = document.getElementById('newCount');
  
  if (!files || files.length === 0) return;
  
  section.style.display = 'block';
  previewGrid.innerHTML = '';
  newCount.textContent = files.length;
  
  Array.from(files).forEach((file, index) => {
    if (!file.type.startsWith('image/')) return;
    
    const reader = new FileReader();
    reader.onload = function(e) {
      const col = document.createElement('div');
      col.className = 'col-4 col-sm-3 position-relative new-gallery-item-wrap';
      col.innerHTML = `
        <div style="position:relative;border-radius:10px;overflow:hidden;border:2px solid var(--primary);background:#F1F5F9;aspect-ratio:1;box-shadow:0 3px 8px rgba(0,0,0,0.1);">
          <img src="${e.target.result}" style="width:100%;height:100%;object-fit:cover;" alt="New photo">
          <span class="position-absolute top-0 start-0 m-1 badge bg-success" style="font-size:0.65rem;">New</span>
          <span class="position-absolute bottom-0 start-0 end-0 p-1 text-center text-white" style="background:rgba(0,0,0,0.6);font-size:0.65rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${file.name}</span>
        </div>
      `;
      previewGrid.appendChild(col);
      updateGalleryCount();
    };
    reader.readAsDataURL(file);
  });
}

function handleDrop(e) {
  e.preventDefault();
  e.currentTarget.style.borderColor = '#94A3B8';
  const dt = e.dataTransfer;
  const files = dt.files;
  const input = document.getElementById('galleryInput');
  if (input && files.length) {
    input.files = files;
    handleGalleryFiles(files);
  }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

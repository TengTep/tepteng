<?php
/**
 * TEPTENG IT Solutions — Shop / Product Catalog
 */
$currentPage = 'shop';
$pageTitle = 'Shop';
$pageDescription = 'Browse our selection of networking equipment — routers, switches, access points, cables from MikroTik, TP-Link, Ubiquiti, Ruijie.';

require_once __DIR__ . '/includes/header.php';

// Get filter parameters
$categoryFilter = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$brandFilter = isset($_GET['brand']) ? (int)$_GET['brand'] : 0;
$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';
$sortBy = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 12;

// Build query
$where = ["p.status = 'active'"];
$params = [];

if ($categoryFilter) {
    $where[] = "p.category_id = ?";
    $params[] = $categoryFilter;
}
if ($brandFilter) {
    $where[] = "p.brand_id = ?";
    $params[] = $brandFilter;
}
if ($searchQuery) {
    $where[] = "(p.name LIKE ? OR p.short_description LIKE ? OR p.sku LIKE ?)";
    $params[] = "%$searchQuery%";
    $params[] = "%$searchQuery%";
    $params[] = "%$searchQuery%";
}

$whereClause = implode(' AND ', $where);

// Sort
$orderClause = match($sortBy) {
    'price_asc'  => 'p.price ASC',
    'price_desc' => 'p.price DESC',
    'name_asc'   => 'p.name ASC',
    'popular'    => 'p.views DESC',
    default      => 'p.created_at DESC',
};

// Count total
try {
    $countResult = dbQueryOne("SELECT COUNT(*) as total FROM products p WHERE $whereClause", $params);
    $totalProducts = $countResult['total'] ?? 0;
} catch (Exception $e) {
    $totalProducts = 0;
}

$pagination = paginate($totalProducts, $perPage, $page);

// Fetch products
try {
    $products = dbQuery("
        SELECT p.*, b.name as brand_name, c.name as category_name 
        FROM products p 
        LEFT JOIN brands b ON p.brand_id = b.id 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE $whereClause 
        ORDER BY $orderClause 
        LIMIT $perPage OFFSET {$pagination['offset']}
    ", $params);
} catch (Exception $e) {
    $products = [];
}

// Fetch categories and brands for filters
try {
    $categories = dbQuery("SELECT c.*, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON c.id = p.category_id AND p.status = 'active' WHERE c.is_active = 1 GROUP BY c.id ORDER BY c.sort_order ASC");
    $brands = dbQuery("SELECT b.*, COUNT(p.id) as product_count FROM brands b LEFT JOIN products p ON b.id = p.brand_id AND p.status = 'active' WHERE b.is_active = 1 GROUP BY b.id ORDER BY b.name ASC");
} catch (Exception $e) {
    $categories = [];
    $brands = [];
}
?>

<!-- Page Header -->
<section class="page-header">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-3">
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/"><?= __('nav.home') ?? 'Home' ?></a></li>
        <li class="breadcrumb-item active"><?= __('nav.shop') ?? 'Shop' ?></li>
      </ol>
    </nav>
    <div class="d-inline-flex align-items-center gap-2 mb-2 px-3 py-1 rounded-pill" style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.3); color: #A7F3D0; font-size: 0.82rem; font-weight: 600;">
      <span class="badge-pulse"></span> <?= __('shop.badge') ?>
    </div>
    <h1><?= __('shop.page_title') ?></h1>
  </div>
</section>

<!-- Shop Content -->
<section class="section-padding">
  <div class="container">
    <div class="row g-4">
      
      <!-- Sidebar Filters -->
      <div class="col-lg-3">
        <div class="shop-filters">
          <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
            <h5 class="mb-0"><i class="bi bi-funnel-fill text-emerald me-2"></i> <?= __('shop.filters') ?></h5>
            <?php if ($categoryFilter || $brandFilter || $searchQuery): ?>
              <a href="<?= BASE_URL ?>/shop.php" class="text-danger text-decoration-none" style="font-size: 0.78rem; font-weight: 600;">
                <i class="bi bi-x-circle"></i> <?= __('shop.reset') ?>
              </a>
            <?php endif; ?>
          </div>
          
          <!-- Search -->
          <div class="filter-group mb-4">
            <label><?= __('shop.search_label') ?></label>
            <form method="GET" action="<?= BASE_URL ?>/shop.php">
              <div class="input-group">
                <input type="text" class="form-control" name="q" placeholder="<?= e(__('shop.search_placeholder')) ?>" value="<?= e($searchQuery) ?>" style="font-size:0.9rem;">
                <button class="btn btn-green" type="submit"><i class="bi bi-search"></i></button>
              </div>
              <?php if ($categoryFilter): ?><input type="hidden" name="category" value="<?= $categoryFilter ?>"><?php endif; ?>
              <?php if ($brandFilter): ?><input type="hidden" name="brand" value="<?= $brandFilter ?>"><?php endif; ?>
            </form>
          </div>
          
          <!-- Categories -->
          <div class="filter-group mb-4">
            <label><?= __('shop.categories') ?></label>
            <div class="list-group list-group-flush">
              <a href="<?= BASE_URL ?>/shop.php<?= $brandFilter ? '?brand='.$brandFilter : '' ?>" 
                 class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-0 px-2 py-2 rounded-2 <?= !$categoryFilter ? 'fw-bold text-emerald' : 'text-dark' ?>" 
                 style="background: <?= !$categoryFilter ? 'rgba(16,185,129,0.08)' : 'transparent' ?>; font-size: 0.92rem;">
                <span><i class="bi bi-grid me-2"></i> <?= __('shop.all_categories') ?></span>
                <span class="badge rounded-pill" style="background:#E2E8F0;color:#334155;font-weight:700;"><?= $totalProducts ?></span>
              </a>
              <?php foreach ($categories as $cat): ?>
              <a href="<?= BASE_URL ?>/shop.php?category=<?= $cat['id'] ?><?= $brandFilter ? '&brand='.$brandFilter : '' ?>" 
                 class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-0 px-2 py-2 rounded-2 <?= $categoryFilter == $cat['id'] ? 'fw-bold text-emerald' : 'text-dark' ?>" 
                 style="background: <?= $categoryFilter == $cat['id'] ? 'rgba(16,185,129,0.08)' : 'transparent' ?>; font-size: 0.92rem;">
                <span><i class="bi bi-chevron-right me-1" style="font-size:0.75rem;"></i> <?= e($cat['name']) ?></span>
                <span class="badge rounded-pill" style="background:#E2E8F0;color:#334155;font-weight:700;"><?= $cat['product_count'] ?></span>
              </a>
              <?php endforeach; ?>
            </div>
          </div>
          
          <!-- Brands -->
          <div class="filter-group mb-3">
            <label><?= __('shop.brands') ?></label>
            <div class="list-group list-group-flush">
              <a href="<?= BASE_URL ?>/shop.php<?= $categoryFilter ? '?category='.$categoryFilter : '' ?>" 
                 class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-0 px-2 py-2 rounded-2 <?= !$brandFilter ? 'fw-bold text-emerald' : 'text-dark' ?>" 
                 style="background: <?= !$brandFilter ? 'rgba(16,185,129,0.08)' : 'transparent' ?>; font-size: 0.92rem;">
                <span><i class="bi bi-check2-all me-2"></i> <?= __('shop.all_brands') ?></span>
              </a>
              <?php foreach ($brands as $brand): ?>
              <a href="<?= BASE_URL ?>/shop.php?brand=<?= $brand['id'] ?><?= $categoryFilter ? '&category='.$categoryFilter : '' ?>" 
                 class="list-group-item list-group-item-action d-flex justify-content-between align-items-center border-0 px-2 py-2 rounded-2 <?= $brandFilter == $brand['id'] ? 'fw-bold text-emerald' : 'text-dark' ?>" 
                 style="background: <?= $brandFilter == $brand['id'] ? 'rgba(16,185,129,0.08)' : 'transparent' ?>; font-size: 0.92rem;">
                <span><i class="bi bi-patch-check me-1" style="color:var(--primary);"></i> <?= e($brand['name']) ?></span>
                <span class="badge rounded-pill" style="background:#E2E8F0;color:#334155;font-weight:700;"><?= $brand['product_count'] ?></span>
              </a>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Product Grid -->
      <div class="col-lg-9">
        
        <!-- Toolbar -->
        <div class="shop-toolbar p-3 rounded-3" style="background: #FFFFFF; border: 1px solid var(--border-color); box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
          <span class="shop-result-count">
            <?= __('shop.showing') ?> <strong class="text-dark"><?= count($products) ?></strong> <?= __('shop.of') ?> <strong class="text-dark"><?= $totalProducts ?></strong> <?= __('shop.items') ?>
            <?php if ($searchQuery): ?> <?= __('shop.for') ?> "<strong class="text-emerald"><?= e($searchQuery) ?></strong>"<?php endif; ?>
          </span>
          
          <div class="d-flex gap-2 align-items-center">
            <label class="me-1" style="font-size:0.85rem;color:var(--text-muted);white-space:nowrap;font-weight:600;"><?= __('shop.sort_by') ?></label>
            <select class="form-select form-select-sm" style="width:auto;border-radius:var(--radius-full);font-weight:600;" onchange="window.location.href=this.value">
              <?php
              $baseUrl = BASE_URL . '/shop.php?';
              $filterParams = [];
              if ($categoryFilter) $filterParams[] = "category=$categoryFilter";
              if ($brandFilter) $filterParams[] = "brand=$brandFilter";
              if ($searchQuery) $filterParams[] = "q=" . urlencode($searchQuery);
              $filterStr = implode('&', $filterParams);
              $sortBase = $filterStr ? $baseUrl . $filterStr . '&sort=' : $baseUrl . 'sort=';
              ?>
              <option value="<?= $sortBase ?>newest" <?= $sortBy === 'newest' ? 'selected' : '' ?>><?= __('shop.sort_newest') ?></option>
              <option value="<?= $sortBase ?>price_asc" <?= $sortBy === 'price_asc' ? 'selected' : '' ?>><?= __('shop.sort_price_low') ?></option>
              <option value="<?= $sortBase ?>price_desc" <?= $sortBy === 'price_desc' ? 'selected' : '' ?>><?= __('shop.sort_price_high') ?></option>
              <option value="<?= $sortBase ?>name_asc" <?= $sortBy === 'name_asc' ? 'selected' : '' ?>><?= __('shop.sort_name_asc') ?></option>
              <option value="<?= $sortBase ?>popular" <?= $sortBy === 'popular' ? 'selected' : '' ?>><?= __('shop.sort_popular') ?></option>
            </select>
          </div>
        </div>
        
        <!-- Products Grid -->
        <?php if (!empty($products)): ?>
        <div class="row g-4 mt-1">
          <?php foreach ($products as $i => $product): ?>
          <div class="col-lg-4 col-md-6">
            <div class="product-card fade-in animate-delay-<?= ($i % 3) + 1 ?>">
              <div class="product-image">
                <?php if ($product['sale_price']): ?>
                  <span class="product-badge"><?= __('shop.sale') ?></span>
                <?php elseif ($product['stock_qty'] <= 0): ?>
                  <span class="product-badge" style="background:#64748B;"><?= __('shop.out_of_stock') ?></span>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>/product.php?id=<?= $product['id'] ?>" class="d-flex align-items-center justify-content-center w-100 h-100">
                  <?php if ($product['image'] && file_exists(UPLOADS_PATH . $product['image'])): ?>
                    <img src="<?= UPLOADS_URL ?>/<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>" style="width:100%; height:200px; object-fit:contain; padding:0.75rem;">
                  <?php else: ?>
                    <div style="width:100%;height:180px;display:flex;align-items:center;justify-content:center;">
                      <i class="bi bi-router" style="font-size:3.5rem;color:var(--primary);opacity:0.35;"></i>
                    </div>
                  <?php endif; ?>
                </a>
              </div>
              <div class="product-body">
                <span class="product-brand"><?= e($product['brand_name'] ?? 'TEPTENG') ?></span>
                <h5 class="product-name">
                  <a href="<?= BASE_URL ?>/product.php?id=<?= $product['id'] ?>"><?= e($product['name']) ?></a>
                </h5>
                <p class="product-desc"><?= e(truncate($product['short_description'] ?? '', 80)) ?></p>
                <div class="product-footer">
                  <span class="product-price">
                    <?= formatPrice($product['sale_price'] ?: $product['price']) ?>
                    <?php if ($product['sale_price']): ?>
                      <span class="old-price"><?= formatPrice($product['price']) ?></span>
                    <?php endif; ?>
                  </span>
                  <a href="<?= BASE_URL ?>/product.php?id=<?= $product['id'] ?>" class="btn btn-view">
                    <?= __('btn.view') ?> <i class="bi bi-arrow-right"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        
        <!-- Pagination -->
        <?php if ($pagination['total_pages'] > 1): ?>
        <nav class="mt-5">
          <ul class="pagination justify-content-center">
            <li class="page-item <?= !$pagination['has_prev'] ? 'disabled' : '' ?>">
              <a class="page-link rounded-circle mx-1 d-flex align-items-center justify-content-center" style="width:40px;height:40px;" href="<?= BASE_URL ?>/shop.php?page=<?= $page - 1 ?><?= $categoryFilter ? '&category='.$categoryFilter : '' ?><?= $brandFilter ? '&brand='.$brandFilter : '' ?><?= $searchQuery ? '&q='.urlencode($searchQuery) : '' ?>">
                <i class="bi bi-chevron-left"></i>
              </a>
            </li>
            <?php for ($p = 1; $p <= $pagination['total_pages']; $p++): ?>
            <li class="page-item <?= $p === $page ? 'active' : '' ?>">
              <a class="page-link rounded-circle mx-1 d-flex align-items-center justify-content-center" style="width:40px;height:40px; <?= $p === $page ? 'background:linear-gradient(135deg,var(--primary-light),var(--teal-cyan));border-color:transparent;color:white;box-shadow:0 4px 12px var(--primary-glow);' : '' ?>" href="<?= BASE_URL ?>/shop.php?page=<?= $p ?><?= $categoryFilter ? '&category='.$categoryFilter : '' ?><?= $brandFilter ? '&brand='.$brandFilter : '' ?><?= $searchQuery ? '&q='.urlencode($searchQuery) : '' ?>">
                <?= $p ?>
              </a>
            </li>
            <?php endfor; ?>
            <li class="page-item <?= !$pagination['has_next'] ? 'disabled' : '' ?>">
              <a class="page-link rounded-circle mx-1 d-flex align-items-center justify-content-center" style="width:40px;height:40px;" href="<?= BASE_URL ?>/shop.php?page=<?= $page + 1 ?><?= $categoryFilter ? '&category='.$categoryFilter : '' ?><?= $brandFilter ? '&brand='.$brandFilter : '' ?><?= $searchQuery ? '&q='.urlencode($searchQuery) : '' ?>">
                <i class="bi bi-chevron-right"></i>
              </a>
            </li>
          </ul>
        </nav>
        <?php endif; ?>
        
        <?php else: ?>
        <!-- No products found -->
        <div class="text-center py-5">
          <div style="width:90px;height:90px;border-radius:50%;background:rgba(16,185,129,0.1);display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem auto;">
            <i class="bi bi-search" style="font-size:2.5rem;color:var(--primary);"></i>
          </div>
          <h4 class="mt-3" style="font-weight: 700;"><?= __('shop.no_matches') ?></h4>
          <p class="text-muted mb-4"><?= __('shop.try_clearing') ?></p>
          <a href="<?= BASE_URL ?>/shop.php" class="btn btn-primary-tepteng">
            <i class="bi bi-arrow-left"></i> <?= __('shop.view_all_equipment') ?>
          </a>
        </div>
        <?php endif; ?>
        
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

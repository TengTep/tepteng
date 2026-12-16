<?php
/**
 * TEPTENG IT Solutions — Product Detail Page
 * 3D Cyber-Glass Design with Multi-Photo Interactive Gallery & AJAX Cart
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/auth.php';

$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$productId) {
    header('Location: ' . BASE_URL . '/shop.php');
    exit;
}

// Fetch product with brand and category
try {
    $product = dbQueryOne("
        SELECT p.*, b.name as brand_name, b.slug as brand_slug, c.name as category_name, c.slug as category_slug
        FROM products p
        LEFT JOIN brands b ON p.brand_id = b.id
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.id = ? AND p.status = 'active'
    ", [$productId]);
} catch (Exception $e) {
    $product = null;
}

if (!$product) {
    header('Location: ' . BASE_URL . '/shop.php');
    exit;
}

// Increment views
try {
    dbExecute("UPDATE products SET views = views + 1 WHERE id = ?", [$productId]);
} catch (Exception $e) {}

// Parse all photos (primary cover photo + multiple gallery photos)
$allPhotos = [];
if (!empty($product['image']) && file_exists(UPLOADS_PATH . $product['image'])) {
    $allPhotos[] = $product['image'];
}

$galleryImages = [];
if (!empty($product['gallery'])) {
    $decoded = json_decode($product['gallery'], true);
    if (is_array($decoded)) {
        $galleryImages = $decoded;
    } elseif (is_string($product['gallery'])) {
        $galleryImages = array_filter(array_map('trim', explode(',', $product['gallery'])));
    }
}

foreach ($galleryImages as $gImg) {
    if (!empty($gImg) && file_exists(UPLOADS_PATH . $gImg) && !in_array($gImg, $allPhotos)) {
        $allPhotos[] = $gImg;
    }
}

// If no uploaded photos, fallback empty array
$primaryPhotoUrl = !empty($allPhotos) ? UPLOADS_URL . '/' . e($allPhotos[0]) : '';

// Pricing
$activePrice = $product['sale_price'] ?: $product['price'];
$hasDiscount = !empty($product['sale_price']) && $product['sale_price'] < $product['price'];
$discountPercent = $hasDiscount ? round((1 - ($product['sale_price'] / $product['price'])) * 100) : 0;
$rielApprox = number_format(round($activePrice * 4100, -2)) . ' KHR';

// Fetch related products
try {
    $relatedProducts = dbQuery("
        SELECT p.*, b.name as brand_name
        FROM products p
        LEFT JOIN brands b ON p.brand_id = b.id
        WHERE p.category_id = ? AND p.id != ? AND p.status = 'active'
        ORDER BY RAND()
        LIMIT 4
    ", [$product['category_id'], $productId]);
} catch (Exception $e) {
    $relatedProducts = [];
}

// Fetch reviews
try {
    $reviews = dbQuery("
        SELECT r.*, u.name as user_name
        FROM reviews r
        LEFT JOIN users u ON r.user_id = u.id
        WHERE r.product_id = ? AND r.is_approved = 1
        ORDER BY r.created_at DESC
        LIMIT 10
    ", [$productId]);
    $avgRating = dbQueryOne("SELECT AVG(rating) as avg_rating, COUNT(*) as total FROM reviews WHERE product_id = ? AND is_approved = 1", [$productId]);
} catch (Exception $e) {
    $reviews = [];
    $avgRating = ['avg_rating' => 0, 'total' => 0];
}

$currentPage = 'shop';
$pageTitle = $product['name'];
$pageDescription = $product['short_description'] ?? truncate($product['description'] ?? '', 160);
if (!empty($allPhotos)) {
    $pageImage = SITE_URL . '/assets/uploads/' . $allPhotos[0];
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- Breadcrumb Navigation Bar -->
<section class="page-header" style="padding: 70px 0 25px; position:relative; overflow:hidden;">
  <div class="container position-relative" style="z-index:2;">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/"><i class="bi bi-house-door-fill me-1"></i> <?= __('nav.home') ?></a></li>
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/shop.php"><?= __('nav.shop') ?></a></li>
        <?php if ($product['category_name']): ?>
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/shop.php?category=<?= $product['category_id'] ?>"><?= e($product['category_name']) ?></a></li>
        <?php endif; ?>
        <li class="breadcrumb-item active"><?= e(truncate($product['name'], 40)) ?></li>
      </ol>
    </nav>
  </div>
</section>

<!-- Product Detail Core Section -->
<section class="section-padding" style="padding-top: 35px; background: var(--bg-body);">
  <div class="container">
    <div class="row g-5">
      
      <!-- ====================================================================
           Left Column: 3D Interactive Multi-Photo Gallery Stage
           ==================================================================== -->
      <div class="col-lg-6">
        <div class="product-3d-stage fade-in">
          
          <!-- Stage Top Toolbar -->
          <div class="product-stage-top-bar">
            <span class="product-stage-genuine-badge">
              <i class="bi bi-patch-check-fill"></i> <?= __('product.genuine_badge') ?>
            </span>
            <div class="d-flex align-items-center gap-2">
              <button type="button" class="product-stage-tool" id="btnShareProduct" title="Copy Product Link">
                <i class="bi bi-share-fill"></i>
              </button>
              <?php if (!empty($allPhotos)): ?>
              <button type="button" class="product-stage-tool" id="btnOpenImgModal" title="Fullscreen High-Resolution View" data-bs-toggle="modal" data-bs-target="#productImgModal">
                <i class="bi bi-arrows-fullscreen"></i>
              </button>
              <?php endif; ?>
            </div>
          </div>

          <!-- Main Stage Image (Contain Fit, No Cropping!) -->
          <div class="product-main-img-wrap" id="mainImgWrap" data-bs-toggle="modal" data-bs-target="#productImgModal">
            <?php if (!empty($allPhotos)): ?>
              <img src="<?= $primaryPhotoUrl ?>" alt="<?= e($product['name']) ?>" id="productActiveImg" class="product-main-img" loading="eager">
            <?php else: ?>
              <div class="d-flex flex-column align-items-center justify-content-center text-center p-4">
                <i class="bi bi-box-seam text-emerald" style="font-size: 5rem; opacity: 0.5;"></i>
                <h6 class="mt-3 text-muted">No Product Image Available</h6>
              </div>
            <?php endif; ?>
          </div>

          <!-- Multi-Photo Thumbnail Strip -->
          <?php if (count($allPhotos) > 1): ?>
          <div class="mt-3">
            <div class="d-flex align-items-center justify-content-between mb-2 px-1">
              <span class="fw-bold small text-muted text-uppercase" style="letter-spacing:0.04em;">
                <i class="bi bi-images me-1 text-emerald"></i> Available Photo Angles (<?= count($allPhotos) ?>)
              </span>
              <small class="text-muted"><i class="bi bi-hand-index-thumb me-1"></i> Click to switch</small>
            </div>
            
            <div class="product-thumb-strip" id="productThumbStrip">
              <?php foreach ($allPhotos as $idx => $photo): 
                $thumbUrl = UPLOADS_URL . '/' . e($photo);
              ?>
              <div class="product-thumb-item <?= $idx === 0 ? 'active' : '' ?>" 
                   data-img="<?= $thumbUrl ?>" 
                   data-idx="<?= $idx ?>"
                   title="View angle <?= $idx + 1 ?>">
                <img src="<?= $thumbUrl ?>" alt="<?= e($product['name']) ?> thumbnail <?= $idx + 1 ?>">
              </div>
              <?php endforeach; ?>
            </div>
          </div>
          <?php endif; ?>

        </div>
      </div>
      
      <!-- ====================================================================
           Right Column: Product Info, 3D Pricing & Interactive Purchase Actions
           ==================================================================== -->
      <div class="col-lg-6">
        <div class="product-3d-info-card slide-right">
          
          <!-- Brand Badge -->
          <?php if ($product['brand_name']): ?>
            <a href="<?= BASE_URL ?>/shop.php?brand=<?= $product['brand_id'] ?>" class="product-brand-chip">
              <i class="bi bi-shield-shaded"></i> <?= e($product['brand_name']) ?>
            </a>
          <?php else: ?>
            <span class="product-brand-chip">
              <i class="bi bi-cpu-fill"></i> Enterprise Hardware
            </span>
          <?php endif; ?>
          
          <!-- Product Title -->
          <h1 class="product-3d-title"><?= e($product['name']) ?></h1>
          
          <!-- Metadata Badges -->
          <div class="product-badge-strip">
            <?php if ($product['sku']): ?>
              <span class="product-sku-badge">
                <i class="bi bi-upc-scan me-1"></i> SKU: <?= e($product['sku']) ?>
              </span>
            <?php endif; ?>

            <?php if ($product['category_name']): ?>
              <a href="<?= BASE_URL ?>/shop.php?category=<?= $product['category_id'] ?>" class="product-cat-chip">
                <i class="bi bi-folder2-open me-1"></i> <?= e($product['category_name']) ?>
              </a>
            <?php endif; ?>

            <span class="stock-pulse-badge">
              <span class="badge-pulse"></span>
              <?= $product['stock_qty'] > 0 ? __('shop.in_stock') . ' (' . $product['stock_qty'] . ' ' . __('product.units') . ')' : __('shop.out_of_stock') ?>
            </span>
          </div>
          
          <!-- Ratings Summary -->
          <?php if ($avgRating['total'] > 0): ?>
          <div class="d-flex align-items-center gap-2 mb-3">
            <div class="testimonial-stars" style="margin-bottom:0;">
              <?php for ($s = 1; $s <= 5; $s++): ?>
                <i class="bi <?= $s <= round($avgRating['avg_rating']) ? 'bi-star-fill' : 'bi-star' ?>" style="color:#F59E0B;font-size:0.95rem;"></i>
              <?php endfor; ?>
            </div>
            <strong style="font-size:0.92rem;color:var(--text-dark);"><?= number_format($avgRating['avg_rating'], 1) ?></strong>
            <span style="color:var(--text-muted);font-size:0.88rem;">(<?= $avgRating['total'] ?> <?= __('product.reviews') ?>)</span>
          </div>
          <?php endif; ?>
          
          <!-- 3D Pricing Card -->
          <div class="price-card-3d">
            <div>
              <div class="d-flex align-items-baseline gap-2">
                <span class="price-main-val">
                  <?= formatPrice($activePrice) ?>
                </span>
                <?php if ($hasDiscount): ?>
                  <span style="font-size:1.15rem;color:#94A3B8;text-decoration:line-through;font-weight:600;">
                    <?= formatPrice($product['price']) ?>
                  </span>
                  <span class="badge bg-danger rounded-pill px-2 py-1" style="font-size:0.75rem;font-weight:800;">
                    <?= __('product.save') ?> <?= $discountPercent ?>%
                  </span>
                <?php endif; ?>
              </div>
              <span class="price-riel-val">
                <i class="bi bi-cash-stack me-1 text-emerald"></i> <?= __('product.approx') ?> <?= $rielApprox ?> (<?= __('product.excl_tax') ?>)
              </span>
            </div>

            <div class="price-guarantee-pill">
              <i class="bi bi-shield-check-fill text-emerald"></i> <?= __('product.warranty_pill') ?>
            </div>
          </div>
          
          <!-- Short Description -->
          <?php if ($product['short_description']): ?>
          <p style="font-size:1.02rem;color:var(--text-body);line-height:1.75;margin-bottom:1.5rem;">
            <?= e($product['short_description']) ?>
          </p>
          <?php endif; ?>
          
          <!-- Direct Contact & Order Actions -->
          <?php
            $telegramUrl = getSetting('site_telegram', 'https://t.me/tepteng');
            $sitePhone = getSetting('site_phone', '+855 12 369 115');
            $telHref = preg_replace('/\s+/', '', $sitePhone);
          ?>
          <div class="purchase-action-group">

            <!-- Contact via Telegram -->
            <a href="<?= e($telegramUrl) ?>" target="_blank" class="btn-add-cart-3d text-decoration-none" style="background: linear-gradient(135deg, #0088cc, #00a8e8);">
              <i class="bi bi-telegram"></i>
              <span><?= __('product.order_telegram') ?></span>
            </a>

            <!-- Direct Call to Order -->
            <a href="tel:<?= e($telHref) ?>" class="btn-call-order text-decoration-none" title="<?= e(__('product.call')) ?>">
              <i class="bi bi-telephone-fill"></i> <?= __('product.call') ?> <?= e($sitePhone) ?>
            </a>

          </div>
          
          <!-- Trust & Service Guarantees Grid -->
          <div class="trust-feature-grid">
            <div class="trust-feature-card">
              <div class="trust-feature-icon">
                <i class="bi bi-shield-lock-fill"></i>
              </div>
              <div class="trust-feature-text">
                <h6><?= __('product.trust_genuine') ?></h6>
                <small><?= __('product.trust_genuine_sub') ?></small>
              </div>
            </div>

            <div class="trust-feature-card">
              <div class="trust-feature-icon">
                <i class="bi bi-truck"></i>
              </div>
              <div class="trust-feature-text">
                <h6><?= __('product.trust_shipping') ?></h6>
                <small><?= __('product.trust_shipping_sub') ?></small>
              </div>
            </div>

            <div class="trust-feature-card">
              <div class="trust-feature-icon">
                <i class="bi bi-tools"></i>
              </div>
              <div class="trust-feature-text">
                <h6><?= __('product.trust_support') ?></h6>
                <small><?= __('product.trust_support_sub') ?></small>
              </div>
            </div>

            <div class="trust-feature-card">
              <div class="trust-feature-icon">
                <i class="bi bi-award-fill"></i>
              </div>
              <div class="trust-feature-text">
                <h6><?= __('product.trust_install') ?></h6>
                <small><?= __('product.trust_install_sub') ?></small>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
    
    <!-- ====================================================================
         3D Tabbed Information Section (Description, Specs, Reviews, Warranty)
         ==================================================================== -->
    <div class="row mt-5 pt-3">
      <div class="col-12">
        
        <div class="product-3d-tabs-nav" id="productTabs" role="tablist">
          <button class="product-3d-tab-btn active" id="desc-tab" data-bs-toggle="tab" data-bs-target="#descPanel" type="button" role="tab">
            <i class="bi bi-file-text-fill"></i> <?= __('product.tab_overview') ?>
          </button>
          <button class="product-3d-tab-btn" id="specs-tab" data-bs-toggle="tab" data-bs-target="#specsPanel" type="button" role="tab">
            <i class="bi bi-sliders"></i> <?= __('product.tab_specs') ?>
          </button>
          <button class="product-3d-tab-btn" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviewsPanel" type="button" role="tab">
            <i class="bi bi-star-fill text-warning"></i> <?= __('product.tab_reviews') ?> (<?= $avgRating['total'] ?? 0 ?>)
          </button>
          <button class="product-3d-tab-btn" id="delivery-tab" data-bs-toggle="tab" data-bs-target="#deliveryPanel" type="button" role="tab">
            <i class="bi bi-box-seam-fill"></i> <?= __('product.tab_delivery') ?>
          </button>
        </div>

        <div class="tab-content">
          
          <!-- Tab 1: Detailed Description -->
          <div class="tab-pane fade show active" id="descPanel" role="tabpanel">
            <div class="product-tab-card">
              <h5 class="fw-bold mb-3 text-dark"><?= __('product.overview_title') ?></h5>
              <div style="font-size:1.02rem;line-height:1.85;color:var(--text-body);">
                <?= nl2br(e($product['description'] ?? __('product.no_desc'))) ?>
              </div>
            </div>
          </div>

          <!-- Tab 2: Technical Specifications Table -->
          <div class="tab-pane fade" id="specsPanel" role="tabpanel">
            <div class="product-tab-card">
              <h5 class="fw-bold mb-3 text-dark"><?= __('product.specs_title') ?></h5>
              <table class="spec-table-3d">
                <tbody>
                  <tr>
                    <td><?= __('product.spec_name') ?></td>
                    <td><?= e($product['name']) ?></td>
                  </tr>
                  <tr>
                    <td>Brand / Manufacturer</td>
                    <td><?= e($product['brand_name'] ?? 'TEPTENG Certified') ?></td>
                  </tr>
                  <tr>
                    <td>Category</td>
                    <td><?= e($product['category_name'] ?? 'Networking Equipment') ?></td>
                  </tr>
                  <?php if ($product['sku']): ?>
                  <tr>
                    <td>SKU / Model Number</td>
                    <td><code><?= e($product['sku']) ?></code></td>
                  </tr>
                  <?php endif; ?>
                  <tr>
                    <td>Availability Status</td>
                    <td><?= $product['stock_qty'] > 0 ? 'In Stock (' . $product['stock_qty'] . ' units ready to dispatch)' : 'Backorder Available' ?></td>
                  </tr>
                  <tr>
                    <td>Operating OS / Firmware</td>
                    <td>Enterprise Certified Firmware (RouterOS / UniFi OS / AcuSense)</td>
                  </tr>
                  <tr>
                    <td>Warranty Period</td>
                    <td>1 Year Limited Hardware Replacement Warranty</td>
                  </tr>
                  <tr>
                    <td>Technical Support</td>
                    <td>Free Remote Setup Consultation by TEPTENG Engineers</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Tab 3: Customer Reviews -->
          <div class="tab-pane fade" id="reviewsPanel" role="tabpanel">
            <div class="product-tab-card">
              <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
                <h5 class="fw-bold mb-0 text-dark">Verified Customer Feedback</h5>
                <span class="badge" style="background:rgba(16,185,129,0.15);color:var(--primary);font-size:0.85rem;padding:6px 14px;border-radius:var(--radius-full);">
                  Average Rating: <?= number_format($avgRating['avg_rating'], 1) ?> / 5.0
                </span>
              </div>

              <?php if (!empty($reviews)): ?>
                <?php foreach ($reviews as $review): ?>
                <div class="mb-4 pb-4 border-bottom">
                  <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                      <strong class="text-dark" style="font-size:1.02rem;"><?= e($review['user_name'] ?? $review['reviewer_name'] ?? 'Verified Buyer') ?></strong>
                      <div class="testimonial-stars" style="margin:4px 0;">
                        <?php for ($s = 1; $s <= 5; $s++): ?>
                          <i class="bi <?= $s <= $review['rating'] ? 'bi-star-fill' : 'bi-star' ?>" style="color:#F59E0B;font-size:0.85rem;"></i>
                        <?php endfor; ?>
                      </div>
                    </div>
                    <small class="text-muted"><i class="bi bi-clock me-1"></i> <?= timeAgo($review['created_at']) ?></small>
                  </div>
                  <p style="color:var(--text-body);margin:0;line-height:1.7;"><?= e($review['comment']) ?></p>
                </div>
                <?php endforeach; ?>
              <?php else: ?>
                <div class="text-center py-4 text-muted">
                  <i class="bi bi-chat-heart" style="font-size:3rem;color:var(--primary);opacity:0.4;"></i>
                  <p class="mt-2 mb-0">No customer reviews yet. Be the first to try this product and share your feedback!</p>
                </div>
              <?php endif; ?>
            </div>
          </div>

          <!-- Tab 4: Delivery & Warranty Policy -->
          <div class="tab-pane fade" id="deliveryPanel" role="tabpanel">
            <div class="product-tab-card">
              <h5 class="fw-bold mb-3 text-dark">Delivery & Warranty Details</h5>
              <div class="row g-4">
                <div class="col-md-6">
                  <div class="p-3 rounded-3" style="background:#F8FAFC;border:1px solid #E2E8F0;">
                    <h6 class="fw-bold text-dark"><i class="bi bi-truck text-emerald me-2"></i> Express Delivery Services</h6>
                    <ul class="mb-0 ps-3 small text-muted" style="line-height:1.8;">
                      <li>Same-day delivery available within Phnom Penh city limits.</li>
                      <li>Provincial shipping via trusted logistics (Virak Buntham, Capitol, J&T).</li>
                      <li>Secure anti-static packaging for all delicate electronic components.</li>
                    </ul>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="p-3 rounded-3" style="background:#F8FAFC;border:1px solid #E2E8F0;">
                    <h6 class="fw-bold text-dark"><i class="bi bi-shield-check text-emerald me-2"></i> Warranty Terms</h6>
                    <ul class="mb-0 ps-3 small text-muted" style="line-height:1.8;">
                      <li>1-year official hardware warranty against factory defects.</li>
                      <li>Free replacement within 7 days if defective out-of-the-box.</li>
                      <li>Physical damage, water damage, or electrical lightning strikes not covered.</li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
    
    <!-- ====================================================================
         Related Products Showcase
         ==================================================================== -->
    <?php if (!empty($relatedProducts)): ?>
    <div class="mt-5 pt-4">
      <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
          <span class="fw-bold text-emerald small text-uppercase" style="letter-spacing:1px;">Complete Your Setup</span>
          <h3 class="mb-0 fw-bold">Related Hardware & Accessories</h3>
        </div>
        <a href="<?= BASE_URL ?>/shop.php?category=<?= $product['category_id'] ?>" class="btn btn-sm btn-outline-tepteng">
          View All <i class="bi bi-arrow-right ms-1"></i>
        </a>
      </div>
      
      <div class="row g-4">
        <?php foreach ($relatedProducts as $rp): 
          $rpPrice = $rp['sale_price'] ?: $rp['price'];
          $rpHasImage = (!empty($rp['image']) && file_exists(UPLOADS_PATH . $rp['image']));
        ?>
        <div class="col-lg-3 col-md-6">
          <div class="product-card fade-in" style="height:100%;display:flex;flex-direction:column;border-radius:20px;overflow:hidden;border:1px solid rgba(226,232,240,0.9);box-shadow:0 4px 15px rgba(0,0,0,0.03);">
            <div class="product-image" style="height:200px;background:#F8FAFC;display:flex;align-items:center;justify-content:center;padding:1.5rem;position:relative;">
              <?php if ($rpHasImage): ?>
                <img src="<?= UPLOADS_URL ?>/<?= e($rp['image']) ?>" alt="<?= e($rp['name']) ?>" style="max-height:100%;max-width:100%;object-fit:contain;">
              <?php else: ?>
                <i class="bi bi-box-seam" style="font-size:3.5rem;color:var(--primary);opacity:0.35;"></i>
              <?php endif; ?>
              <?php if ($rp['brand_name']): ?>
              <span class="position-absolute top-0 start-0 m-2 badge" style="background:rgba(15,23,42,0.85);color:#A7F3D0;font-size:0.7rem;backdrop-filter:blur(4px);">
                <?= e($rp['brand_name']) ?>
              </span>
              <?php endif; ?>
            </div>
            <div class="product-body" style="padding:1.5rem;flex:1;display:flex;flex-direction:column;">
              <span class="product-brand" style="color:var(--teal);font-size:0.78rem;font-weight:700;text-transform:uppercase;"><?= e($rp['brand_name'] ?? 'Hardware') ?></span>
              <h5 class="product-name" style="font-size:1.05rem;font-weight:800;margin:0.4rem 0 0.8rem;line-height:1.4;">
                <a href="<?= BASE_URL ?>/product.php?id=<?= $rp['id'] ?>" style="color:var(--text-dark);text-decoration:none;">
                  <?= e(truncate($rp['name'], 45)) ?>
                </a>
              </h5>
              <div class="product-footer mt-auto pt-3 border-top d-flex align-items-center justify-content-between">
                <span class="product-price fw-bold text-emerald" style="font-size:1.2rem;"><?= formatPrice($rpPrice) ?></span>
                <a href="<?= BASE_URL ?>/product.php?id=<?= $rp['id'] ?>" class="btn btn-sm btn-primary-tepteng" style="padding:5px 14px;">
                  View <i class="bi bi-arrow-right"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
    
  </div>
</section>

<!-- ==========================================================================
     Full-Resolution Image Lightbox Modal (Zero Cropping!)
     ========================================================================== -->
<div class="modal fade" id="productImgModal" tabindex="-1" aria-labelledby="productImgModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content portfolio-modal-content">
      
      <!-- Modal Header -->
      <div class="portfolio-modal-header">
        <div class="d-flex align-items-center gap-2">
          <span class="portfolio-modal-cat-badge">
            <i class="bi bi-cpu-fill me-1"></i> <?= e($product['brand_name'] ?? 'Hardware') ?>
          </span>
          <span class="text-white fw-bold d-none d-sm-inline" style="font-size:0.95rem;">
            <?= e($product['name']) ?>
          </span>
        </div>
        
        <div class="d-flex align-items-center gap-2">
          <a id="modalDirectLink" href="<?= $primaryPhotoUrl ?>" target="_blank" class="btn-modal-tool" title="Open full raw file in new tab">
            <i class="bi bi-box-arrow-up-right me-1"></i> <?= __('product.full_resolution') ?>
          </a>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" style="filter:invert(1) grayscale(100%) brightness(200%);opacity:0.85;"></button>
        </div>
      </div>

      <!-- Modal Stage -->
      <div class="modal-lightbox-stage" style="min-height:480px;max-height:75vh;background:#060913;">
        <div id="modalBackdropGlow" class="modal-backdrop-ambient" style="background-image: url('<?= $primaryPhotoUrl ?>');"></div>
        <img id="modalPreviewImg" class="modal-full-img" src="<?= $primaryPhotoUrl ?>" alt="<?= e($product['name']) ?>">
      </div>

      <!-- Modal Footer with Thumbnails Strip -->
      <?php if (count($allPhotos) > 1): ?>
      <div class="p-3 text-center" style="background:#0F172A;border-top:1px solid rgba(255,255,255,0.08);">
        <div class="d-flex align-items-center justify-content-center gap-2 flex-wrap">
          <?php foreach ($allPhotos as $mIdx => $mPhoto): 
            $mUrl = UPLOADS_URL . '/' . e($mPhoto);
          ?>
          <div class="modal-thumb-switch <?= $mIdx === 0 ? 'active-modal-thumb' : '' ?>" 
               data-img="<?= $mUrl ?>" 
               data-idx="<?= $mIdx ?>"
               style="width:55px;height:55px;border-radius:10px;background:#1E293B;border:2px solid <?= $mIdx === 0 ? 'var(--primary)' : 'rgba(255,255,255,0.15)' ?>;padding:4px;cursor:pointer;">
            <img src="<?= $mUrl ?>" style="width:100%;height:100%;object-fit:contain;" alt="Angle <?= $mIdx + 1 ?>">
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>

    </div>
  </div>
</div>

<!-- Dynamic Multi-Photo Gallery & AJAX Add to Cart Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  const activeImg = document.getElementById('productActiveImg');
  const modalPreviewImg = document.getElementById('modalPreviewImg');
  const modalBackdropGlow = document.getElementById('modalBackdropGlow');
  const modalDirectLink = document.getElementById('modalDirectLink');
  const thumbItems = document.querySelectorAll('.product-thumb-item');
  const modalThumbs = document.querySelectorAll('.modal-thumb-switch');
  
  // Switch main image helper
  function switchActivePhoto(imgUrl, idx) {
    if (!activeImg) return;
    
    // Smooth fade transition
    activeImg.style.opacity = '0.3';
    activeImg.style.transform = 'scale(0.96)';
    
    setTimeout(function() {
      activeImg.src = imgUrl;
      activeImg.style.opacity = '1';
      activeImg.style.transform = 'scale(1)';
      
      if (modalPreviewImg) modalPreviewImg.src = imgUrl;
      if (modalBackdropGlow) modalBackdropGlow.style.backgroundImage = 'url("' + imgUrl + '")';
      if (modalDirectLink) modalDirectLink.href = imgUrl;
    }, 150);

    // Update active thumbnail borders
    thumbItems.forEach(t => t.classList.toggle('active', t.dataset.idx == idx));
    modalThumbs.forEach(m => {
      if (m.dataset.idx == idx) {
        m.style.borderColor = 'var(--primary)';
      } else {
        m.style.borderColor = 'rgba(255,255,255,0.15)';
      }
    });
  }

  // Thumbnails event listeners
  thumbItems.forEach(thumb => {
    thumb.addEventListener('click', function() {
      switchActivePhoto(this.dataset.img, this.dataset.idx);
    });
    thumb.addEventListener('mouseenter', function() {
      switchActivePhoto(this.dataset.img, this.dataset.idx);
    });
  });

  modalThumbs.forEach(thumb => {
    thumb.addEventListener('click', function() {
      switchActivePhoto(this.dataset.img, this.dataset.idx);
    });
  });

  // Share Product Link
  const btnShare = document.getElementById('btnShareProduct');
  if (btnShare) {
    btnShare.addEventListener('click', function() {
      if (navigator.clipboard) {
        navigator.clipboard.writeText(window.location.href).then(function() {
          btnShare.innerHTML = '<i class="bi bi-check-lg text-success"></i>';
          setTimeout(function() {
            btnShare.innerHTML = '<i class="bi bi-share-fill"></i>';
          }, 2000);
        });
      }
    });
  }

});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

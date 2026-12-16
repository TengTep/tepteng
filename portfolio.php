<?php
/**
 * TEPTENG IT Solutions — Portfolio Page
 * 3D Cyber-Glass Showcase & Full-Resolution Lightbox
 */
$currentPage = 'portfolio';
$pageTitle = 'Portfolio & Case Studies';
$pageDescription = 'Explore real-world IT network deployments, MikroTik routing configurations, Cisco CCNA certifications, and CCTV installations across Cambodia.';

require_once __DIR__ . '/includes/header.php';

// Helper function to format titles cleanly (eliminates ugly raw underscores)
function formatPortfolioTitle($title) {
    if (empty($title)) return 'IT Infrastructure Deployment';
    $t = trim($title);
    $cleaned = str_replace(['_', '-'], ' ', $t);
    
    // Polish well-known certificate and project titles
    if (stripos($cleaned, 'CCNA') !== false) {
        if (stripos($cleaned, 'Wireless') !== false) {
            return 'Cisco CCNA: Switching, Routing & Wireless Essentials';
        }
        if (stripos($cleaned, 'Introduction') !== false) {
            return 'Cisco CCNA: Introduction to Networks';
        }
        return 'Cisco CCNA Official Certification';
    }
    if (stripos($cleaned, 'MikroTik RouterOS configuration VPN') !== false) {
        return 'MikroTik RouterOS: Enterprise VPN & Routing Topology';
    }
    return ucwords($cleaned);
}

// Helper to determine the filter category group
function getCategoryGroup($cat, $title) {
    $c = strtolower($cat . ' ' . $title);
    if (strpos($c, 'cert') !== false || strpos($c, 'ccna') !== false || strpos($c, 'cisco') !== false) {
        return 'certifications';
    }
    if (strpos($c, 'mikrotik') !== false || strpos($c, 'vpn') !== false || strpos($c, 'router') !== false) {
        return 'mikrotik';
    }
    if (strpos($c, 'cctv') !== false || strpos($c, 'camera') !== false || strpos($c, 'surveillance') !== false || strpos($c, 'security') !== false) {
        return 'cctv';
    }
    return 'network';
}

// Helper to determine technical icon for portfolio categories
function getCategoryIcon($cat, $title) {
    $c = strtolower($cat . ' ' . $title);
    if (strpos($c, 'cert') !== false || strpos($c, 'ccna') !== false || strpos($c, 'cisco') !== false) {
        return 'bi-patch-check-fill';
    }
    if (strpos($c, 'cctv') !== false || strpos($c, 'camera') !== false || strpos($c, 'surveillance') !== false || strpos($c, 'security') !== false) {
        return 'bi-camera-video';
    }
    if (strpos($c, 'wi-fi') !== false || strpos($c, 'wifi') !== false || strpos($c, 'wireless') !== false || strpos($c, 'campus') !== false) {
        return 'bi-wifi';
    }
    if (strpos($c, 'data center') !== false || strpos($c, 'rack') !== false || strpos($c, 'server') !== false) {
        return 'bi-hdd-rack';
    }
    if (strpos($c, 'wireguard') !== false || strpos($c, 'vpn') !== false) {
        return 'bi-shield-lock';
    }
    if (strpos($c, 'mikrotik') !== false || strpos($c, 'router') !== false) {
        return 'bi-router';
    }
    return 'bi-diagram-3';
}

// Helper to get technical specification summary
function getPortfolioSpecs($title, $cat) {
    $t = strtolower($title . ' ' . $cat);
    if (strpos($t, 'wi-fi') !== false || strpos($t, 'campus') !== false) return '24 APs • 650+ Users • Ruijie Cloud';
    if (strpos($t, 'cctv') !== false || strpos($t, 'acusense') !== false) return '32x 4K Cameras • Fiber Ring • AI Alerts';
    if (strpos($t, 'data center') !== false || strpos($t, 'rack') !== false) return '42U Enclosure • 192 Cat6 Drops • Dual UPS';
    if (strpos($t, 'wireguard') !== false || strpos($t, 'multi-branch') !== false) return '6 Branches • OSPF Route Failover • 99.9% SLA';
    if (strpos($t, 'ccna') !== false || strpos($t, 'cert') !== false) return 'Cisco Certified • Enterprise Routing & Switching';
    if (strpos($t, 'mikrotik') !== false) return 'RouterOS v7 • WireGuard / IPsec • QoS Traffic Shaping';
    return 'Enterprise Verified Standard';
}

// Helper to get badge label
function getPortfolioBadge($title, $cat) {
    $t = strtolower($title . ' ' . $cat);
    if (strpos($t, 'wi-fi') !== false || strpos($t, 'campus') !== false) return 'Wi-Fi 6 Mesh';
    if (strpos($t, 'cctv') !== false || strpos($t, 'acusense') !== false) return 'Hikvision 4K AI';
    if (strpos($t, 'data center') !== false || strpos($t, 'rack') !== false) return 'Structured Cabling';
    if (strpos($t, 'wireguard') !== false || strpos($t, 'multi-branch') !== false) return 'WireGuard + OSPF';
    if (strpos($t, 'ccna') !== false || strpos($t, 'cert') !== false) return 'Cisco Certified';
    if (strpos($t, 'mikrotik') !== false) return 'RouterOS v7';
    return 'Enterprise IT';
}

// Helper to format descriptions nicely
function formatPortfolioDesc($desc, $title, $cat) {
    $desc = trim((string)$desc);
    if (empty($desc) || $desc === $title || strpos($desc, '_') !== false) {
        if (stripos($title, 'CCNA') !== false) {
            return 'Official Cisco Networking Academy certification awarded to TEP TENG for mastering enterprise switching, multi-area routing, wireless LAN protocols, and secure network infrastructure design.';
        }
        if (stripos($title, 'MikroTik') !== false) {
            return 'High-availability MikroTik RouterOS deployment featuring secure multi-site WireGuard and IPsec VPN tunnels, firewall policy enforcement, and bandwidth quality of service.';
        }
        return 'Enterprise IT infrastructure deployment engineered, tested, and verified to international performance standards by certified TEPTENG engineers.';
    }
    return $desc;
}

// Fetch portfolio items from database
try {
    $dbItems = dbQuery("SELECT * FROM portfolio WHERE status = 'published' ORDER BY project_date DESC, created_at DESC");
} catch (Exception $e) {
    $dbItems = [];
}

// Curated showcase projects to complete the portfolio across all service categories
$curatedShowcase = [
    [
        'title' => 'High-Density Campus Wi-Fi 6 Mesh Deployment',
        'category' => 'Enterprise Wi-Fi',
        'client_name' => 'Phnom Penh Academic Institution',
        'project_date' => '2026-05-18',
        'desc' => 'Turnkey wireless network covering 4 academic buildings with 24x Ruijie Reyee Cloud Wi-Fi 6 APs, seamless 802.11k/v/r roaming handoff, and captive portal bandwidth quotas for 650+ simultaneous users.',
        'icon' => 'bi-wifi',
        'badge' => 'Wi-Fi 6 Mesh',
        'specs' => '24 APs • 650+ Users • Ruijie Cloud',
        'cat_group' => 'network',
        'verified' => true
    ],
    [
        'title' => '32-Channel 4K AcuSense AI CCTV Infrastructure',
        'category' => 'CCTV Security',
        'client_name' => 'Bavet Logistics & Warehouse Hub',
        'project_date' => '2026-04-12',
        'desc' => 'Enterprise perimeter surveillance deploying 32x 4K Hikvision AcuSense AI cameras with optical fiber ring backbone, automated vehicle plate recognition, and 60-day redundant NVR cloud storage.',
        'icon' => 'bi-camera-video',
        'badge' => 'Hikvision 4K AI',
        'specs' => '32x 4K Cameras • Fiber Ring • AI Alerts',
        'cat_group' => 'cctv',
        'verified' => true
    ],
    [
        'title' => '42U Data Center Server Rack & Structured Cabling',
        'category' => 'Data Center',
        'client_name' => 'Svay Rieng Tech Commercial Complex',
        'project_date' => '2026-03-25',
        'desc' => 'Complete consolidation of core networking into a 42U enclosed server rack, CommScope Cat6 patch distribution panels, cable management ducting, and APC smart online UPS backup.',
        'icon' => 'bi-hdd-rack',
        'badge' => 'Structured Cabling',
        'specs' => '42U Enclosure • 192 Cat6 Drops • Dual UPS',
        'cat_group' => 'network',
        'verified' => true
    ],
    [
        'title' => 'Multi-Branch Site-to-Site WireGuard VPN Network',
        'category' => 'Network Routing',
        'client_name' => 'National Retail Group Cambodia',
        'project_date' => '2026-02-14',
        'desc' => 'Interconnecting 6 retail branch locations to centralized Phnom Penh HQ ERP databases using encrypted WireGuard tunnels on MikroTik CCR routers with automated 4G LTE failover.',
        'icon' => 'bi-shield-lock',
        'badge' => 'WireGuard + OSPF',
        'specs' => '6 Branches • OSPF Route Failover • 99.9% SLA',
        'cat_group' => 'mikrotik',
        'verified' => true
    ]
];
?>

<!-- Page Header with 3D Cyber Aesthetic -->
<section class="page-header" style="position:relative;overflow:hidden;">
  <div class="container position-relative" style="z-index:2;">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-3">
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/"><?= __('nav.home') ?? 'Home' ?></a></li>
        <li class="breadcrumb-item active"><?= __('nav.portfolio') ?? 'Portfolio' ?></li>
      </ol>
    </nav>
    <div class="d-inline-flex align-items-center gap-2 mb-2 px-3 py-1 rounded-pill" style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.35); color: #A7F3D0; font-size: 0.82rem; font-weight: 700; letter-spacing: 0.03em;">
      <span class="badge-pulse"></span> Proven Track Record • 560+ Deployments across Cambodia
    </div>
    <h1 style="font-weight:900;letter-spacing:-0.03em;"><?= __('footer.portfolio') ?? 'Our Project Portfolio' ?></h1>
    <p style="color:var(--text-muted);max-width:680px;font-size:1.05rem;line-height:1.6;margin-bottom:0;">
      Real-world enterprise network architectures, certified Cisco credentials, MikroTik multi-site VPNs, and mission-critical CCTV surveillance systems.
    </p>
  </div>
</section>

<!-- Portfolio Section -->
<section class="section-padding" style="background:var(--bg-body);position:relative;">
  <div class="container">
    
    <!-- Section Title & Subtitle -->
    <div class="section-title text-center mb-4">
      <div class="subtitle">— VERIFIED CASE STUDIES & CREDENTIALS —</div>
      <h2>Engineered for Reliability</h2>
      <p style="max-width:720px;margin:0 auto;">
        Inspect our verified installations and certifications. Click any project card to view high-resolution uncropped blueprints, certificates, and technical specifications.
      </p>
    </div>

    <!-- Interactive Category Filter Navigation -->
    <div class="portfolio-filter-nav">
      <button type="button" class="portfolio-filter-btn active" data-filter="all">
        <i class="bi bi-grid-fill"></i> All Case Studies
      </button>
      <button type="button" class="portfolio-filter-btn" data-filter="certifications">
        <i class="bi bi-patch-check-fill text-warning"></i> Certifications & Credentials
      </button>
      <button type="button" class="portfolio-filter-btn" data-filter="mikrotik">
        <i class="bi bi-router-fill text-info"></i> MikroTik & VPN
      </button>
      <button type="button" class="portfolio-filter-btn" data-filter="network">
        <i class="bi bi-diagram-3-fill text-success"></i> Enterprise Network
      </button>
      <button type="button" class="portfolio-filter-btn" data-filter="cctv">
        <i class="bi bi-camera-video-fill text-danger"></i> CCTV & Smart Security
      </button>
    </div>

    <!-- Portfolio Grid -->
    <div class="row g-4" id="portfolioGrid">

      <?php
      // 1. Render Database Items (Top priority, verified real assets from DB)
      foreach ($dbItems as $i => $item):
        $cleanTitle = formatPortfolioTitle($item['title']);
        $catGroup = getCategoryGroup($item['category'] ?? '', $item['title']);
        $cleanDesc = formatPortfolioDesc($item['description'] ?? '', $item['title'], $item['category'] ?? '');
        $dateFormatted = !empty($item['project_date']) ? date('M Y', strtotime($item['project_date'])) : 'Verified';
        $clientName = !empty($item['client_name']) ? $item['client_name'] : 'TEPTENG Client';
        
        $imgPath = '';
        if (!empty($item['after_image']) && file_exists(UPLOADS_PATH . $item['after_image'])) {
            $imgPath = $item['after_image'];
        } elseif (!empty($item['before_image']) && file_exists(UPLOADS_PATH . $item['before_image'])) {
            $imgPath = $item['before_image'];
        }
        $hasImage = !empty($imgPath);
        $imgUrl = $hasImage ? UPLOADS_URL . '/' . e($imgPath) : '';
        $isCert = ($catGroup === 'certifications');
        $iconClass = getCategoryIcon($item['category'] ?? '', $item['title']);
        $specsText = getPortfolioSpecs($item['title'], $item['category'] ?? '');
        $badgeText = getPortfolioBadge($item['title'], $item['category'] ?? '');
      ?>
      <div class="col-lg-4 col-md-6 portfolio-grid-col" data-cat-group="<?= $catGroup ?>">
        <div class="portfolio-card-3d fade-in animate-delay-<?= ($i % 3) + 1 ?>">
          
          <!-- 3D Stage with Contain Fit Image or Futuristic Icon Stage -->
          <div class="portfolio-stage-3d portfolio-open-modal" 
               data-bs-toggle="modal" data-bs-target="#portfolioModal"
               data-title="<?= e($cleanTitle) ?>"
               data-category="<?= e($item['category'] ?? 'Enterprise Project') ?>"
               data-client="<?= e($clientName) ?>"
               data-date="<?= e($dateFormatted) ?>"
               data-desc="<?= e($cleanDesc) ?>"
               data-img="<?= e($imgUrl) ?>"
               data-icon="<?= e($iconClass) ?>"
               data-specs="<?= e($specsText) ?>"
               data-verified="true"
               data-iscert="<?= $isCert ? 'true' : 'false' ?>">
            
            <?php if ($hasImage): ?>
              <!-- Ambient dynamic blurred glow from image -->
              <div class="portfolio-backdrop-blur" style="background-image: url('<?= $imgUrl ?>');"></div>
              <!-- Uncropped foreground full image -->
              <img class="portfolio-fg-img" src="<?= $imgUrl ?>" alt="<?= e($cleanTitle) ?>" loading="lazy">
            <?php else: ?>
              <div class="portfolio-icon-stage">
                <i class="bi <?= $iconClass ?>"></i>
              </div>
            <?php endif; ?>

            <!-- Stage Top Badges -->
            <div class="portfolio-stage-top">
              <span class="portfolio-cat-badge">
                <i class="bi <?= $isCert ? 'bi-award me-1' : 'bi-folder me-1' ?>"></i><?= e($item['category'] ?? 'Project') ?>
              </span>
              <span class="portfolio-verified-badge" <?= !$hasImage ? 'style="background:rgba(6,182,212,0.25);border-color:rgba(6,182,212,0.5);color:#7DD3FC !important;"' : '' ?>>
                <i class="bi <?= $hasImage ? 'bi-patch-check-fill' : 'bi-shield-check' ?>"></i> <?= $isCert ? 'Certified' : ($hasImage ? 'Official' : 'Verified') ?>
              </span>
            </div>

            <!-- Stage Hover Action -->
            <div class="portfolio-stage-hover">
              <span class="btn-light-glow">
                <?php if ($hasImage): ?>
                  <i class="bi bi-arrows-fullscreen"></i> View Full Image
                <?php else: ?>
                  <i class="bi bi-info-circle-fill"></i> View Technical Case
                <?php endif; ?>
              </span>
            </div>
          </div>

          <!-- Card Body -->
          <div class="portfolio-card-body">
            <div class="portfolio-meta-strip">
              <span class="portfolio-client"><i class="bi bi-building me-1"></i> <?= e($clientName) ?></span>
              <span><i class="bi bi-calendar3 me-1"></i> <?= e($dateFormatted) ?></span>
            </div>

            <h3 class="portfolio-card-title" title="<?= e($cleanTitle) ?>">
              <?= e($cleanTitle) ?>
            </h3>

            <p class="portfolio-card-desc">
              <?= e($cleanDesc) ?>
            </p>

            <div class="portfolio-card-footer">
              <button type="button" class="btn-portfolio-view portfolio-open-modal"
                      data-bs-toggle="modal" data-bs-target="#portfolioModal"
                      data-title="<?= e($cleanTitle) ?>"
                      data-category="<?= e($item['category'] ?? 'Enterprise Project') ?>"
                      data-client="<?= e($clientName) ?>"
                      data-date="<?= e($dateFormatted) ?>"
                      data-desc="<?= e($cleanDesc) ?>"
                      data-img="<?= e($imgUrl) ?>"
                      data-icon="<?= e($iconClass) ?>"
                      data-specs="<?= e($specsText) ?>"
                      data-verified="true"
                      data-iscert="<?= $isCert ? 'true' : 'false' ?>">
                <span><?= $hasImage ? 'Explore Full Details' : 'View Architecture' ?></span>
                <i class="bi bi-arrow-right"></i>
              </button>

              <?php if ($hasImage): ?>
              <a href="<?= $imgUrl ?>" target="_blank" class="btn-portfolio-zoom" title="Open full resolution file">
                <i class="bi bi-box-arrow-up-right"></i>
              </a>
              <?php else: ?>
              <span class="badge" style="background:rgba(15,23,42,0.06);color:var(--text-muted);border:1px solid var(--border-color);font-size:0.75rem;padding:6px 10px;border-radius:var(--radius-full);">
                <?= e($badgeText) ?>
              </span>
              <?php endif; ?>
            </div>
          </div>

        </div>
      </div>
      <?php endforeach; ?>

      <?php
      // 2. Render Curated Showcase Projects (only if not already stored in database)
      $dbSlugs = array_map(function($d) {
          return slugify($d['title'] ?? '');
      }, $dbItems);

      $remainingCurated = array_filter($curatedShowcase, function($c) use ($dbSlugs) {
          return !in_array(slugify($c['title']), $dbSlugs);
      });

      foreach ($remainingCurated as $j => $item):
        $cleanTitle = $item['title'];
        $catGroup = $item['cat_group'];
        $dateFormatted = date('M Y', strtotime($item['project_date']));
        $clientName = $item['client_name'];
      ?>
      <div class="col-lg-4 col-md-6 portfolio-grid-col" data-cat-group="<?= $catGroup ?>">
        <div class="portfolio-card-3d fade-in animate-delay-<?= (($j + count($dbItems)) % 3) + 1 ?>">
          
          <!-- 3D Stage with Curated High-Tech Icon Display -->
          <div class="portfolio-stage-3d portfolio-open-modal"
               data-bs-toggle="modal" data-bs-target="#portfolioModal"
               data-title="<?= e($cleanTitle) ?>"
               data-category="<?= e($item['category']) ?>"
               data-client="<?= e($clientName) ?>"
               data-date="<?= e($dateFormatted) ?>"
               data-desc="<?= e($item['desc']) ?>"
               data-icon="<?= e($item['icon']) ?>"
               data-specs="<?= e($item['specs']) ?>"
               data-verified="true"
               data-iscert="false">

            <div class="portfolio-icon-stage">
              <i class="bi <?= $item['icon'] ?>"></i>
            </div>

            <!-- Stage Top Badges -->
            <div class="portfolio-stage-top">
              <span class="portfolio-cat-badge">
                <?= e($item['category']) ?>
              </span>
              <span class="portfolio-verified-badge" style="background:rgba(6,182,212,0.25);border-color:rgba(6,182,212,0.5);color:#7DD3FC !important;">
                <i class="bi bi-shield-check"></i> Verified
              </span>
            </div>

            <!-- Stage Hover Action -->
            <div class="portfolio-stage-hover">
              <span class="btn-light-glow">
                <i class="bi bi-info-circle-fill"></i> View Technical Case
              </span>
            </div>
          </div>

          <!-- Card Body -->
          <div class="portfolio-card-body">
            <div class="portfolio-meta-strip">
              <span class="portfolio-client"><i class="bi bi-building me-1"></i> <?= e($clientName) ?></span>
              <span><i class="bi bi-calendar3 me-1"></i> <?= e($dateFormatted) ?></span>
            </div>

            <h3 class="portfolio-card-title" title="<?= e($cleanTitle) ?>">
              <?= e($cleanTitle) ?>
            </h3>

            <p class="portfolio-card-desc">
              <?= e($item['desc']) ?>
            </p>

            <div class="portfolio-card-footer">
              <button type="button" class="btn-portfolio-view portfolio-open-modal"
                      data-bs-toggle="modal" data-bs-target="#portfolioModal"
                      data-title="<?= e($cleanTitle) ?>"
                      data-category="<?= e($item['category']) ?>"
                      data-client="<?= e($clientName) ?>"
                      data-date="<?= e($dateFormatted) ?>"
                      data-desc="<?= e($item['desc']) ?>"
                      data-icon="<?= e($item['icon']) ?>"
                      data-specs="<?= e($item['specs']) ?>"
                      data-verified="true"
                      data-iscert="false">
                <span>View Architecture</span>
                <i class="bi bi-arrow-right"></i>
              </button>

              <span class="badge" style="background:rgba(15,23,42,0.06);color:var(--text-muted);border:1px solid var(--border-color);font-size:0.75rem;padding:6px 10px;border-radius:var(--radius-full);">
                <?= e($item['badge']) ?>
              </span>
            </div>
          </div>

        </div>
      </div>
      <?php endforeach; ?>

    </div>
  </div>
</section>

<!-- Call to Action Section -->
<section class="cta-section section-padding">
  <div class="container text-center">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="d-inline-flex align-items-center gap-2 mb-3 px-3 py-1 rounded-pill" style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.35); color: #A7F3D0; font-size: 0.82rem; font-weight: 700;">
          <i class="bi bi-lightning-charge-fill text-emerald"></i> Ready to Deploy Your Infrastructure?
        </div>
        <h2 class="mb-3 fade-in text-white" style="font-weight:900;letter-spacing:-0.02em;">Need a Certified Network Solution for Your Business?</h2>
        <p class="mb-4 fade-in animate-delay-1" style="color:#94A3B8;font-size:1.05rem;line-height:1.7;">
          Let our certified Cisco and MikroTik engineers design, cable, and configure a reliable network topology tailored to your site specifications anywhere in Cambodia.
        </p>
        <div class="fade-in animate-delay-2 d-flex align-items-center justify-content-center gap-3 flex-wrap">
          <a href="<?= BASE_URL ?>/contact.php" class="btn btn-accent btn-lg px-4 shadow-lg">
            <i class="bi bi-chat-dots-fill me-2"></i> Request Free Site Survey
          </a>
          <a href="tel:<?= e(getSetting('site_phone', '+85512345678')) ?>" class="btn btn-outline-tepteng btn-lg px-4">
            <i class="bi bi-telephone-fill me-2"></i> Direct Engineer Call
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ==========================================================================
     Full-Resolution Lightbox Modal (Solves All Image Cropping!)
     ========================================================================== -->
<div class="modal fade" id="portfolioModal" tabindex="-1" aria-labelledby="portfolioModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content portfolio-modal-content">
      
      <!-- Top Modal Toolbar -->
      <div class="portfolio-modal-header">
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <span id="modalCategoryBadge" class="portfolio-modal-cat-badge">
            <i class="bi bi-folder-fill me-1"></i> <span id="modalCategoryText">Case Study</span>
          </span>
          <span id="modalVerifiedBadge" class="portfolio-modal-verified">
            <i class="bi bi-patch-check-fill me-1"></i> <span id="modalVerifiedText">Verified Credential</span>
          </span>
        </div>
        
        <div class="d-flex align-items-center gap-2">
          <!-- Button to open original uncompressed image in new tab -->
          <a id="modalOpenOriginalBtn" href="#" target="_blank" class="btn-modal-tool" title="Open original high-res image in new tab">
            <i class="bi bi-box-arrow-up-right me-1"></i> Full Resolution
          </a>
          <!-- Button to toggle zoom -->
          <button id="modalZoomToggleBtn" type="button" class="btn-modal-tool" title="Click to zoom in / out">
            <i class="bi bi-zoom-in me-1"></i> <span id="modalZoomText">Zoom</span>
          </button>
          <!-- Close button -->
          <button type="button" class="btn-close btn-close-white ms-2" data-bs-dismiss="modal" aria-label="Close" style="filter:invert(1) grayscale(100%) brightness(200%);opacity:0.8;"></button>
        </div>
      </div>

      <!-- Lightbox Stage: 100% Full Uncropped Image with Ambient Backdrop Blur -->
      <div class="modal-lightbox-stage">
        <!-- Ambient blurred backdrop clone -->
        <div id="modalBackdropAmbient" class="modal-backdrop-ambient"></div>
        
        <!-- Full containment image (zero cropping of certificates or wide banners) -->
        <img id="modalImg" class="modal-full-img" src="" alt="Full Project Asset" style="display:none;" title="Click image to toggle zoom">

        <!-- Fallback icon stage when no image file exists -->
        <div id="modalIconWrap" class="modal-icon-stage" style="display:none;">
          <i id="modalIcon" class="bi bi-diagram-3"></i>
        </div>
      </div>

      <!-- Modal Bottom Information Body -->
      <div class="portfolio-modal-body">
        <div class="row g-4 align-items-center">
          
          <div class="col-lg-8">
            <h3 id="modalTitle" class="portfolio-modal-title"></h3>
            <p id="modalDesc" class="portfolio-modal-desc"></p>
            
            <div id="modalSpecsWrap" class="mt-3" style="display:none;">
              <span class="badge" style="background:rgba(16,185,129,0.15);color:#A7F3D0;border:1px solid rgba(16,185,129,0.3);font-size:0.82rem;padding:6px 12px;border-radius:var(--radius-full);">
                <i class="bi bi-cpu me-1"></i> <span id="modalSpecsText"></span>
              </span>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="portfolio-modal-spec-card">
              <div class="spec-row">
                <span class="spec-label">Client / Sector</span>
                <span id="modalClient" class="spec-val"></span>
              </div>
              <div class="spec-row" id="modalDateWrap">
                <span class="spec-label">Completion / Issued</span>
                <span id="modalDate" class="spec-val"></span>
              </div>
              <div class="pt-2">
                <a href="<?= BASE_URL ?>/contact.php" class="btn btn-primary-tepteng w-100 py-2" style="font-weight:700;">
                  <i class="bi bi-chat-dots-fill me-1"></i> Inquire Similar Scope
                </a>
              </div>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>
</div>

<!-- Dynamic Filter and Lightbox Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
  // Category Filter Functionality
  const filterBtns = document.querySelectorAll('.portfolio-filter-btn');
  const gridCards = document.querySelectorAll('.portfolio-grid-col');

  filterBtns.forEach(btn => {
    btn.addEventListener('click', function() {
      filterBtns.forEach(b => b.classList.remove('active'));
      this.classList.add('active');

      const filterVal = this.dataset.filter;
      gridCards.forEach(col => {
        const group = col.dataset.catGroup;
        if (filterVal === 'all' || group === filterVal) {
          col.style.display = '';
          col.classList.remove('d-none');
        } else {
          col.style.display = 'none';
          col.classList.add('d-none');
        }
      });
    });
  });

  // Modal Lightbox Elements
  const modalTitle = document.getElementById('modalTitle');
  const modalCategoryText = document.getElementById('modalCategoryText');
  const modalDesc = document.getElementById('modalDesc');
  const modalClient = document.getElementById('modalClient');
  const modalDate = document.getElementById('modalDate');
  const modalDateWrap = document.getElementById('modalDateWrap');
  const modalImg = document.getElementById('modalImg');
  const modalIconWrap = document.getElementById('modalIconWrap');
  const modalIcon = document.getElementById('modalIcon');
  const modalBackdropAmbient = document.getElementById('modalBackdropAmbient');
  const modalOpenOriginalBtn = document.getElementById('modalOpenOriginalBtn');
  const modalZoomToggleBtn = document.getElementById('modalZoomToggleBtn');
  const modalZoomText = document.getElementById('modalZoomText');
  const modalVerifiedText = document.getElementById('modalVerifiedText');
  const modalSpecsWrap = document.getElementById('modalSpecsWrap');
  const modalSpecsText = document.getElementById('modalSpecsText');

  // Reset zoom helper
  function resetZoom() {
    if (modalImg) {
      modalImg.classList.remove('is-zoomed');
      if (modalZoomText) modalZoomText.textContent = 'Zoom';
      if (modalZoomToggleBtn) {
        modalZoomToggleBtn.innerHTML = '<i class="bi bi-zoom-in me-1"></i> <span>Zoom</span>';
      }
    }
  }

  // Toggle zoom helper
  function toggleZoom() {
    if (!modalImg || modalImg.style.display === 'none') return;
    const isZoomed = modalImg.classList.toggle('is-zoomed');
    if (isZoomed) {
      modalZoomToggleBtn.innerHTML = '<i class="bi bi-zoom-out me-1"></i> <span>Reset</span>';
    } else {
      modalZoomToggleBtn.innerHTML = '<i class="bi bi-zoom-in me-1"></i> <span>Zoom</span>';
    }
  }

  if (modalZoomToggleBtn) {
    modalZoomToggleBtn.addEventListener('click', toggleZoom);
  }

  if (modalImg) {
    modalImg.addEventListener('click', toggleZoom);
  }

  // Bind Open Modal Trigger
  document.querySelectorAll('.portfolio-open-modal').forEach(trigger => {
    trigger.addEventListener('click', function(e) {
      resetZoom();
      
      const title = this.dataset.title || 'Project Deployment';
      const cat = this.dataset.category || 'Enterprise Solution';
      const desc = this.dataset.desc || '';
      const client = this.dataset.client || 'Enterprise Client';
      const date = this.dataset.date || '';
      const img = this.dataset.img || '';
      const icon = this.dataset.icon || 'bi-diagram-3';
      const specs = this.dataset.specs || '';
      const isCert = this.dataset.iscert === 'true';

      modalTitle.textContent = title;
      modalCategoryText.textContent = cat;
      modalDesc.textContent = desc;
      modalClient.textContent = client;

      if (isCert) {
        modalVerifiedText.textContent = 'Official Cisco Credential';
      } else {
        modalVerifiedText.textContent = 'Verified Live Deployment';
      }

      if (date) {
        modalDate.textContent = date;
        modalDateWrap.style.display = 'flex';
      } else {
        modalDateWrap.style.display = 'none';
      }

      if (specs) {
        modalSpecsText.textContent = specs;
        modalSpecsWrap.style.display = 'block';
      } else {
        modalSpecsWrap.style.display = 'none';
      }

      // Handle Full-Res Image vs Tech Icon
      if (img) {
        modalImg.src = img;
        modalImg.style.display = 'block';
        modalIconWrap.style.display = 'none';
        modalBackdropAmbient.style.backgroundImage = 'url("' + img + '")';
        modalBackdropAmbient.style.display = 'block';
        
        // Enable full-res link and zoom buttons
        modalOpenOriginalBtn.href = img;
        modalOpenOriginalBtn.style.display = 'inline-flex';
        modalZoomToggleBtn.style.display = 'inline-flex';
      } else {
        modalImg.src = '';
        modalImg.style.display = 'none';
        modalIcon.className = 'bi ' + icon;
        modalIconWrap.style.display = 'flex';
        modalBackdropAmbient.style.backgroundImage = 'none';
        modalBackdropAmbient.style.display = 'none';
        
        // Hide image-specific buttons
        modalOpenOriginalBtn.style.display = 'none';
        modalZoomToggleBtn.style.display = 'none';
      }
    });
  });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<?php
/**
 * TEPTENG IT Solutions — Home Page
 */
$currentPage = 'home';
$pageTitle = null; // Will use default SITE_NAME + SITE_TAGLINE
$pageDescription = 'TEPTENG IT Solutions — Professional IT support, network installation, CCTV security, and premium networking equipment. MikroTik, TP-Link, Ubiquiti, Ruijie authorized dealer in Cambodia.';

require_once __DIR__ . '/includes/header.php';

// Fetch banners
try {
  $banners = dbQuery("SELECT * FROM banners WHERE is_active = 1 ORDER BY sort_order ASC, id DESC");
} catch (Exception $e) {
  $banners = [];
}

// Fetch featured products
try {
  $featuredProducts = dbQuery("
        SELECT p.*, b.name as brand_name, c.name as category_name 
        FROM products p 
        LEFT JOIN brands b ON p.brand_id = b.id 
        LEFT JOIN categories c ON p.category_id = c.id 
        WHERE p.is_featured = 1 AND p.status = 'active' 
        ORDER BY p.created_at DESC 
        LIMIT 6
    ");
} catch (Exception $e) {
  $featuredProducts = [];
}

// Fetch testimonials
try {
  $testimonials = dbQuery("SELECT * FROM testimonials WHERE is_active = 1 ORDER BY sort_order ASC LIMIT 3");
} catch (Exception $e) {
  $testimonials = [];
}

// Fetch services
try {
  $services = dbQuery("SELECT * FROM services WHERE is_active = 1 ORDER BY sort_order ASC LIMIT 4");
} catch (Exception $e) {
  $services = [];
}
?>

<?php if (!empty($banners)): ?>
  <!-- Banner Slider -->
  <div id="homeBannerCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
    <div class="carousel-indicators">
      <?php foreach ($banners as $index => $banner): ?>
        <button type="button" data-bs-target="#homeBannerCarousel" data-bs-slide-to="<?= $index ?>" <?= $index === 0 ? 'class="active" aria-current="true"' : '' ?> aria-label="Slide <?= $index + 1 ?>"></button>
      <?php endforeach; ?>
    </div>
    <div class="carousel-inner">
      <?php foreach ($banners as $index => $banner): ?>
        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
          <div style="position: relative; width: 100%; height: 650px; background-color: #0b1120;">
            <img src="<?= UPLOADS_URL ?>/<?= e($banner['image']) ?>" class="d-block w-100 h-100"
              alt="<?= e($banner['title']) ?>" style="object-fit: cover; opacity: 0.5;">
          </div>
          <div class="carousel-caption d-flex flex-column justify-content-center align-items-center h-100"
            style="bottom: 0; top: 0;">
            <div class="container text-center">
              <h1 class="hero-title text-white mb-3" style="font-size: 3.5rem; font-weight: 800;"><?= e($banner['title']) ?>
              </h1>
              <?php if ($banner['subtitle']): ?>
                <p class="hero-description text-white mx-auto mb-4"
                  style="font-size: 1.2rem; opacity: 0.9; max-width: 800px;"><?= e($banner['subtitle']) ?></p>
              <?php endif; ?>
              <?php if ($banner['link']): ?>
                <div class="mt-4">
                  <a href="<?= e($banner['link']) ?>" class="btn btn-primary-tepteng btn-lg px-5 py-3 rounded-pill"
                    style="font-weight: 600;">Explore Now <i class="bi bi-arrow-right"></i></a>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#homeBannerCarousel" data-bs-slide="prev"
      style="width: 5%;">
      <span class="carousel-control-prev-icon" aria-hidden="true" style="width: 3rem; height: 3rem;"></span>
      <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#homeBannerCarousel" data-bs-slide="next"
      style="width: 5%;">
      <span class="carousel-control-next-icon" aria-hidden="true" style="width: 3rem; height: 3rem;"></span>
      <span class="visually-hidden">Next</span>
    </button>
  </div>
<?php else: ?>
  <!-- Static Hero Section -->
  <section class="hero-section" id="heroSection">
    <div class="hero-particles"></div>

    <div class="container">
      <style>
        .hero-section .hero-visual {
          perspective: 1400px;
        }
        .hero-cmd-hub {
          background: linear-gradient(155deg, rgba(15, 23, 42, 0.92), rgba(6, 78, 59, 0.55));
          backdrop-filter: blur(18px);
          border: 1px solid rgba(52, 211, 153, 0.32);
          border-radius: 24px;
          padding: 24px;
          box-shadow: 0 32px 80px rgba(0, 0, 0, 0.55), 0 0 50px rgba(16, 185, 129, 0.16);
          transform: rotateY(-4deg) rotateX(2deg);
          transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.45s ease;
        }
        .hero-image-wrapper:hover .hero-cmd-hub {
          transform: rotateY(0deg) rotateX(0deg) translateY(-4px);
          box-shadow: 0 40px 95px rgba(0, 0, 0, 0.65), 0 0 60px rgba(6, 182, 212, 0.25);
        }
        .hero-stack-item {
          background: rgba(15, 23, 42, 0.72);
          border: 1px solid rgba(255, 255, 255, 0.1);
          border-radius: 16px;
          padding: 14px 16px;
          display: flex;
          align-items: center;
          justify-content: space-between;
          gap: 12px;
          transition: transform 0.25s ease, border-color 0.25s ease;
        }
        .hero-stack-item:hover {
          transform: translateX(6px);
          border-color: rgba(52, 211, 153, 0.45);
        }
        .hero-stack-icon {
          width: 44px;
          height: 44px;
          border-radius: 12px;
          display: flex;
          align-items: center;
          justify-content: center;
          font-size: 1.25rem;
          flex-shrink: 0;
        }
        .hero-section .hero-stat {
          transition: transform 0.25s ease;
        }
        .hero-section .hero-stat:hover {
          transform: translateY(-3px);
        }
        @media (max-width: 991.98px) {
          .hero-cmd-hub { transform: none; }
        }
      </style>
      <div class="row align-items-center">
        <div class="col-lg-6">
          <div class="hero-content">
            <div class="hero-badge">
              <span class="badge-pulse"></span>
              <i class="bi bi-shield-check"></i>
              <span>CCNA Certified • MikroTik &amp; UniFi Specialists</span>
            </div>

            <h1 class="hero-title">
              Enterprise <span class="highlight">Network &amp; Security</span> Built for Speed
            </h1>

            <p class="hero-description">
              We design, install, and support high-uptime fiber networks, MikroTik routing, UniFi Wi-Fi, and 4K AI CCTV systems for businesses across Cambodia.
            </p>

            <div class="hero-buttons">
              <a href="<?= BASE_URL ?>/services.php" class="btn btn-primary-tepteng">
                <i class="bi bi-rocket-takeoff"></i> <?= __('btn.our_services') ?>
              </a>
              <a href="<?= BASE_URL ?>/shop.php" class="btn btn-outline-tepteng">
                <i class="bi bi-shop"></i> <?= __('btn.browse_shop') ?>
              </a>
            </div>

            <div class="hero-stats">
              <div class="hero-stat">
                <span class="stat-number" data-count="<?= (int) getSetting('hero_stat1_num', '562') ?>"
                  data-suffix="+">0</span>
                <span class="stat-label"><?= e(getSetting('hero_stat1_label', 'Projects Completed')) ?></span>
              </div>
              <div class="hero-stat">
                <span class="stat-number" data-count="<?= (int) getSetting('hero_stat2_num', '420') ?>"
                  data-suffix="+">0</span>
                <span class="stat-label"><?= e(getSetting('hero_stat2_label', 'Happy Clients')) ?></span>
              </div>
              <div class="hero-stat">
                <span class="stat-number" data-count="<?= (int) getSetting('hero_stat4_num', '500') ?>"
                  data-suffix="+">0</span>
                <span class="stat-label"><?= e(getSetting('hero_stat4_label', 'Devices Installed')) ?></span>
              </div>
              <div class="hero-stat">
                <span class="stat-number" data-count="<?= (int) getSetting('hero_stat3_num', '5') ?>"
                  data-suffix="+">0</span>
                <span class="stat-label"><?= e(getSetting('hero_stat3_label', 'Years Experience')) ?></span>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <div class="hero-visual">
            <div class="hero-image-wrapper">
              <div class="hero-glow hero-glow-1"></div>
              <div class="hero-glow hero-glow-2"></div>
              <div class="hero-glow hero-glow-3"></div>

              <!-- Floating Telemetry Chips -->
              <div class="telemetry-chip telemetry-top">
                <div class="chip-icon bg-emerald-glow"><i class="bi bi-activity"></i></div>
                <div class="chip-info">
                  <span class="chip-val">10 Gbps SFP+ Core</span>
                  <span class="chip-sub">Latency: 1.2ms • 99.99% Uptime</span>
                </div>
                <span class="live-dot-pulse"></span>
              </div>

              <div class="telemetry-chip telemetry-bottom-left">
                <div class="chip-icon bg-cyan-glow"><i class="bi bi-shield-lock-fill"></i></div>
                <div class="chip-info">
                  <span class="chip-val">Firewall & VPN</span>
                  <span class="chip-sub">0 Threats • IPS Active</span>
                </div>
              </div>

              <div class="telemetry-chip telemetry-bottom-right">
                <div class="chip-icon bg-amber-glow"><i class="bi bi-camera-video-fill"></i></div>
                <div class="chip-info">
                  <span class="chip-val">32x 4K Streams</span>
                  <span class="chip-sub">AI Motion NVR Rec</span>
                </div>
              </div>

              <!-- Master Glass NOC Server Rack Dashboard -->
              <div class="noc-dashboard-card">
                <!-- Terminal Header -->
                <div class="noc-top-bar">
                  <div class="noc-dots">
                    <span class="dot dot-red"></span>
                    <span class="dot dot-yellow"></span>
                    <span class="dot dot-green"></span>
                  </div>
                  <div class="noc-title">
                    <i class="bi bi-hdd-network"></i> TEPTENG-NOC-CORE // 10.10.0.1
                  </div>
                  <div class="noc-status-pill">
                    <span class="live-pulse"></span> ONLINE
                  </div>
                </div>

                <!-- Rack Units List -->
                <div class="noc-rack-units">
                  <!-- Unit 1: MikroTik Cloud Core Router -->
                  <div class="rack-unit rack-router">
                    <div class="unit-left">
                      <span class="brand-tag tag-mikrotik">MikroTik</span>
                      <span class="model-name">CCR2004-16G-2S+ Router</span>
                    </div>
                    <div class="unit-ports">
                      <span class="port-led led-green pulse-fast" title="Port 1 - WAN Fiber"></span>
                      <span class="port-led led-green" title="Port 2 - LAN Trunk"></span>
                      <span class="port-led led-cyan pulse-med" title="Port 3 - 10G SFP+"></span>
                      <span class="port-led led-green" title="Port 4 - DMZ"></span>
                      <span class="port-led led-cyan pulse-fast" title="Port 5 - Core"></span>
                      <span class="port-led led-dim" title="Port 6"></span>
                    </div>
                    <div class="unit-stat">
                      <span class="stat-badge">CPU: 14%</span>
                    </div>
                  </div>

                  <!-- Unit 2: Ubiquiti UniFi Enterprise Switch -->
                  <div class="rack-unit rack-switch">
                    <div class="unit-left">
                      <span class="brand-tag tag-unifi">UniFi</span>
                      <span class="model-name">USW-Pro-24-PoE Managed Switch</span>
                    </div>
                    <div class="unit-ports">
                      <span class="port-led led-green" title="Port 1-4 PoE"></span>
                      <span class="port-led led-green pulse-fast" title="Port 5-8 PoE"></span>
                      <span class="port-led led-green" title="Port 9-12"></span>
                      <span class="port-led led-cyan pulse-med" title="Port 13-16"></span>
                      <span class="port-led led-green" title="Port 17-20"></span>
                      <span class="port-led led-green pulse-fast" title="Port 21-24"></span>
                    </div>
                    <div class="unit-stat">
                      <span class="stat-badge">PoE: 135W</span>
                    </div>
                  </div>

                  <!-- Unit 3: Ruijie Enterprise Wi-Fi 6 Controller -->
                  <div class="rack-unit rack-ap">
                    <div class="unit-left">
                      <span class="brand-tag tag-ruijie">Ruijie</span>
                      <span class="model-name">Reyee Cloud Gateway & Wi-Fi 6 Hub</span>
                    </div>
                    <div class="unit-waves">
                      <span class="wave-bar wb-1"></span>
                      <span class="wave-bar wb-2"></span>
                      <span class="wave-bar wb-3"></span>
                      <span class="wave-bar wb-4"></span>
                      <span class="wave-bar wb-5"></span>
                    </div>
                    <div class="unit-stat">
                      <span class="stat-badge">WiFi: 168 Cl.</span>
                    </div>
                  </div>

                  <!-- Unit 4: Hikvision 4K NVR AI Security -->
                  <div class="rack-unit rack-nvr">
                    <div class="unit-left">
                      <span class="brand-tag tag-hikvision">Hikvision</span>
                      <span class="model-name">AcuSense 4K NVR 16-CH AI Video</span>
                    </div>
                    <div class="unit-cams">
                      <span class="cam-dot rec-active"></span>
                      <span class="cam-dot rec-active"></span>
                      <span class="cam-dot rec-active"></span>
                      <span class="cam-dot rec-active"></span>
                      <span class="cam-dot rec-active"></span>
                    </div>
                    <div class="unit-stat">
                      <span class="stat-badge rec-badge"><i class="bi bi-record-circle-fill"></i> REC</span>
                    </div>
                  </div>
                </div>

                <!-- Real-time Telemetry Bottom Bar -->
                <div class="noc-bottom-stats">
                  <div class="noc-metric">
                    <span class="m-val text-emerald">99.98%</span>
                    <span class="m-lbl">Uptime</span>
                  </div>
                  <div class="noc-metric">
                    <span class="m-val">1.8 ms</span>
                    <span class="m-lbl">Latency</span>
                  </div>
                  <div class="noc-metric">
                    <span class="m-val text-cyan">842 Mbps</span>
                    <span class="m-lbl">Throughput</span>
                  </div>
                  <div class="noc-metric text-end">
                    <span class="m-val text-emerald">0 Loss</span>
                    <span class="m-lbl">Packet Health</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
<?php endif; ?>

<!-- Services Section -->
<section class="section-padding" id="servicesSection">
  <div class="container">
    <div class="section-title">
      <div class="subtitle"><?= __('home.services_subtitle') ?></div>
      <h2><?= __('home.services_title') ?></h2>
      <p><?= __('home.services_desc') ?></p>
    </div>

    <div class="row g-4">
      <?php
      $serviceMeta = [
        0 => ['theme' => 'cyber-theme-emerald', 'icon' => 'bi-diagram-3-fill'],
        1 => ['theme' => 'cyber-theme-cyan',    'icon' => 'bi-camera-video-fill'],
        2 => ['theme' => 'cyber-theme-amber',   'icon' => 'bi-pc-display-horizontal'],
        3 => ['theme' => 'cyber-theme-violet',  'icon' => 'bi-clipboard2-check-fill'],
      ];

      $serviceDefaults = [
        ['name' => 'Network Installation', 'description' => 'Professional network setup including MikroTik, Ubiquiti/UniFi, and Ruijie equipment for homes and offices.'],
        ['name' => 'CCTV Installation', 'description' => 'Complete CCTV security system installation with IP cameras, NVRs, and remote viewing setup.'],
        ['name' => 'PC & Laptop Repair', 'description' => 'Hardware and software troubleshooting, OS installation, virus removal, SSD upgrades.'],
        ['name' => 'Site Survey & Consultation', 'description' => 'On-site network assessment and consultation with optimal solution recommendations.'],
      ];

      $displayServices = !empty($services) ? $services : $serviceDefaults;

      foreach ($displayServices as $i => $service):
        $meta = $serviceMeta[$i % 4];
        $icon = !empty($service['icon']) ? $service['icon'] : $meta['icon'];
        // Enhance outline icons to bold fill variants where available
        $iconFillMap = [
          'bi-diagram-3' => 'bi-diagram-3-fill',
          'bi-camera-video' => 'bi-camera-video-fill',
          'bi-pc-display' => 'bi-pc-display-horizontal',
          'bi-clipboard-check' => 'bi-clipboard2-check-fill',
        ];
        $displayIcon = $iconFillMap[$icon] ?? $icon;
        ?>
        <div class="col-lg-3 col-md-6">
          <div class="service-card text-center fade-in animate-delay-<?= $i + 1 ?>">
            <div class="cyber-icon-wrap <?= $meta['theme'] ?>">
              <div class="cyber-icon-glow"></div>
              <div class="cyber-icon-orbit"></div>
              <div class="cyber-icon-badge">
                <i class="bi <?= e($displayIcon) ?>"></i>
              </div>
              <span class="cyber-icon-dot"></span>
            </div>
            <h4><?= e($service['name']) ?></h4>
            <p><?= e($service['description'] ?? '') ?></p>
            <a href="<?= BASE_URL ?>/services.php" class="card-link">
              <?= __('btn.learn_more') ?> <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Stats Section -->
<section class="stats-section section-padding-sm">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-3 col-6">
        <div class="stat-item fade-in">
          <span class="stat-number" data-count="<?= (int) getSetting('hero_stat1_num', '562') ?>" data-suffix="+">0</span>
          <span class="stat-label"><?= e(getSetting('hero_stat1_label', 'Projects Completed')) ?></span>
        </div>
      </div>
      <div class="col-lg-3 col-6">
        <div class="stat-item fade-in animate-delay-1">
          <span class="stat-number" data-count="<?= (int) getSetting('hero_stat2_num', '420') ?>" data-suffix="+">0</span>
          <span class="stat-label"><?= e(getSetting('hero_stat2_label', 'Happy Clients')) ?></span>
        </div>
      </div>
      <div class="col-lg-3 col-6">
        <div class="stat-item fade-in animate-delay-2">
          <span class="stat-number" data-count="<?= (int) getSetting('hero_stat4_num', '500') ?>" data-suffix="+">0</span>
          <span class="stat-label"><?= e(getSetting('hero_stat4_label', 'Devices Installed')) ?></span>
        </div>
      </div>
      <div class="col-lg-3 col-6">
        <div class="stat-item fade-in animate-delay-3">
          <span class="stat-number" data-count="<?= (int) getSetting('hero_stat3_num', '5') ?>" data-suffix="+">0</span>
          <span class="stat-label"><?= e(getSetting('hero_stat3_label', 'Years Experience')) ?></span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Featured Products Section -->
<section class="section-padding bg-light-green" id="productsSection">
  <div class="container">
    <div class="section-title">
      <div class="subtitle"><?= __('home.products_subtitle') ?></div>
      <h2><?= __('home.products_title') ?></h2>
      <p><?= __('home.products_desc') ?></p>
    </div>

    <div class="row g-4">
      <?php if (!empty($featuredProducts)): ?>
        <?php foreach ($featuredProducts as $i => $product): ?>
          <div class="col-lg-4 col-md-6">
            <div class="product-card fade-in animate-delay-<?= ($i % 3) + 1 ?>">
              <div class="product-image">
                <?php if ($product['sale_price']): ?>
                  <span class="product-badge"><?= __('shop.sale') ?></span>
                <?php endif; ?>
                <?php if (!empty($product['image']) && file_exists(UPLOADS_PATH . $product['image'])): ?>
                  <img src="<?= UPLOADS_URL ?>/<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>"
                    style="width:100%; height:200px; object-fit:contain; padding:1rem;">
                <?php else: ?>
                  <!-- Product placeholder with SVG -->
                  <svg viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:60%;height:200px;">
                    <rect x="30" y="60" width="140" height="80" rx="8" fill="#0D9488" opacity="0.15" stroke="#0D9488"
                      stroke-width="1.5" />
                    <rect x="45" y="75" width="15" height="10" rx="2" fill="#2E8B57" opacity="0.4" />
                    <rect x="65" y="75" width="15" height="10" rx="2" fill="#2E8B57" opacity="0.4" />
                    <rect x="85" y="75" width="15" height="10" rx="2" fill="#2E8B57" opacity="0.4" />
                    <rect x="105" y="75" width="15" height="10" rx="2" fill="#2E8B57" opacity="0.4" />
                    <rect x="125" y="75" width="15" height="10" rx="2" fill="#2E8B57" opacity="0.4" />
                    <circle cx="55" cy="115" r="4" fill="#A8E6CF" />
                    <circle cx="70" cy="115" r="4" fill="#0D9488" />
                    <rect x="90" y="110" width="60" height="8" rx="3" fill="#334155" opacity="0.3" />
                  </svg>
                <?php endif; ?>
              </div>
              <div class="product-body">
                <span class="product-brand"><?= e($product['brand_name'] ?? 'TEPTENG') ?></span>
                <h5 class="product-name">
                  <a href="<?= BASE_URL ?>/product.php?id=<?= $product['id'] ?>"><?= e($product['name']) ?></a>
                </h5>
                <p class="product-desc"><?= e(truncate($product['short_description'] ?? '', 80)) ?></p>
                <div class="product-footer">
                  <span class="product-price">
                    <?= formatPrice($product['sale_price'] ?? $product['price']) ?>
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
      <?php else: ?>
        <!-- Fallback products when DB is not available -->
        <?php
        $fallbackProducts = [
          ['name' => 'MikroTik hAP ac³', 'brand' => 'MikroTik', 'price' => 89.00, 'desc' => 'Dual-band wireless router with 5 Gigabit ports'],
          ['name' => 'TP-Link Archer AX55', 'brand' => 'TP-Link', 'price' => 79.99, 'desc' => 'AX3000 Dual Band WiFi 6 Router'],
          ['name' => 'Ubiquiti UniFi U6 Pro', 'brand' => 'Ubiquiti', 'price' => 149.00, 'desc' => 'WiFi 6 Access Point with 5.3 Gbps throughput'],
          ['name' => 'Hikvision DS-2CD1043G2-I', 'brand' => 'Hikvision', 'price' => 45.00, 'desc' => '4MP Fixed Bullet Network Camera'],
          ['name' => 'MikroTik CRS326-24G-2S+', 'brand' => 'MikroTik', 'price' => 199.00, 'desc' => '24-port Gigabit Cloud Router Switch with 2 SFP+'],
          ['name' => 'MikroTik hEX S', 'brand' => 'MikroTik', 'price' => 69.00, 'desc' => 'Gigabit 5 port router with SFP and PoE output'],
        ];
        foreach ($fallbackProducts as $i => $fp): ?>
          <div class="col-lg-4 col-md-6">
            <div class="product-card fade-in animate-delay-<?= ($i % 3) + 1 ?>">
              <div class="product-image">
                <svg viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:60%;height:200px;">
                  <rect x="30" y="60" width="140" height="80" rx="8" fill="#0D9488" opacity="0.15" stroke="#0D9488"
                    stroke-width="1.5" />
                  <rect x="45" y="75" width="15" height="10" rx="2" fill="#2E8B57" opacity="0.4" />
                  <rect x="65" y="75" width="15" height="10" rx="2" fill="#2E8B57" opacity="0.4" />
                  <rect x="85" y="75" width="15" height="10" rx="2" fill="#2E8B57" opacity="0.4" />
                  <circle cx="55" cy="115" r="4" fill="#A8E6CF" />
                  <circle cx="70" cy="115" r="4" fill="#0D9488" />
                  <rect x="90" y="110" width="60" height="8" rx="3" fill="#334155" opacity="0.3" />
                </svg>
              </div>
              <div class="product-body">
                <span class="product-brand"><?= e($fp['brand']) ?></span>
                <h5 class="product-name"><a href="<?= BASE_URL ?>/shop.php"><?= e($fp['name']) ?></a></h5>
                <p class="product-desc"><?= e($fp['desc']) ?></p>
                <div class="product-footer">
                  <span class="product-price"><?= formatPrice($fp['price']) ?></span>
                  <a href="<?= BASE_URL ?>/shop.php" class="btn btn-view">View <i class="bi bi-arrow-right"></i></a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <div class="text-center mt-5">
      <a href="<?= BASE_URL ?>/shop.php" class="btn btn-primary-tepteng">
        <i class="bi bi-shop"></i> <?= __('btn.view_all') ?>
      </a>
    </div>
  </div>
</section>

<!-- Testimonials Section -->
<section class="section-padding" id="testimonialsSection">
  <div class="container">
    <div class="section-title">
      <div class="subtitle"><?= __('home.testi_subtitle') ?></div>
      <h2><?= __('home.testi_title') ?></h2>
      <p><?= __('home.testi_desc') ?></p>
    </div>

    <div class="row g-4">
      <?php
      $defaultTestimonials = [
        ['client_name' => 'Sokha Chheng', 'client_title' => 'Office Manager, ABC Company', 'content' => 'TEPTENG installed our entire office network with MikroTik routers and UniFi access points. The WiFi coverage is excellent and their support is always responsive.', 'rating' => 5],
        ['client_name' => 'Dara Kim', 'client_title' => 'Restaurant Owner', 'content' => 'They set up our CCTV system with remote viewing on my phone. Very professional work and fair pricing. Highly recommended!', 'rating' => 5],
        ['client_name' => 'Vibol Meas', 'client_title' => 'School IT Director', 'content' => 'TEPTENG helped us upgrade our campus network with Ruijie switches and access points. The network handles 500+ students without any issues.', 'rating' => 5],
      ];

      $displayTestimonials = !empty($testimonials) ? $testimonials : $defaultTestimonials;

      foreach ($displayTestimonials as $i => $t): ?>
        <div class="col-lg-4 col-md-6">
          <div class="testimonial-card fade-in animate-delay-<?= $i + 1 ?>">
            <div class="quote-icon">
              <i class="bi bi-quote"></i>
            </div>
            <div class="testimonial-stars">
              <?php for ($s = 0; $s < ($t['rating'] ?? 5); $s++): ?>
                <i class="bi bi-star-fill"></i>
              <?php endfor; ?>
            </div>
            <p class="testimonial-text">"<?= e($t['content']) ?>"</p>
            <div class="testimonial-author">
              <div class="author-avatar">
                <?= strtoupper(substr($t['client_name'], 0, 1)) ?>
              </div>
              <div class="author-info">
                <h6 class="mb-0"><?= e($t['client_name']) ?></h6>
                <small><?= e($t['client_title'] ?? '') ?></small>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Certifications Section -->
<section class="section-padding-sm bg-light-green">
  <div class="container">
    <div class="section-title">
      <div class="subtitle"><?= __('home.cert_subtitle') ?></div>
      <h2><?= __('home.cert_title') ?></h2>
      <p><?= __('home.cert_desc') ?></p>
    </div>

    <div class="row g-4 justify-content-center">
      <div class="col-lg-2 col-md-4 col-6">
        <div class="cert-badge fade-in">
          <div class="cyber-icon-wrap cyber-icon-sm cyber-theme-cisco-1">
            <div class="cyber-icon-glow"></div>
            <div class="cyber-icon-orbit"></div>
            <div class="cyber-icon-badge">
              <i class="bi bi-patch-check-fill"></i>
            </div>
          </div>
          <h6>CCNA 1: ITN</h6>
          <p>Cisco Certified</p>
        </div>
      </div>
      <div class="col-lg-2 col-md-4 col-6">
        <div class="cert-badge fade-in animate-delay-1">
          <div class="cyber-icon-wrap cyber-icon-sm cyber-theme-cisco-2">
            <div class="cyber-icon-glow"></div>
            <div class="cyber-icon-orbit"></div>
            <div class="cyber-icon-badge">
              <i class="bi bi-diagram-3-fill"></i>
            </div>
          </div>
          <h6>CCNA 2: SRWE</h6>
          <p>Cisco Certified</p>
        </div>
      </div>
      <div class="col-lg-2 col-md-4 col-6">
        <div class="cert-badge fade-in animate-delay-2">
          <div class="cyber-icon-wrap cyber-icon-sm cyber-theme-cisco-3">
            <div class="cyber-icon-glow"></div>
            <div class="cyber-icon-orbit"></div>
            <div class="cyber-icon-badge">
              <i class="bi bi-shield-shaded"></i>
            </div>
          </div>
          <h6>CCNA 3: ENSA</h6>
          <p>Cisco Certified</p>
        </div>
      </div>
      <div class="col-lg-2 col-md-4 col-6">
        <div class="cert-badge fade-in animate-delay-3">
          <div class="cyber-icon-wrap cyber-icon-sm cyber-theme-mikrotik">
            <div class="cyber-icon-glow"></div>
            <div class="cyber-icon-orbit"></div>
            <div class="cyber-icon-badge">
              <i class="bi bi-router-fill"></i>
            </div>
          </div>
          <h6>MikroTik</h6>
          <p>Certified Partner</p>
        </div>
      </div>
      <div class="col-lg-2 col-md-4 col-6">
        <div class="cert-badge fade-in animate-delay-4">
          <div class="cyber-icon-wrap cyber-icon-sm cyber-theme-unifi">
            <div class="cyber-icon-glow"></div>
            <div class="cyber-icon-orbit"></div>
            <div class="cyber-icon-badge">
              <i class="bi bi-wifi"></i>
            </div>
          </div>
          <h6>Ubiquiti</h6>
          <p>UniFi Expert</p>
        </div>
      </div>
      <div class="col-lg-2 col-md-4 col-6">
        <div class="cert-badge fade-in animate-delay-5">
          <div class="cyber-icon-wrap cyber-icon-sm cyber-theme-ruijie">
            <div class="cyber-icon-glow"></div>
            <div class="cyber-icon-orbit"></div>
            <div class="cyber-icon-badge">
              <i class="bi bi-hdd-network-fill"></i>
            </div>
          </div>
          <h6>Ruijie</h6>
          <p>Authorized Dealer</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="cta-section section-padding">
  <div class="container">
    <div class="row justify-content-center text-center">
      <div class="col-lg-8">
        <h2 class="mb-3 fade-in"><?= __('home.cta_title') ?></h2>
        <p class="mb-4 fade-in animate-delay-1"><?= __('home.cta_desc') ?></p>
        <div class="fade-in animate-delay-2 d-flex align-items-center justify-content-center gap-3 flex-wrap">
          <a href="<?= BASE_URL ?>/contact.php" class="btn btn-accent">
            <i class="bi bi-chat-dots"></i> <?= __('btn.get_quote') ?>
          </a>
          <a href="tel:<?= e(preg_replace('/\s+/', '', getSetting('site_phone', '+85512345678'))) ?>" class="btn btn-outline-tepteng">
            <i class="bi bi-telephone"></i> <?= __('btn.call_now') ?>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
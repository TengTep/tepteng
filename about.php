<?php
/**
 * TEPTENG IT Solutions — About Us Page
 */
$currentPage = 'about';
$pageTitle = 'About Us';
$pageDescription = 'Learn about TEPTENG IT Solutions — CCNA certified IT professionals providing expert network installation, CCTV, and equipment services in Cambodia.';

require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<section class="page-header">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-3">
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/"><?= __('nav.home') ?? 'Home' ?></a></li>
        <li class="breadcrumb-item active"><?= __('nav.about') ?? 'About Us' ?></li>
      </ol>
    </nav>
    <div class="d-inline-flex align-items-center gap-2 mb-2 px-3 py-1 rounded-pill" style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.3); color: #A7F3D0; font-size: 0.82rem; font-weight: 600;">
      <span class="badge-pulse"></span> <?= __('about.badge') ?>
    </div>
    <h1><?= __('about.heading') ?></h1>
  </div>
</section>

<!-- Mission & Credentials Section -->
<section class="section-padding">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 slide-left">
        <div class="section-title text-start mb-4">
          <div class="subtitle"><?= __('home.services_subtitle') ?? 'WHO WE ARE' ?></div>
          <h2 class="mb-3">Building High-Performance, Reliable Networks Across Cambodia</h2>
        </div>
        <p class="mb-3" style="font-size:1.05rem;color:var(--text-body);line-height:1.8;">
          TEPTENG IT Solutions is an enterprise-grade IT infrastructure and network engineering provider. We architect, deploy, and maintain high-speed network topologies utilizing industry-leading hardware from <strong>MikroTik, Ubiquiti / UniFi, Ruijie, and TP-Link</strong>.
        </p>
        <p class="mb-4" style="font-size:1.02rem;color:var(--text-muted);line-height:1.8;">
          Certified and accredited across all modules of the globally recognized Cisco Certified Network Associate (CCNA) engineering curriculum:
        </p>

        <!-- Cisco CCNA Credentials Cards -->
        <div class="d-flex flex-column gap-3 mb-4">
          <!-- CCNA 1 -->
          <div class="p-3 d-flex align-items-center gap-3" 
               style="background:#FFFFFF;border-radius:var(--radius-md);border:1px solid rgba(226,232,240,0.9);border-left:4px solid var(--primary-light);box-shadow:0 4px 15px rgba(0,0,0,0.02);transition:var(--transition);"
               onmouseover="this.style.transform='translateX(6px)';this.style.boxShadow='0 10px 25px rgba(16,185,129,0.1)';"
               onmouseout="this.style.transform='';this.style.boxShadow='0 4px 15px rgba(0,0,0,0.02)';">
            <div class="ccna-3d-badge" style="background:linear-gradient(135deg, #049FD9 0%, #005073 100%);box-shadow:0 8px 20px rgba(4,159,217,0.35);">
              <i class="bi bi-patch-check-fill"></i>
            </div>
            <div class="flex-grow-1">
              <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <strong style="font-size:1.02rem;color:var(--text-dark);">CCNA 1: Introduction to Networks (ITN)</strong>
                <span class="badge" style="background:rgba(4,159,217,0.15);color:#049FD9;font-weight:700;font-size:0.75rem;">Verified</span>
              </div>
              <small style="color:var(--text-muted);">Cisco Networking Academy • OSI Model, IPv4/IPv6, Ethernet & Subnetting</small>
            </div>
          </div>

          <!-- CCNA 2 -->
          <div class="p-3 d-flex align-items-center gap-3" 
               style="background:#FFFFFF;border-radius:var(--radius-md);border:1px solid rgba(226,232,240,0.9);border-left:4px solid var(--teal-cyan);box-shadow:0 4px 15px rgba(0,0,0,0.02);transition:var(--transition);"
               onmouseover="this.style.transform='translateX(6px)';this.style.boxShadow='0 10px 25px rgba(6,182,212,0.1)';"
               onmouseout="this.style.transform='';this.style.boxShadow='0 4px 15px rgba(0,0,0,0.02)';">
            <div class="ccna-3d-badge" style="background:linear-gradient(135deg, #00BCEB 0%, #049FD9 100%);box-shadow:0 8px 20px rgba(0,188,235,0.35);">
              <i class="bi bi-diagram-3-fill"></i>
            </div>
            <div class="flex-grow-1">
              <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <strong style="font-size:1.02rem;color:var(--text-dark);">CCNA 2: Switching, Routing & Wireless (SRWE)</strong>
                <span class="badge" style="background:rgba(6,182,212,0.15);color:var(--teal-cyan);font-weight:700;font-size:0.75rem;">Verified</span>
              </div>
              <small style="color:var(--text-muted);">VLANs, Inter-VLAN Routing, STP, EtherChannel, DHCP & Wireless LANs</small>
            </div>
          </div>

          <!-- CCNA 3 -->
          <div class="p-3 d-flex align-items-center gap-3" 
               style="background:#FFFFFF;border-radius:var(--radius-md);border:1px solid rgba(226,232,240,0.9);border-left:4px solid var(--accent);box-shadow:0 4px 15px rgba(0,0,0,0.02);transition:var(--transition);"
               onmouseover="this.style.transform='translateX(6px)';this.style.boxShadow='0 10px 25px rgba(245,158,11,0.1)';"
               onmouseout="this.style.transform='';this.style.boxShadow='0 4px 15px rgba(0,0,0,0.02)';">
            <div class="ccna-3d-badge" style="background:linear-gradient(135deg, #2563EB 0%, #1E40AF 100%);box-shadow:0 8px 20px rgba(37,99,235,0.35);">
              <i class="bi bi-shield-shaded"></i>
            </div>
            <div class="flex-grow-1">
              <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <strong style="font-size:1.02rem;color:var(--text-dark);">CCNA 3: Enterprise Networking & Automation (ENSA)</strong>
                <span class="badge" style="background:rgba(245,158,11,0.15);color:var(--accent);font-weight:700;font-size:0.75rem;">Verified</span>
              </div>
              <small style="color:var(--text-muted);">OSPFv2, Network Security, ACLs, VPNs, QoS & Network Automation</small>
            </div>
          </div>
        </div>

        <div class="pt-2">
          <a href="<?= BASE_URL ?>/contact.php" class="btn btn-primary-tepteng">
            <i class="bi bi-chat-dots"></i> Work With Our Engineers
          </a>
        </div>
      </div>

      <!-- Right Column: Interactive Infrastructure Architecture Blueprint Showcase -->
      <div class="col-lg-6 slide-right">
        <div style="position:relative;padding:10px;">
          <!-- Ambient Backglow -->
          <div style="position:absolute;top:-20px;right:-20px;width:320px;height:320px;background:rgba(16,185,129,0.18);border-radius:50%;filter:blur(80px);pointer-events:none;"></div>
          <div style="position:absolute;bottom:-20px;left:-20px;width:280px;height:280px;background:rgba(6,182,212,0.15);border-radius:50%;filter:blur(80px);pointer-events:none;"></div>

          <!-- Glass Architecture Card -->
          <div class="noc-dashboard-card" style="box-shadow: 0 25px 60px rgba(0,0,0,0.4), 0 0 35px rgba(16,185,129,0.12);">
            <!-- Card Header -->
            <div class="noc-top-bar">
              <div class="noc-dots">
                <span class="dot dot-red"></span>
                <span class="dot dot-yellow"></span>
                <span class="dot dot-green"></span>
              </div>
              <div class="noc-title">
                <i class="bi bi-diagram-3-fill text-emerald"></i> TEPTENG-TOPOLOGY // ARCHITECTURE
              </div>
              <div class="noc-status-pill">
                <span class="live-pulse"></span> ENTERPRISE
              </div>
            </div>

            <!-- Architecture Diagram / Rack Content -->
            <div class="p-4" style="background: rgba(11, 17, 32, 0.95);">
              <!-- Top Tier: Core WAN Gateway -->
              <div class="topo-node-3d mb-3">
                <div class="d-flex align-items-center gap-3">
                  <div class="topo-icon-3d topo-icon-emerald">
                    <i class="bi bi-globe2"></i>
                  </div>
                  <div>
                    <div style="font-weight: 700; color: #FFFFFF; font-size: 0.96rem;">Dual Fiber ISP Uplink</div>
                    <small style="color: #94A3B8;">Failover BGP • 10 Gbps SFP+ Carrier Trunk</small>
                  </div>
                </div>
                <span class="stat-badge text-emerald">10G DUAL WAN</span>
              </div>

              <!-- Connecting Line with Pulse -->
              <div class="text-center my-2" style="color: #34D399; opacity: 0.85;">
                <i class="bi bi-arrow-down-up fs-6" style="animation: ledBlink 1.2s infinite;"></i>
              </div>

              <!-- Mid Tier: Core Routing & Switching Matrix -->
              <div class="topo-node-3d mb-3">
                <div class="d-flex align-items-center gap-3">
                  <div class="topo-icon-3d topo-icon-cyan">
                    <i class="bi bi-hdd-network-fill"></i>
                  </div>
                  <div>
                    <div style="font-weight: 700; color: #FFFFFF; font-size: 0.96rem;">Core Routing & Distribution</div>
                    <small style="color: #94A3B8;">MikroTik CCR + UniFi USW-Pro PoE+ Switch</small>
                  </div>
                </div>
                <span class="stat-badge text-cyan">VLAN & QoS</span>
              </div>

              <!-- Connecting Line with Pulse -->
              <div class="text-center my-2" style="color: #22D3EE; opacity: 0.85;">
                <i class="bi bi-arrow-down-up fs-6" style="animation: ledBlink 1.4s infinite;"></i>
              </div>

              <!-- Bottom Tier: Endpoints & Security -->
              <div class="row g-2">
                <div class="col-6">
                  <div class="topo-endpoint-3d">
                    <div class="topo-icon-3d topo-icon-violet">
                      <i class="bi bi-wifi"></i>
                    </div>
                    <span style="font-size: 0.82rem; font-weight: 700; color: #FFFFFF; display: block;">Wi-Fi 6 Mesh</span>
                    <small style="font-size: 0.7rem; color: #94A3B8;">Zero Roaming Lag</small>
                  </div>
                </div>
                <div class="col-6">
                  <div class="topo-endpoint-3d">
                    <div class="topo-icon-3d topo-icon-crimson">
                      <i class="bi bi-camera-video-fill"></i>
                    </div>
                    <span style="font-size: 0.82rem; font-weight: 700; color: #FFFFFF; display: block;">4K CCTV AI NVR</span>
                    <small style="font-size: 0.7rem; color: #94A3B8;">24/7 Motion Stream</small>
                  </div>
                </div>
              </div>
            </div>

            <!-- Real-time Diagnostics Footnote -->
            <div class="noc-bottom-stats">
              <div class="noc-metric">
                <span class="m-val text-emerald">CCNA</span>
                <span class="m-lbl">Certified Standards</span>
              </div>
              <div class="noc-metric">
                <span class="m-val">Cat6 / Fiber</span>
                <span class="m-lbl">Structured Cabling</span>
              </div>
              <div class="noc-metric text-end">
                <span class="m-val text-cyan">99.99%</span>
                <span class="m-lbl">Reliability Target</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Values Section -->
<section class="section-padding-sm bg-light-green">
  <div class="container">
    <div class="section-title">
      <div class="subtitle">Our Principles</div>
      <h2>Why Choose TEPTENG?</h2>
      <p>Engineering excellence, transparent pricing, and dependable 24/7 responsiveness</p>
    </div>

    <div class="row g-4">
      <?php
      $valueThemes = [
        0 => 'cyber-theme-emerald',
        1 => 'cyber-theme-cyan',
        2 => 'cyber-theme-amber',
        3 => 'cyber-theme-violet',
        4 => 'cyber-theme-emerald',
        5 => 'cyber-theme-cyan',
      ];

      $values = [
        ['icon' => 'bi-shield-check', 'title' => 'Certified Engineering', 'desc' => 'CCNA certified engineers with deep mastery of enterprise routing protocols, switching, and security automation.'],
        ['icon' => 'bi-lightning-charge-fill', 'title' => 'Rapid Response', 'desc' => 'High-priority troubleshooting and on-site dispatch. We ensure minimal business downtime.'],
        ['icon' => 'bi-cash-coin', 'title' => 'Transparent Pricing', 'desc' => 'Clear, itemized proposals with zero hidden costs. You know the exact scope and budget before commencement.'],
        ['icon' => 'bi-diagram-3-fill', 'title' => 'Tailored Architecture', 'desc' => 'Customized network architecture designed around your property layout, endpoint volume, and future expansion.'],
        ['icon' => 'bi-gear-wide-connected', 'title' => 'Tier-1 Equipment', 'desc' => 'Authentic enterprise-grade hardware sourced directly from MikroTik, Ubiquiti, TP-Link, and Ruijie.'],
        ['icon' => 'bi-headset', 'title' => 'Ongoing Maintenance', 'desc' => 'Comprehensive warranty backing, firmware updates, and remote monitoring long after setup.'],
      ];

      foreach ($values as $i => $v): 
        $themeClass = $valueThemes[$i % 6];
      ?>
        <div class="col-lg-4 col-md-6">
          <div class="service-card text-center fade-in animate-delay-<?= ($i % 3) + 1 ?>">
            <div class="cyber-icon-wrap <?= $themeClass ?>">
              <div class="cyber-icon-glow"></div>
              <div class="cyber-icon-orbit"></div>
              <div class="cyber-icon-badge">
                <i class="bi <?= $v['icon'] ?>"></i>
              </div>
              <span class="cyber-icon-dot"></span>
            </div>
            <h4><?= $v['title'] ?></h4>
            <p><?= $v['desc'] ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Team Section -->
<section class="section-padding">
  <div class="container">
    <div class="section-title">
      <div class="subtitle">Our Engineers</div>
      <h2>Meet the Core Team</h2>
      <p>Dedicated technology specialists driven by performance and customer satisfaction</p>
    </div>

    <?php
      $founderPhoto = getSetting('founder_photo', '');
      $founderPhotoUrl = ($founderPhoto && file_exists(UPLOADS_PATH . $founderPhoto))
          ? UPLOADS_URL . '/' . $founderPhoto
          : BASE_URL . '/assets/images/founder-rack.jpg';
      $founderName  = getSetting('founder_name', 'TEP TENG');
      $founderRole  = getSetting('founder_role', 'Founder & Lead Network Engineer');
      $founderBadge = getSetting('founder_badge', 'CCNA Certified • Founder');
      $founderBio   = getSetting('founder_bio', 'Hands-on network & infrastructure specialist in Cambodia — from structured fiber & Cat6 rack cabling to MikroTik Core Routing, UniFi wireless, and CCTV security systems.');
      $founderStyle = getSetting('founder_style', 'clean');
      $isDarkBio    = in_array($founderStyle, ['cyber', 'aurora']);
    ?>

    <!-- Founder / Lead Engineer 3D Photo Showcase -->
    <style>
      .founder-clean-stage {
        perspective: 1300px;
        position: relative;
        padding: 20px 14px 36px;
        display: flex;
        flex-direction: column;
        align-items: center;
      }
      .founder-clean-card {
        position: relative;
        z-index: 2;
        width: 100%;
        border-radius: 26px;
        overflow: hidden;
        transform-style: preserve-3d;
        transition: box-shadow 0.35s ease;
        box-shadow: 0 28px 60px rgba(15, 23, 42, 0.22), 0 8px 20px rgba(16, 185, 129, 0.14);
        border: 4px solid <?= $isDarkBio ? 'rgba(16, 185, 129, 0.65)' : '#FFFFFF' ?>;
        background: <?= $isDarkBio ? '#0B1120' : '#FFFFFF' ?>;
      }
      .founder-clean-card:hover {
        box-shadow: <?= $isDarkBio
            ? '0 38px 80px rgba(15, 23, 42, 0.38), 0 0 50px rgba(16, 185, 129, 0.38)'
            : '0 38px 80px rgba(15, 23, 42, 0.28), 0 12px 30px rgba(16, 185, 129, 0.22)' ?>;
      }
      /* Style: Isometric Layered Depth */
      .founder-style-isometric .founder-clean-card {
        border: 3px solid rgba(255, 255, 255, 0.9);
      }
      .founder-iso-backplate {
        position: absolute;
        inset: 26px 20px 42px;
        border-radius: 26px;
        background: linear-gradient(135deg, #10B981, #06B6D4);
        opacity: 0.32;
        transform: translate3d(16px, 16px, -40px);
        z-index: 1;
        pointer-events: none;
        animation: isoPlate3D 6s ease-in-out infinite;
      }
      @keyframes isoPlate3D {
        0%, 100% { transform: translate3d(16px, 16px, -40px) rotateY(-7deg); }
        50%      { transform: translate3d(-16px, 12px, -40px) rotateY(7deg); }
      }
      /* Style: Orbital Rings */
      .founder-orbit-a {
        position: absolute;
        width: 106%;
        height: 106%;
        top: -3%;
        left: -3%;
        border-radius: 50%;
        border: 2px dashed rgba(16, 185, 129, 0.38);
        animation: orbitSpinA 14s linear infinite;
        pointer-events: none;
        z-index: 1;
      }
      .founder-orbit-b {
        position: absolute;
        width: 114%;
        height: 114%;
        top: -7%;
        left: -7%;
        border-radius: 50%;
        border: 2px solid transparent;
        border-top-color: rgba(6, 182, 212, 0.65);
        border-bottom-color: rgba(16, 185, 129, 0.65);
        animation: orbitSpinB 10s linear infinite reverse;
        pointer-events: none;
        z-index: 1;
      }
      @keyframes orbitSpinA {
        from { transform: rotateX(72deg) rotateY(-10deg) rotateZ(0deg); }
        to   { transform: rotateX(72deg) rotateY(-10deg) rotateZ(360deg); }
      }
      @keyframes orbitSpinB {
        from { transform: rotateX(72deg) rotateY(12deg) rotateZ(0deg); }
        to   { transform: rotateX(72deg) rotateY(12deg) rotateZ(360deg); }
      }
      /* Style: Neon Aurora Halo */
      .founder-aurora-halo {
        position: absolute;
        inset: 4px 0 22px;
        border-radius: 30px;
        background: conic-gradient(from 0deg, rgba(16,185,129,0.6), rgba(6,182,212,0.6), rgba(139,92,246,0.5), rgba(16,185,129,0.6));
        filter: blur(22px);
        opacity: 0.65;
        animation: auroraSpin 8s linear infinite;
        pointer-events: none;
        z-index: 1;
      }
      @keyframes auroraSpin {
        0%   { transform: rotate(0deg) scale(0.96); }
        50%  { transform: rotate(180deg) scale(1.02); }
        100% { transform: rotate(360deg) scale(0.96); }
      }
      .founder-clean-img {
        width: 100%;
        height: 480px;
        object-fit: cover;
        object-position: center 15%;
        display: block;
        border-radius: 22px;
      }
      .founder-clean-shine {
        display: none;
      }
      .founder-clean-shadow {
        width: 72%;
        height: 22px;
        margin: 18px auto 0;
        border-radius: 50%;
        background: radial-gradient(ellipse at center, <?= $isDarkBio ? 'rgba(16, 185, 129, 0.38)' : 'rgba(15, 23, 42, 0.28)' ?> 0%, transparent 72%);
      }
    </style>

    <div class="row align-items-center g-5 mb-5">
      <div class="col-lg-5 offset-lg-1">
        <div class="founder-clean-stage founder-style-<?= e($founderStyle) ?>">
          <?php if ($founderStyle === 'orbital'): ?>
            <div class="founder-orbit-a"></div>
            <div class="founder-orbit-b"></div>
          <?php elseif ($founderStyle === 'isometric'): ?>
            <div class="founder-iso-backplate"></div>
          <?php elseif ($founderStyle === 'aurora'): ?>
            <div class="founder-aurora-halo"></div>
          <?php endif; ?>
          <div class="founder-clean-card" id="founder3dCard">
            <img src="<?= e($founderPhotoUrl) ?>" alt="<?= e($founderName) ?>" class="founder-clean-img">
            <div class="founder-clean-shine"></div>
          </div>
          <div class="founder-clean-shadow"></div>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="p-4 p-lg-5 rounded-4" style="<?= $isDarkBio
            ? 'background:linear-gradient(145deg,#0F172A,#064E3B);color:#FFFFFF;border:1px solid rgba(52,211,153,0.3);box-shadow:0 24px 55px rgba(15,23,42,0.22);'
            : 'background:#FFFFFF;border:1px solid rgba(226,232,240,0.95);box-shadow:0 20px 50px rgba(15,23,42,0.06);' ?>">
          <span class="badge mb-3 px-3 py-2 rounded-pill" style="background:rgba(16,185,129,0.16);color:<?= $isDarkBio ? '#6EE7B7' : 'var(--primary)' ?>;font-weight:700;">
            <i class="bi bi-patch-check-fill me-1"></i> <?= e($founderBadge) ?>
          </span>
          <h3 class="fw-bold mb-1" style="color:<?= $isDarkBio ? '#FFFFFF' : 'var(--text-dark)' ?>;"><?= e($founderName) ?></h3>
          <p class="fw-semibold mb-3" style="color:var(--teal-cyan);"><?= e($founderRole) ?></p>
          <p style="color:<?= $isDarkBio ? '#CBD5E1' : 'var(--text-body)' ?>;line-height:1.8;">
            <?= e($founderBio) ?>
          </p>
          <div class="d-flex flex-wrap gap-2 mt-4">
            <a href="<?= e(getSetting('site_telegram', 'https://t.me/tepteng')) ?>" target="_blank" class="btn px-4 py-2 rounded-pill fw-bold text-white" style="background:linear-gradient(135deg,#0088cc,#00a8e8);">
              <i class="bi bi-telegram me-1"></i> Telegram
            </a>
            <a href="tel:<?= e(preg_replace('/\s+/', '', getSetting('site_phone', '+855 12 369 115'))) ?>" class="btn btn-primary-tepteng px-4 py-2 rounded-pill">
              <i class="bi bi-telephone-fill me-1"></i> <?= e(getSetting('site_phone', '+855 12 369 115')) ?>
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Static photo (no 3D motion) -->

    <div class="row g-4 justify-content-center">
      <?php
      $team = [
        [
          'name' => 'Lead Solutions Architect',
          'role' => 'Founder & Senior IT Engineer',
          'theme' => 'team-theme-emerald',
          'icon' => 'bi-person-badge-fill',
          'tag' => 'ARCHITECT',
          'certs' => 'CCNA 1, 2 & 3 Certified',
          'exp' => '10+ Yrs Exp'
        ],
        [
          'name' => 'Senior Network Technician',
          'role' => 'Network Installation Lead',
          'theme' => 'team-theme-cyan',
          'icon' => 'bi-router-fill',
          'tag' => 'NETWORK',
          'certs' => 'MikroTik & UniFi Certified',
          'exp' => 'Field Certified'
        ],
        [
          'name' => 'Surveillance & Security Lead',
          'role' => 'CCTV Systems Engineer',
          'theme' => 'team-theme-violet',
          'icon' => 'bi-camera-video-fill',
          'tag' => 'SECURITY',
          'certs' => 'Hikvision & IP Video Certified',
          'exp' => 'AI Vision Pro'
        ],
      ];

      foreach ($team as $i => $member): ?>
        <div class="col-lg-4 col-md-6">
          <div class="team-card fade-in animate-delay-<?= $i + 1 ?>">
            <div class="team-photo-stage">
              <div class="team-3d-avatar-wrap <?= $member['theme'] ?>">
                <div class="team-3d-glow"></div>
                <div class="team-3d-orbit"></div>
                <div class="team-3d-squircle">
                  <i class="bi <?= $member['icon'] ?> team-3d-icon"></i>
                  <span class="team-3d-tag"><?= $member['tag'] ?></span>
                </div>
                <span class="team-3d-status"></span>
              </div>
            </div>
            <div class="team-info">
              <h5><?= $member['name'] ?></h5>
              <p class="mb-2"><?= $member['role'] ?></p>
              <div class="d-flex align-items-center justify-content-center gap-2 flex-wrap">
                <span class="badge" style="background:rgba(16,185,129,0.12);color:var(--primary);font-size:0.78rem;font-weight:600;padding:6px 12px;border-radius:var(--radius-full);">
                  <i class="bi bi-patch-check-fill me-1"></i> <?= $member['certs'] ?>
                </span>
                <span class="badge" style="background:rgba(6,182,212,0.12);color:var(--teal-cyan);font-size:0.75rem;font-weight:700;padding:5px 10px;border-radius:var(--radius-full);">
                  <?= $member['exp'] ?>
                </span>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section section-padding">
  <div class="container text-center">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <h2 class="mb-3 fade-in">Ready to Build Your Network?</h2>
        <p class="mb-4 fade-in animate-delay-1">
          Partner with certified engineers for seamless, reliable, and enterprise-grade IT infrastructure.
        </p>
        <div class="fade-in animate-delay-2 d-flex align-items-center justify-content-center gap-3 flex-wrap">
          <a href="<?= BASE_URL ?>/contact.php" class="btn btn-accent">
            <i class="bi bi-envelope"></i> Get Free Consultation
          </a>
          <a href="tel:<?= e(preg_replace('/\s+/', '', getSetting('site_phone', '+85512345678'))) ?>" class="btn btn-outline-tepteng">
            <i class="bi bi-telephone"></i> Call Us Directly
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
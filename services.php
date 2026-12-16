<?php
/**
 * TEPTENG IT Solutions — Services Page
 */
$currentPage = 'services';
$pageTitle = 'Our Services';
$pageDescription = 'Professional IT services including network installation, CCTV security, PC repair, and site consultation. MikroTik, Ubiquiti, TP-Link, Ruijie specialists.';

require_once __DIR__ . '/includes/header.php';

// Fetch services from DB
try {
    $services = dbQuery("SELECT * FROM services WHERE is_active = 1 ORDER BY sort_order ASC");
} catch (Exception $e) {
    $services = [];
}
?>

<!-- Page Header -->
<section class="page-header">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-3">
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/"><?= __('nav.home') ?? 'Home' ?></a></li>
        <li class="breadcrumb-item active"><?= __('nav.services') ?? 'Services' ?></li>
      </ol>
    </nav>
    <div class="d-inline-flex align-items-center gap-2 mb-2 px-3 py-1 rounded-pill" style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.3); color: #A7F3D0; font-size: 0.82rem; font-weight: 600;">
      <span class="badge-pulse"></span> <?= __('services.badge') ?>
    </div>
    <h1><?= __('home.services_title') ?? 'Our Professional Services' ?></h1>
  </div>
</section>

<!-- Services Detail Section -->
<section class="section-padding">
  <div class="container">

    <?php if (!empty($services)):
      // Assign service configs & Tier-1 support metadata
      $serviceAnimations = [
        'bi-diagram-3'      => 'network',
        'bi-camera-video'   => 'cctv',
        'bi-pc-display'     => 'pc',
        'bi-clipboard-check'=> 'survey',
      ];

      $serviceMeta = [
        'network' => [
          'theme_console' => 'svc-console-emerald',
          'theme_avatar'  => 'team-theme-emerald',
          'shield_cls'    => '',
          'badge'         => 'TIER-1 ENTERPRISE SLA',
          'response'      => '< 15m Urgent SLA',
          'desc'          => 'Dedicated On-Call CCNA Engineer • 24/7 Monitoring',
          'metric_val'    => '99.99%',
          'metric_lbl'    => 'UPTIME TARGET',
          'cert_code'     => 'CCNA / MIKROTIK',
          'cert_title'    => 'Enterprise Certified',
          'hud_title'     => 'NET-OPS // TOPOLOGY MATRIX',
          'hud_badge'     => 'CARRIER-GRADE',
          'hud_icon'      => 'bi-diagram-3-fill'
        ],
        'cctv' => [
          'theme_console' => 'svc-console-cyan',
          'theme_avatar'  => 'team-theme-cyan',
          'shield_cls'    => 'tier1-3d-shield-cyan',
          'badge'         => 'TIER-1 SURVEILLANCE SLA',
          'response'      => '24/7 AI Watch',
          'desc'          => 'Zero Frame Drop Guarantee • Rapid Hardware Swap',
          'metric_val'    => '100% AES-256',
          'metric_lbl'    => 'ENCRYPTED NVR',
          'cert_code'     => 'NDAA / IP67',
          'cert_title'    => 'Hikvision & Dahua Pro',
          'hud_title'     => 'SURVEILLANCE-HUD // 4K AI NVR',
          'hud_badge'     => 'AI SURVEILLANCE',
          'hud_icon'      => 'bi-camera-video-fill'
        ],
        'pc' => [
          'theme_console' => 'svc-console-violet',
          'theme_avatar'  => 'team-theme-violet',
          'shield_cls'    => 'tier1-3d-shield-violet',
          'badge'         => 'TIER-1 HARDWARE LAB',
          'response'      => 'Same-Day Turnaround',
          'desc'          => 'Zero Data Loss Protocol • Original OEM Spare Parts',
          'metric_val'    => '90-Day',
          'metric_lbl'    => 'HARDWARE WARRANTY',
          'cert_code'     => 'COMPTIA A+',
          'cert_title'    => 'Cleanroom Servicing',
          'hud_title'     => 'HARDWARE-LAB // SILICON TELEMETRY',
          'hud_badge'     => 'DIAGNOSTICS OK',
          'hud_icon'      => 'bi-cpu-fill'
        ],
        'survey' => [
          'theme_console' => 'svc-console-amber',
          'theme_avatar'  => 'team-theme-emerald',
          'shield_cls'    => 'tier1-3d-shield-amber',
          'badge'         => 'TIER-1 FIELD AUDIT',
          'response'      => 'On-Site Within 24h',
          'desc'          => 'Comprehensive CAD Topology Blueprint & RF Heatmap',
          'metric_val'    => '0% OBLIGATION',
          'metric_lbl'    => 'FREE AUDIT QUOTE',
          'cert_code'     => 'CWNA / IEEE',
          'cert_title'    => 'Certified RF Standards',
          'hud_title'     => 'SPECTRUM-RF // HEATMAP ARCHITECTURE',
          'hud_badge'     => 'CALIBRATED',
          'hud_icon'      => 'bi-reception-4'
        ],
      ];

      foreach ($services as $i => $svc):
        $isEven     = ($i % 2 === 0);
        $animKey    = $serviceAnimations[$svc['icon']] ?? 'network';
        $cfg        = $serviceMeta[$animKey] ?? $serviceMeta['network'];
        $features   = !empty($svc['features']) ? array_filter(array_map('trim', explode("\n", $svc['features']))) : [];
        $longDesc   = $svc['long_description'] ?? $svc['description'];
        $lastClass  = ($i < count($services) - 1) ? 'border-bottom:1px solid var(--border-light);' : '';
        $rowReverse = !$isEven ? 'flex-lg-row-reverse' : '';
    ?>
    <div class="row align-items-center gy-5 gx-4 gx-lg-5 mb-5 pb-5 <?= $rowReverse ?>" style="<?= $lastClass ?>">

      <!-- Service Visual / 3D Console Card -->
      <div class="col-lg-6 <?= $isEven ? 'slide-left' : 'slide-right' ?>">
        <div class="svc-console-3d <?= $cfg['theme_console'] ?>">
          <!-- Console Top Bar -->
          <div class="svc-console-top-bar">
            <div class="noc-dots">
              <span class="dot dot-red"></span>
              <span class="dot dot-yellow"></span>
              <span class="dot dot-green"></span>
            </div>
            <div class="noc-title">
              <i class="bi <?= $cfg['hud_icon'] ?> text-emerald"></i> <?= $cfg['hud_title'] ?>
            </div>
            <div class="noc-status-pill">
              <span class="live-pulse"></span> <?= $cfg['hud_badge'] ?>
            </div>
          </div>

          <!-- Dynamic 3D Hardware / Stage Display -->
          <?php if ($animKey === 'network'): ?>
            <div class="svc-console-stage">
              <!-- Top Node: Core Router Gateway -->
              <div class="topo-node-3d mb-2">
                <div class="d-flex align-items-center gap-3">
                  <div class="topo-icon-3d topo-icon-emerald">
                    <i class="bi bi-router-fill"></i>
                  </div>
                  <div>
                    <div style="font-weight: 700; color: #FFFFFF; font-size: 0.92rem;">MikroTik Cloud Core Gateway (CCR2004)</div>
                    <small style="color: #94A3B8; font-size: 0.74rem;">Dual 10G SFP+ Uplink • BGP Multi-Homed Active</small>
                  </div>
                </div>
                <span class="stat-badge text-emerald">10G WAN ACTIVE</span>
              </div>

              <!-- Connecting Bus with Pulsing Laser -->
              <div class="text-center my-1" style="color: #34D399; opacity: 0.85;">
                <i class="bi bi-arrow-down-up fs-6" style="animation: ledBlink 1.2s infinite;"></i>
              </div>

              <!-- Mid Node: Enterprise Switching Matrix -->
              <div class="topo-node-3d mb-2">
                <div class="d-flex align-items-center gap-3">
                  <div class="topo-icon-3d topo-icon-cyan">
                    <i class="bi bi-hdd-network-fill"></i>
                  </div>
                  <div>
                    <div style="font-weight: 700; color: #FFFFFF; font-size: 0.92rem;">UniFi USW-Pro 24-PoE Switch Matrix</div>
                    <small style="color: #94A3B8; font-size: 0.74rem;">VLAN 10/20/30 • 802.1Q QoS Bandwidth Priority</small>
                  </div>
                </div>
                <span class="stat-badge text-cyan">24-PORT PoE+</span>
              </div>

              <!-- Connecting Bus with Pulsing Laser -->
              <div class="text-center my-1" style="color: #22D3EE; opacity: 0.85;">
                <i class="bi bi-arrow-down-up fs-6" style="animation: ledBlink 1.4s infinite;"></i>
              </div>

              <!-- Bottom Row: High-Density Endpoints -->
              <div class="row g-2 mb-2">
                <div class="col-6">
                  <div class="topo-endpoint-3d">
                    <div class="topo-icon-3d topo-icon-violet">
                      <i class="bi bi-wifi"></i>
                    </div>
                    <span style="font-size: 0.8rem; font-weight: 700; color: #FFFFFF; display: block;">Wi-Fi 6 U6-Pro AP</span>
                    <small style="font-size: 0.68rem; color: #94A3B8;">4.8 Gbps OFDMA Mesh</small>
                  </div>
                </div>
                <div class="col-6">
                  <div class="topo-endpoint-3d">
                    <div class="topo-icon-3d topo-icon-emerald">
                      <i class="bi bi-shield-check"></i>
                    </div>
                    <span style="font-size: 0.8rem; font-weight: 700; color: #FFFFFF; display: block;">Hardware Firewall</span>
                    <small style="font-size: 0.68rem; color: #94A3B8;">Deep Packet Inspection</small>
                  </div>
                </div>
              </div>

              <!-- Live Telemetry Status Strip -->
              <div class="d-flex align-items-center justify-content-between pt-2 border-top border-secondary border-opacity-25" style="font-size: 0.72rem; color: #94A3B8;">
                <div><span class="text-white fw-bold">Throughput:</span> <span class="text-emerald fw-bold">9.84 Gbps</span></div>
                <div><span class="text-white fw-bold">Latency:</span> <span class="text-cyan fw-bold">1.2 ms</span></div>
                <div><span class="text-white fw-bold">Drop:</span> <span class="text-emerald fw-bold">0.00%</span></div>
              </div>
            </div>

          <?php elseif ($animKey === 'cctv'): ?>
            <div class="svc-console-stage">
              <!-- CCTV 3D AI HUD Scope -->
              <div class="cctv-hud-scope">
                <div class="cctv-grid-crosshair"></div>
                <div class="cctv-sweep-laser"></div>

                <!-- Center 3D Camera Lens & Target -->
                <div style="position: relative; z-index: 3; text-align: center;">
                  <div class="topo-icon-3d topo-icon-cyan mx-auto mb-2" style="width: 58px; height: 58px; font-size: 1.8rem;">
                    <i class="bi bi-camera-video-fill"></i>
                  </div>
                  <div style="font-weight: 800; font-size: 0.88rem; color: #FFFFFF; letter-spacing: 0.04em;">HIKVISION / DAHUA AI TURRET</div>
                  <small style="color: #67E8F9; font-size: 0.72rem; font-family: monospace;">SMART DUAL-LIGHT IR ACTIVE</small>
                </div>

                <!-- 3D Target Detected Bounding Box -->
                <div class="cctv-target-box" style="top: 14px; left: 14px;">
                  <div style="font-family: monospace; font-size: 0.68rem; font-weight: 800; color: #22D3EE;">[AI TARGET #804] HUMAN</div>
                  <small style="font-size: 0.62rem; color: #E2E8F0;">CONF: 99.8% • SPEED 1.4m/s</small>
                </div>

                <!-- Live Recording Badge -->
                <div style="position: absolute; top: 14px; right: 14px; background: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.4); padding: 3px 8px; border-radius: 6px; font-family: monospace; font-size: 0.68rem; color: #FCA5A5; font-weight: 800;">
                  <span class="dot dot-red d-inline-block me-1" style="width: 6px; height: 6px; animation: ledBlink 1s infinite;"></span> REC 4K UHD
                </div>

                <!-- Perimeter Zone Tag -->
                <div style="position: absolute; bottom: 12px; left: 14px; background: rgba(0, 0, 0, 0.4); border: 1px solid rgba(255, 255, 255, 0.1); padding: 3px 8px; border-radius: 6px; font-family: monospace; font-size: 0.65rem; color: #94A3B8;">
                  ZONE: PERIMETER ENTRANCE • 30 FPS
                </div>
              </div>

              <!-- Live CCTV Telemetry Strip -->
              <div class="d-flex align-items-center justify-content-between pt-3 mt-2 border-top border-secondary border-opacity-25" style="font-size: 0.72rem; color: #94A3B8;">
                <div><span class="text-white fw-bold">Stream:</span> <span class="text-cyan fw-bold">3840×2160 (H.265+)</span></div>
                <div><span class="text-white fw-bold">Storage:</span> <span class="text-emerald fw-bold">16-CH NVR (30-Day)</span></div>
                <div><span class="text-white fw-bold">Security:</span> <span class="text-cyan fw-bold">AES-256 Encrypted</span></div>
              </div>
            </div>

          <?php elseif ($animKey === 'pc'): ?>
            <div class="svc-console-stage">
              <!-- PC Hardware Diagnostic Bay Grid -->
              <div class="pc-diag-grid mb-3">
                <!-- CPU Diagnostic Card -->
                <div class="pc-diag-card">
                  <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="d-flex align-items-center gap-2">
                      <i class="bi bi-cpu-fill text-emerald" style="font-size: 1.1rem;"></i>
                      <span style="font-weight: 700; font-size: 0.8rem; color: #FFFFFF;">CPU Thermals</span>
                    </div>
                    <span class="badge" style="background: rgba(16, 185, 129, 0.18); color: #34D399; font-size: 0.65rem;">PASS</span>
                  </div>
                  <div style="font-family: monospace; font-size: 0.88rem; font-weight: 800; color: #FFFFFF;">38°C <span style="font-size: 0.7rem; color: #94A3B8;">/ Stress OK</span></div>
                  <small style="color: #94A3B8; font-size: 0.66rem;">Full Core Throttle Cleared</small>
                </div>

                <!-- NVMe Storage Diagnostic Card -->
                <div class="pc-diag-card">
                  <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="d-flex align-items-center gap-2">
                      <i class="bi bi-device-ssd-fill text-cyan" style="font-size: 1.1rem;"></i>
                      <span style="font-weight: 700; font-size: 0.8rem; color: #FFFFFF;">NVMe Gen4 SSD</span>
                    </div>
                    <span class="badge" style="background: rgba(6, 182, 212, 0.18); color: #38BDF8; font-size: 0.65rem;">100% HEALTH</span>
                  </div>
                  <div style="font-family: monospace; font-size: 0.88rem; font-weight: 800; color: #FFFFFF;">5,400 MB/s <span style="font-size: 0.7rem; color: #94A3B8;">R/W</span></div>
                  <small style="color: #94A3B8; font-size: 0.66rem;">SMART Sectors Flawless</small>
                </div>

                <!-- RAM Diagnostic Card -->
                <div class="pc-diag-card">
                  <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="d-flex align-items-center gap-2">
                      <i class="bi bi-memory" style="font-size: 1.1rem; color: #A78BFA;"></i>
                      <span style="font-weight: 700; font-size: 0.8rem; color: #FFFFFF;">DDR5 Memory</span>
                    </div>
                    <span class="badge" style="background: rgba(139, 92, 246, 0.18); color: #C4B5FD; font-size: 0.65rem;">VERIFIED</span>
                  </div>
                  <div style="font-family: monospace; font-size: 0.88rem; font-weight: 800; color: #FFFFFF;">64GB <span style="font-size: 0.7rem; color: #94A3B8;">Dual-Channel</span></div>
                  <small style="color: #94A3B8; font-size: 0.66rem;">MemTest86: 0 Faults</small>
                </div>

                <!-- Power Rail Diagnostic Card -->
                <div class="pc-diag-card">
                  <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="d-flex align-items-center gap-2">
                      <i class="bi bi-lightning-charge-fill" style="font-size: 1.1rem; color: #FBBF24;"></i>
                      <span style="font-weight: 700; font-size: 0.8rem; color: #FFFFFF;">Power Rails</span>
                    </div>
                    <span class="badge" style="background: rgba(245, 158, 11, 0.18); color: #FCD34D; font-size: 0.65rem;">STABLE</span>
                  </div>
                  <div style="font-family: monospace; font-size: 0.88rem; font-weight: 800; color: #FFFFFF;">12.04V / 5.01V</div>
                  <small style="color: #94A3B8; font-size: 0.66rem;">Clean VRM Ripple Filtered</small>
                </div>
              </div>

              <!-- Live Lab Telemetry Strip -->
              <div class="d-flex align-items-center justify-content-between pt-2 border-top border-secondary border-opacity-25" style="font-size: 0.72rem; color: #94A3B8;">
                <div><span class="text-white fw-bold">Turnaround:</span> <span class="text-emerald fw-bold">Same-Day Diagnostic</span></div>
                <div><span class="text-white fw-bold">Data Privacy:</span> <span class="text-cyan fw-bold">100% Vault Safe</span></div>
                <div><span class="text-white fw-bold">Parts:</span> <span class="text-emerald fw-bold">Genuine OEM</span></div>
              </div>
            </div>

          <?php elseif ($animKey === 'survey'): ?>
            <div class="svc-console-stage">
              <!-- RF Spectrum Heatmap Radar Scope -->
              <div class="rf-heatmap-scope">
                <div class="rf-radar-ring" style="width: 80px; height: 80px;"></div>
                <div class="rf-radar-ring" style="width: 140px; height: 140px;"></div>
                <div class="rf-radar-ring" style="width: 200px; height: 200px;"></div>
                <div class="cctv-sweep-laser" style="background: conic-gradient(from 0deg at 50% 50%, rgba(245, 158, 11, 0.3) 0deg, transparent 65deg, transparent 360deg);"></div>

                <!-- Center 3D Spectrum Radar Core -->
                <div style="position: relative; z-index: 3; text-align: center;">
                  <div class="topo-icon-3d topo-icon-amber mx-auto mb-2" style="width: 58px; height: 58px; font-size: 1.8rem; background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%); box-shadow: 0 10px 22px rgba(245, 158, 11, 0.4);">
                    <i class="bi bi-reception-4"></i>
                  </div>
                  <div style="font-weight: 800; font-size: 0.88rem; color: #FFFFFF; letter-spacing: 0.04em;">RF SPECTRUM HEATMAP</div>
                  <small style="color: #FCD34D; font-size: 0.72rem; font-family: monospace;">TRI-BAND 2.4 / 5 / 6 GHz ANALYZED</small>
                </div>

                <!-- Zone Signal Pill 1 -->
                <div style="position: absolute; top: 14px; left: 14px; background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(16, 185, 129, 0.4); padding: 4px 10px; border-radius: 6px; font-family: monospace; font-size: 0.68rem; color: #6EE7B7;">
                  ZONE A: -42 dBm (EXCELLENT)
                </div>

                <!-- Zone Signal Pill 2 -->
                <div style="position: absolute; top: 14px; right: 14px; background: rgba(6, 182, 212, 0.2); border: 1px solid rgba(6, 182, 212, 0.4); padding: 4px 10px; border-radius: 6px; font-family: monospace; font-size: 0.68rem; color: #67E8F9;">
                  PoE BUDGET: 280W / 370W
                </div>

                <!-- Calibration Standard -->
                <div style="position: absolute; bottom: 12px; left: 14px; background: rgba(0, 0, 0, 0.4); border: 1px solid rgba(255, 255, 255, 0.1); padding: 3px 8px; border-radius: 6px; font-family: monospace; font-size: 0.65rem; color: #94A3B8;">
                  CWNA / IEEE 802.11ax ACCREDITED
                </div>
              </div>

              <!-- Live Survey Telemetry Strip -->
              <div class="d-flex align-items-center justify-content-between pt-3 mt-2 border-top border-secondary border-opacity-25" style="font-size: 0.72rem; color: #94A3B8;">
                <div><span class="text-white fw-bold">Blueprint:</span> <span class="text-cyan fw-bold">CAD Topology Ready</span></div>
                <div><span class="text-white fw-bold">BOM Spec:</span> <span class="text-emerald fw-bold">Cost Optimized</span></div>
                <div><span class="text-white fw-bold">Obligation:</span> <span class="text-emerald fw-bold">0% Commitment</span></div>
              </div>
            </div>

          <?php else: ?>
            <div class="svc-console-stage text-center py-4">
              <div class="topo-icon-3d topo-icon-emerald mx-auto mb-3" style="width: 72px; height: 72px; font-size: 2.2rem;">
                <i class="bi <?= e($svc['icon']) ?>"></i>
              </div>
              <h5 class="text-white fw-bold mb-1"><?= e($svc['name']) ?></h5>
              <p class="text-muted small mb-0">Professional Enterprise Grade Implementation</p>
            </div>
          <?php endif; ?>

          <!-- 3D Tier-1 Support Telemetry & SLA Footer Bar (Line Center) -->
          <div class="tier1-support-bar-3d">
            <!-- Col 1: 3D Shield & Tier-1 Brand -->
            <div class="tier1-stat-col">
              <div class="tier1-3d-shield <?= $cfg['shield_cls'] ?>">
                <i class="bi bi-shield-fill-check"></i>
              </div>
              <div class="tier1-stat-meta">
                <div class="tier1-stat-val text-white">Tier-1 Support</div>
                <div class="tier1-stat-lbl text-emerald">
                  <span class="live-pulse"></span> <?= $cfg['response'] ?>
                </div>
              </div>
            </div>

            <div class="tier1-stat-divider"></div>

            <!-- Col 2: Telemetry SLA Metric -->
            <div class="tier1-stat-col">
              <div class="tier1-stat-meta text-center">
                <div class="tier1-stat-val text-emerald"><?= $cfg['metric_val'] ?></div>
                <div class="tier1-stat-lbl"><?= $cfg['metric_lbl'] ?></div>
              </div>
            </div>

            <div class="tier1-stat-divider"></div>

            <!-- Col 3: Certification Standard -->
            <div class="tier1-stat-col">
              <div class="tier1-stat-meta text-end">
                <div class="tier1-stat-val text-cyan"><?= $cfg['cert_code'] ?></div>
                <div class="tier1-stat-lbl"><?= $cfg['cert_title'] ?></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Service Details Text -->
      <div class="col-lg-6 <?= $isEven ? 'slide-right' : 'slide-left' ?>">
        <div class="d-flex align-items-center gap-3 mb-3">
          <div class="team-3d-avatar-wrap <?= $cfg['theme_avatar'] ?>" style="width: 68px; height: 68px; flex-shrink: 0; margin: 0;">
            <div class="team-3d-glow"></div>
            <div class="team-3d-orbit" style="inset: -4px;"></div>
            <div class="team-3d-squircle" style="width: 60px; height: 60px; border-radius: 18px;">
              <i class="bi <?= e($svc['icon']) ?> team-3d-icon" style="font-size: 1.6rem;"></i>
            </div>
            <span class="team-3d-status" style="width: 13px; height: 13px;"></span>
          </div>
          <div>
            <span class="text-uppercase fw-bold text-teal" style="font-size: 0.8rem; letter-spacing: 1px;">Service #0<?= $i + 1 ?></span>
            <h3 class="mb-0" style="font-weight: 800; letter-spacing: -0.02em;"><?= e($svc['name']) ?></h3>
          </div>
        </div>

        <p style="font-size:1.05rem;color:var(--text-body);line-height:1.8;margin-bottom:1.5rem;">
          <?= e($longDesc) ?>
        </p>

        <?php if (!empty($features)): ?>
        <ul class="list-unstyled mb-4">
          <?php foreach ($features as $feature): ?>
          <li class="d-flex gap-2 mb-2">
            <i class="bi bi-check-circle-fill" style="color:var(--primary-light);margin-top:3px;flex-shrink:0;"></i>
            <span style="font-size: 0.96rem; font-weight: 500; color: var(--text-dark);"><?= e($feature) ?></span>
          </li>
          <?php endforeach; ?>
        </ul>
        <?php endif; ?>

        <div class="d-flex align-items-center gap-3 flex-wrap mb-4">
          <?php if ($svc['price_type'] === 'fixed' && $svc['base_price']): ?>
            <div><span class="badge" style="background:rgba(16,185,129,0.15);color:var(--primary);font-size:0.95rem;font-weight:700;padding:8px 16px;border-radius:var(--radius-full);border:1px solid rgba(16,185,129,0.3);">Starting from <?= formatPrice($svc['base_price']) ?></span></div>
          <?php elseif ($svc['price_type'] === 'hourly' && $svc['base_price']): ?>
            <div><span class="badge" style="background:rgba(6,182,212,0.15);color:var(--teal-cyan);font-size:0.95rem;font-weight:700;padding:8px 16px;border-radius:var(--radius-full);border:1px solid rgba(6,182,212,0.3);"><?= formatPrice($svc['base_price']) ?> / hour</span></div>
          <?php else: ?>
            <div><span class="badge" style="background:rgba(15,23,42,0.08);color:var(--text-muted);font-size:0.85rem;font-weight:600;padding:6px 14px;border-radius:var(--radius-full);">Custom Project Quote</span></div>
          <?php endif; ?>
        </div>

        <a href="<?= BASE_URL ?>/contact.php" class="btn btn-primary-tepteng">
          <i class="bi bi-chat-dots"></i> Request Consultation & Quote
        </a>
      </div>
    </div>

    <?php endforeach; ?>

    <?php else: ?>
    <div class="text-center py-5">
      <i class="bi bi-tools" style="font-size:3rem;color:var(--primary);opacity:0.4;"></i>
      <h4 class="mt-3 text-muted">No services found</h4>
      <p class="text-muted">Add services from the <a href="<?= BASE_URL ?>/admin/services-manage.php">Admin Dashboard</a>.</p>
    </div>
    <?php endif; ?>

  </div>
</section>

<!-- Brands We Work With -->
<section class="section-padding-sm bg-light-green">
  <div class="container">
    <div class="section-title">
      <div class="subtitle">Brands We Trust</div>
      <h2>Our Technology Partners</h2>
      <p>Authorized and certified deployment partner for the world's leading networking brands</p>
    </div>
    
    <style>
      .partners-marquee-wrapper {
        width: 100%;
        overflow: hidden;
        position: relative;
        padding: 1.5rem 0 2.5rem;
      }
      .partners-marquee-wrapper::before,
      .partners-marquee-wrapper::after {
        content: '';
        position: absolute;
        top: 0;
        width: 100px;
        height: 100%;
        z-index: 2;
        pointer-events: none;
      }
      .partners-marquee-wrapper::before {
        left: 0;
        background: linear-gradient(to right, var(--bg-light) 0%, transparent 100%);
      }
      .partners-marquee-wrapper::after {
        right: 0;
        background: linear-gradient(to left, var(--bg-light) 0%, transparent 100%);
      }
      .partners-marquee {
        display: flex;
        width: max-content;
        animation: scroll-marquee 25s linear infinite;
        gap: 2rem;
      }
      .partners-marquee:hover {
        animation-play-state: paused;
      }
      @keyframes scroll-marquee {
        0% { transform: translateX(0); }
        100% { transform: translateX(calc(-50% - 1rem)); }
      }
      .brand-card {
        width: 170px;
        height: 85px;
        background: #FFFFFF;
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        transition: var(--transition);
        border: 1px solid var(--border-color);
        filter: grayscale(100%) opacity(0.65);
        cursor: pointer;
        padding: 1rem 1.25rem;
      }
      .brand-card:hover {
        filter: grayscale(0%) opacity(1);
        transform: translateY(-6px);
        box-shadow: 0 15px 30px rgba(16,185,129,0.15);
        border-color: rgba(16,185,129,0.35);
      }
      .brand-card svg {
        width: 100%;
        height: 100%;
      }
    </style>
    
    <div class="partners-marquee-wrapper">
      <div class="partners-marquee">
        <?php
        $brands = [
          [
            'name' => 'MikroTik',
            'svg' => '<svg viewBox="0 0 100 30"><text x="50" y="20" font-family="Inter, sans-serif" font-weight="900" font-size="20" text-anchor="middle" font-style="italic" fill="#0F172A">Mikro<tspan fill="#10B981">Tik</tspan></text></svg>'
          ],
          [
            'name' => 'TP-Link',
            'svg' => '<svg viewBox="0 0 100 30"><text x="50" y="20" font-family="Inter, sans-serif" font-weight="800" font-size="18" text-anchor="middle" fill="#14B8A6">tp-link</text></svg>'
          ],
          [
            'name' => 'Ubiquiti',
            'svg' => '<svg viewBox="0 0 100 30"><path d="M40,20 L40,12 C40,9 43,7 46,7 C49,7 52,9 52,12 L52,20 M52,20 L52,24 C52,26 49,27 46,27 C43,27 40,26 38,24" fill="none" stroke="#0284C7" stroke-width="3" stroke-linecap="round"/><circle cx="58" cy="17" r="2.5" fill="#0284C7"/></svg>'
          ],
          [
            'name' => 'Ruijie',
            'svg' => '<svg viewBox="0 0 100 30"><text x="50" y="21" font-family="Inter, sans-serif" font-weight="900" font-size="18" text-anchor="middle" fill="#E11D48">Ruijie</text></svg>'
          ],
          [
            'name' => 'Cisco',
            'svg' => '<svg viewBox="0 0 100 30"><g fill="#0284C7"><rect x="30" y="14" width="2" height="6" rx="1"/><rect x="36" y="10" width="2" height="10" rx="1"/><rect x="42" y="6" width="2" height="14" rx="1"/><rect x="48" y="2" width="2" height="18" rx="1"/><rect x="54" y="6" width="2" height="14" rx="1"/><rect x="60" y="10" width="2" height="10" rx="1"/><rect x="66" y="14" width="2" height="6" rx="1"/></g><text x="50" y="29" font-family="Inter, sans-serif" font-weight="bold" font-size="9" text-anchor="middle" fill="#0284C7">CISCO</text></svg>'
          ],
          [
            'name' => 'Hikvision',
            'svg' => '<svg viewBox="0 0 100 30"><text x="50" y="21" font-family="Inter, sans-serif" font-weight="900" font-size="15" text-anchor="middle" fill="#DC2626" font-style="italic">HIKVISION</text></svg>'
          ],
          [
            'name' => 'Dahua',
            'svg' => '<svg viewBox="0 0 100 30"><text x="50" y="21" font-family="Inter, sans-serif" font-weight="900" font-size="18" text-anchor="middle" fill="#DC2626">dahua</text></svg>'
          ]
        ];
        
        $sliderBrands = array_merge($brands, $brands);
        
        foreach ($sliderBrands as $brand): ?>
        <div class="brand-card" title="<?= $brand['name'] ?>">
          <?= $brand['svg'] ?>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section section-padding">
  <div class="container text-center">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <h2 class="mb-3 fade-in">Need a Custom Network Architecture?</h2>
        <p class="mb-4 fade-in animate-delay-1">
          Every site has unique topology requirements. Contact our engineers for an on-site survey and customized quotation.
        </p>
        <div class="fade-in animate-delay-2 d-flex align-items-center justify-content-center gap-3 flex-wrap">
          <a href="<?= BASE_URL ?>/contact.php" class="btn btn-accent">
            <i class="bi bi-chat-dots"></i> Get Free Quote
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

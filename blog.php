<?php
/**
 * TEPTENG IT Solutions — Blog Listing Page
 */
$currentPage = 'blog';
$pageTitle = 'Blog & Knowledge Base';
$pageDescription = 'IT tips, networking guides, setup tutorials, and industry news from TEPTENG IT Solutions.';

require_once __DIR__ . '/includes/header.php';

$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 9;

// Fetch blog posts
try {
    $countResult = dbQueryOne("SELECT COUNT(*) as total FROM blog_posts WHERE status = 'published'");
    $totalPosts = $countResult['total'] ?? 0;
    $pagination = paginate($totalPosts, $perPage, $page);
    
    $posts = dbQuery("
        SELECT bp.*, u.name as author_name
        FROM blog_posts bp
        LEFT JOIN users u ON bp.author_id = u.id
        WHERE bp.status = 'published'
        ORDER BY bp.published_at DESC
        LIMIT $perPage OFFSET {$pagination['offset']}
    ");
} catch (Exception $e) {
    $posts = [];
    $totalPosts = 0;
    $pagination = paginate(0, $perPage, 1);
}
?>

<!-- Page Header -->
<section class="page-header">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-3">
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/"><?= __('nav.home') ?? 'Home' ?></a></li>
        <li class="breadcrumb-item active"><?= __('nav.blog') ?? 'Blog' ?></li>
      </ol>
    </nav>
    <div class="d-inline-flex align-items-center gap-2 mb-2 px-3 py-1 rounded-pill" style="background: rgba(16, 185, 129, 0.15); border: 1px solid rgba(16, 185, 129, 0.3); color: #A7F3D0; font-size: 0.82rem; font-weight: 600;">
      <span class="badge-pulse"></span> Network Tutorials • MikroTik Guides • Cyber Security
    </div>
    <h1><?= __('blog.page_title') ?? 'Knowledge Base & Insights' ?></h1>
    <p class="lead mb-0" style="max-width: 650px; font-size: 1.05rem; color: #CBD5E1;">
      <?= e($pageDescription) ?>
    </p>
  </div>
</section>

<!-- Blog Listing -->
<section class="section-padding">
  <div class="container">
    
    <?php if (!empty($posts)): ?>
    <div class="row g-4">
      <?php foreach ($posts as $i => $post): 
        // Derive category pill
        $titleLower = strtolower($post['title']);
        $tag = 'IT Engineering';
        if (strpos($titleLower, 'vpn') !== false) {
            $tag = 'VPN & Remote Access';
        } elseif (strpos($titleLower, 'vlan') !== false) {
            $tag = 'VLAN & Segmentation';
        } elseif (strpos($titleLower, 'mikrotik') !== false || strpos($titleLower, 'routeros') !== false) {
            $tag = 'MikroTik RouterOS';
        } elseif (strpos($titleLower, 'wifi') !== false || strpos($titleLower, 'unifi') !== false) {
            $tag = 'Wireless Infrastructure';
        } elseif (strpos($titleLower, 'cctv') !== false) {
            $tag = 'Surveillance Security';
        }
      ?>
      <div class="col-lg-4 col-md-6">
        <div class="blog-card fade-in animate-delay-<?= ($i % 3) + 1 ?>">
          
          <div class="blog-image">
            <span class="blog-badge-tag"><i class="bi bi-tag-fill me-1"></i> <?= $tag ?></span>
            
            <?php if (!empty($post['youtube_url'])): ?>
              <span class="blog-badge-video"><i class="bi bi-play-circle-fill"></i> Video Guide</span>
            <?php endif; ?>

            <a href="<?= BASE_URL ?>/blog-post.php?slug=<?= e($post['slug']) ?>" class="d-block w-100 h-100">
              <?php if ($post['image'] && file_exists(UPLOADS_PATH . $post['image'])): ?>
                <img src="<?= UPLOADS_URL ?>/<?= e($post['image']) ?>" alt="<?= e($post['title']) ?>">
              <?php else: ?>
                <div style="width:100%;height:100%;background:linear-gradient(135deg, #0F172A, #1E293B);display:flex;flex-direction:column;align-items:center;justify-content:center;color:#64748B;">
                  <i class="bi bi-journal-richtext text-emerald" style="font-size:2.8rem;opacity:0.6;margin-bottom:0.5rem;"></i>
                  <span style="font-size:0.75rem;letter-spacing:1px;text-transform:uppercase;color:#94A3B8;">TEPTENG Engineering</span>
                </div>
              <?php endif; ?>
            </a>
          </div>

          <div class="blog-body">
            <div class="blog-meta">
              <span><i class="bi bi-calendar3"></i> <?= date('M d, Y', strtotime($post['published_at'] ?? $post['created_at'])) ?></span>
              <span><i class="bi bi-person"></i> <?= e($post['author_name'] ?? 'TEPTENG Admin') ?></span>
              <?php if (isset($post['views']) && $post['views'] > 0): ?>
                <span><i class="bi bi-eye"></i> <?= number_format($post['views']) ?></span>
              <?php endif; ?>
            </div>

            <h5 class="blog-title">
              <a href="<?= BASE_URL ?>/blog-post.php?slug=<?= e($post['slug']) ?>"><?= e($post['title']) ?></a>
            </h5>

            <p class="blog-excerpt">
              <?= e(truncate($post['excerpt'] ?? strip_tags($post['content'] ?? ''), 120)) ?>
            </p>

            <div class="d-flex align-items-center justify-content-between pt-2 border-top mt-auto" style="border-color: rgba(226, 232, 240, 0.7) !important;">
              <a href="<?= BASE_URL ?>/blog-post.php?slug=<?= e($post['slug']) ?>" class="card-link">
                <?= __('blog.read_more') ?? 'Read Article' ?> <i class="bi bi-arrow-right"></i>
              </a>
              <?php if (!empty($post['youtube_url'])): ?>
                <span class="badge rounded-pill bg-danger-subtle text-danger" style="font-size: 0.72rem; font-weight: 700;">
                  <i class="bi bi-youtube me-1"></i> YouTube
                </span>
              <?php endif; ?>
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
          <a class="page-link" href="<?= BASE_URL ?>/blog.php?page=<?= $page - 1 ?>"><i class="bi bi-chevron-left"></i></a>
        </li>
        <?php for ($p = 1; $p <= $pagination['total_pages']; $p++): ?>
        <li class="page-item <?= $p === $page ? 'active' : '' ?>">
          <a class="page-link" href="<?= BASE_URL ?>/blog.php?page=<?= $p ?>">
            <?= $p ?>
          </a>
        </li>
        <?php endfor; ?>
        <li class="page-item <?= !$pagination['has_next'] ? 'disabled' : '' ?>">
          <a class="page-link" href="<?= BASE_URL ?>/blog.php?page=<?= $page + 1 ?>"><i class="bi bi-chevron-right"></i></a>
        </li>
      </ul>
    </nav>
    <?php endif; ?>
    
    <?php else: ?>
    <!-- Fallback default posts when DB has no published posts -->
    <div class="row g-4">
      <?php
      $defaultPosts = [
        ['title' => 'How to Choose the Right MikroTik Router for Your Business', 'tag' => 'MikroTik RouterOS', 'excerpt' => 'A comprehensive guide to selecting the perfect MikroTik router based on your network size, bandwidth needs, and budget.', 'date' => '2026-07-15', 'icon' => 'bi-router'],
        ['title' => '5 Tips for Better WiFi Coverage in Large Offices', 'tag' => 'Wireless Infrastructure', 'excerpt' => 'Maximize your wireless performance with proper AP placement, channel selection, and interference management.', 'date' => '2026-07-10', 'icon' => 'bi-wifi'],
        ['title' => 'UniFi vs MikroTik: Which is Right for You?', 'tag' => 'Equipment Comparison', 'excerpt' => 'An honest comparison of two popular networking brands to help you make an informed decision for your project.', 'date' => '2026-07-05', 'icon' => 'bi-arrow-left-right'],
        ['title' => 'Setting Up VLANs on MikroTik RouterOS', 'tag' => 'VLAN & Security', 'excerpt' => 'Step-by-step guide to configuring VLANs for network segmentation and improved security on your MikroTik router.', 'date' => '2026-06-28', 'icon' => 'bi-diagram-3'],
        ['title' => 'CCTV Camera Placement Best Practices', 'tag' => 'Surveillance Security', 'excerpt' => 'Learn where to position your security cameras for maximum coverage and optimal image quality, day and night.', 'date' => '2026-06-20', 'icon' => 'bi-camera-video'],
        ['title' => 'Why You Should Upgrade to Cat6 Cabling', 'tag' => 'Structured Cabling', 'excerpt' => 'The benefits of Cat6 over Cat5e for future-proofing your network infrastructure and supporting higher speeds.', 'date' => '2026-06-15', 'icon' => 'bi-ethernet'],
      ];
      
      foreach ($defaultPosts as $i => $post): ?>
      <div class="col-lg-4 col-md-6">
        <div class="blog-card fade-in animate-delay-<?= ($i % 3) + 1 ?>">
          <div class="blog-image">
            <span class="blog-badge-tag"><i class="bi bi-tag-fill me-1"></i> <?= $post['tag'] ?></span>
            <div style="width:100%;height:100%;background:linear-gradient(135deg, #0F172A, #1E293B);display:flex;flex-direction:column;align-items:center;justify-content:center;">
              <i class="bi <?= $post['icon'] ?>" style="font-size:3rem;color:#10B981;opacity:0.7;margin-bottom:0.5rem;"></i>
              <span style="font-size:0.72rem;letter-spacing:1px;text-transform:uppercase;color:#94A3B8;">TEPTENG Guide</span>
            </div>
          </div>
          <div class="blog-body">
            <div class="blog-meta">
              <span><i class="bi bi-calendar3"></i> <?= date('M d, Y', strtotime($post['date'])) ?></span>
              <span><i class="bi bi-person"></i> TEPTENG Team</span>
            </div>
            <h5 class="blog-title"><a href="#"><?= $post['title'] ?></a></h5>
            <p class="blog-excerpt"><?= $post['excerpt'] ?></p>
            <div class="d-flex align-items-center justify-content-between pt-2 border-top mt-auto" style="border-color: rgba(226, 232, 240, 0.7) !important;">
              <a href="#" class="card-link">
                <?= __('blog.read_more') ?? 'Read Article' ?> <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

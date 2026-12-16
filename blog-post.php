<?php
/**
 * TEPTENG IT Solutions — Single Blog Post
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/auth.php';

$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
if (!$slug) {
    header('Location: ' . BASE_URL . '/blog.php');
    exit;
}

// Fetch post
try {
    $post = dbQueryOne("
        SELECT bp.*, u.name as author_name
        FROM blog_posts bp
        LEFT JOIN users u ON bp.author_id = u.id
        WHERE bp.slug = ? AND bp.status = 'published'
    ", [$slug]);
} catch (Exception $e) {
    $post = null;
}

if (!$post) {
    header('Location: ' . BASE_URL . '/blog.php');
    exit;
}

// Increment views
try {
    dbExecute("UPDATE blog_posts SET views = views + 1 WHERE id = ?", [$post['id']]);
} catch (Exception $e) {}

// Fetch recent posts for sidebar
try {
    $recentPosts = dbQuery("
        SELECT id, title, slug, published_at, image
        FROM blog_posts
        WHERE status = 'published' AND id != ?
        ORDER BY published_at DESC
        LIMIT 5
    ", [$post['id']]);
} catch (Exception $e) {
    $recentPosts = [];
}

$currentPage = 'blog';
$pageTitle = $post['title'];
$cleanContent = trim(strip_tags($post['content'] ?? ''));
$pageDescription = (!empty($post['excerpt']) && strlen(trim($post['excerpt'])) > 30)
    ? trim($post['excerpt'])
    : truncate($cleanContent ?: ($post['excerpt'] ?? $post['title']), 160);
$ogType = 'article';
if (!empty($post['image']) && file_exists(UPLOADS_PATH . $post['image'])) {
    $pageImage = SITE_URL . '/assets/uploads/' . $post['image'];
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Header -->
<style>
  .blog-post-header { padding: 95px 0 28px; }
  .blog-cover-wrap { background: #0B1120; overflow: hidden; text-align: center; }
  .blog-cover-img { width: 100%; height: auto; max-height: 460px; object-fit: contain; display: block; margin: 0 auto; }
  .blog-article-body { padding: 2.5rem; }
  .blog-article-title { font-size: 2.2rem; font-weight: 800; margin-bottom: 1.5rem; line-height: 1.35; letter-spacing: -0.02em; color: var(--text-dark); }
  @media (max-width: 767.98px) {
    .blog-post-header { padding: 88px 0 20px; }
    .blog-article-body { padding: 1.25rem; }
    .blog-article-title { font-size: 1.45rem; margin-bottom: 1rem; }
  }
</style>
<section class="page-header blog-post-header">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-2">
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/"><?= __('nav.home') ?? 'Home' ?></a></li>
        <li class="breadcrumb-item"><a href="<?= BASE_URL ?>/blog.php"><?= __('nav.blog') ?? 'Blog' ?></a></li>
        <li class="breadcrumb-item active"><?= e(truncate($post['title'], 45)) ?></li>
      </ol>
    </nav>
  </div>
</section>

<!-- Blog Post Content -->
<section class="section-padding" style="padding-top: 30px;">
  <div class="container">
    <div class="row g-5">
      
      <!-- Main Content -->
      <div class="col-lg-8">
        <article class="fade-in" style="background:var(--bg-card);border-radius:var(--radius-lg);overflow:hidden;border:1px solid rgba(226, 232, 240, 0.9);box-shadow:0 12px 35px rgba(0,0,0,0.04);">
          <!-- Featured Image -->
          <?php if ($post['image'] && file_exists(UPLOADS_PATH . $post['image'])): ?>
          <div class="blog-cover-wrap">
            <img src="<?= UPLOADS_URL ?>/<?= e($post['image']) ?>" alt="<?= e($post['title']) ?>" class="blog-cover-img">
          </div>
          <?php else: ?>
          <div style="height:220px;background:linear-gradient(135deg, #0F172A, #1E293B);display:flex;align-items:center;justify-content:center;">
            <i class="bi bi-journal-richtext text-emerald" style="font-size:4.5rem;opacity:0.4;"></i>
          </div>
          <?php endif; ?>
          
          <div class="blog-article-body">
            <!-- Meta & Tags -->
            <div class="d-flex align-items-center gap-3 mb-3 flex-wrap" style="font-size:0.85rem;color:#64748B;">
              <span class="d-inline-flex align-items-center gap-1"><i class="bi bi-calendar3 text-emerald"></i> <?= date('F d, Y', strtotime($post['published_at'] ?? $post['created_at'])) ?></span>
              <span class="d-inline-flex align-items-center gap-1"><i class="bi bi-person text-cyan"></i> <?= e($post['author_name'] ?? 'TEPTENG Admin') ?></span>
              <span class="d-inline-flex align-items-center gap-1"><i class="bi bi-eye"></i> <?= number_format($post['views'] ?? 0) ?> views</span>
              <?php if (!empty($post['youtube_url'])): ?>
                <span class="badge rounded-pill bg-danger-subtle text-danger px-2 py-1"><i class="bi bi-youtube me-1"></i> Video Tutorial</span>
              <?php endif; ?>
            </div>
            
            <h1 class="blog-article-title">
              <?= e($post['title']) ?>
            </h1>
            
            <!-- Content -->
            <div class="blog-content" style="font-size:1.06rem;line-height:1.95;color:#334155;">
              <?= nl2br(e($post['content'] ?? '')) ?>
            </div>

            <!-- YouTube Video Embed -->
            <?php if (!empty($post['youtube_url'])): ?>
            <div style="margin-top:2.5rem;padding:1.5rem;background:#0F172A;border-radius:var(--radius-lg);border:1px solid rgba(16,185,129,0.25);">
              <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 style="font-size:1.05rem;font-weight:700;margin:0;color:white;display:flex;align-items:center;gap:0.5rem;">
                  <i class="bi bi-youtube" style="color:#EF4444;font-size:1.35rem;"></i> <?= __('blog.video') ?? 'Video Tutorial' ?>
                </h5>
                <span class="badge rounded-pill" style="background:rgba(16,185,129,0.15);color:#34D399;font-size:0.75rem;">HD Walkthrough</span>
              </div>
              <div style="position:relative;padding-bottom:56.25%;height:0;border-radius:10px;overflow:hidden;background:#000;box-shadow:0 8px 30px rgba(0,0,0,0.5);">
                <iframe
                  src="https://www.youtube.com/embed/<?= e($post['youtube_url']) ?>?rel=0&modestbranding=1"
                  style="position:absolute;top:0;left:0;width:100%;height:100%;border:0;"
                  allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                  allowfullscreen
                  loading="lazy"
                  title="<?= e($post['title']) ?>">
                </iframe>
              </div>
            </div>
            <?php endif; ?>

            <!-- Share -->
            <div style="margin-top:2.5rem;padding-top:1.5rem;border-top:1px solid rgba(226, 232, 240, 0.8);" class="d-flex align-items-center justify-content-between flex-wrap gap-3">
              <h6 style="margin:0;font-weight:700;color:var(--text-dark);"><?= __('blog.share') ?? 'Share this Article:' ?></h6>
              <div class="d-flex gap-2">
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(SITE_URL . '/blog-post.php?slug=' . $post['slug']) ?>" target="_blank" 
                   style="width:38px;height:38px;border-radius:10px;background:#1877f2;display:flex;align-items:center;justify-content:center;color:white;text-decoration:none;transition:0.2s;" title="Share on Facebook">
                  <i class="bi bi-facebook"></i>
                </a>
                <a href="https://t.me/share/url?url=<?= urlencode(SITE_URL . '/blog-post.php?slug=' . $post['slug']) ?>&text=<?= urlencode($post['title']) ?>" target="_blank"
                   style="width:38px;height:38px;border-radius:10px;background:#0088cc;display:flex;align-items:center;justify-content:center;color:white;text-decoration:none;transition:0.2s;" title="Share on Telegram">
                  <i class="bi bi-telegram"></i>
                </a>
                <a href="https://twitter.com/intent/tweet?url=<?= urlencode(SITE_URL . '/blog-post.php?slug=' . $post['slug']) ?>&text=<?= urlencode($post['title']) ?>" target="_blank"
                   style="width:38px;height:38px;border-radius:10px;background:#0F172A;display:flex;align-items:center;justify-content:center;color:white;text-decoration:none;transition:0.2s;" title="Share on X">
                  <i class="bi bi-twitter-x"></i>
                </a>
              </div>
            </div>
          </div>
        </article>
      </div>
      
      <!-- Sidebar -->
      <div class="col-lg-4">
        <!-- Recent Posts -->
        <div style="background:var(--bg-card);border-radius:var(--radius-lg);padding:1.75rem;border:1px solid rgba(226, 232, 240, 0.9);box-shadow:0 6px 20px rgba(0,0,0,0.02);margin-bottom:1.5rem;">
          <h5 style="font-size:1.1rem;font-weight:700;margin-bottom:1.25rem;padding-bottom:0.75rem;border-bottom:1px solid rgba(226, 232, 240, 0.8);display:flex;align-items:center;gap:8px;">
            <i class="bi bi-journal-text text-emerald"></i> <?= __('blog.recent_posts') ?? 'Recent Articles' ?>
          </h5>
          <?php if (!empty($recentPosts)): ?>
            <?php foreach ($recentPosts as $rp): ?>
            <a href="<?= BASE_URL ?>/blog-post.php?slug=<?= e($rp['slug']) ?>" class="d-flex gap-3 mb-3 text-decoration-none group-item" style="transition:0.2s;">
              <div style="width:68px;height:68px;border-radius:10px;background:#0F172A;flex-shrink:0;display:flex;align-items:center;justify-content:center;overflow:hidden;border:1px solid rgba(226, 232, 240, 0.8);">
                <?php if (!empty($rp['image']) && file_exists(UPLOADS_PATH . $rp['image'])): ?>
                  <img src="<?= UPLOADS_URL ?>/<?= e($rp['image']) ?>" alt="" style="width:100%;height:100%;object-fit:cover;">
                <?php else: ?>
                  <i class="bi bi-journal text-emerald" style="opacity:0.5;font-size:1.3rem;"></i>
                <?php endif; ?>
              </div>
              <div class="d-flex flex-column justify-content-center">
                <h6 style="font-size:0.92rem;font-weight:600;margin-bottom:4px;color:var(--text-dark);line-height:1.4;"><?= e(truncate($rp['title'], 48)) ?></h6>
                <small style="color:#64748B;font-size:0.78rem;"><i class="bi bi-calendar3 me-1"></i> <?= date('M d, Y', strtotime($rp['published_at'])) ?></small>
              </div>
            </a>
            <?php endforeach; ?>
          <?php else: ?>
            <p style="color:var(--text-muted);font-size:0.9rem;"><?= __('blog.no_posts') ?? 'No other articles found.' ?></p>
          <?php endif; ?>
        </div>
        
        <!-- CTA Widget -->
        <div style="background:linear-gradient(135deg, #0B1120 0%, #111A30 100%);border-radius:var(--radius-lg);padding:2.25rem 2rem;color:white;text-align:center;border:1px solid rgba(16,185,129,0.3);box-shadow:0 12px 30px rgba(0,0,0,0.25);">
          <div style="width:60px;height:60px;border-radius:50%;background:rgba(16,185,129,0.15);border:1px solid rgba(16,185,129,0.3);margin:0 auto 1.25rem;display:flex;align-items:center;justify-content:center;color:#34D399;font-size:1.6rem;">
            <i class="bi bi-headset"></i>
          </div>
          <h5 style="color:white;font-weight:700;margin-bottom:0.75rem;">Need Network Engineering?</h5>
          <p style="font-size:0.9rem;color:#94A3B8;margin-bottom:1.5rem;line-height:1.6;">Our CCNA-certified engineers provide turnkey network setup, MikroTik & UniFi configuration, and 24/7 support.</p>
          <a href="<?= BASE_URL ?>/contact.php" class="btn btn-primary-tepteng w-100 justify-content-center">
            <i class="bi bi-chat-dots-fill"></i> <?= __('btn.contact_us') ?? 'Get Technical Support' ?>
          </a>
        </div>
      </div>
      
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

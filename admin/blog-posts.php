<?php
/**
 * TEPTENG Admin — Blog Posts Management
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$adminPage = 'blog';
$adminPageTitle = 'Blog Posts';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!verifyCsrfToken($_POST['_csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid security token.');
    } else {
        try { dbExecute("DELETE FROM blog_posts WHERE id = ?", [(int)$_POST['delete_id']]); setFlash('success', 'Post deleted!'); }
        catch (Exception $e) { setFlash('danger', 'Error deleting post.'); }
    }
    header('Location: ' . BASE_URL . '/admin/blog-posts.php'); exit;
}

if (isset($_GET['toggle'])) {
    $postId = (int)$_GET['toggle'];
    try {
        $post = dbQueryOne("SELECT status FROM blog_posts WHERE id = ?", [$postId]);
        $newStatus = $post['status'] === 'published' ? 'draft' : 'published';
        $publishedAt = $newStatus === 'published' ? date('Y-m-d H:i:s') : null;
        dbExecute("UPDATE blog_posts SET status = ?, published_at = COALESCE(?, published_at) WHERE id = ?", [$newStatus, $publishedAt, $postId]);
        setFlash('success', 'Post ' . ($newStatus === 'published' ? 'published' : 'unpublished') . '!');
    } catch (Exception $e) { setFlash('danger', 'Error toggling status.'); }
    header('Location: ' . BASE_URL . '/admin/blog-posts.php'); exit;
}

try { $posts = dbQuery("SELECT bp.*, u.name as author_name FROM blog_posts bp LEFT JOIN users u ON bp.author_id = u.id ORDER BY bp.created_at DESC"); }
catch (Exception $e) { $posts = []; }
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Hero Banner -->
<div class="admin-page-hero">
  <div class="admin-hero-left">
    <div class="admin-hero-icon-3d icon-theme-blog">
      <i class="bi bi-journal-richtext"></i>
    </div>
    <div>
      <h2 class="admin-hero-title">
        Articles & Knowledge Base
        <span class="badge bg-secondary" style="font-size:0.75rem;"><?= count($posts) ?> Articles</span>
      </h2>
      <p class="admin-hero-subtitle">Publish technical tutorials, cybersecurity advisories, IT news, and industry case studies</p>
    </div>
  </div>
  <div>
    <a href="<?= BASE_URL ?>/admin/blog-form.php" class="btn btn-admin-primary">
      <i class="bi bi-plus-lg"></i> New Article
    </a>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <h5><i class="bi bi-file-earmark-text text-warning"></i> Published Articles</h5>
    <span class="badge bg-light text-dark border"><?= count($posts) ?> Total Posts</span>
  </div>
  <div class="admin-card-body">
    <?php if (!empty($posts)): ?>
    <div class="table-responsive">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Article</th>
            <th>Author</th>
            <th>Status</th>
            <th>Views</th>
            <th>Published</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($posts as $p): ?>
          <tr>
            <td>
              <div class="d-flex align-items-center gap-3">
                <div class="admin-thumb-3d" style="width: 44px; height: 44px;">
                  <?php if (!empty($p['featured_image'])): ?>
                    <img src="<?= UPLOADS_URL ?>/<?= e($p['featured_image']) ?>" alt="<?= e($p['title']) ?>">
                  <?php else: ?>
                    <i class="bi bi-journal-text text-muted" style="font-size:1.15rem;"></i>
                  <?php endif; ?>
                </div>
                <div>
                  <strong style="color:#0F172A;font-size:0.92rem;"><?= e(truncate($p['title'], 38)) ?></strong>
                  <div class="text-muted" style="font-size:0.78rem;">Slug: <code><?= e($p['slug']) ?></code></div>
                </div>
              </div>
            </td>
            <td>
              <span class="badge bg-light text-dark border"><i class="bi bi-person"></i> <?= e($p['author_name'] ?? 'Admin') ?></span>
            </td>
            <td>
              <a href="?toggle=<?= $p['id'] ?>" class="badge <?= $p['status'] === 'published' ? 'bg-success' : 'bg-secondary' ?>" style="text-decoration:none;cursor:pointer;" title="Click to toggle publish state">
                <span class="status-dot <?= $p['status'] === 'published' ? 'active' : 'inactive' ?>"></span>
                <?= ucfirst($p['status']) ?>
              </a>
            </td>
            <td>
              <span class="badge bg-info"><i class="bi bi-eye"></i> <?= number_format($p['views']) ?></span>
            </td>
            <td style="font-size:0.85rem;color:var(--text-muted);"><i class="bi bi-calendar3"></i> <?= date('M d, Y', strtotime($p['published_at'] ?? $p['created_at'])) ?></td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <a href="<?= BASE_URL ?>/blog-post.php?slug=<?= e($p['slug']) ?>" target="_blank" class="btn-admin-icon btn-view-admin" title="Preview Article"><i class="bi bi-eye"></i></a>
                <a href="<?= BASE_URL ?>/admin/blog-form.php?id=<?= $p['id'] ?>" class="btn-admin-icon btn-edit" title="Edit Article"><i class="bi bi-pencil"></i></a>
                <form method="POST" class="d-inline" onsubmit="return confirm('Delete this post?')">
                  <?= csrfField() ?>
                  <input type="hidden" name="delete_id" value="<?= $p['id'] ?>">
                  <button type="submit" class="btn-admin-icon btn-delete" title="Delete Article"><i class="bi bi-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
    <div class="admin-empty-state"><i class="bi bi-journal-richtext"></i><h5>No Blog Posts</h5><p>Create your first blog post.</p>
      <a href="<?= BASE_URL ?>/admin/blog-form.php" class="btn btn-admin-primary mt-2"><i class="bi bi-plus-lg"></i> New Article</a>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

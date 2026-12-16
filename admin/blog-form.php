<?php
/**
 * TEPTENG Admin — Blog Post Add/Edit Form
 */
$adminPage = 'blog';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$postId = (int)($_GET['id'] ?? 0);
$post = null; $isEdit = false;
if ($postId) {
    try { $post = dbQueryOne("SELECT * FROM blog_posts WHERE id = ?", [$postId]); $isEdit = (bool)$post; }
    catch (Exception $e) {}
}
$adminPageTitle = $isEdit ? 'Edit Post' : 'New Post';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['_csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid security token. Please try again.');
        header('Location: ' . BASE_URL . '/admin/blog-posts.php');
        exit;
    }
    $title      = trim($_POST['title'] ?? '');
    $excerpt    = trim($_POST['excerpt'] ?? '');
    $content    = trim($_POST['content'] ?? '');
    $youtubeUrl = trim($_POST['youtube_url'] ?? '');
    $status     = ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft';
    $slug       = slugify($title);
    $publishedAt = $status === 'published' ? date('Y-m-d H:i:s') : null;

    // Extract YouTube embed ID from any YouTube URL format
    $youtubeEmbed = null;
    if ($youtubeUrl) {
        if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([\w-]{11})/', $youtubeUrl, $m)) {
            $youtubeEmbed = $m[1]; // store only the video ID
        } else {
            $youtubeEmbed = $youtubeUrl; // store as-is if not standard
        }
    }

    $imageName = $post['image'] ?? null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploaded = uploadFile($_FILES['image'], 'blog');
        if ($uploaded) $imageName = $uploaded;
    }

    try {
        $user = currentUser();
        if ($isEdit) {
            dbExecute("UPDATE blog_posts SET title=?, slug=?, excerpt=?, content=?, image=?, youtube_url=?, status=?, published_at=COALESCE(?, published_at) WHERE id=?",
                [$title, $slug, $excerpt, $content, $imageName, $youtubeEmbed, $status, $publishedAt, $postId]);
            setFlash('success', 'Post updated!');
        } else {
            dbExecute("INSERT INTO blog_posts (title, slug, excerpt, content, image, youtube_url, author_id, status, published_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)",
                [$title, $slug, $excerpt, $content, $imageName, $youtubeEmbed, $user['id'], $status, $publishedAt]);
            setFlash('success', 'Post created!');
        }
        header('Location: ' . BASE_URL . '/admin/blog-posts.php'); exit;
    } catch (Exception $e) { setFlash('danger', 'Error: ' . $e->getMessage()); }
}

require_once __DIR__ . '/includes/header.php';
?>

<a href="<?= BASE_URL ?>/admin/blog-posts.php" class="text-muted mb-4 d-inline-block"><i class="bi bi-arrow-left"></i> Back to Posts</a>

<form method="POST" enctype="multipart/form-data">
  <?= csrfField() ?>
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="admin-form-card">
        <div class="mb-3">
          <label class="form-label">Post Title *</label>
          <input type="text" class="form-control" name="title" required value="<?= e($post['title'] ?? '') ?>" placeholder="Enter post title">
        </div>
        <div class="mb-3">
          <label class="form-label">Excerpt</label>
          <textarea class="form-control" name="excerpt" rows="2" placeholder="Short summary..."><?= e($post['excerpt'] ?? '') ?></textarea>
        </div>
        <div class="mb-3">
          <label class="form-label">Content *</label>
          <textarea class="form-control" name="content" rows="15" required placeholder="Write your post content..."><?= e($post['content'] ?? '') ?></textarea>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="admin-form-card mb-4">
        <h6 class="fw-bold mb-3">Publish</h6>
        <select class="form-select mb-3" name="status">
          <option value="draft" <?= ($post['status'] ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
          <option value="published" <?= ($post['status'] ?? '') === 'published' ? 'selected' : '' ?>>Published</option>
        </select>
        <div class="d-grid">
          <button type="submit" class="btn btn-admin-primary"><i class="bi bi-check-lg"></i> <?= $isEdit ? 'Update' : 'Save' ?> Post</button>
        </div>
      </div>
      <div class="admin-form-card">
        <h6 class="fw-bold mb-3">Featured Image</h6>
        <div class="image-upload-wrapper">
          <label class="image-upload-zone" for="blogImageInput" style="display:block;">
            <i class="bi bi-image d-block"></i>
            <p>Upload image</p>
          </label>
          <input type="file" id="blogImageInput" name="image" accept="image/*" class="image-upload-input d-none">
          <?php if ($post['image'] ?? false): ?>
            <img src="<?= UPLOADS_URL ?>/<?= e($post['image']) ?>" class="image-preview">
          <?php else: ?>
            <img src="" class="image-preview" style="display:none;">
          <?php endif; ?>
        </div>
      </div>

      <!-- YouTube Video -->
      <div class="admin-form-card mt-4">
        <h6 class="fw-bold mb-1"><i class="bi bi-youtube text-danger"></i> YouTube Video</h6>
        <p class="text-muted mb-3" style="font-size:0.8rem;">Paste any YouTube link. It will be embedded in the blog post.</p>
        <?php
          $savedId = $post['youtube_url'] ?? '';
          $currentYtUrl = $savedId ? 'https://www.youtube.com/watch?v=' . e($savedId) : '';
        ?>
        <input type="url" class="form-control mb-3" id="youtubeUrlInput" name="youtube_url"
               value="<?= $currentYtUrl ?>"
               placeholder="https://www.youtube.com/watch?v=...">
        <!-- Live preview -->
        <div id="ytPreviewWrap" style="<?= $savedId ? '' : 'display:none;' ?>">
          <div style="position:relative;padding-bottom:56.25%;height:0;border-radius:8px;overflow:hidden;background:#000;">
            <iframe id="ytPreviewFrame"
              src="<?= $savedId ? 'https://www.youtube.com/embed/' . e($savedId) : '' ?>"
              style="position:absolute;top:0;left:0;width:100%;height:100%;border:0;"
              allowfullscreen loading="lazy"></iframe>
          </div>
          <button type="button" class="btn btn-sm btn-outline-danger mt-2 w-100" id="ytClearBtn">
            <i class="bi bi-x-circle"></i> Remove Video
          </button>
        </div>
      </div>
    </div>
  </div>
</form>

<script>
(function(){
  const input  = document.getElementById('youtubeUrlInput');
  const wrap   = document.getElementById('ytPreviewWrap');
  const frame  = document.getElementById('ytPreviewFrame');
  const clearBtn = document.getElementById('ytClearBtn');

  function extractId(url) {
    const m = url.match(/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/|youtube\.com\/live\/)([-\w]{11})/);
    return m ? m[1] : null;
  }

  function updatePreview(url) {
    const id = extractId(url);
    if (id) {
      frame.src = 'https://www.youtube.com/embed/' + id;
      wrap.style.display = 'block';
    } else {
      wrap.style.display = 'none';
      frame.src = '';
    }
  }

  input.addEventListener('input', function(){ updatePreview(this.value.trim()); });
  input.addEventListener('paste', function(){
    setTimeout(() => updatePreview(input.value.trim()), 100);
  });

  clearBtn.addEventListener('click', function(){
    input.value = '';
    wrap.style.display = 'none';
    frame.src = '';
  });
})();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

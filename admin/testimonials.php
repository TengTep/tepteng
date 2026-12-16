<?php
/**
 * TEPTENG Admin — Testimonials Management
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$adminPage = 'testimonials';
$adminPageTitle = 'Testimonials';

// Handle Delete — POST + CSRF only
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!verifyCsrfToken($_POST['_csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid security token.');
    } else {
        $id = (int)$_POST['delete_id'];
        try {
            dbExecute("DELETE FROM testimonials WHERE id = ?", [$id]);
            setFlash('success', 'Testimonial deleted!');
        } catch (Exception $e) {
            setFlash('danger', 'Error deleting testimonial.');
        }
    }
    header('Location: ' . BASE_URL . '/admin/testimonials.php');
    exit;
}

// Handle Form Submission (Add/Edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['client_name'] ?? '');
    $title = trim($_POST['client_title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $rating = (int)($_POST['rating'] ?? 5);
    $sortOrder = (int)($_POST['sort_order'] ?? 0);
    $isActive = isset($_POST['is_active']) ? 1 : 0;
    
    try {
        if ($id) {
            dbExecute("UPDATE testimonials SET client_name=?, client_title=?, content=?, rating=?, sort_order=?, is_active=? WHERE id=?", 
                      [$name, $title, $content, $rating, $sortOrder, $isActive, $id]);
            setFlash('success', 'Testimonial updated!');
        } else {
            dbExecute("INSERT INTO testimonials (client_name, client_title, content, rating, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?)", 
                      [$name, $title, $content, $rating, $sortOrder, $isActive]);
            setFlash('success', 'Testimonial added!');
        }
    } catch (Exception $e) {
        setFlash('danger', 'Error saving testimonial: ' . $e->getMessage());
    }
    header('Location: ' . BASE_URL . '/admin/testimonials.php');
    exit;
}

try {
    $testimonials = dbQuery("SELECT * FROM testimonials ORDER BY sort_order ASC, id DESC");
} catch (Exception $e) {
    $testimonials = [];
}
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Hero Banner -->
<div class="admin-page-hero">
  <div class="admin-hero-left">
    <div class="admin-hero-icon-3d icon-theme-testimonials">
      <i class="bi bi-chat-quote"></i>
    </div>
    <div>
      <h2 class="admin-hero-title">
        Client Testimonials & Trust Reviews
        <span class="badge bg-secondary" style="font-size:0.75rem;"><?= count($testimonials) ?> Reviews</span>
      </h2>
      <p class="admin-hero-subtitle">Highlight executive recommendations, customer satisfaction ratings, and corporate endorsements</p>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-4">
    <div class="admin-form-card sticky-top" style="top: 90px;">
      <div class="form-card-header">
        <div class="nav-icon-3d icon-theme-testimonials" style="width:30px;height:30px;font-size:0.85rem;">
          <i class="bi bi-star-fill"></i>
        </div>
        <h6 id="formTitle">Add Client Review</h6>
      </div>
      <form method="POST" id="testiForm">
        <input type="hidden" name="id" id="testiId" value="0">
        
        <div class="mb-3">
          <label class="form-label">Client Name *</label>
          <input type="text" class="form-control" name="client_name" id="clientName" required placeholder="e.g. Sokha Chheng">
        </div>
        
        <div class="mb-3">
          <label class="form-label">Position / Company</label>
          <input type="text" class="form-control" name="client_title" id="clientTitle" placeholder="e.g. CEO, ABC Corp">
        </div>
        
        <div class="mb-3">
          <label class="form-label">Review Text *</label>
          <textarea class="form-control" name="content" id="clientContent" rows="4" required placeholder="Write the testimonial statement..."></textarea>
        </div>
        
        <div class="row g-3 mb-3">
          <div class="col-6">
            <label class="form-label">Rating (1-5)</label>
            <input type="number" class="form-control" name="rating" id="clientRating" min="1" max="5" value="5">
          </div>
          <div class="col-6">
            <label class="form-label">Sort Order</label>
            <input type="number" class="form-control" name="sort_order" id="clientSort" value="0">
          </div>
        </div>
        
        <div class="form-check form-switch mb-4">
          <input class="form-check-input" type="checkbox" name="is_active" id="clientActive" checked>
          <label class="form-check-label fw-bold" for="clientActive">Display on Website</label>
        </div>
        
        <div class="d-flex gap-2">
          <button type="submit" class="btn btn-admin-primary flex-grow-1" id="submitBtn"><i class="bi bi-save"></i> Save Review</button>
          <button type="button" class="btn btn-outline-secondary" onclick="resetForm()" id="cancelBtn" style="display:none;border-radius:12px;">Cancel</button>
        </div>
      </form>
    </div>
  </div>
  
  <div class="col-lg-8">
    <div class="admin-card">
      <div class="admin-card-header">
        <h5><i class="bi bi-quote text-warning"></i> Customer Feedback</h5>
        <span class="badge bg-light text-dark border"><?= count($testimonials) ?> Total</span>
      </div>
      <div class="admin-card-body">
        
        <?php if (!empty($testimonials)): ?>
        <div class="table-responsive">
          <table class="admin-table">
            <thead>
              <tr>
                <th>Client</th>
                <th>Review Statement</th>
                <th>Rating</th>
                <th>Status</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($testimonials as $t): ?>
              <tr>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div class="user-avatar-sm" style="width:34px;height:34px;font-size:0.8rem;background:linear-gradient(135deg,#EA580C,#FB923C);">
                      <?= strtoupper(substr($t['client_name'], 0, 1)) ?>
                    </div>
                    <div>
                      <strong style="color:#0F172A;font-size:0.9rem;"><?= e($t['client_name']) ?></strong>
                      <div class="text-muted" style="font-size:0.78rem;"><?= e($t['client_title']) ?></div>
                    </div>
                  </div>
                </td>
                <td>
                  <div style="max-width: 270px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-style: italic; color:#334155;">
                    "<?= e($t['content']) ?>"
                  </div>
                </td>
                <td>
                  <span class="text-warning" style="letter-spacing:1px;font-size:0.85rem;">
                    <?= str_repeat('<i class="bi bi-star-fill"></i>', $t['rating']) ?>
                    <?= str_repeat('<i class="bi bi-star"></i>', 5 - $t['rating']) ?>
                  </span>
                </td>
                <td>
                  <span class="badge <?= $t['is_active'] ? 'bg-success' : 'bg-secondary' ?>">
                    <span class="status-dot <?= $t['is_active'] ? 'active' : 'inactive' ?>"></span>
                    <?= $t['is_active'] ? 'Active' : 'Hidden' ?>
                  </span>
                </td>
                <td class="text-end">
                  <div class="d-inline-flex gap-1">
                    <button class="btn-admin-icon btn-edit" onclick="editTestimonial(<?= htmlspecialchars(json_encode($t)) ?>)" title="Edit Review"><i class="bi bi-pencil"></i></button>
                    <form method="POST" class="d-inline" onsubmit="return confirm('Delete this testimonial?')">
                      <?= csrfField() ?>
                      <input type="hidden" name="delete_id" value="<?= $t['id'] ?>">
                      <button type="submit" class="btn-admin-icon btn-delete" title="Delete Review"><i class="bi bi-trash"></i></button>
                    </form>
                  </div>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php else: ?>
        <div class="admin-empty-state">
          <i class="bi bi-chat-quote"></i>
          <h5>No testimonials found</h5>
          <p>Add your first testimonial on the left.</p>
        </div>
        <?php endif; ?>
        
      </div>
    </div>
  </div>
</div>

<script>
function editTestimonial(data) {
    document.getElementById('formTitle').textContent = 'Edit Testimonial';
    document.getElementById('testiId').value = data.id;
    document.getElementById('clientName').value = data.client_name;
    document.getElementById('clientTitle').value = data.client_title;
    document.getElementById('clientContent').value = data.content;
    document.getElementById('clientRating').value = data.rating;
    document.getElementById('clientSort').value = data.sort_order;
    document.getElementById('clientActive').checked = data.is_active == 1;
    document.getElementById('cancelBtn').style.display = 'block';
    
    // Scroll to top
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function resetForm() {
    document.getElementById('formTitle').textContent = 'Add Testimonial';
    document.getElementById('testiForm').reset();
    document.getElementById('testiId').value = '0';
    document.getElementById('cancelBtn').style.display = 'none';
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

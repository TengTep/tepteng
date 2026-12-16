<?php
/**
 * TEPTENG Admin — Portfolio Management
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$adminPage = 'portfolio';
$adminPageTitle = 'Portfolio';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!verifyCsrfToken($_POST['_csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid security token.');
    } else {
        try { dbExecute("DELETE FROM portfolio WHERE id = ?", [(int)$_POST['delete_id']]); setFlash('success', 'Entry deleted!'); }
        catch (Exception $e) { setFlash('danger', 'Error deleting entry.'); }
    }
    header('Location: ' . BASE_URL . '/admin/portfolio-manage.php'); exit;
}

try { $entries = dbQuery("SELECT * FROM portfolio ORDER BY project_date DESC, created_at DESC"); }
catch (Exception $e) { $entries = []; }
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Hero Banner -->
<div class="admin-page-hero">
  <div class="admin-hero-left">
    <div class="admin-hero-icon-3d icon-theme-portfolio">
      <i class="bi bi-briefcase"></i>
    </div>
    <div>
      <h2 class="admin-hero-title">
        Project Case Studies & Deployments
        <span class="badge bg-secondary" style="font-size:0.75rem;"><?= count($entries) ?> Projects</span>
      </h2>
      <p class="admin-hero-subtitle">Showcase enterprise server racks, campus networking installations, and security rollouts</p>
    </div>
  </div>
  <div>
    <a href="<?= BASE_URL ?>/admin/portfolio-form.php" class="btn btn-admin-primary">
      <i class="bi bi-plus-lg"></i> Add Project
    </a>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <h5><i class="bi bi-collection-play text-info"></i> Portfolio Projects Registry</h5>
    <span class="badge bg-light text-dark border"><?= count($entries) ?> Total Cases</span>
  </div>
  <div class="admin-card-body">
    <?php if (!empty($entries)): ?>
    <div class="table-responsive">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Project</th>
            <th>Client</th>
            <th>Category</th>
            <th>Date</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($entries as $e): 
            $thumbImg = !empty($e['after_image']) ? $e['after_image'] : (!empty($e['before_image']) ? $e['before_image'] : '');
            $hasThumb = !empty($thumbImg) && file_exists(UPLOADS_PATH . $thumbImg);
            $cleanDisplayTitle = str_replace(['_', '-'], ' ', $e['title']);
            $catIcon = match(strtolower($e['category'] ?? '')) {
                'cctv security', 'cctv' => 'bi-camera-video text-danger',
                'enterprise wi-fi', 'wi-fi', 'wifi' => 'bi-wifi text-info',
                'data center', 'datacenter' => 'bi-hdd-rack text-success',
                'network routing', 'network' => 'bi-diagram-3 text-primary',
                'mikrotik' => 'bi-router text-warning',
                'certificate', 'certifications' => 'bi-patch-check text-warning',
                default => 'bi-briefcase text-muted'
            };
          ?>
          <tr>
            <td>
              <div class="d-flex align-items-center gap-3">
                <div class="admin-thumb-3d" style="width: 48px; height: 48px;">
                  <?php if ($hasThumb): ?>
                    <img src="<?= UPLOADS_URL ?>/<?= e($thumbImg) ?>" alt="<?= e($e['title']) ?>">
                  <?php else: ?>
                    <i class="bi <?= $catIcon ?>" style="font-size:1.35rem;"></i>
                  <?php endif; ?>
                </div>
                <div>
                  <div class="d-flex align-items-center gap-1">
                    <strong style="color:#0F172A;font-size:0.92rem;"><?= e(truncate($cleanDisplayTitle, 40)) ?></strong>
                    <?php if($e['is_featured']): ?> 
                      <i class="bi bi-star-fill text-warning" style="font-size:0.75rem;" title="Featured Showcase"></i>
                    <?php endif; ?>
                  </div>
                  <small class="text-muted">Slug: <code><?= e($e['slug'] ?? 'n/a') ?></code></small>
                </div>
              </div>
            </td>
            <td><strong style="color:#334155;"><?= e($e['client_name'] ?? '—') ?></strong></td>
            <td><span class="badge bg-secondary"><?= e($e['category'] ?? 'General IT') ?></span></td>
            <td style="font-size:0.85rem;color:var(--text-muted);"><i class="bi bi-calendar-event"></i> <?= $e['project_date'] ? date('M Y', strtotime($e['project_date'])) : '—' ?></td>
            <td>
              <span class="badge <?= $e['status'] === 'published' ? 'bg-success' : 'bg-secondary' ?>">
                <span class="status-dot <?= $e['status'] === 'published' ? 'active' : 'inactive' ?>"></span>
                <?= ucfirst($e['status']) ?>
              </span>
            </td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <a href="<?= BASE_URL ?>/portfolio.php" target="_blank" class="btn-admin-icon btn-view-admin" title="View Portfolio in Site"><i class="bi bi-eye"></i></a>
                <a href="<?= BASE_URL ?>/admin/portfolio-form.php?id=<?= $e['id'] ?>" class="btn-admin-icon btn-edit" title="Edit Project"><i class="bi bi-pencil"></i></a>
                <form method="POST" class="d-inline" onsubmit="return confirm('Delete this project?')">
                  <?= csrfField() ?>
                  <input type="hidden" name="delete_id" value="<?= $e['id'] ?>">
                  <button type="submit" class="btn-admin-icon btn-delete" title="Delete Project"><i class="bi bi-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
    <div class="admin-empty-state"><i class="bi bi-images"></i><h5>No Portfolio Entries</h5><p>Add your first project to showcase.</p>
      <a href="<?= BASE_URL ?>/admin/portfolio-form.php" class="btn btn-admin-primary mt-2"><i class="bi bi-plus-lg"></i> Add Project</a>
    </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

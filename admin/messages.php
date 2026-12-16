<?php
/**
 * TEPTENG Admin — Contact Messages
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$adminPage = 'messages';
$adminPageTitle = 'Contact Messages';

// Handle Delete — POST + CSRF only
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!verifyCsrfToken($_POST['_csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid security token.');
    } else {
        try {
            dbExecute("DELETE FROM contact_messages WHERE id = ?", [(int)$_POST['delete_id']]);
            setFlash('success', 'Message deleted!');
        } catch (Exception $e) {
            setFlash('danger', 'Error deleting message.');
        }
    }
    header('Location: ' . BASE_URL . '/admin/messages.php');
    exit;
}

try {
    $messages = dbQuery("SELECT * FROM contact_messages ORDER BY is_read ASC, created_at DESC");
    $unreadCount = dbQueryOne("SELECT COUNT(*) as cnt FROM contact_messages WHERE is_read = 0")['cnt'] ?? 0;
} catch (Exception $e) {
    $messages = [];
    $unreadCount = 0;
}
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Hero Banner -->
<div class="admin-page-hero">
  <div class="admin-hero-left">
    <div class="admin-hero-icon-3d icon-theme-messages">
      <i class="bi bi-envelope"></i>
    </div>
    <div>
      <h2 class="admin-hero-title">
        Contact & Inquiry Inbox
        <?php if ($unreadCount > 0): ?>
          <span class="badge bg-danger" style="font-size:0.75rem;"><i class="bi bi-bell-fill"></i> <?= $unreadCount ?> New</span>
        <?php else: ?>
          <span class="badge bg-success" style="font-size:0.75rem;"><i class="bi bi-check-circle"></i> Up to Date</span>
        <?php endif; ?>
      </h2>
      <p class="admin-hero-subtitle">Customer quotes, service requests, enterprise inquiries, and general correspondence</p>
    </div>
  </div>
</div>

<!-- Quick Stat Cards -->
<div class="row g-4 mb-4">
  <div class="col-md-6 col-lg-3">
    <div class="kpi-card">
      <div class="kpi-icon icon-theme-messages">
        <i class="bi bi-inbox-fill"></i>
      </div>
      <div class="kpi-value"><?= count($messages) ?></div>
      <div class="kpi-label">Total Inquiries</div>
    </div>
  </div>
  <div class="col-md-6 col-lg-3">
    <div class="kpi-card">
      <div class="kpi-icon <?= $unreadCount > 0 ? 'icon-theme-orders' : 'icon-theme-services' ?>">
        <i class="bi <?= $unreadCount > 0 ? 'bi-envelope-exclamation' : 'bi-envelope-check' ?>"></i>
      </div>
      <div class="kpi-value"><?= $unreadCount ?></div>
      <div class="kpi-label">Unread Messages</div>
      <div class="kpi-change <?= $unreadCount > 0 ? 'negative' : 'positive' ?>">
        <?= $unreadCount > 0 ? 'Requires Review' : 'Inbox Zero' ?>
      </div>
    </div>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <h5><i class="bi bi-chat-left-dots text-primary"></i> Received Messages</h5>
    <span class="badge bg-light text-dark border"><?= count($messages) ?> Records</span>
  </div>
  <div class="admin-card-body">
    
    <?php if (!empty($messages)): ?>
    <div class="table-responsive">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Status</th>
            <th>Contact</th>
            <th>Subject</th>
            <th>Inquiry Type</th>
            <th>Received</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($messages as $msg): ?>
          <tr style="<?= !$msg['is_read'] ? 'background:rgba(59,130,246,0.03);' : '' ?>">
            <td>
              <?php if ($msg['is_read']): ?>
                <span class="badge bg-secondary"><i class="bi bi-envelope-open"></i> Read</span>
              <?php else: ?>
                <span class="badge bg-danger"><i class="bi bi-dot"></i> Unread</span>
              <?php endif; ?>
            </td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <div class="user-avatar-sm" style="width:34px;height:34px;font-size:0.8rem;">
                  <?= strtoupper(substr($msg['name'] ?? 'U', 0, 1)) ?>
                </div>
                <div>
                  <strong style="color:#0F172A;font-size:0.9rem;"><?= e($msg['name']) ?></strong>
                  <div class="text-muted" style="font-size:0.78rem;"><?= e($msg['email']) ?></div>
                </div>
              </div>
            </td>
            <td>
              <div style="max-width: 280px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-weight:<?= $msg['is_read'] ? '500' : '700' ?>; color:#1E293B;">
                <?= e($msg['subject']) ?>
              </div>
            </td>
            <td>
              <?php 
                $badgeClass = match($msg['type']) {
                    'quote' => 'bg-success',
                    'support' => 'bg-warning text-dark',
                    default => 'bg-info'
                };
              ?>
              <span class="badge <?= $badgeClass ?> text-capitalize"><?= e($msg['type']) ?></span>
            </td>
            <td style="font-size:0.85rem;color:var(--text-muted);"><i class="bi bi-clock"></i> <?= date('M d, Y', strtotime($msg['created_at'])) ?></td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <a href="<?= BASE_URL ?>/admin/message-detail.php?id=<?= $msg['id'] ?>" class="btn-admin-icon btn-view-admin" title="Open Message"><i class="bi bi-eye"></i></a>
                <form method="POST" class="d-inline" onsubmit="return confirm('Delete this message?')">
                  <?= csrfField() ?>
                  <input type="hidden" name="delete_id" value="<?= $msg['id'] ?>">
                  <button type="submit" class="btn-admin-icon btn-delete" title="Delete"><i class="bi bi-trash"></i></button>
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
      <i class="bi bi-envelope-check"></i>
      <h5>No messages found</h5>
      <p class="text-muted">You're all caught up!</p>
    </div>
    <?php endif; ?>
    
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

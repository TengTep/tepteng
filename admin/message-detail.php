<?php
/**
 * TEPTENG Admin — Message Detail
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$adminPage = 'messages';
$adminPageTitle = 'Read Message';

$id = (int)($_GET['id'] ?? 0);
$message = null;

if ($id) {
    // Mark as read
    try {
        dbExecute("UPDATE contact_messages SET is_read = 1 WHERE id = ?", [$id]);
        $message = dbQueryOne("SELECT * FROM contact_messages WHERE id = ?", [$id]);
    } catch (Exception $e) {}
}

if (!$message) {
    header('Location: ' . BASE_URL . '/admin/messages.php');
    exit;
}
require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="admin-card">
      <div class="admin-card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-envelope-open"></i> Message Details</h5>
        <a href="<?= BASE_URL ?>/admin/messages.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back to Inbox</a>
      </div>
      <div class="admin-card-body">
        
        <div class="d-flex justify-content-between border-bottom pb-3 mb-3">
          <div>
            <h4 class="mb-1"><?= e($message['subject']) ?></h4>
            <div><span class="badge bg-secondary text-capitalize me-2"><?= e($message['type']) ?></span></div>
          </div>
          <div class="text-end text-muted small">
            <?= date('F j, Y g:i A', strtotime($message['created_at'])) ?>
          </div>
        </div>
        
        <div class="row mb-4 bg-light p-3 rounded">
          <div class="col-md-4">
            <span class="text-muted small d-block">From:</span>
            <strong><?= e($message['name']) ?></strong>
          </div>
          <div class="col-md-4">
            <span class="text-muted small d-block">Email:</span>
            <a href="mailto:<?= e($message['email']) ?>"><?= e($message['email']) ?></a>
          </div>
          <div class="col-md-4">
            <span class="text-muted small d-block">Phone:</span>
            <?php if ($message['phone']): ?>
              <a href="tel:<?= e($message['phone']) ?>"><?= e($message['phone']) ?></a>
            <?php else: ?>
              <span class="text-muted">Not provided</span>
            <?php endif; ?>
          </div>
        </div>
        
        <div class="mb-5" style="white-space: pre-wrap; font-size: 1.05rem; line-height: 1.6;">
<?= e($message['message']) ?>
        </div>
        
        <div class="d-flex gap-2">
          <a href="mailto:<?= e($message['email']) ?>?subject=Re: <?= urlencode($message['subject']) ?>" class="btn btn-admin-primary"><i class="bi bi-reply"></i> Reply via Email</a>
          <form method="POST" action="<?= BASE_URL ?>/admin/messages.php" class="d-inline ms-auto" onsubmit="return confirm('Are you sure you want to delete this message?')">
            <?= csrfField() ?>
            <input type="hidden" name="delete_id" value="<?= $message['id'] ?>">
            <button type="submit" class="btn btn-outline-danger"><i class="bi bi-trash"></i> Delete</button>
          </form>
        </div>
        
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

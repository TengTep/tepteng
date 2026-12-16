<?php
/**
 * TEPTENG Admin — Ticket Detail
 */
$adminPage = 'tickets';
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$ticketId = (int)($_GET['id'] ?? 0);
if (!$ticketId) { header('Location: ' . BASE_URL . '/admin/tickets.php'); exit; }

try {
    $ticket = dbQueryOne("SELECT sr.*, s.name as service_name, t.name as technician_name FROM service_requests sr LEFT JOIN services s ON sr.service_id = s.id LEFT JOIN users t ON sr.technician_id = t.id WHERE sr.id = ?", [$ticketId]);
} catch (Exception $e) { $ticket = null; }

if (!$ticket) { header('Location: ' . BASE_URL . '/admin/tickets.php'); exit; }

$adminPageTitle = 'Ticket ' . $ticket['ticket_number'];
require_once __DIR__ . '/includes/header.php';
?>

<a href="<?= BASE_URL ?>/admin/tickets.php" class="text-muted mb-4 d-inline-block"><i class="bi bi-arrow-left"></i> Back to Tickets</a>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="admin-card">
      <div class="admin-card-header">
        <h5><?= e($ticket['subject']) ?></h5>
        <div class="d-flex gap-2"><?= priorityBadge($ticket['priority']) ?> <?= ticketStatusBadge($ticket['status']) ?></div>
      </div>
      <div class="admin-card-body with-padding">
        <div style="line-height:1.8;color:var(--text-body);white-space:pre-wrap;"><?= e($ticket['description']) ?></div>
        <?php if ($ticket['notes']): ?>
        <hr>
        <h6>Internal Notes</h6>
        <p style="color:var(--text-muted);"><?= e($ticket['notes']) ?></p>
        <?php endif; ?>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="admin-form-card mb-4">
      <h6 class="fw-bold mb-3">Customer</h6>
      <p class="mb-1"><strong><?= e($ticket['customer_name']) ?></strong></p>
      <?php if ($ticket['customer_email']): ?><p class="mb-1"><i class="bi bi-envelope"></i> <?= e($ticket['customer_email']) ?></p><?php endif; ?>
      <?php if ($ticket['customer_phone']): ?><p class="mb-0"><i class="bi bi-telephone"></i> <?= e($ticket['customer_phone']) ?></p><?php endif; ?>
    </div>
    <div class="admin-form-card">
      <h6 class="fw-bold mb-3">Details</h6>
      <div class="d-flex justify-content-between mb-2"><span class="text-muted">Service:</span><span><?= e($ticket['service_name'] ?? '—') ?></span></div>
      <div class="d-flex justify-content-between mb-2"><span class="text-muted">Technician:</span><span><?= e($ticket['technician_name'] ?? 'Unassigned') ?></span></div>
      <div class="d-flex justify-content-between mb-2"><span class="text-muted">Scheduled:</span><span><?= $ticket['scheduled_date'] ? date('M d, Y', strtotime($ticket['scheduled_date'])) : '—' ?></span></div>
      <div class="d-flex justify-content-between mb-2"><span class="text-muted">Created:</span><span><?= date('M d, Y H:i', strtotime($ticket['created_at'])) ?></span></div>
      <?php if ($ticket['resolved_at']): ?>
      <div class="d-flex justify-content-between"><span class="text-muted">Resolved:</span><span><?= date('M d, Y H:i', strtotime($ticket['resolved_at'])) ?></span></div>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

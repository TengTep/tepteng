<?php
/**
 * TEPTENG Admin — Service Tickets Management
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$adminPage = 'tickets';
$adminPageTitle = 'Service Tickets';

// Handle status/technician update
if (isset($_POST['update_ticket'])) {
    $ticketId = (int)$_POST['ticket_id'];
    $newStatus = $_POST['status'];
    $techId = (int)($_POST['technician_id'] ?? 0) ?: null;
    $validStatuses = ['open','in_progress','resolved','closed'];
    if (in_array($newStatus, $validStatuses)) {
        try {
            $resolvedAt = $newStatus === 'resolved' ? date('Y-m-d H:i:s') : null;
            dbExecute("UPDATE service_requests SET status = ?, technician_id = ?, resolved_at = COALESCE(?, resolved_at) WHERE id = ?", [$newStatus, $techId, $resolvedAt, $ticketId]);
            setFlash('success', 'Ticket updated!');
        } catch (Exception $e) { setFlash('danger', 'Error updating ticket.'); }
    }
    header('Location: ' . BASE_URL . '/admin/tickets.php'); exit;
}

$statusFilter = $_GET['status'] ?? '';
$where = "1=1";
$params = [];
if ($statusFilter && in_array($statusFilter, ['open','in_progress','resolved','closed'])) {
    $where .= " AND sr.status = ?";
    $params[] = $statusFilter;
}

try {
    $tickets = dbQuery("
        SELECT sr.*, s.name as service_name, t.name as technician_name 
        FROM service_requests sr 
        LEFT JOIN services s ON sr.service_id = s.id 
        LEFT JOIN users t ON sr.technician_id = t.id 
        WHERE $where 
        ORDER BY FIELD(sr.priority, 'urgent','high','medium','low'), sr.created_at DESC
    ", $params);
    $technicians = dbQuery("SELECT id, name FROM users WHERE role IN ('admin','staff','technician') AND is_active = 1 ORDER BY name");
} catch (Exception $e) { $tickets = []; $technicians = []; }
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Hero Banner -->
<div class="admin-page-hero">
  <div class="admin-hero-left">
    <div class="admin-hero-icon-3d icon-theme-tickets">
      <i class="bi bi-ticket-detailed"></i>
    </div>
    <div>
      <h2 class="admin-hero-title">
        IT Support & Service Tickets
        <span class="badge bg-secondary" style="font-size:0.75rem;"><?= count($tickets) ?> Incidents</span>
      </h2>
      <p class="admin-hero-subtitle">Dispatch field technicians, monitor SLA response times, and resolve client maintenance issues</p>
    </div>
  </div>
  <div>
    <!-- 3D Filter Tab Bar -->
    <div class="admin-filter-bar">
      <a href="<?= BASE_URL ?>/admin/tickets.php" class="admin-filter-btn <?= !$statusFilter ? 'active' : '' ?>">
        All Tickets
      </a>
      <a href="?status=open" class="admin-filter-btn <?= $statusFilter === 'open' ? 'active' : '' ?>">
        Open
      </a>
      <a href="?status=in_progress" class="admin-filter-btn <?= $statusFilter === 'in_progress' ? 'active' : '' ?>">
        In Progress
      </a>
      <a href="?status=resolved" class="admin-filter-btn <?= $statusFilter === 'resolved' ? 'active' : '' ?>">
        Resolved
      </a>
      <a href="?status=closed" class="admin-filter-btn <?= $statusFilter === 'closed' ? 'active' : '' ?>">
        Closed
      </a>
    </div>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <h5><i class="bi bi-wrench-adjustable text-info"></i> Support Queue Registry</h5>
    <span class="badge bg-light text-dark border"><?= count($tickets) ?> Records</span>
  </div>
  <div class="admin-card-body">
    <?php if (!empty($tickets)): ?>
    <div class="table-responsive">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Ticket #</th>
            <th>Customer</th>
            <th>Subject</th>
            <th>Service Type</th>
            <th>Priority</th>
            <th>Assigned Tech</th>
            <th>Status</th>
            <th>Created</th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($tickets as $t): ?>
          <tr>
            <td><span class="code-chip"><?= e($t['ticket_number']) ?></span></td>
            <td>
              <div class="d-flex align-items-center gap-2">
                <div class="user-avatar-sm" style="width:34px;height:34px;font-size:0.8rem;background:linear-gradient(135deg,#8B5CF6,#EC4899);">
                  <?= strtoupper(substr($t['customer_name'] ?? 'C', 0, 1)) ?>
                </div>
                <div>
                  <strong style="color:#0F172A;font-size:0.9rem;"><?= e($t['customer_name']) ?></strong>
                  <div class="text-muted" style="font-size:0.78rem;"><i class="bi bi-telephone"></i> <?= e($t['customer_phone'] ?? '—') ?></div>
                </div>
              </div>
            </td>
            <td>
              <strong style="color:#1E293B;font-size:0.9rem;"><?= e(truncate($t['subject'], 34)) ?></strong>
            </td>
            <td><span class="badge bg-secondary"><?= e($t['service_name'] ?? 'General Support') ?></span></td>
            <td><?= priorityBadge($t['priority']) ?></td>
            <td>
              <?php if (!empty($t['technician_name'])): ?>
                <span class="badge bg-info"><i class="bi bi-person-check"></i> <?= e($t['technician_name']) ?></span>
              <?php else: ?>
                <span class="text-muted fst-italic" style="font-size:0.82rem;">Unassigned</span>
              <?php endif; ?>
            </td>
            <td><?= ticketStatusBadge($t['status']) ?></td>
            <td style="font-size:0.85rem;color:var(--text-muted);"><i class="bi bi-clock"></i> <?= timeAgo($t['created_at']) ?></td>
            <td class="text-end">
              <button class="btn-admin-icon btn-edit" onclick="editTicket(<?= $t['id'] ?>, '<?= e($t['status']) ?>', '<?= $t['technician_id'] ?? '' ?>')" title="Update Ticket"><i class="bi bi-pencil"></i></button>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
    <div class="admin-empty-state"><i class="bi bi-ticket"></i><h5>No Tickets Found</h5><p>Service tickets will appear here when submitted.</p></div>
    <?php endif; ?>
  </div>
</div>

<div class="modal fade" id="editTicketModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <form method="POST">
    <input type="hidden" name="update_ticket" value="1">
    <input type="hidden" name="ticket_id" id="editTicketId">
    <div class="modal-header"><h5 class="modal-title">Update Ticket</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <div class="mb-3">
        <label class="form-label">Status</label>
        <select class="form-select" name="status" id="editTicketStatus">
          <option value="open">Open</option>
          <option value="in_progress">In Progress</option>
          <option value="resolved">Resolved</option>
          <option value="closed">Closed</option>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Assign Technician</label>
        <select class="form-select" name="technician_id" id="editTicketTech">
          <option value="">Unassigned</option>
          <?php foreach ($technicians as $tech): ?>
          <option value="<?= $tech['id'] ?>"><?= e($tech['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
      <button type="submit" class="btn btn-admin-primary">Update Ticket</button>
    </div>
  </form>
</div></div></div>

<script>
function editTicket(id, status, techId) {
  document.getElementById('editTicketId').value = id;
  document.getElementById('editTicketStatus').value = status;
  document.getElementById('editTicketTech').value = techId || '';
  new bootstrap.Modal(document.getElementById('editTicketModal')).show();
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

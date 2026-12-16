<?php
/**
 * TEPTENG Admin — User Management
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$adminPage = 'users';
$adminPageTitle = 'Users & Roles';

// Handle Delete — POST + CSRF only
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!verifyCsrfToken($_POST['_csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid security token. Please try again.');
    } else {
        $id = (int)$_POST['delete_id'];
        if ($id === $_SESSION['user_id']) {
            setFlash('danger', 'You cannot delete yourself.');
        } else {
            try {
                dbExecute("DELETE FROM users WHERE id = ?", [$id]);
                setFlash('success', 'User deleted!');
            } catch (Exception $e) {
                setFlash('danger', 'Error deleting user. They may have associated orders or tickets.');
            }
        }
    }
    header('Location: ' . BASE_URL . '/admin/users.php');
    exit;
}

$roleFilter = $_GET['role'] ?? '';
$where = "1=1";
$params = [];
if ($roleFilter) {
    $where .= " AND role = ?";
    $params[] = $roleFilter;
}

try {
    $users = dbQuery("SELECT id, name, email, phone, role, is_active, created_at FROM users WHERE $where ORDER BY created_at DESC", $params);
    $counts = dbQueryOne("
        SELECT 
            SUM(CASE WHEN role='admin' THEN 1 ELSE 0 END) as admins,
            SUM(CASE WHEN role='staff' THEN 1 ELSE 0 END) as staff,
            SUM(CASE WHEN role='technician' THEN 1 ELSE 0 END) as techs,
            SUM(CASE WHEN role='customer' THEN 1 ELSE 0 END) as customers,
            COUNT(*) as total
        FROM users
    ");
} catch (Exception $e) {
    $users = [];
    $counts = ['admins'=>0, 'staff'=>0, 'techs'=>0, 'customers'=>0, 'total'=>0];
}
require_once __DIR__ . '/includes/header.php';
?>

<!-- Page Hero Banner -->
<div class="admin-page-hero">
  <div class="admin-hero-left">
    <div class="admin-hero-icon-3d icon-theme-users">
      <i class="bi bi-people"></i>
    </div>
    <div>
      <h2 class="admin-hero-title">
        Team & Customer Access Management
        <span class="badge bg-secondary" style="font-size:0.75rem;"><?= $counts['total'] ?> Total Users</span>
      </h2>
      <p class="admin-hero-subtitle">Manage administrators, support staff, certified field technicians, and client accounts</p>
    </div>
  </div>
  <div>
    <a href="<?= BASE_URL ?>/admin/user-form.php" class="btn btn-admin-primary">
      <i class="bi bi-person-plus"></i> Add User
    </a>
  </div>
</div>

<!-- Interactive Role Filter KPI Cards -->
<div class="row g-3 mb-4">
  <div class="col-6 col-md-2">
    <a href="?role=" class="kpi-card-interactive <?= $roleFilter === '' ? 'active-filter' : '' ?>">
      <div class="kpi-card p-3">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <span class="kpi-label" style="font-size:0.75rem;">All Users</span>
          <i class="bi bi-people text-muted"></i>
        </div>
        <div class="kpi-value" style="font-size:1.6rem;"><?= $counts['total'] ?></div>
      </div>
    </a>
  </div>
  <div class="col-6 col-md-2">
    <a href="?role=admin" class="kpi-card-interactive <?= $roleFilter === 'admin' ? 'active-filter' : '' ?>">
      <div class="kpi-card p-3">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <span class="kpi-label" style="font-size:0.75rem;">Admins</span>
          <i class="bi bi-shield-lock-fill text-danger"></i>
        </div>
        <div class="kpi-value text-danger" style="font-size:1.6rem;"><?= $counts['admins'] ?></div>
      </div>
    </a>
  </div>
  <div class="col-6 col-md-2">
    <a href="?role=staff" class="kpi-card-interactive <?= $roleFilter === 'staff' ? 'active-filter' : '' ?>">
      <div class="kpi-card p-3">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <span class="kpi-label" style="font-size:0.75rem;">Staff</span>
          <i class="bi bi-person-badge text-info"></i>
        </div>
        <div class="kpi-value text-info" style="font-size:1.6rem;"><?= $counts['staff'] ?></div>
      </div>
    </a>
  </div>
  <div class="col-6 col-md-2">
    <a href="?role=technician" class="kpi-card-interactive <?= $roleFilter === 'technician' ? 'active-filter' : '' ?>">
      <div class="kpi-card p-3">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <span class="kpi-label" style="font-size:0.75rem;">Technicians</span>
          <i class="bi bi-tools text-warning"></i>
        </div>
        <div class="kpi-value text-warning" style="font-size:1.6rem;"><?= $counts['techs'] ?></div>
      </div>
    </a>
  </div>
  <div class="col-6 col-md-2">
    <a href="?role=customer" class="kpi-card-interactive <?= $roleFilter === 'customer' ? 'active-filter' : '' ?>">
      <div class="kpi-card p-3">
        <div class="d-flex align-items-center justify-content-between mb-2">
          <span class="kpi-label" style="font-size:0.75rem;">Customers</span>
          <i class="bi bi-person-check text-success"></i>
        </div>
        <div class="kpi-value text-success" style="font-size:1.6rem;"><?= $counts['customers'] ?></div>
      </div>
    </a>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <h5><i class="bi bi-person-lines-fill text-primary"></i> Registered Users</h5>
    <span class="badge bg-light text-dark border"><?= count($users) ?> Accounts</span>
  </div>
  <div class="admin-card-body">
    
    <?php if (!empty($users)): ?>
    <div class="table-responsive">
      <table class="admin-table">
        <thead>
          <tr>
            <th>User</th>
            <th>Contact</th>
            <th>System Role</th>
            <th>Member Since</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
          <tr>
            <td>
              <div class="d-flex align-items-center gap-2">
                <div class="user-avatar-sm">
                  <?= strtoupper(substr($u['name'] ?? 'U', 0, 1)) ?>
                </div>
                <div>
                  <strong style="color:#0F172A;font-size:0.92rem;"><?= e($u['name']) ?></strong>
                  <div class="text-muted" style="font-size:0.78rem;">ID: #<?= $u['id'] ?></div>
                </div>
              </div>
            </td>
            <td>
              <a href="mailto:<?= e($u['email']) ?>" class="text-decoration-none fw-bold" style="color:#2563EB;font-size:0.88rem;"><?= e($u['email']) ?></a>
              <?php if (!empty($u['phone'])): ?><br><small class="text-muted"><i class="bi bi-telephone"></i> <?= e($u['phone']) ?></small><?php endif; ?>
            </td>
            <td>
              <?php 
                $badgeClass = match($u['role']) {
                    'admin' => 'bg-danger',
                    'staff' => 'bg-info',
                    'technician' => 'bg-warning text-dark',
                    default => 'bg-success'
                };
              ?>
              <span class="badge <?= $badgeClass ?> text-capitalize"><?= e($u['role']) ?></span>
            </td>
            <td style="font-size:0.85rem;color:var(--text-muted);"><i class="bi bi-calendar3"></i> <?= date('M d, Y', strtotime($u['created_at'])) ?></td>
            <td>
              <span class="badge <?= $u['is_active'] ? 'bg-success' : 'bg-secondary' ?>">
                <span class="status-dot <?= $u['is_active'] ? 'active' : 'inactive' ?>"></span>
                <?= $u['is_active'] ? 'Active' : 'Suspended' ?>
              </span>
            </td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <a href="<?= BASE_URL ?>/admin/user-form.php?id=<?= $u['id'] ?>" class="btn-admin-icon btn-edit" title="Edit User"><i class="bi bi-pencil"></i></a>
                <?php if ($u['id'] !== $_SESSION['user_id']): ?>
                <form method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user?')">
                  <?= csrfField() ?>
                  <input type="hidden" name="delete_id" value="<?= $u['id'] ?>">
                  <button type="submit" class="btn-admin-icon btn-delete" title="Delete User"><i class="bi bi-trash"></i></button>
                </form>
                <?php endif; ?>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
    <div class="admin-empty-state">
      <i class="bi bi-people"></i>
      <h5>No users found</h5>
    </div>
    <?php endif; ?>
    
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

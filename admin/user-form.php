<?php
/**
 * TEPTENG Admin — User Form
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

$adminPage = 'users';
$adminPageTitle = 'Add/Edit User';

$id = (int)($_GET['id'] ?? 0);
$user = null;

if ($id) {
    $user = dbQueryOne("SELECT * FROM users WHERE id = ?", [$id]);
    if (!$user) {
        header('Location: ' . BASE_URL . '/admin/users.php'); exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['_csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid security token. Please try again.');
        header('Location: ' . BASE_URL . '/admin/users.php');
        exit;
    }
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $role = $_POST['role'] ?? 'customer';
    $isActive = isset($_POST['is_active']) ? 1 : 0;
    
    $password = $_POST['password'] ?? '';
    
    // Check email uniqueness
    $emailExists = dbQueryOne("SELECT id FROM users WHERE email = ? AND id != ?", [$email, $id]);
    
    if (empty($name) || empty($email)) {
        setFlash('danger', 'Name and Email are required.');
    } elseif ($emailExists) {
        setFlash('danger', 'Email is already registered to another user.');
    } else {
        try {
            if ($id) {
                if (!empty($password)) {
                    $hashed = password_hash($password, PASSWORD_DEFAULT);
                    dbExecute("UPDATE users SET name=?, email=?, phone=?, role=?, is_active=?, password=? WHERE id=?", 
                              [$name, $email, $phone, $role, $isActive, $hashed, $id]);
                } else {
                    dbExecute("UPDATE users SET name=?, email=?, phone=?, role=?, is_active=? WHERE id=?", 
                              [$name, $email, $phone, $role, $isActive, $id]);
                }
                setFlash('success', 'User updated successfully!');
            } else {
                if (empty($password)) {
                    setFlash('danger', 'Password is required for new users.');
                } else {
                    $hashed = password_hash($password, PASSWORD_DEFAULT);
                    dbExecute("INSERT INTO users (name, email, phone, role, is_active, password) VALUES (?, ?, ?, ?, ?, ?)", 
                              [$name, $email, $phone, $role, $isActive, $hashed]);
                    setFlash('success', 'User created successfully!');
                    header('Location: ' . BASE_URL . '/admin/users.php'); exit;
                }
            }
        } catch (Exception $e) {
            setFlash('danger', 'Error saving user: ' . $e->getMessage());
        }
    }
}
require_once __DIR__ . '/includes/header.php';
?>

<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="admin-card">
      <div class="admin-card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><?= $id ? 'Edit User' : 'Add New User' ?></h5>
        <a href="<?= BASE_URL ?>/admin/users.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
      </div>
      <div class="admin-card-body">
        
        <form method="POST">
          <?= csrfField() ?>
          
          <div class="mb-3">
            <label class="form-label">Full Name *</label>
            <input type="text" class="form-control" name="name" required value="<?= e($user['name'] ?? '') ?>">
          </div>
          
          <div class="mb-3">
            <label class="form-label">Email Address *</label>
            <input type="email" class="form-control" name="email" required value="<?= e($user['email'] ?? '') ?>">
          </div>
          
          <div class="mb-3">
            <label class="form-label">Phone Number</label>
            <input type="text" class="form-control" name="phone" value="<?= e($user['phone'] ?? '') ?>">
          </div>
          
          <div class="mb-3">
            <label class="form-label">Role</label>
            <select class="form-select" name="role">
              <option value="customer" <?= ($user['role'] ?? '') === 'customer' ? 'selected' : '' ?>>Customer</option>
              <option value="technician" <?= ($user['role'] ?? '') === 'technician' ? 'selected' : '' ?>>Technician</option>
              <option value="staff" <?= ($user['role'] ?? '') === 'staff' ? 'selected' : '' ?>>Staff</option>
              <option value="admin" <?= ($user['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Administrator</option>
            </select>
            <?php if ($id === $_SESSION['user_id']): ?>
              <div class="form-text text-danger">Warning: Changing your own role may lock you out.</div>
            <?php endif; ?>
          </div>
          
          <div class="mb-4 border-top pt-3 mt-4">
            <label class="form-label"><?= $id ? 'Reset Password (leave blank to keep current)' : 'Password *' ?></label>
            <input type="password" class="form-control" name="password" minlength="6" <?= $id ? '' : 'required' ?>>
            <div class="form-text">Minimum 6 characters.</div>
          </div>
          
          <div class="mb-4">
            <div class="form-check form-switch fs-5">
              <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" <?= (($user['is_active'] ?? 1) == 1) ? 'checked' : '' ?>>
              <label class="form-check-label fs-6 ms-2" for="is_active">Account Active</label>
            </div>
          </div>
          
          <hr class="my-4">
          <button type="submit" class="btn btn-admin-primary w-100"><i class="bi bi-save"></i> Save User</button>
          
        </form>
        
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

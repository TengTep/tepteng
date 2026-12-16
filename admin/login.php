<?php
/**
 * TEPTENG Admin — Login Page
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';

// Redirect if already logged in
if (isLoggedIn() && isAdmin()) {
    header('Location: ' . BASE_URL . '/admin/');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Brute-force protection
    $lockKey = 'admin_' . md5($email);
    if (!checkLoginAttempts($lockKey)) {
        $mins = ceil(getRemainingLockoutSeconds($lockKey) / 60);
        $error = "Too many failed login attempts. Please wait {$mins} minute(s).";
    } elseif (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        $user = attemptLogin($email, $password);
        if ($user && in_array($user['role'], ['admin', 'staff'])) {
            clearLoginAttempts($lockKey);
            header('Location: ' . BASE_URL . '/admin/');
            exit;
        } else {
            if ($user) { logout(); }
            recordFailedLogin($lockKey);
            $remaining = MAX_LOGIN_ATTEMPTS - ($_SESSION['_login_attempts'][$lockKey]['count'] ?? 0);
            $error = 'Invalid email or password, or insufficient permissions.' . ($remaining > 0 ? " ({$remaining} attempts remaining)" : '');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title>Admin Login — TEPTENG</title>
  <link rel="icon" type="image/svg+xml" href="<?= BASE_URL ?>/assets/images/favicon.svg">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <style>
    :root { --primary: #2E8B57; --teal: #0D9488; --primary-rgb: 46,139,87; }
    body { font-family: 'Inter', sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #0a2e1a 0%, #0d3d23 50%, #0e4d2e 100%); }
    .login-card { background: white; border-radius: 16px; padding: 3rem; max-width: 420px; width: 100%; box-shadow: 0 25px 50px rgba(0,0,0,0.3); }
    .login-brand { display: flex; align-items: center; gap: 10px; justify-content: center; margin-bottom: 2rem; }
    .login-brand .icon { width: 48px; height: 48px; background: linear-gradient(135deg, var(--primary), var(--teal)); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.3rem; }
    .login-brand h2 { font-family: 'Poppins', sans-serif; font-weight: 800; font-size: 1.5rem; margin: 0; color: #1F2937; }
    .login-brand small { font-size: 0.75rem; color: #6B7280; display: block; font-weight: 400; }
    .form-control { border-radius: 10px; padding: 0.7rem 1rem; border: 1px solid #E5E7EB; }
    .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(var(--primary-rgb), 0.1); }
    .btn-login { background: linear-gradient(135deg, var(--primary), var(--teal)); color: white; border: none; padding: 0.75rem; border-radius: 10px; font-weight: 600; font-size: 1rem; width: 100%; transition: all 0.3s; }
    .btn-login:hover { transform: translateY(-1px); box-shadow: 0 8px 20px rgba(var(--primary-rgb), 0.3); color: white; }
    .form-label { font-weight: 600; font-size: 0.9rem; color: #374151; }
    .particles { position: fixed; inset: 0; overflow: hidden; z-index: -1; }
    .particle { position: absolute; width: 3px; height: 3px; background: rgba(168,230,207,0.3); border-radius: 50%; animation: float 15s infinite; }
    @keyframes float { 0%,100% { transform: translateY(0); opacity: 0; } 10% { opacity: 1; } 90% { opacity: 1; } 100% { transform: translateY(-100vh); opacity: 0; } }
  </style>
</head>
<body>
  <div class="particles">
    <script>
      for(let i=0;i<20;i++){
        const p=document.createElement('div');p.className='particle';
        p.style.left=Math.random()*100+'%';p.style.top=Math.random()*100+'%';
        p.style.animationDelay=Math.random()*15+'s';p.style.animationDuration=(10+Math.random()*10)+'s';
        document.querySelector('.particles').appendChild(p);
      }
    </script>
  </div>
  
  <div class="login-card">
    <div class="login-brand">
      <div class="icon"><i class="bi bi-hdd-network"></i></div>
      <div>
        <h2>TEPTENG</h2>
        <small>Admin Dashboard</small>
      </div>
    </div>
    
    <?php if ($error): ?>
    <div class="alert alert-danger py-2 px-3" style="font-size:0.9rem;border-radius:10px;">
      <i class="bi bi-exclamation-circle"></i> <?= e($error) ?>
    </div>
    <?php endif; ?>
    
    <form method="POST" action="">
      <div class="mb-3">
        <label for="email" class="form-label">Email Address</label>
        <div class="input-group">
          <span class="input-group-text" style="border-radius:10px 0 0 10px;border-color:#E5E7EB;"><i class="bi bi-envelope"></i></span>
          <input type="email" class="form-control" id="email" name="email" required placeholder="Enter your email" value="<?= e($_POST['email'] ?? '') ?>" style="border-radius:0 10px 10px 0;">
        </div>
      </div>
      <div class="mb-4">
        <label for="password" class="form-label">Password</label>
        <div class="input-group">
          <span class="input-group-text" style="border-radius:10px 0 0 10px;border-color:#E5E7EB;"><i class="bi bi-lock"></i></span>
          <input type="password" class="form-control" id="password" name="password" required placeholder="Enter password" style="border-radius:0 10px 10px 0;">
        </div>
      </div>
      <button type="submit" class="btn btn-login">
        <i class="bi bi-box-arrow-in-right"></i> Sign In
      </button>
    </form>
    
    <div class="text-center mt-3">
      <a href="<?= BASE_URL ?>/" style="font-size:0.85rem;color:#6B7280;">← Back to Website</a>
    </div>
    
  </div>
</body>
</html>

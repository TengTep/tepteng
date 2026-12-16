<?php
/**
 * TEPTENG IT Solutions — Authentication Helpers
 */

/**
 * Check if user is logged in
 */
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

/**
 * Check if current user is admin
 */
function isAdmin(): bool {
    return isset($_SESSION['user_role']) && in_array($_SESSION['user_role'], ['admin', 'staff']);
}

/**
 * Check if current user is technician
 */
function isTechnician(): bool {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'technician';
}

/**
 * Require admin login — redirects if not authorized
 */
function requireAdmin(): void {
    if (!isLoggedIn() || !isAdmin()) {
        setFlash('danger', 'You must be logged in as admin to access this page.');
        redirect(BASE_URL . '/admin/login.php');
    }
}

/**
 * Attempt login
 * @return array|false User data or false on failure
 */
function attemptLogin(string $email, string $password) {
    $user = dbQueryOne("SELECT * FROM users WHERE email = ? AND is_active = 1", [$email]);
    
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true); // Prevent session fixation
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_avatar'] = $user['avatar'];
        
        // Log the login
        dbExecute(
            "INSERT INTO audit_logs (user_id, action, details, ip_address) VALUES (?, 'login', 'User logged in', ?)",
            [$user['id'], $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1']
        );
        
        return $user;
    }
    
    return false;
}

/**
 * Logout current user
 */
function logout(): void {
    if (isset($_SESSION['user_id'])) {
        dbExecute(
            "INSERT INTO audit_logs (user_id, action, details, ip_address) VALUES (?, 'logout', 'User logged out', ?)",
            [$_SESSION['user_id'], $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1']
        );
    }
    
    session_destroy();
    session_start();
}

/**
 * Get current user data
 */
function currentUser(): ?array {
    if (!isLoggedIn()) return null;
    return [
        'id'     => $_SESSION['user_id'],
        'name'   => $_SESSION['user_name'],
        'email'  => $_SESSION['user_email'],
        'role'   => $_SESSION['user_role'],
        'avatar' => $_SESSION['user_avatar'] ?? null,
    ];
}

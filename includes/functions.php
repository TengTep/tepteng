<?php
/**
 * TEPTENG IT Solutions — Helper Functions
 */

/**
 * Sanitize output for HTML
 */
function e(?string $str): string {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Generate a URL-friendly slug
 */
function slugify(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9-]/', '-', $text);
    $text = preg_replace('/-+/', '-', $text);
    return trim($text, '-');
}

/**
 * Format price with currency
 */
function formatPrice(float $price): string {
    return '$' . number_format($price, 2);
}

/**
 * Get relative time string
 */
function timeAgo(string $datetime): string {
    $now = new DateTime();
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);
    
    if ($diff->y > 0) return $diff->y . ' year' . ($diff->y > 1 ? 's' : '') . ' ago';
    if ($diff->m > 0) return $diff->m . ' month' . ($diff->m > 1 ? 's' : '') . ' ago';
    if ($diff->d > 0) return $diff->d . ' day' . ($diff->d > 1 ? 's' : '') . ' ago';
    if ($diff->h > 0) return $diff->h . ' hour' . ($diff->h > 1 ? 's' : '') . ' ago';
    if ($diff->i > 0) return $diff->i . ' minute' . ($diff->i > 1 ? 's' : '') . ' ago';
    return 'Just now';
}

/**
 * Generate order number
 */
function generateOrderNumber(): string {
    return 'TN-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
}

/**
 * Generate ticket number
 */
function generateTicketNumber(): string {
    return 'TK-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
}

/**
 * Get stock status badge HTML
 */
function stockBadge(int $qty, int $threshold = 5): string {
    if ($qty <= 0) {
        return '<span class="badge bg-danger">Out of Stock</span>';
    } elseif ($qty <= $threshold) {
        return '<span class="badge bg-warning text-dark">Low Stock (' . $qty . ')</span>';
    }
    return '<span class="badge bg-success">In Stock</span>';
}

/**
 * Get order status badge HTML
 */
function orderStatusBadge(string $status): string {
    $badges = [
        'pending'   => 'bg-warning text-dark',
        'confirmed' => 'bg-info',
        'paid'      => 'bg-primary',
        'shipped'   => 'bg-purple',
        'completed' => 'bg-success',
        'cancelled' => 'bg-danger',
    ];
    $class = $badges[$status] ?? 'bg-secondary';
    return '<span class="badge ' . $class . '">' . ucfirst($status) . '</span>';
}

/**
 * Get ticket status badge HTML
 */
function ticketStatusBadge(string $status): string {
    $badges = [
        'open'        => 'bg-warning text-dark',
        'in_progress' => 'bg-info',
        'resolved'    => 'bg-success',
        'closed'      => 'bg-secondary',
    ];
    $class = $badges[$status] ?? 'bg-secondary';
    $label = str_replace('_', ' ', ucfirst($status));
    return '<span class="badge ' . $class . '">' . $label . '</span>';
}

/**
 * Get ticket priority badge
 */
function priorityBadge(string $priority): string {
    $badges = [
        'low'    => 'bg-success',
        'medium' => 'bg-info',
        'high'   => 'bg-warning text-dark',
        'urgent' => 'bg-danger',
    ];
    $class = $badges[$priority] ?? 'bg-secondary';
    return '<span class="badge ' . $class . '">' . ucfirst($priority) . '</span>';
}

/**
 * Truncate text
 */
function truncate(string $text, int $length = 100): string {
    if (strlen($text) <= $length) return $text;
    return substr($text, 0, $length) . '...';
}

/**
 * Get current page name for nav active state
 */
function isActivePage(string $page): string {
    $current = basename($_SERVER['PHP_SELF'], '.php');
    return ($current === $page) ? 'active' : '';
}

/**
 * Flash message helpers
 */
function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Redirect helper
 */
function redirect(string $url): void {
    header("Location: $url");
    exit;
}

/**
 * Upload file and return filename
 */
function uploadFile(array $file, string $subdir = ''): ?string {
    if ($file['error'] !== UPLOAD_ERR_OK) return null;
    
    // Validate real MIME type from file contents (not browser-supplied type)
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $realMime = $finfo->file($file['tmp_name']);
    if (!in_array($realMime, $allowedTypes)) return null;
    
    $maxSize = 5 * 1024 * 1024; // 5MB
    if ($file['size'] > $maxSize) return null;
    
    // Map real MIME to safe extension (ignore user-supplied filename extension)
    $mimeToExt = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];
    $ext = $mimeToExt[$realMime];
    $filename = uniqid('img_') . '.' . $ext;
    
    $uploadDir = UPLOADS_PATH . ($subdir ? $subdir . DIRECTORY_SEPARATOR : '');
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    $destination = $uploadDir . $filename;
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return ($subdir ? $subdir . '/' : '') . $filename;
    }
    
    return null;
}

/**
 * Upload multiple files and return array of uploaded paths
 */
function uploadMultipleFiles(array $files, string $subdir = ''): array {
    $uploaded = [];
    if (!isset($files['name']) || !is_array($files['name'])) {
        return $uploaded;
    }
    
    $count = count($files['name']);
    for ($i = 0; $i < $count; $i++) {
        if (!empty($files['name'][$i]) && $files['error'][$i] === UPLOAD_ERR_OK) {
            $singleFile = [
                'name'     => $files['name'][$i],
                'type'     => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error'    => $files['error'][$i],
                'size'     => $files['size'][$i],
            ];
            $res = uploadFile($singleFile, $subdir);
            if ($res) {
                $uploaded[] = $res;
            }
        }
    }
    return $uploaded;
}

/**
 * Pagination helper
 */
function paginate(int $total, int $perPage = 12, int $currentPage = 1): array {
    $totalPages = max(1, ceil($total / $perPage));
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset = ($currentPage - 1) * $perPage;
    
    return [
        'total'       => $total,
        'per_page'    => $perPage,
        'current'     => $currentPage,
        'total_pages' => $totalPages,
        'offset'      => $offset,
        'has_prev'    => $currentPage > 1,
        'has_next'    => $currentPage < $totalPages,
    ];
}

/**
 * Brute-Force Login Protection (session-based)
 * Allows MAX_LOGIN_ATTEMPTS failures before locking for LOCKOUT_SECONDS seconds.
 */
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOCKOUT_SECONDS', 300); // 5 minutes

function checkLoginAttempts(string $key = 'login'): bool {
    $attempts = $_SESSION['_login_attempts'][$key] ?? [];
    if (!isset($attempts['count'])) return true; // no record = not locked
    if ($attempts['count'] < MAX_LOGIN_ATTEMPTS) return true;
    $elapsed = time() - ($attempts['last_attempt'] ?? 0);
    if ($elapsed > LOCKOUT_SECONDS) {
        // Lockout expired — reset
        unset($_SESSION['_login_attempts'][$key]);
        return true;
    }
    return false; // Still locked
}

function recordFailedLogin(string $key = 'login'): void {
    if (!isset($_SESSION['_login_attempts'][$key])) {
        $_SESSION['_login_attempts'][$key] = ['count' => 0, 'last_attempt' => 0];
    }
    $_SESSION['_login_attempts'][$key]['count']++;
    $_SESSION['_login_attempts'][$key]['last_attempt'] = time();
}

function clearLoginAttempts(string $key = 'login'): void {
    unset($_SESSION['_login_attempts'][$key]);
}

function getRemainingLockoutSeconds(string $key = 'login'): int {
    $attempts = $_SESSION['_login_attempts'][$key] ?? [];
    if (!isset($attempts['last_attempt'])) return 0;
    $elapsed = time() - $attempts['last_attempt'];
    $remaining = LOCKOUT_SECONDS - $elapsed;
    return max(0, (int)$remaining);
}

/**
 * CSRF Token Helpers
 */
function generateCsrfToken(): string {
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

function verifyCsrfToken(string $token): bool {
    return isset($_SESSION['_csrf_token']) && hash_equals($_SESSION['_csrf_token'], $token);
}

/**
 * Output a hidden CSRF input field (use inside any destructive form)
 */
function csrfField(): string {
    return '<input type="hidden" name="_csrf_token" value="' . e(generateCsrfToken()) . '">';
}

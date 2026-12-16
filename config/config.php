<?php
/**
 * TEPTENG IT Solutions — Site Configuration
 * Global constants and settings
 */

// Prevent direct access
if (!defined('TEPTENG_APP')) {
    define('TEPTENG_APP', true);
}

// Production error hiding (prevent leaking paths/traces on live servers)
if (getenv('VERCEL') || getenv('APP_ENV') === 'production') {
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
}

// Base URL & HTTPS detection (supports both local XAMPP /TEPTENG and Vercel root domain)
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
$envBaseUrl = getenv('BASE_URL');
$detectedBaseUrl = ($envBaseUrl !== false) ? rtrim($envBaseUrl, '/') : (getenv('VERCEL') ? '' : '/TEPTENG');
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';

define('BASE_URL', $detectedBaseUrl);
define('SITE_URL', ($isHttps ? 'https://' : 'http://') . $host . BASE_URL);

// Directory paths
define('ROOT_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR);
define('INCLUDES_PATH', ROOT_PATH . 'includes' . DIRECTORY_SEPARATOR);
define('UPLOADS_PATH', ROOT_PATH . 'assets' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR);
define('UPLOADS_URL', BASE_URL . '/assets/uploads');

// Site info defaults (overridden by DB settings)
define('SITE_NAME', 'TEPTENG IT Solutions');
define('SITE_TAGLINE', 'Your Trusted IT Partner');

// Include database before session setup (needed for serverless DB sessions on Vercel)
require_once __DIR__ . '/database.php';

// Session configuration (auto-uses DB sessions on Vercel / SESSION_DRIVER=database)
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    ini_set('session.cookie_httponly', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_samesite', 'Lax');
    if ($isHttps) {
        ini_set('session.cookie_secure', '1');
    }
    if (getenv('VERCEL') || getenv('SESSION_DRIVER') === 'database') {
        $dbSessionHandler = new class implements SessionHandlerInterface {
            public function open($path, $name): bool {
                try {
                    getDB()->exec("CREATE TABLE IF NOT EXISTS app_sessions (id VARCHAR(128) PRIMARY KEY, data MEDIUMBLOB NOT NULL, updated_at INT UNSIGNED NOT NULL) ENGINE=InnoDB");
                    return true;
                } catch (Exception $e) {
                    return false;
                }
            }
            public function close(): bool { return true; }
            public function read($id): string|false {
                try {
                    $row = dbQueryOne("SELECT data FROM app_sessions WHERE id = ?", [$id]);
                    return $row ? $row['data'] : '';
                } catch (Exception $e) { return ''; }
            }
            public function write($id, $data): bool {
                try {
                    dbExecute("INSERT INTO app_sessions (id, data, updated_at) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE data = VALUES(data), updated_at = VALUES(updated_at)", [$id, $data, time()]);
                    return true;
                } catch (Exception $e) { return false; }
            }
            public function destroy($id): bool {
                try { dbExecute("DELETE FROM app_sessions WHERE id = ?", [$id]); return true; } catch (Exception $e) { return false; }
            }
            public function gc($max_lifetime): int|false {
                try { return dbExecute("DELETE FROM app_sessions WHERE updated_at < ?", [time() - $max_lifetime]); } catch (Exception $e) { return 0; }
            }
        };
        session_set_save_handler($dbSessionHandler, true);
    }
    session_start();
}

// Include helper functions
require_once ROOT_PATH . 'includes/functions.php';

// Load site settings from DB (cached)
function getSiteSettings(): array {
    static $settings = null;
    if ($settings === null) {
        try {
            $rows = dbQuery("SELECT setting_key, setting_value FROM site_settings");
            $settings = [];
            foreach ($rows as $row) {
                $settings[$row['setting_key']] = $row['setting_value'];
            }
        } catch (Exception $e) {
            $settings = [];
        }
    }
    return $settings;
}

/**
 * Get a single site setting
 * @param string $key
 * @param string $default
 * @return string
 */
function getSetting(string $key, string $default = ''): string {
    $settings = getSiteSettings();
    return $settings[$key] ?? $default;
}

<?php
/**
 * TEPTENG — Language Loader
 * Sets the active language from URL param or session, loads translations,
 * and provides the __() helper for all views.
 */

// Supported languages
define('LANG_SUPPORTED', ['en', 'km', 'zh']);
define('LANG_DEFAULT', 'en');

// Determine language
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['lang']) && in_array($_GET['lang'], LANG_SUPPORTED)) {
    $_SESSION['lang'] = $_GET['lang'];
}

$GLOBALS['_LANG_CODE'] = $_SESSION['lang'] ?? LANG_DEFAULT;

// Load translations
$_langFile = __DIR__ . '/' . $GLOBALS['_LANG_CODE'] . '.php';
if (!file_exists($_langFile)) {
    $_langFile = __DIR__ . '/en.php';
}
$GLOBALS['_TRANSLATIONS'] = require $_langFile;

/**
 * Translate a key; falls back to English, then to the key itself.
 */
function __(string $key, string $default = ''): string {
    if (isset($GLOBALS['_TRANSLATIONS'][$key])) {
        return $GLOBALS['_TRANSLATIONS'][$key];
    }
    // Fallback to English
    static $_en = null;
    if ($_en === null) {
        $_en = require __DIR__ . '/en.php';
    }
    return $_en[$key] ?? ($default ?: $key);
}

/**
 * Get the current language code: 'en', 'km', or 'zh'
 */
function currentLang(): string {
    return $GLOBALS['_LANG_CODE'] ?? LANG_DEFAULT;
}

/**
 * Build a language switcher URL keeping the current page URL
 * and just changing ?lang=XX
 */
function langUrl(string $lang): string {
    $params = $_GET;
    $params['lang'] = $lang;
    // Remove lang from URL after it's stored in session on next refresh
    $base = strtok($_SERVER['REQUEST_URI'], '?');
    return $base . '?' . http_build_query($params);
}

/**
 * Return the HTML lang attribute value for the current language.
 */
function htmlLang(): string {
    return match(currentLang()) {
        'km' => 'km',
        'zh' => 'zh-CN',
        default => 'en',
    };
}

/**
 * For Khmer text, we apply Kantumruy Pro font.
 * Returns an inline CSS class hint for body.
 */
function langBodyClass(): string {
    return 'lang-' . currentLang();
}

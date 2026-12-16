<?php
/**
 * TEPTENG Admin — Logout
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/auth.php';

logout();
setFlash('success', 'You have been logged out successfully.');
header('Location: ' . BASE_URL . '/admin/login.php');
exit;

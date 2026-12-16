<?php
/**
 * TEPTENG IT Solutions — Product Search/Filter API
 */
header('Content-Type: application/json');
require_once __DIR__ . '/../config/config.php';

$q = trim($_GET['q'] ?? '');
$category = (int)($_GET['category'] ?? 0);
$brand = (int)($_GET['brand'] ?? 0);
$sort = $_GET['sort'] ?? 'newest';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;

$where = ["p.status = 'active'"];
$params = [];

if ($q) {
    $where[] = "(p.name LIKE ? OR p.short_description LIKE ?)";
    $params[] = "%$q%";
    $params[] = "%$q%";
}
if ($category) { $where[] = "p.category_id = ?"; $params[] = $category; }
if ($brand) { $where[] = "p.brand_id = ?"; $params[] = $brand; }

$whereClause = implode(' AND ', $where);
$orderClause = match($sort) {
    'price_asc' => 'p.price ASC', 'price_desc' => 'p.price DESC',
    'name_asc' => 'p.name ASC', 'popular' => 'p.views DESC',
    default => 'p.created_at DESC',
};

try {
    $total = dbQueryOne("SELECT COUNT(*) as c FROM products p WHERE $whereClause", $params)['c'];
    $offset = ($page - 1) * $perPage;
    $products = dbQuery("
        SELECT p.id, p.name, p.slug, p.price, p.sale_price, p.stock_qty, p.short_description, p.image, p.is_featured,
               b.name as brand_name, c.name as category_name
        FROM products p
        LEFT JOIN brands b ON p.brand_id = b.id
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE $whereClause
        ORDER BY $orderClause
        LIMIT $perPage OFFSET $offset
    ", $params);
    
    echo json_encode(['success' => true, 'data' => $products, 'total' => $total, 'page' => $page, 'per_page' => $perPage]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error fetching products.']);
}

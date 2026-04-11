<?php
require_once __DIR__ . '/../../models/connection.php';
require_once __DIR__ . '/../../models/DAO/fragrance/read.php';
require_once __DIR__ . '/response.php';

$resource = $_GET['resource'] ?? '';
if ($resource !== 'fragrances') {
    jsonError(404, 'Resource not found.');
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method !== 'GET') {
    header('Allow: GET');
    jsonError(405, 'Method not allowed. Read-only endpoint.');
}

$id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : null;
if ($id !== null && $id !== false) {
    $fragrance = getFragranceById($pdo, $id);
    if (!$fragrance) {
        jsonError(404, 'Fragrance not found.');
    }

    jsonSuccess($fragrance);
}

$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
$limit = filter_input(INPUT_GET, 'limit', FILTER_VALIDATE_INT);
$order = $_GET['order'] ?? 'default';

$page = $page && $page > 0 ? $page : 1;
$limit = $limit && $limit > 0 ? $limit : 8;
$limit = min($limit, 100);

$total = count(getAllfragrances($pdo));
$pages = max(1, (int) ceil($total / $limit));
$page = min($page, $pages);
$start = ($page - 1) * $limit;

$fragrances = getFragranceInRange($pdo, $start, $limit, $order);

jsonSuccess($fragrances, null, [
    'current_page' => $page,
    'total_pages' => $pages,
    'per_page' => $limit,
    'total_items' => $total,
]);

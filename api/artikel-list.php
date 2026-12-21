<?php
ini_set('display_errors', '0');
require_once __DIR__ . '/../class/Database.php';
header('Content-Type: application/json; charset=utf-8');

function kirim($status, array $body) {
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $q = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
    $page = max(1, (int) filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT));
    $per = (int) filter_input(INPUT_GET, 'per_page', FILTER_VALIDATE_INT);
    $per = in_array($per, [5, 10, 20], true) ? $per : 10;
    $sort = ($_GET['sort'] ?? '') === 'lama' ? 'ASC' : 'DESC'; // whitelist
    $db = new Database();
    kirim(200, ['success' => true] + $db->cariArtikel($q, $page, $per, $sort));
} catch (Throwable $e) {
    error_log($e->getMessage());
    kirim(500, ['success' => false, 'message' => 'Terjadi kesalahan saat mengambil data.']);
}

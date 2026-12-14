<?php
// REST API artikel (Praktikum 12)
// GET    /api/artikel.php            -> daftar artikel
// GET    /api/artikel.php?id=5       -> satu artikel
// POST   /api/artikel.php            -> tambah artikel      (wajib login)
// PUT    /api/artikel.php?id=5       -> ganti artikel       (wajib login)
// PATCH  /api/artikel.php?id=5       -> ubah sebagian       (wajib login)
// DELETE /api/artikel.php?id=5       -> hapus artikel       (wajib login)

ini_set('display_errors', '0');   // error PHP tidak boleh merusak JSON
session_start();                  // sebelum output apa pun

require_once __DIR__ . '/../class/Database.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

function kirimJson($status, array $body)
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

function gagal($status, $pesan)
{
    kirimJson($status, ['success' => false, 'message' => $pesan]);
}

function ambilId($wajib)
{
    if (!isset($_GET['id'])) {
        if ($wajib) gagal(400, 'ID tidak valid');
        return null;
    }
    $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    if (!$id || $id < 1) gagal(400, 'ID tidak valid');
    return $id;
}

function ambilBody()
{
    $data = json_decode(file_get_contents('php://input'), true);
    if (!is_array($data)) gagal(400, 'Body harus berupa JSON yang valid');
    return $data;
}

function teks($data, $key)
{
    return (isset($data[$key]) && is_string($data[$key])) ? trim($data[$key]) : '';
}

function validasiArtikel($judul, $isi)
{
    if ($judul === '' || $isi === '') gagal(400, 'Judul dan isi wajib diisi');
    $panjang = function_exists('mb_strlen') ? mb_strlen($judul) : strlen($judul);
    if ($panjang > 200) gagal(400, 'Judul maksimal 200 karakter');
}

$method = $_SERVER['REQUEST_METHOD'];
$didukung = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];

// 405: method tidak didukung
if (!in_array($method, $didukung, true)) {
    header('Allow: ' . implode(', ', $didukung));
    gagal(405, 'Method tidak diizinkan');
}

// Endpoint tulis: wajib login (401) dan token CSRF valid (403)
if ($method !== 'GET') {
    if (!isset($_SESSION['user'])) {
        gagal(401, 'Silakan login terlebih dahulu');
    }
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
        gagal(403, 'Token CSRF tidak valid');
    }
}

try {
    // ---------- GET ----------
    if ($method === 'GET') {
        $id = ambilId(false);
        $db = new Database();
        if ($id !== null) {
            $artikel = $db->getArticle($id);
            if ($artikel === null) gagal(404, 'Artikel tidak ditemukan');
            kirimJson(200, ['success' => true, 'data' => $artikel]);
        }
        kirimJson(200, ['success' => true, 'data' => $db->getAllArticles()]);
    }

    // ---------- POST ----------
    if ($method === 'POST') {
        $input = ambilBody();
        $judul = teks($input, 'judul');
        $isi   = teks($input, 'isi');
        validasiArtikel($judul, $isi);

        $db = new Database();
        $idBaru = $db->createArticle($judul, $isi);
        if ($idBaru === false) gagal(500, 'Gagal menyimpan artikel');
        kirimJson(201, [
            'success' => true,
            'message' => 'Artikel berhasil ditambahkan',
            'id'      => $idBaru
        ]);
    }

    // ---------- PUT / PATCH ----------
    if ($method === 'PUT' || $method === 'PATCH') {
        $id = ambilId(true);
        $input = ambilBody();
        $db = new Database();
        $lama = $db->getArticle($id);
        if ($lama === null) gagal(404, 'Artikel tidak ditemukan');

        if ($method === 'PUT') {
            $judul = teks($input, 'judul');
            $isi   = teks($input, 'isi');
        } else {
            if (!array_key_exists('judul', $input) && !array_key_exists('isi', $input)) {
                gagal(400, 'Tidak ada data yang diubah');
            }
            $judul = array_key_exists('judul', $input) ? teks($input, 'judul') : $lama['judul'];
            $isi   = array_key_exists('isi', $input) ? teks($input, 'isi') : $lama['isi'];
        }
        validasiArtikel($judul, $isi);

        if (!$db->updateArticle($id, $judul, $isi)) gagal(500, 'Gagal memperbarui artikel');
        kirimJson(200, ['success' => true, 'message' => 'Artikel berhasil diperbarui']);
    }

    // ---------- DELETE ----------
    if ($method === 'DELETE') {
        $id = ambilId(true);
        $db = new Database();
        $terhapus = $db->deleteArticle($id);
        if ($terhapus === false) gagal(500, 'Gagal menghapus artikel');
        if ($terhapus === 0) gagal(404, 'Artikel tidak ditemukan');
        kirimJson(200, ['success' => true, 'message' => 'Artikel berhasil dihapus']);
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    gagal(500, 'Terjadi kesalahan pada server');
}

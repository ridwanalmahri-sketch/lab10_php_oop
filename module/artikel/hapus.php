<?php
// Dipanggil dari index.php (front controller) sebelum ada output HTML
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int)($_POST["id"] ?? 0);
    try {
        $db = new Database();
        $_SESSION["pesan"] = ($id > 0 && $db->deleteArtikel($id))
            ? "Artikel berhasil dihapus." : "Artikel gagal dihapus.";
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $_SESSION["pesan"] = "Terjadi kesalahan saat menghapus data.";
    }
}
header("Location: /lab10_php_oop/artikel/index");
exit;

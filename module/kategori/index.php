<?php
$pesanFlash = $_SESSION["pesan"] ?? "";
unset($_SESSION["pesan"]);

try {
    $db = new Database();
    $daftar = $db->getAllKategori();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $daftar = [];
    $pesanFlash = "Gagal mengambil data dari database.";
}
?>
<h2>Daftar Kategori</h2>
<?php if ($pesanFlash !== ""): ?>
    <div class="pesan"><?= htmlspecialchars($pesanFlash, ENT_QUOTES, "UTF-8") ?></div>
<?php endif; ?>
<?php if (Auth::check()): ?>
<a href="/lab10_php_oop/kategori/tambah">Tambah Kategori</a>
<?php endif; ?>
<br><br>
<table class="data">
    <tr><th>No</th><th>Nama Kategori</th><th>Aksi</th></tr>
    <?php if (count($daftar) === 0): ?>
        <tr><td colspan="3">Belum ada kategori.</td></tr>
    <?php endif; ?>
    <?php foreach ($daftar as $i => $row): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($row["nama"], ENT_QUOTES, "UTF-8") ?></td>
        <td><?php if (Auth::check()): ?><a href="/lab10_php_oop/kategori/ubah?id=<?= (int)$row["id"] ?>">Ubah</a><?php else: ?>-<?php endif; ?></td>
    </tr>
    <?php endforeach; ?>
</table>

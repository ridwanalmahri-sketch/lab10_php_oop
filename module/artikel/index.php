<?php
$pesanFlash = $_SESSION["pesan"] ?? "";
unset($_SESSION["pesan"]);

try {
    $db = new Database();
    $daftar = $db->getAllArtikel();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $daftar = [];
    $pesanFlash = "Gagal mengambil data dari database.";
}
?>
<h2>Daftar Artikel</h2>
<?php if ($pesanFlash !== ""): ?>
    <div class="pesan"><?= htmlspecialchars($pesanFlash, ENT_QUOTES, "UTF-8") ?></div>
<?php endif; ?>
<?php if (Auth::check()): ?>
<a href="/lab10_php_oop/artikel/tambah">Tambah Artikel</a>
<?php endif; ?>
<br><br>
<table class="data">
    <tr><th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Isi</th><th>Dibuat</th><th>Aksi</th></tr>
    <?php if (count($daftar) === 0): ?>
        <tr><td colspan="8">Belum ada data.</td></tr>
    <?php endif; ?>
    <?php foreach ($daftar as $i => $row): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($row["judul"], ENT_QUOTES, "UTF-8") ?></td>
        <td><?= htmlspecialchars($row["kategori"] ?? "-", ENT_QUOTES, "UTF-8") ?></td>
        <td><?= htmlspecialchars($row["status"], ENT_QUOTES, "UTF-8") ?></td>
        <td><?= htmlspecialchars($row["tag"] !== "" ? $row["tag"] : "-", ENT_QUOTES, "UTF-8") ?></td>
        <td><?= htmlspecialchars(mb_strimwidth($row["isi"], 0, 60, "..."), ENT_QUOTES, "UTF-8") ?></td>
        <td><?= htmlspecialchars($row["created_at"], ENT_QUOTES, "UTF-8") ?></td>
        <td>
            <?php if (Auth::check()): ?>
            <a href="/lab10_php_oop/artikel/ubah?id=<?= (int)$row["id"] ?>">Ubah</a>
            <form action="/lab10_php_oop/artikel/hapus" method="POST" style="display:inline"
                  onsubmit="return confirm('Hapus artikel ini?')">
                <input type="hidden" name="id" value="<?= (int)$row["id"] ?>">
                <button type="submit">Hapus</button>
            </form>
            <?php else: ?>-<?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

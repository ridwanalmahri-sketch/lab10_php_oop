<?php
$pesanFlash = $_SESSION["pesan"] ?? "";
unset($_SESSION["pesan"]);
?>
<div class="judul-halaman">
    <h2>Daftar Artikel</h2>
    <?php if (Auth::check()): ?><a class="tombol" href="/lab10_php_oop/artikel/tambah">Tambah artikel</a><?php endif; ?>
</div>
<?php if ($pesanFlash !== ""): ?><div class="pesan"><?= htmlspecialchars($pesanFlash, ENT_QUOTES, "UTF-8") ?></div><?php endif; ?>
<div class="alat">
    <input type="search" id="keyword" placeholder="Cari judul atau isi" aria-label="Cari artikel" autocomplete="off">
    <select id="sort" aria-label="Urutan"><option value="baru">Terbaru</option><option value="lama">Terlama</option></select>
    <select id="per-page" aria-label="Jumlah per halaman"><option>5</option><option selected>10</option><option>20</option></select>
</div>
<p id="status" aria-live="polite"></p>
<div id="article-list" data-login="<?= Auth::check() ? 1 : 0 ?>" data-csrf="<?= Auth::check() ? Auth::csrf() : '' ?>"></div>
<nav id="pagination" aria-label="Navigasi halaman"></nav>
<script src="/lab10_php_oop/assets/js/artikel-list.js"></script>

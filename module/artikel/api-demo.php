<?php
// Token CSRF disimpan di session dan dikirim JavaScript lewat header X-CSRF-Token
if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['csrf'];
?>
<style>
    #daftar-artikel article { border: 1px solid #ccc; padding: 8px 12px; margin-bottom: 10px; }
    #daftar-artikel h3 { margin: 0 0 6px; }
    #form-artikel label { display: block; margin-top: 8px; }
    #form-artikel input[type=text], #form-artikel textarea { width: 100%; max-width: 480px; }
</style>

<h2>Daftar Artikel dari API</h2>
<?php if (!Auth::check()): ?>
    <div class="pesan">Anda belum login. Daftar artikel tampil, tetapi menambah, mengubah, dan menghapus akan ditolak (401).
    <a href="/lab10_php_oop/auth/login">Login</a></div>
<?php endif; ?>

<section id="api-app" data-csrf="<?= htmlspecialchars($csrf, ENT_QUOTES, 'UTF-8') ?>">
    <div id="daftar-artikel" aria-live="polite">
        Data akan dimuat...
    </div>

    <h3>Tambah Artikel (tanpa reload)</h3>
    <form id="form-artikel">
        <label>Judul</label>
        <input type="text" id="judul" required>
        <label>Isi</label>
        <textarea id="isi" rows="4" required></textarea>
        <br><br>
        <button type="submit" id="tombol-simpan">Simpan Artikel</button>
        <button type="button" id="tombol-batal" hidden>Batal</button>
    </form>
    <p id="pesan-api" aria-live="polite"></p>
</section>

<script src="/lab10_php_oop/assets/js/artikel-api.js" defer></script>

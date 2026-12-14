<?php
require_once __DIR__ . '/_opsi.php';

$id = (int)($_GET["id"] ?? 0);
$errors = [];

try {
    $db = new Database();
    $artikel = $id > 0 ? $db->getArtikel($id) : null;
    $opsiKategori = ["" => "-- Pilih Kategori --"];
    foreach ($db->getAllKategori() as $k) {
        $opsiKategori[$k["id"]] = $k["nama"];
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    $artikel = null;
}

if ($artikel === null) {
    http_response_code(404);
    echo "<h2>Artikel tidak ditemukan</h2>";
    echo '<a href="/lab10_php_oop/artikel/index">Kembali</a>';
    return;
}

$judul = $artikel["judul"];
$kategori_id = (string)($artikel["kategori_id"] ?? "");
$status = $artikel["status"];
$tag = array_values(array_filter(explode(",", $artikel["tag"]), function ($t) {
    return $t !== "";
}));
$isi = $artikel["isi"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = ambilTeks("judul");
    $kategori_id = ambilTeks("kategori_id");
    $status = ambilTeks("status");
    $isi = ambilTeks("isi");
    $tagPost = (isset($_POST["tag"]) && is_array($_POST["tag"])) ? $_POST["tag"] : [];
    $tag = array_values(array_filter($tagPost, function ($t) use ($opsiTag) {
        return is_string($t) && isset($opsiTag[$t]);
    }));

    $errors = validasiArtikel($judul, $kategori_id, $status, $isi, $opsiKategori, $opsiStatus);

    if (count($errors) === 0) {
        if ($db->updateArtikel($id, $judul, (int)$kategori_id, $status, implode(",", $tag), $isi)) {
            $_SESSION["pesan"] = "Artikel berhasil diubah.";
            header("Location: /lab10_php_oop/artikel/index");
            exit;
        }
        $errors[] = "Data gagal diubah.";
    }
}

$form = new Form("/lab10_php_oop/artikel/ubah?id=" . $id, "Update");
$form->addField("judul", "Judul", "text", [], ["required" => true, "value" => $judul]);
$form->addField("kategori_id", "Kategori", "select", $opsiKategori, ["required" => true, "value" => $kategori_id]);
$form->addField("status", "Status", "radio", $opsiStatus, ["required" => true, "value" => $status]);
$form->addField("tag", "Tag", "checkbox", $opsiTag, ["value" => $tag]);
$form->addField("isi", "Isi", "textarea", [], ["required" => true, "value" => $isi]);
?>
<h2>Ubah Artikel</h2>
<?php if (count($errors) > 0): ?>
    <div class="pesan">
        <ul>
        <?php foreach ($errors as $err): ?>
            <li><?= htmlspecialchars($err, ENT_QUOTES, "UTF-8") ?></li>
        <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
<?php $form->displayForm(); ?>

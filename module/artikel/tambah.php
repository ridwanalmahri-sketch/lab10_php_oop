<?php
require_once __DIR__ . '/_opsi.php';

$errors = [];
$judul = "";
$kategori_id = "";
$status = "draft";
$tag = [];
$isi = "";

try {
    $db = new Database();
    $opsiKategori = ["" => "-- Pilih Kategori --"];
    foreach ($db->getAllKategori() as $k) {
        $opsiKategori[$k["id"]] = $k["nama"];
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    echo "<h2>Tambah Artikel</h2><p>Gagal terhubung ke database.</p>";
    return;
}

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
        if ($db->insertArtikel($judul, (int)$kategori_id, $status, implode(",", $tag), $isi)) {
            $_SESSION["pesan"] = "Artikel berhasil ditambahkan.";
            header("Location: /lab10_php_oop/artikel/index");
            exit;
        }
        $errors[] = "Data gagal disimpan.";
    }
}

$form = new Form("", "Simpan");
$form->addField("judul", "Judul", "text", [], ["required" => true, "value" => $judul]);
$form->addField("kategori_id", "Kategori", "select", $opsiKategori, ["required" => true, "value" => $kategori_id]);
$form->addField("status", "Status", "radio", $opsiStatus, ["required" => true, "value" => $status]);
$form->addField("tag", "Tag", "checkbox", $opsiTag, ["value" => $tag]);
$form->addField("isi", "Isi", "textarea", [], ["required" => true, "value" => $isi]);
?>
<h2>Tambah Artikel</h2>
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

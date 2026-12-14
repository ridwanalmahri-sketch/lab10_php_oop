<?php
$id = (int)($_GET["id"] ?? 0);
$errors = [];

try {
    $db = new Database();
    $kategori = $id > 0 ? $db->getKategori($id) : null;
} catch (Throwable $e) {
    error_log($e->getMessage());
    $kategori = null;
}

if ($kategori === null) {
    http_response_code(404);
    echo "<h2>Kategori tidak ditemukan</h2>";
    echo '<a href="/lab10_php_oop/kategori/index">Kembali</a>';
    return;
}

$nama = $kategori["nama"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = (isset($_POST["nama"]) && is_string($_POST["nama"])) ? trim($_POST["nama"]) : "";

    if ($nama === "") {
        $errors[] = "Nama kategori wajib diisi.";
    } elseif ($db->updateKategori($id, $nama)) {
        $_SESSION["pesan"] = "Kategori berhasil diubah.";
        header("Location: /lab10_php_oop/kategori/index");
        exit;
    } else {
        $errors[] = "Kategori gagal diubah (nama mungkin sudah ada).";
    }
}

$form = new Form("/lab10_php_oop/kategori/ubah?id=" . $id, "Update");
$form->addField("nama", "Nama Kategori", "text", [], ["required" => true, "value" => $nama]);
?>
<h2>Ubah Kategori</h2>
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

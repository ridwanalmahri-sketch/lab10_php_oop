<?php
$errors = [];
$nama = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = (isset($_POST["nama"]) && is_string($_POST["nama"])) ? trim($_POST["nama"]) : "";

    if ($nama === "") {
        $errors[] = "Nama kategori wajib diisi.";
    } else {
        try {
            $db = new Database();
            if ($db->insertKategori($nama)) {
                $_SESSION["pesan"] = "Kategori berhasil ditambahkan.";
                header("Location: /lab10_php_oop/kategori/index");
                exit;
            }
            $errors[] = "Kategori gagal disimpan (nama mungkin sudah ada).";
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $errors[] = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}

$form = new Form("", "Simpan");
$form->addField("nama", "Nama Kategori", "text", [], ["required" => true, "value" => $nama]);
?>
<h2>Tambah Kategori</h2>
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

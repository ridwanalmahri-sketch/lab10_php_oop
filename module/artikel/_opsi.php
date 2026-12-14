<?php
// File pendukung (bukan route). Dimuat oleh tambah.php dan ubah.php.
$opsiStatus = ["draft" => "Draft", "publish" => "Publish"];
$opsiTag = [
    "PHP" => "PHP", "OOP" => "OOP", "MySQL" => "MySQL",
    "HTML" => "HTML", "JavaScript" => "JavaScript"
];

if (!function_exists("ambilTeks")) {
    function ambilTeks($key)
    {
        return (isset($_POST[$key]) && is_string($_POST[$key])) ? trim($_POST[$key]) : "";
    }
}

// Validasi server-side; mengembalikan array pesan kesalahan
if (!function_exists("validasiArtikel")) {
    function validasiArtikel($judul, $kategori_id, $status, $isi, $opsiKategori, $opsiStatus)
    {
        $errors = [];
        if ($judul === "") $errors[] = "Judul wajib diisi.";
        if ($kategori_id === "" || !array_key_exists($kategori_id, $opsiKategori)) {
            $errors[] = "Kategori wajib dipilih.";
        }
        if (!array_key_exists($status, $opsiStatus)) $errors[] = "Status wajib dipilih.";
        if ($isi === "") $errors[] = "Isi wajib diisi.";
        return $errors;
    }
}
?>

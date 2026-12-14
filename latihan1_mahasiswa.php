<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }

    public function ubahProgramStudi($prodiBaru)
    {
        $this->programStudi = $prodiBaru;
    }
}

$m1 = new Mahasiswa("2024001", "Andi", "Teknik Informatika");
$m2 = new Mahasiswa("2024002", "Budi", "Sistem Informasi");
$m3 = new Mahasiswa("2024003", "Citra", "Teknik Informatika");

echo "<h3>Sebelum ubah</h3>";
$m1->tampilkanData();
$m2->tampilkanData();
$m3->tampilkanData();

$m1->ubahProgramStudi("Sains Data");

echo "<h3>Setelah mahasiswa 1 diubah (m2 & m3 tidak berubah = independen)</h3>";
$m1->tampilkanData();
$m2->tampilkanData();
$m3->tampilkanData();
?>

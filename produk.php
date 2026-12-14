<?php
class Produk
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    public function ubahHarga($hargaBaru)
    {
        if ($hargaBaru >= 0) {
            $this->harga = $hargaBaru;
        }
    }

    public function tambahStok($jumlah)
    {
        if ($jumlah > 0) {
            $this->stok += $jumlah;
        }
    }

    public function tampilkanInfo()
    {
        echo "Kode: " . htmlspecialchars($this->kode) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Harga: Rp " . number_format($this->harga, 0, ',', '.') . "<br>";
        echo "Stok: " . (int)$this->stok . "<br><br>";
    }
}

$p1 = new Produk("P001", "Kertas A4", 55000, 20);
$p2 = new Produk("P002", "Tinta Printer", 90000, 10);

echo "<h3>Produk awal</h3>";
$p1->tampilkanInfo();
$p2->tampilkanInfo();

$p1->ubahHarga(60000);
$p1->tambahStok(15);

echo "<h3>Setelah produk 1 diubah harga dan ditambah stok</h3>";
$p1->tampilkanInfo();
$p2->tampilkanInfo();
?>

<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        mysqli_report(MYSQLI_REPORT_OFF);
        $this->conn = new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["db_name"]
        );
        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    /* ---------- USERS ---------- */
    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email, role FROM users ORDER BY id");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        $stmt = $this->conn->prepare("INSERT INTO users (nama, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    /* ---------- ARTIKEL ---------- */
    public function getAllArtikel()
    {
        $result = $this->conn->query(
            "SELECT a.id, a.judul, a.isi, a.status, a.tag, a.created_at, k.nama AS kategori
             FROM artikel a
             LEFT JOIN kategori k ON a.kategori_id = k.id
             ORDER BY a.id DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getArtikel($id)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, judul, kategori_id, status, tag, isi FROM artikel WHERE id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public function insertArtikel($judul, $kategori_id, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, kategori_id, status, tag, isi) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sisss", $judul, $kategori_id, $status, $tag, $isi);
        return $stmt->execute();
    }

    public function updateArtikel($id, $judul, $kategori_id, $status, $tag, $isi)
    {
        $stmt = $this->conn->prepare(
            "UPDATE artikel SET judul = ?, kategori_id = ?, status = ?, tag = ?, isi = ? WHERE id = ?"
        );
        $stmt->bind_param("sisssi", $judul, $kategori_id, $status, $tag, $isi, $id);
        return $stmt->execute();
    }

    public function deleteArtikel($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Modul 13: pencarian + pagination
    public function cariArtikel($q, $page, $per, $sort)
    {
        // % dan _ dari pengguna dicari sebagai karakter biasa
        $like = '%' . addcslashes($q, '%_\\') . '%';
        $where = "WHERE a.judul LIKE ? OR a.isi LIKE ?";
        $c = $this->conn->prepare("SELECT COUNT(*) FROM artikel a $where");
        $c->bind_param("ss", $like, $like);
        $c->execute();
        $total = (int) $c->get_result()->fetch_row()[0];
        $pages = max(1, (int) ceil($total / $per));
        $page = min($page, $pages); // halaman di luar rentang
        $offset = ($page - 1) * $per;
        $s = $this->conn->prepare(
            "SELECT a.id, a.judul, LEFT(a.isi, 140) AS isi, a.status, k.nama AS kategori
             FROM artikel a LEFT JOIN kategori k ON a.kategori_id = k.id
             $where ORDER BY a.id $sort LIMIT ? OFFSET ?"
        );
        $s->bind_param("ssii", $like, $like, $per, $offset);
        $s->execute();
        return [
            'data' => $s->get_result()->fetch_all(MYSQLI_ASSOC),
            'pagination' => ['current_page' => $page, 'per_page' => $per, 'total' => $total, 'total_pages' => $pages]
        ];
    }

    /* ---------- KATEGORI ---------- */
    public function getAllKategori()
    {
        $result = $this->conn->query("SELECT id, nama FROM kategori ORDER BY nama");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getKategori($id)
    {
        $stmt = $this->conn->prepare("SELECT id, nama FROM kategori WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public function insertKategori($nama)
    {
        $stmt = $this->conn->prepare("INSERT INTO kategori (nama) VALUES (?)");
        $stmt->bind_param("s", $nama);
        return $stmt->execute();
    }

    public function updateKategori($id, $nama)
    {
        $stmt = $this->conn->prepare("UPDATE kategori SET nama = ? WHERE id = ?");
        $stmt->bind_param("si", $nama, $id);
        return $stmt->execute();
    }

    /* ---------- AUTENTIKASI (Praktikum 11) ---------- */
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    /* ---------- API ARTIKEL (Praktikum 12) ---------- */
    public function getAllArticles()
    {
        $result = $this->conn->query("SELECT id, judul, isi FROM artikel ORDER BY id DESC");
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        foreach ($rows as &$row) {
            $row["id"] = (int)$row["id"]; // id berupa angka di JSON
        }
        unset($row);
        return $rows;
    }

    public function getArticle($id)
    {
        $stmt = $this->conn->prepare("SELECT id, judul, isi FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    // Mengembalikan id baru, atau false jika gagal
    public function createArticle($judul, $isi)
    {
        $stmt = $this->conn->prepare("INSERT INTO artikel (judul, isi) VALUES (?, ?)");
        $stmt->bind_param("ss", $judul, $isi);
        return $stmt->execute() ? $stmt->insert_id : false;
    }

    public function updateArticle($id, $judul, $isi)
    {
        $stmt = $this->conn->prepare("UPDATE artikel SET judul = ?, isi = ? WHERE id = ?");
        $stmt->bind_param("ssi", $judul, $isi, $id);
        return $stmt->execute();
    }

    // Mengembalikan jumlah baris terhapus, atau false jika gagal
    public function deleteArticle($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute() ? $stmt->affected_rows : false;
    }

    public function close()
    {
        $this->conn->close();
    }
}
?>

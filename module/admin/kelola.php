<?php
// Pemeriksaan role dilakukan di router (Auth::requireRole('admin')),
// dan diulang di sini sebagai lapisan kedua.
Auth::requireRole("admin");

try {
    $db = new Database();
    $users = $db->getAllUsers();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $users = [];
}
?>
<h2>Kelola Pengguna (Admin)</h2>
<table class="data">
    <tr><th>No</th><th>Nama</th><th>Email</th><th>Role</th></tr>
    <?php foreach ($users as $i => $u): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?></td>
        <td><?= htmlspecialchars($u["email"], ENT_QUOTES, "UTF-8") ?></td>
        <td><?= htmlspecialchars($u["role"], ENT_QUOTES, "UTF-8") ?></td>
    </tr>
    <?php endforeach; ?>
</table>

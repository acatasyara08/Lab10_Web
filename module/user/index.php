
<?php
require_once __DIR__ . "/../../class/Database.php";

try {
    $db = new Database();
    $users = $db->getAllUsers();
    $db->close();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $users = [];
    $pesan = "Gagal mengambil data pengguna.";
}
?>

<h2>Daftar Pengguna</h2>

<?php if (isset($pesan)): ?>
    <p><?= htmlspecialchars($pesan) ?></p>
<?php endif; ?>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($users as $user): ?>
    <tr>
        <td><?= htmlspecialchars((string) $user["id"]) ?></td>
        <td><?= htmlspecialchars($user["nama"]) ?></td>
        <td><?= htmlspecialchars($user["email"]) ?></td>
        <td>
            <a href="?route=user/hapus&id=<?= (int) $user["id"] ?>"
               onclick="return confirm('Yakin ingin menghapus pengguna ini?')">
                Hapus
            </a>
        </td>
    </tr>
    <?php endforeach; ?>

</table>


<?php
require_once __DIR__ . "/../../class/Database.php";

try {
    $db = new Database();
    $articles = $db->getAllArticles();
    $db->close();
} catch (Throwable $e) {
    error_log($e->getMessage());
    $articles = [];
    $pesan = "Gagal mengambil data artikel.";
}
?>

<h2>Daftar Artikel</h2>

<?php if (isset($pesan)): ?>
    <p><?= htmlspecialchars($pesan) ?></p>
<?php endif; ?>

<a href="?route=artikel/tambah">Tambah Artikel</a>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Judul</th>
        <th>Isi</th>
        <th>Aksi</th>
    </tr>

    <?php foreach ($articles as $article): ?>
    <tr>
        <td><?= htmlspecialchars((string) $article["id"]) ?></td>
        <td><?= htmlspecialchars($article["judul"]) ?></td>
        <td><?= htmlspecialchars($article["isi"]) ?></td>
        <td>
            <a href="?route=artikel/ubah&id=<?= (int) $article["id"] ?>">
                Ubah
            </a>
            |
            <a href="?route=artikel/hapus&id=<?= (int) $article["id"] ?>"
               onclick="return confirm('Yakin ingin menghapus artikel?')">
                Hapus
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

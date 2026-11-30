
<?php
require_once __DIR__ . "/../../class/Database.php";

$id = (int) ($_GET["id"] ?? 0);
$pesan = "";

if ($id <= 0) {
    echo "<p>ID artikel tidak valid.</p>";
    return;
}

try {
    $db = new Database();
    $article = $db->getArticleById($id);

    if (!$article) {
        $db->close();
        echo "<p>Artikel tidak ditemukan.</p>";
        return;
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $judul = trim($_POST["judul"] ?? "");
        $isi = trim($_POST["isi"] ?? "");

        if ($judul !== "" && $isi !== "") {
            $berhasil = $db->updateArticle($id, $judul, $isi);
            $db->close();

            if ($berhasil) {
                header("Location: ?route=artikel/index");
                exit;
            }

            $pesan = "Artikel gagal diperbarui.";
        } else {
            $pesan = "Judul dan isi wajib diisi.";
        }
    } else {
        $db->close();
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
    $article = $article ?? [];
    $pesan = "Terjadi kesalahan saat memproses artikel.";
}
?>

<h2>Ubah Artikel</h2>

<?php if ($pesan !== ""): ?>
    <p><?= htmlspecialchars($pesan) ?></p>
<?php endif; ?>

<form method="post">
    <label>Judul</label>
    <input
        type="text"
        name="judul"
        value="<?= htmlspecialchars($article["judul"] ?? "") ?>"
        required
    >

    <br><br>

    <label>Isi</label>
    <textarea name="isi" required><?= htmlspecialchars($article["isi"] ?? "") ?></textarea>

    <br><br>

    <button type="submit">Simpan Perubahan</button>
</form>

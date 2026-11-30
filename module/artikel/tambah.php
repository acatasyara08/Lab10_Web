
<?php
require_once __DIR__ . "/../../class/Database.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $judul = trim($_POST["judul"] ?? "");
    $isi = trim($_POST["isi"] ?? "");

    if ($judul !== "" && $isi !== "") {
        try {
            $db = new Database();
            $berhasil = $db->insertArticle($judul, $isi);
            $db->close();

            if ($berhasil) {
                header("Location: ?route=artikel/index");
                exit;
            } else {
                $pesan = "Artikel gagal disimpan.";
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan artikel.";
        }
    } else {
        $pesan = "Judul dan isi wajib diisi.";
    }
}
?>

<h2>Tambah Artikel</h2>

<?php if ($pesan !== ""): ?>
    <p><?= htmlspecialchars($pesan) ?></p>
<?php endif; ?>

<form method="post">

    <label>Judul</label>
    <input type="text" name="judul" required>

    <br><br>

    <label>Isi</label>
    <textarea name="isi" required></textarea>

    <br><br>

    <button type="submit">Simpan</button>

</form>


<?php
require_once __DIR__ . "/../../class/Database.php";

$id = (int) ($_GET["id"] ?? 0);

if ($id <= 0) {
    echo "ID artikel tidak valid.";
    return;
}

try {
    $db = new Database();
    $berhasil = $db->deleteArticle($id);
    $db->close();

    if ($berhasil) {
        header("Location: ?route=artikel/index");
        exit;
    }

    echo "Artikel gagal dihapus.";

} catch (Throwable $e) {
    error_log($e->getMessage());
    echo "Terjadi kesalahan saat menghapus artikel.";
}
?>

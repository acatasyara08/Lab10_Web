
<?php
require_once __DIR__ . "/../../class/Database.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

if ($id <= 0) {
    echo "<script>
        alert('ID pengguna tidak valid!');
        window.location.href = '?route=user/index';
    </script>";
    exit;
}

try {
    $db = new Database();

    $hasil = $db->deleteUser($id);

    $db->close();

    if ($hasil) {
        echo "<script>
            alert('Pengguna berhasil dihapus!');
            window.location.href = '?route=user/index';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menghapus pengguna!');
            window.location.href = '?route=user/index';
        </script>";
    }

} catch (Throwable $e) {
    error_log($e->getMessage());

    echo "<script>
        alert('Terjadi kesalahan database!');
        window.location.href = '?route=user/index';
    </script>";
}


<?php
require_once __DIR__ . '/class/Database.php';

try {
    $db = new Database();

    // 1. Menambahkan data user
    $nama = "Tasyah";
    $email = "tasyah" . time() . "@example.com";

    if ($db->insertUser($nama, $email)) {
        echo "<h3>Data berhasil ditambahkan.</h3>";
    } else {
        echo "<h3>Data gagal ditambahkan.</h3>";
    }

    // 2. Menampilkan seluruh data user
    echo "<h3>Daftar Data User:</h3>";

    $users = $db->getAllUsers();

    foreach ($users as $user) {
        echo "ID: " . htmlspecialchars($user["id"]) . "<br>";
        echo "Nama: " . htmlspecialchars($user["nama"]) . "<br>";
        echo "Email: " . htmlspecialchars($user["email"]) . "<br><hr>";
        
        // 3. Menghapus data yang baru ditambahkan
        if ($user["email"] === $email) {
            if ($db->deleteUser($user["id"])) {
                echo "Data berhasil dihapus.<br>";
            } else {
                echo "Data gagal dihapus.<br>";
            }
        }
    }

    $db->close();

} catch (Throwable $e) {
    echo "Terjadi kesalahan: " .
        htmlspecialchars($e->getMessage());
}
?>

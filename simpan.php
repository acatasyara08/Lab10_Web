
<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    echo "<h2>Data Mahasiswa Berhasil Diterima</h2>";

    foreach ($_POST as $key => $value) {

        echo "<p><b>" . htmlspecialchars($key, ENT_QUOTES, "UTF-8") . ":</b> ";

        if (is_array($value)) {
            echo htmlspecialchars(implode(", ", $value), ENT_QUOTES, "UTF-8");
        } else {
            echo htmlspecialchars($value, ENT_QUOTES, "UTF-8");
        }

        echo "</p>";
    }

} else {
    echo "Tidak ada data yang dikirim.";
}
?>

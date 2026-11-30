
<?php
class Mahasiswa
{
    private $nim;
    private $nama;
    private $programStudi;

    public function __construct($nim, $nama, $programStudi)
    {
        $this->nim = $nim;
        $this->nama = $nama;
        $this->programStudi = $programStudi;
    }

    public function tampilkanData()
    {
        echo "NIM: " . htmlspecialchars($this->nim) . "<br>";
        echo "Nama: " . htmlspecialchars($this->nama) . "<br>";
        echo "Program Studi: " . htmlspecialchars($this->programStudi) . "<br><br>";
    }

    public function ubahProgramStudi($programStudiBaru)
    {
        $this->programStudi = $programStudiBaru;
    }
}

$mahasiswaA = new Mahasiswa("312510223", "Tasyah", "Teknik Informatika");
$mahasiswaB = new Mahasiswa("312510224", "Andi", "Sistem Informasi");
$mahasiswaC = new Mahasiswa("312510225", "Siti", "Manajemen");

echo "<h3>Data Mahasiswa A</h3>";
$mahasiswaA->tampilkanData();

echo "<h3>Data Mahasiswa B</h3>";
$mahasiswaB->tampilkanData();

echo "<h3>Data Mahasiswa C</h3>";
$mahasiswaC->tampilkanData();

$mahasiswaA->ubahProgramStudi("Sistem Informasi");

echo "<h3>Data Mahasiswa A Setelah Perubahan</h3>";
$mahasiswaA->tampilkanData();

echo "<h3>Data Mahasiswa B Setelah Perubahan</h3>";
$mahasiswaB->tampilkanData();
?>

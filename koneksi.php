
<?php
// Menghubungkan PHP dengan database MySQL
$koneksi = mysqli_connect("localhost", "root", "", "sistem_akademik");

// Memeriksa apakah koneksi berhasil
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>


<?php
include 'koneksi.php';

// Memeriksa tombol Tambahkan
if (isset($_POST['tambah'])) {

    // Memeriksa apakah ada mata kuliah yang dipilih
    if (empty($_POST['id'])) {
        echo "<script>
                alert('Pilih mata kuliah terlebih dahulu!');
                window.location='index.php?halaman=krs';
              </script>";
        exit;
    }

    // Mengambil daftar ID yang dipilih
    $daftarId = $_POST['id'];

    // Menyimpan nama mata kuliah yang sudah diproses
    $mataKuliahDipilih = [];

    // Memulai transaksi
    mysqli_begin_transaction($koneksi);

    try {

        // Mengambil data dari tabel kartu_studi
        $ambil = mysqli_prepare($koneksi,
            "SELECT * FROM kartu_studi WHERE Id = ?"
        );

        // Memeriksa mata kuliah yang sudah ada di revisi
        $cek = mysqli_prepare($koneksi,
            "SELECT Id FROM reivsi_krs WHERE Matakuliah = ?"
        );

        // Menyimpan data ke tabel reivsi_krs
        $simpan = mysqli_prepare($koneksi,
            "INSERT INTO reivsi_krs
            (Hari, Waktu, Matakuliah, SKS, SMT, Kelas, Dosen, Ruang)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );

        // Memproses setiap mata kuliah yang dipilih
        foreach ($daftarId as $id) {

            $id = (int) $id;

            // Mengambil data mata kuliah
            mysqli_stmt_bind_param($ambil, "i", $id);
            mysqli_stmt_execute($ambil);

            $hasil = mysqli_stmt_get_result($ambil);
            $data = mysqli_fetch_assoc($hasil);

            if (!$data) {
                continue;
            }

            $namaMK = $data['Matakuliah'];

            // Memeriksa apakah mata kuliah sudah dipilih
            mysqli_stmt_bind_param($cek, "s", $namaMK);
            mysqli_stmt_execute($cek);

            $hasilCek = mysqli_stmt_get_result($cek);

            if (mysqli_num_rows($hasilCek) > 0) {
                continue;
            }

            // Mencegah mata kuliah yang sama dipilih dua kali
            if (in_array($namaMK, $mataKuliahDipilih)) {
                continue;
            }

            $mataKuliahDipilih[] = $namaMK;

            // Memasukkan data ke tabel revisi
            mysqli_stmt_bind_param(
                $simpan,
                "ssssssss",
                $data['Hari'],
                $data['Waktu'],
                $data['Matakuliah'],
                $data['SKS'],
                $data['SMT'],
                $data['Kelas'],
                $data['Dosen'],
                $data['Ruang']
            );

            mysqli_stmt_execute($simpan);
        }

        // Menutup statement
        mysqli_stmt_close($ambil);
        mysqli_stmt_close($cek);
        mysqli_stmt_close($simpan);

        // Menyimpan perubahan database
        mysqli_commit($koneksi);

        // Membuka halaman revisi
        header("Location: index.php?halaman=revisi");
        exit;

    } catch (Throwable $e) {

        // Membatalkan perubahan jika terjadi kesalahan
        mysqli_rollback($koneksi);

        echo "Gagal menambahkan data: "
             . htmlspecialchars($e->getMessage());
    }

} else {

    // Kembali ke halaman KRS jika tidak melalui tombol Tambahkan
    header("Location: index.php?halaman=krs");
    exit;
}
?>

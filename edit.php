
<?php
include 'koneksi.php';

// Memeriksa tombol Update
if (isset($_POST['update'])) {

    // Mengambil ID data revisi dan pilihan kelas
    $idRevisi = (int) $_POST['id_revisi'];
    $idPilihan = isset($_POST['id_pilihan'])
        ? (int) $_POST['id_pilihan']
        : 0;

    // Memeriksa apakah kelas pengganti sudah dipilih
    if ($idRevisi <= 0 || $idPilihan <= 0) {
        echo "<script>
                alert('Pilih kelas pengganti terlebih dahulu!');
                window.history.back();
              </script>";
        exit;
    }

    // Mengambil data mata kuliah yang sedang diedit
    $stmt = mysqli_prepare($koneksi,
        "SELECT * FROM reivsi_krs WHERE Id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $idRevisi);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $dataLama = mysqli_fetch_assoc($hasil);

    mysqli_stmt_close($stmt);

    if (!$dataLama) {
        die("Data revisi tidak ditemukan.");
    }

    // Mengambil data kelas pengganti dari kartu_studi
    $stmt = mysqli_prepare($koneksi,
        "SELECT * FROM kartu_studi WHERE Id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $idPilihan);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $dataBaru = mysqli_fetch_assoc($hasil);

    mysqli_stmt_close($stmt);

    if (!$dataBaru) {
        die("Data mata kuliah tidak ditemukan.");
    }

    // Memastikan mata kuliah pengganti sama dengan sebelumnya
    if ($dataLama['Matakuliah'] != $dataBaru['Matakuliah']) {
        die("Mata kuliah pengganti tidak sesuai.");
    }

    // Memeriksa apakah mata kuliah sudah ada di baris lain
    $stmt = mysqli_prepare($koneksi,
        "SELECT Id FROM reivsi_krs
         WHERE Matakuliah = ? AND Id != ?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "si",
        $dataBaru['Matakuliah'],
        $idRevisi
    );

    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $sudahAda = mysqli_num_rows($hasil) > 0;

    mysqli_stmt_close($stmt);

    if ($sudahAda) {
        echo "<script>
                alert('Mata kuliah tersebut sudah dipilih!');
                window.location='index.php?halaman=revisi';
              </script>";
        exit;
    }

    // Memperbarui data pada tabel reivsi_krs
    $stmt = mysqli_prepare($koneksi,
        "UPDATE reivsi_krs SET
            Hari = ?,
            Waktu = ?,
            Matakuliah = ?,
            SKS = ?,
            SMT = ?,
            Kelas = ?,
            Dosen = ?,
            Ruang = ?
         WHERE Id = ?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssssssssi",
        $dataBaru['Hari'],
        $dataBaru['Waktu'],
        $dataBaru['Matakuliah'],
        $dataBaru['SKS'],
        $dataBaru['SMT'],
        $dataBaru['Kelas'],
        $dataBaru['Dosen'],
        $dataBaru['Ruang'],
        $idRevisi
    );

    // Menjalankan proses Update
    if (mysqli_stmt_execute($stmt)) {

        mysqli_stmt_close($stmt);

        // Kembali ke halaman Revisi KRS
        header("Location: index.php?halaman=revisi");
        exit;

    } else {

        die("Gagal memperbarui data: " .
            mysqli_stmt_error($stmt));
    }

} else {

    // Jika tidak melalui tombol Update
    header("Location: index.php?halaman=krs");
    exit;
}
?>

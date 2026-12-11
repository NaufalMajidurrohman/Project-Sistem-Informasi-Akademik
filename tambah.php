<?php
include_once __DIR__ . '/koneksi.php';

$matakuliah = trim($_POST['Matakuliah'] ?? ($_GET['Matakuliah'] ?? ''));
$hari       = trim($_POST['Hari']       ?? ($_GET['Hari']       ?? ''));
$waktu      = trim($_POST['Waktu']      ?? ($_GET['Waktu']      ?? ''));
$sks        = trim($_POST['SKS']        ?? ($_GET['SKS']        ?? ''));
$smt        = trim($_POST['SMT']        ?? ($_GET['SMT']        ?? ''));
$kelas      = trim($_POST['Kelas']      ?? ($_GET['Kelas']      ?? ''));
$dosen      = trim($_POST['Dosen']      ?? ($_GET['Dosen']      ?? ''));
$ruang      = trim($_POST['Ruang']      ?? ($_GET['Ruang']      ?? ''));

$idKatalog = (int)($_POST['Id'] ?? ($_POST['id'] ?? ($_GET['Id'] ?? ($_GET['id'] ?? 0))));

// Jika field langsung tidak dikirim, coba ambil berdasarkan Id dari tabel kartu_studi
if (
    ($matakuliah === '' || $hari === '' || $waktu === '' || $sks === '' ||
     $smt === '' || $kelas === '' || $dosen === '' || $ruang === '') &&
    $idKatalog > 0
) {
    $stmtAmbil = mysqli_prepare(
        $koneksi,
        "SELECT Matakuliah, Hari, Waktu, SKS, SMT, Kelas, Dosen, Ruang
         FROM kartu_studi WHERE Id = ? LIMIT 1"
    );
    if ($stmtAmbil) {
        mysqli_stmt_bind_param($stmtAmbil, "i", $idKatalog);
        mysqli_stmt_execute($stmtAmbil);
        $resAmbil = mysqli_stmt_get_result($stmtAmbil);
        if ($rowKatalog = mysqli_fetch_assoc($resAmbil)) {
            $matakuliah = trim($rowKatalog['Matakuliah'] ?? '');
            $hari       = trim($rowKatalog['Hari']       ?? '');
            $waktu      = trim($rowKatalog['Waktu']      ?? '');
            $sks        = trim($rowKatalog['SKS']        ?? '');
            $smt        = trim($rowKatalog['SMT']        ?? '');
            $kelas      = trim($rowKatalog['Kelas']      ?? '');
            $dosen      = trim($rowKatalog['Dosen']      ?? '');
            $ruang      = trim($rowKatalog['Ruang']      ?? '');
        }
        mysqli_stmt_close($stmtAmbil);
    }
}

$fields = [
    'Matakuliah' => $matakuliah,
    'Hari'       => $hari,
    'Waktu'      => $waktu,
    'SKS'        => $sks,
    'SMT'        => $smt,
    'Kelas'      => $kelas,
    'Dosen'      => $dosen,
    'Ruang'      => $ruang,
];

$kosong = [];
foreach ($fields as $key => $val) {
    if ($val === '') {
        $kosong[] = $key;
    }
}

if (!empty($kosong)) {
    $msg = "Data mata kuliah tidak lengkap. Field kosong: " . implode(', ', $kosong);
    echo "<script>alert(" . json_encode($msg) . "); window.location.href='index.php?halaman=krs';</script>";
    exit;
}

$cek = mysqli_prepare(
    $koneksi,
    "SELECT Id FROM reivsi_krs WHERE Matakuliah = ? AND Kelas = ? LIMIT 1"
);
if (!$cek) {
    die("Gagal menyiapkan query cek: " . mysqli_error($koneksi));
}
mysqli_stmt_bind_param($cek, "ss", $matakuliah, $kelas);
mysqli_stmt_execute($cek);
mysqli_stmt_store_result($cek);

if (mysqli_stmt_num_rows($cek) > 0) {
    mysqli_stmt_close($cek);
    echo "<script>alert('Mata kuliah ini sudah ada di Revisi KRS.'); window.location.href='index.php?halaman=revisi';</script>";
    exit;
}
mysqli_stmt_close($cek);

$stmt = mysqli_prepare(
    $koneksi,
    "INSERT INTO reivsi_krs (Hari, Waktu, Matakuliah, SKS, SMT, Kelas, Dosen, Ruang)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
);
if (!$stmt) {
    die("Gagal menyiapkan query simpan: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param(
    $stmt,
    "ssssssss",
    $hari,
    $waktu,
    $matakuliah,
    $sks,
    $smt,
    $kelas,
    $dosen,
    $ruang
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header('Location: index.php?halaman=revisi');
    exit;
} else {
    $err = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    echo "<script>alert(" . json_encode("Gagal menyimpan data: " . $err) . "); window.location.href='index.php?halaman=krs';</script>";
    exit;
}
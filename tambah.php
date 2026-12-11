<?php
include_once __DIR__ . '/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?halaman=krs');
    exit;
}

$matakuliah = trim($_POST['Matakuliah'] ?? '');
$hari       = trim($_POST['Hari'] ?? '');
$waktu      = trim($_POST['Waktu'] ?? '');
$sks        = trim($_POST['SKS'] ?? '');
$smt        = trim($_POST['SMT'] ?? '');
$kelas      = trim($_POST['Kelas'] ?? '');
$dosen      = trim($_POST['Dosen'] ?? '');
$ruang      = trim($_POST['Ruang'] ?? '');

if (
    $matakuliah === '' || $hari === '' || $waktu === '' ||
    $sks === '' || $smt === '' || $kelas === '' ||
    $dosen === '' || $ruang === ''
) {
    echo "<script>alert('Data mata kuliah tidak lengkap.'); window.location.href='index.php?halaman=krs';</script>";
    exit;
}

// Cegah mata kuliah & kelas yang sama masuk dua kali
$cek = mysqli_prepare(
    $koneksi,
    "SELECT Id FROM kartu_studi WHERE Matakuliah = ? AND Kelas = ? LIMIT 1"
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
    "INSERT INTO kartu_studi (Hari, Waktu, Matakuliah, SKS, SMT, Kelas, Dosen, Ruang)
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
    echo "<script>alert('Gagal menambahkan mata kuliah: " . htmlspecialchars($err, ENT_QUOTES) . "'); window.location.href='index.php?halaman=krs';</script>";
    exit;
}
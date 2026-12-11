<?php
include_once __DIR__ . '/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php?halaman=revisi");
    exit;
}

$id = (int)($_POST['Id'] ?? 0);

if ($id <= 0) {
    echo "<script>alert('ID mata kuliah tidak valid.'); window.location.href='index.php?halaman=revisi';</script>";
    exit;
}

$stmt = mysqli_prepare($koneksi, "DELETE FROM kartu_studi WHERE Id = ?");
if (!$stmt) {
    die("Gagal menyiapkan query hapus: " . mysqli_error($koneksi));
}

mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: index.php?halaman=revisi");
    exit;
} else {
    $err = mysqli_stmt_error($stmt);
    mysqli_stmt_close($stmt);
    echo "<script>alert('Gagal menghapus mata kuliah: " . htmlspecialchars($err, ENT_QUOTES) . "'); window.location.href='index.php?halaman=revisi';</script>";
    exit;
}
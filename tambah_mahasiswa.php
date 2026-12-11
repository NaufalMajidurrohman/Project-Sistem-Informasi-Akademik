<?php
require_once "koneksi.php";

$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nim    = trim($_POST["NIM"] ?? "");
    $nama   = trim($_POST["Nama"] ?? "");
    $pordi  = trim($_POST["Pordi"] ?? "");
    $email  = trim($_POST["Email"] ?? "");
    $alamat = trim($_POST["Alamat"] ?? "");

    $namaFoto = "";

    if ($nim === "" || $nama === "" || $pordi === "" || $email === "" || $alamat === "") {
        $pesan = "Semua field wajib diisi.";
    } elseif (empty($_FILES["Foto"]["name"]) || $_FILES["Foto"]["error"] !== UPLOAD_ERR_OK) {
        $pesan = "File foto wajib diunggah.";
    } else {
        $ext = strtolower(pathinfo($_FILES["Foto"]["name"], PATHINFO_EXTENSION));
        $allowedExt = ["jpg", "jpeg", "png", "webp"];

        if (!in_array($ext, $allowedExt, true)) {
            $pesan = "Format foto harus JPG, JPEG, PNG, atau WEBP.";
        } else {
            $folderUpload = __DIR__ . "/uploads/";
            if (!is_dir($folderUpload)) {
                mkdir($folderUpload, 0777, true);
            }

            // Nama file dibuat singkat agar muat di kolom Foto varchar(20)
            $namaFileBaru = "mhs_" . uniqid() . "." . $ext;
            $tujuan = $folderUpload . $namaFileBaru;

            if (move_uploaded_file($_FILES["Foto"]["tmp_name"], $tujuan)) {
                $namaFoto = $namaFileBaru;

                $stmt = mysqli_prepare(
                    $conn,
                    "INSERT INTO data_mahasiwa (NIM, Nama, Pordi, Email, Alamat, Foto)
                     VALUES (?, ?, ?, ?, ?, ?)"
                );
                mysqli_stmt_bind_param(
                    $stmt,
                    "ssssss",
                    $nim,
                    $nama,
                    $pordi,
                    $email,
                    $alamat,
                    $namaFoto
                );

                if (mysqli_stmt_execute($stmt)) {
                    $pesan = "Data mahasiswa berhasil ditambahkan.";
                } else {
                    $pesan = "Gagal menyimpan ke database: " . mysqli_stmt_error($stmt);
                }

                mysqli_stmt_close($stmt);
            } else {
                $pesan = "Gagal memindahkan file foto ke folder uploads.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data Mahasiswa</title>
</head>
<body>
    <h2>Tambah Data Mahasiswa</h2>

    <?php if ($pesan !== ""): ?>
        <p><strong><?= htmlspecialchars($pesan) ?></strong></p>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data">
        <label>NIM:</label><br>
        <input type="text" name="NIM" maxlength="20" required><br><br>

        <label>Nama:</label><br>
        <input type="text" name="Nama" maxlength="50" required><br><br>

        <label>Prodi (kolom Pordi):</label><br>
        <input type="text" name="Pordi" maxlength="15" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="Email" maxlength="20" required><br><br>

        <label>Alamat:</label><br>
        <textarea name="Alamat" rows="3" required></textarea><br><br>

        <label>Foto:</label><br>
        <input type="file" name="Foto" accept="image/*" required><br><br>

        <button type="submit">Simpan Mahasiswa</button>
    </form>
</body>
</html>
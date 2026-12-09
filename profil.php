
<?php
include_once __DIR__ . '/koneksi.php';

// Data mahasiswa
$nim = "IF0225026";
$nama = "Gibran Rakabuming";
$pordi = "Informatika";
$email = "rakabuming@email.com";
$alamat = "Karanganyar";
$foto = "Siakad/Frontend/Img/gibran.png";

// Cek apakah data mahasiswa sudah ada
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT * FROM data_mahasiwa WHERE NIM = ?"
);

// Hubungkan NIM dengan query
mysqli_stmt_bind_param($stmt, "s", $nim);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// Jika data belum ada, simpan ke database
if (!$data) {

    $stmt = mysqli_prepare(
        $koneksi,
        "INSERT INTO data_mahasiwa
        (NIM, Nama, Pordi, Email, Alamat, Foto)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    // Masukkan data mahasiswa
    mysqli_stmt_bind_param(
        $stmt,
        "ssssss",
        $nim,
        $nama,
        $pordi,
        $email,
        $alamat,
        $foto
    );

    if (!mysqli_stmt_execute($stmt)) {
        die("Gagal menyimpan data: " . mysqli_stmt_error($stmt));
    }

    mysqli_stmt_close($stmt);
}

// Ambil data mahasiswa dari database
$stmt = mysqli_prepare(
    $koneksi,
    "SELECT * FROM data_mahasiwa WHERE NIM = ?"
);

mysqli_stmt_bind_param($stmt, "s", $nim);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);
?>

<!-- Tampilan profil mahasiswa -->
<div class="profile-page">

    <h2>Profil Mahasiswa</h2>
    <p class="profile-description">
        Informasi identitas mahasiswa.
    </p>

    <?php if ($data) { ?>

        <div class="profile-card">

            <!-- Foto mahasiswa -->
            <div>
                <?php if (!empty($data['Foto'])) { ?>
                    <img
                        src="<?php echo htmlspecialchars($data['Foto']); ?>"
                        class="profile-photo"
                        alt="Foto Mahasiswa"
                    >
                <?php } else { ?>
                    <div class="profile-photo-placeholder">
                        Foto Mahasiswa
                    </div>
                <?php } ?>
            </div>

            <!-- Informasi mahasiswa -->
            <div class="profile-info">

                <div class="profile-item">
                    <span>NIM</span>
                    <strong>
                        <?php echo htmlspecialchars($data['NIM']); ?>
                    </strong>
                </div>

                <div class="profile-item">
                    <span>Nama Mahasiswa</span>
                    <strong>
                        <?php echo htmlspecialchars($data['Nama']); ?>
                    </strong>
                </div>

                <div class="profile-item">
                    <span>Program Studi</span>
                    <strong>
                        <?php echo htmlspecialchars($data['Pordi']); ?>
                    </strong>
                </div>

                <div class="profile-item">
                    <span>Email</span>
                    <strong>
                        <?php echo htmlspecialchars($data['Email']); ?>
                    </strong>
                </div>

                <div class="profile-item">
                    <span>Alamat</span>
                    <strong>
                        <?php echo htmlspecialchars($data['Alamat']); ?>
                    </strong>
                </div>

            </div>
        </div>

    <?php } else { ?>

        <div class="profile-empty">
            Data mahasiswa belum tersedia.
        </div>

    <?php } ?>

</div>

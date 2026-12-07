
<?php
include_once __DIR__ . '/koneksi.php';

// Mengambil data mahasiswa
$query = mysqli_query(
    $koneksi,
    "SELECT * FROM data_mahasiwa LIMIT 1"
);

// Memeriksa query
if (!$query) {
    die("Query gagal: " . mysqli_error($koneksi));
}

$data = mysqli_fetch_assoc($query);
?>

<div class="profile-page">

    <h2>Profil Mahasiswa</h2>
    <p class="profile-description">
        Informasi identitas mahasiswa.
    </p>

    <?php if ($data) { ?>

        <div class="profile-card">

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

            <div class="profile-info">

                <div class="profile-item">
                    <span>NIM</span>
                    <strong>
                        <?php echo htmlspecialchars($data['NIM'] ?? '-'); ?>
                    </strong>
                </div>

                <div class="profile-item">
                    <span>Nama Mahasiswa</span>
                    <strong>
                        <?php echo htmlspecialchars($data['Nama'] ?? '-'); ?>
                    </strong>
                </div>

                <div class="profile-item">
                    <span>Program Studi</span>
                    <strong>
                        <?php echo htmlspecialchars($data['Pordi'] ?? '-'); ?>
                    </strong>
                </div>

                <div class="profile-item">
                    <span>Email</span>
                    <strong>
                        <?php echo htmlspecialchars($data['Email'] ?? '-'); ?>
                    </strong>
                </div>

                <div class="profile-item">
                    <span>Alamat</span>
                    <strong>
                        <?php echo htmlspecialchars($data['Alamat'] ?? '-'); ?>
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

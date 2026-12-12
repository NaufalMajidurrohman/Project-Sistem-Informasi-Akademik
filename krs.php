
<?php
include 'koneksi.php';

// Memeriksa mode edit
$idRevisi = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$modeEdit = false;
$mataKuliahEdit = "";
$dataEdit = null;

// Mengambil data revisi yang akan diedit
if ($idRevisi > 0) {

    $stmt = mysqli_prepare($koneksi,
        "SELECT * FROM reivsi_krs WHERE Id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $idRevisi);
    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);
    $dataEdit = mysqli_fetch_assoc($hasil);

    mysqli_stmt_close($stmt);

    if ($dataEdit) {
        $modeEdit = true;
        $mataKuliahEdit = $dataEdit['Matakuliah'];
    }
}

// Memeriksa apakah tabel kartu_studi kosong
$cek = mysqli_query($koneksi,
    "SELECT COUNT(*) AS total FROM kartu_studi"
);

$jumlah = mysqli_fetch_assoc($cek);

// Memasukkan 10 data jika tabel masih kosong
if ($jumlah['total'] == 0) {

    $sql = "INSERT INTO kartu_studi
    (Hari, Waktu, Matakuliah, SKS, SMT, Kelas, Dosen, Ruang)
    VALUES
    ('Senin', '07.00 - 09.00', 'Pemrograman Java', 3, 5, 'A', 'Naufal Majidurrahman', 'L1.R03'),
    ('Selasa', '07.00 - 09.00', 'Pemrograman Java', 3, 5, 'B', 'Naufal Majidurrahman', 'L2.R01'),
    ('Senin', '09.00 - 11.00', 'Basis Data', 3, 5, 'A', 'Alwan', 'L1.R04'),
    ('Selasa', '09.00 - 11.00', 'Basis Data', 3, 5, 'B', 'Alwan', 'L3.R02'),
    ('Rabu', '07.00 - 09.00', 'Pemrograman Web', 3, 5, 'A', 'Fauzan Aziman', 'L2.R03'),
    ('Rabu', '09.00 - 11.00', 'Analisis dan Perancangan Sistem', 2, 5, 'A', 'Adityo Rifanto', 'L1.R02'),
    ('Kamis', '07.00 - 09.00', 'Rekayasa Perangkat Lunak', 3, 5, 'A', 'Diki Nofriansah', 'L3.R05'),
    ('Kamis', '09.00 - 11.00', 'Jaringan Komputer', 2, 5, 'A', 'Rizky Pratama', 'L2.R04'),
    ('Jumat', '07.00 - 09.00', 'Statistika', 2, 5, 'A', 'Dimas Saputra', 'L1.R01'),
    ('Jumat', '09.00 - 11.00', 'Sistem Informasi Manajemen', 3, 5, 'A', 'Putri Maharani', 'L3.R04')";

    mysqli_query($koneksi, $sql);
}

// Mengambil daftar mata kuliah
$query = mysqli_query($koneksi,
    "SELECT * FROM kartu_studi ORDER BY Id ASC"
);
?>

<div class="krs-page">

    <h2>Kartu Rencana Studi</h2>

    <p class="profile-description">

        <?php if ($modeEdit) { ?>

            Pilih kelas pengganti untuk
            <?= htmlspecialchars($mataKuliahEdit); ?>.

        <?php } else { ?>

            Silakan pilih mata kuliah yang ingin diambil.

        <?php } ?>

    </p>

    <!-- Form tambah atau edit -->
    <form action="<?= $modeEdit ? 'edit.php' : 'tambah.php'; ?>"
          method="POST">

        <?php if ($modeEdit) { ?>
            <input type="hidden" name="id_revisi"
                   value="<?= $idRevisi; ?>">
        <?php } ?>

        <div class="table-container">

            <table class="table-krs">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Semester</th>
                        <th>Hari</th>
                        <th>Waktu</th>
                        <th>Kelas</th>
                        <th>Dosen</th>
                        <th>Ruang</th>
                        <th>Pilih</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $no = 1;

                    while ($data = mysqli_fetch_assoc($query)) {

                        $sesuai = (
                            $data['Matakuliah'] == $mataKuliahEdit
                        );
                    ?>

                        <tr>
                            <td><?= $no++; ?></td>

                            <td><?= htmlspecialchars($data['Matakuliah']); ?></td>
                            <td><?= htmlspecialchars($data['SKS']); ?></td>
                            <td><?= htmlspecialchars($data['SMT']); ?></td>
                            <td><?= htmlspecialchars($data['Hari']); ?></td>
                            <td><?= htmlspecialchars($data['Waktu']); ?></td>
                            <td><?= htmlspecialchars($data['Kelas']); ?></td>
                            <td><?= htmlspecialchars($data['Dosen']); ?></td>
                            <td><?= htmlspecialchars($data['Ruang']); ?></td>

                            <td>

                                <?php if ($modeEdit) { ?>

                                    <!-- Hanya kelas mata kuliah ini yang bisa dipilih -->
                                    <input
                                        type="radio"
                                        name="id_pilihan"
                                        value="<?= $data['Id']; ?>"
                                        <?= $sesuai ? '' : 'disabled'; ?>
                                        <?= (
                                            $sesuai &&
                                            $data['Kelas'] == $dataEdit['Kelas']
                                        ) ? 'checked' : ''; ?>
                                    >

                                <?php } else { ?>

                                    <!-- Mode tambah -->
                                    <input
                                        type="checkbox"
                                        name="id[]"
                                        value="<?= $data['Id']; ?>"
                                    >

                                <?php } ?>

                            </td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

        <!-- Tombol berubah sesuai mode -->
        <div style="margin-top: 20px; text-align: right;">

            <?php if ($modeEdit) { ?>

                <button type="submit" name="update"
                        class="btn-tambah">
                    Update
                </button>

            <?php } else { ?>

                <button type="submit" name="tambah"
                        class="btn-tambah">
                    Tambahkan
                </button>

            <?php } ?>

        </div>

    </form>

</div>

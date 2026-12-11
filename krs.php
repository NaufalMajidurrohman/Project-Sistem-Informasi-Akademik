
<?php
include 'koneksi.php'; // Menghubungkan ke database

// Menghitung jumlah data mata kuliah
$cek = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM kartu_studi");
$jumlah = mysqli_fetch_assoc($cek);

// Jika tabel kosong, masukkan 10 data mata kuliah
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

    mysqli_query($koneksi, $sql); // Menyimpan 10 data ke database
}

// Mengambil semua data mata kuliah
$query = mysqli_query($koneksi,
    "SELECT * FROM kartu_studi ORDER BY Id ASC"
);
?>

<div class="krs-page">

    <h2>Kartu Rencana Studi</h2>

    <p class="profile-description">
        Silakan pilih mata kuliah yang ingin diambil.
    </p>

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
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

                <?php
                $no = 1;

                // Mengambil data satu per satu untuk ditampilkan
                while ($data = mysqli_fetch_assoc($query)) {
                ?>

                    <tr>
                        <td><?= $no++; ?></td>

                        <td>
                            <?= htmlspecialchars($data['Matakuliah']); ?>
                        </td>

                        <td><?= $data['SKS']; ?></td>

                        <td><?= $data['SMT']; ?></td>

                        <td>
                            <?= htmlspecialchars($data['Hari']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($data['Waktu']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($data['Kelas']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($data['Dosen']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($data['Ruang']); ?>
                        </td>

                        <td>
                            <!-- Form untuk memilih mata kuliah -->
                            <form action="tambah.php" method="POST">

                                <!-- Mengirim ID mata kuliah yang dipilih -->
                                <input type="hidden" name="id"
                                    value="<?= $data['Id']; ?>">

                                <button type="submit" class="btn-tambah">
                                    Tambahkan
                                </button>

                            </form>
                        </td>
                    </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</div>

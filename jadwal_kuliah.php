
<?php
include_once __DIR__ . '/koneksi.php';

// Mengambil data jadwal kuliah yang sudah disimpan
$query = mysqli_query(
    $koneksi,
    "SELECT * FROM jadwal_kuliah ORDER BY Hari, Waktu"
);

// Memeriksa apakah data berhasil diambil
if (!$query) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>

<div class="jadwal-page">

    <h2>Jadwal Kuliah</h2>

    <p>Daftar jadwal perkuliahan yang sudah ditetapkan melalui KRS.</p>

    <div class="table-container">

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Mata Kuliah</th>
                    <th>Hari</th>
                    <th>Waktu</th>
                    <th>SKS</th>
                    <th>Semester</th>
                    <th>Kelas</th>
                    <th>Dosen</th>
                    <th>Ruang</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $no = 1;

                // Menampilkan jadwal jika sudah ada
                if (mysqli_num_rows($query) > 0) {

                    while ($mk = mysqli_fetch_assoc($query)) {
                ?>

                    <tr>
                        <td><?= $no++; ?></td>

                        <td>
                            <?= htmlspecialchars($mk['Matakuliah']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($mk['Hari']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($mk['Waktu']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($mk['SKS']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($mk['SMT']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($mk['Kelas']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($mk['Dosen']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($mk['Ruang']); ?>
                        </td>
                    </tr>

                <?php
                    }

                } else {
                ?>

                    <tr>
                        <td colspan="9" style="text-align:center;">
                            Belum ada jadwal kuliah yang ditetapkan.
                        </td>
                    </tr>

                <?php } ?>

            </tbody>
        </table>

    </div>

</div>

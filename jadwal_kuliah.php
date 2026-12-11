<?php
include_once __DIR__ . '/koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM jadwal_kuliah ORDER BY Id ASC");
if (!$query) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>

<h2>Jadwal Kuliah</h2>
<p>Daftar jadwal kuliah yang sudah disubmit.</p>

<div class="table-container">
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Mata Kuliah</th>
            <th>Hari</th>
            <th>Waktu</th>
            <th>SKS</th>
            <th>SMT</th>
            <th>Kelas</th>
            <th>Dosen</th>
            <th>Ruang</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        if (mysqli_num_rows($query) > 0) {
            while ($jd = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($jd['Matakuliah']); ?></td>
            <td><?= htmlspecialchars($jd['Hari']); ?></td>
            <td><?= htmlspecialchars($jd['Waktu']); ?></td>
            <td><?= htmlspecialchars($jd['SKS']); ?></td>
            <td><?= htmlspecialchars($jd['SMT']); ?></td>
            <td><?= htmlspecialchars($jd['Kelas']); ?></td>
            <td><?= htmlspecialchars($jd['Dosen']); ?></td>
            <td><?= htmlspecialchars($jd['Ruang']); ?></td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr>
            <td colspan="9" style="text-align:center;">
                Belum ada jadwal kuliah. Silakan submit dari halaman Revisi KRS.
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>
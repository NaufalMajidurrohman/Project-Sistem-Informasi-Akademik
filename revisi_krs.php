<?php
// Contoh data KRS yang sudah dipilih
$pilihan = [
    [1, "Pemrograman Java", "Senin", "07.00 - 09.00", 3, 5, "A", "Naufal Majidurrahman", "Lantai 1 Ruang 3"],
    [2, "Basis Data", "Senin", "09.00 - 11.00", 3, 5, "A", "Alwan", "Lantai 1 Ruang 4"]
];
?>

<h2>Revisi KRS</h2>
<p>Periksa dan ubah mata kuliah yang sudah dipilih.</p>

<?php if ($pesanSubmit !== ""): ?>
    <div class="revisi-alert <?= htmlspecialchars($tipePesan); ?>">
        <?= htmlspecialchars($pesanSubmit); ?>
    </div>
<?php endif; ?>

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
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php
        $no = 1;
        if (mysqli_num_rows($query) > 0) {
            while ($mk = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($mk['Matakuliah']); ?></td>
            <td><?= htmlspecialchars($mk['Hari']); ?></td>
            <td><?= htmlspecialchars($mk['Waktu']); ?></td>
            <td><?= htmlspecialchars($mk['SKS']); ?></td>
            <td><?= htmlspecialchars($mk['SMT']); ?></td>
            <td><?= htmlspecialchars($mk['Kelas']); ?></td>
            <td><?= htmlspecialchars($mk['Dosen']); ?></td>
            <td><?= htmlspecialchars($mk['Ruang']); ?></td>
            <td>
                <form method="POST" action="edit.php" style="display:inline;">
                    <input type="hidden" name="Id" value="<?= (int)$mk['Id']; ?>">
                    <button type="submit" class="btn-edit">Edit</button>
                </form>

                <form method="POST" action="hapus.php" style="display:inline;" onsubmit="return confirm('Hapus mata kuliah ini dari Revisi KRS?');">
                    <input type="hidden" name="Id" value="<?= (int)$mk['Id']; ?>">
                    <button type="submit" class="btn-delete">Hapus</button>
                </form>
            </td>
        </tr>
        <?php
            }
        } else {
        ?>
        <tr>
            <td colspan="10" style="text-align:center;">
                Belum ada mata kuliah di Revisi KRS.
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>

<div class="revisi-submit-bar">
    <form method="POST" action="index.php?halaman=revisi" onsubmit="return confirm('Submit Revisi KRS ke Jadwal Kuliah?');">
        <button type="submit" name="submit_revisi_krs" class="btn-submit-krs">Submit</button>
    </form>
</div>
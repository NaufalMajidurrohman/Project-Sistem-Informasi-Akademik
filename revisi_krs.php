<?php
include_once __DIR__ . '/koneksi.php';

$pesanSubmit = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_revisi_krs'])) {
    $cekJumlah = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM kartu_studi");
    $rowJumlah = $cekJumlah ? mysqli_fetch_assoc($cekJumlah) : ['total' => 0];

    if ((int)$rowJumlah['total'] === 0) {
        $pesanSubmit = "Pilih atau tambahkan minimal satu mata kuliah sebelum melakukan submit KRS.";
    } else {
        header("Location: index.php?halaman=jadwal");
        exit;
    }
}

$query = mysqli_query($koneksi, "SELECT * FROM kartu_studi ORDER BY Id ASC");
if (!$query) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>

<style>
.revisi-submit-bar {
    display: flex;
    justify-content: flex-end;
    margin-top: 20px;
}
.btn-submit-krs {
    padding: 10px 22px;
    border: none;
    border-radius: 6px;
    background: #1f4e3d;
    color: #ffffff;
    font-size: 0.95rem;
    font-weight: 600;
    cursor: pointer;
}
.btn-submit-krs:hover {
    opacity: 0.92;
}
.revisi-alert-warning {
    margin-top: 14px;
    padding: 10px 14px;
    border-radius: 6px;
    background: #fef3c7;
    color: #92400e;
    border: 1px solid #fcd34d;
    font-size: 0.9rem;
}
</style>

<h2>Revisi KRS</h2>
<p>Periksa dan ubah mata kuliah yang sudah dipilih.</p>

<?php if ($pesanSubmit !== ""): ?>
    <div class="revisi-alert-warning">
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

                <form method="POST" action="hapus.php" style="display:inline;" onsubmit="return confirm('Hapus mata kuliah ini dari KRS?');">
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
                Belum ada mata kuliah yang dipilih di KRS.
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>

<div class="revisi-submit-bar">
    <form method="POST" action="index.php?halaman=revisi" onsubmit="return confirm('Submit revisi KRS dan lanjut ke Jadwal Kuliah?');">
        <button type="submit" name="submit_revisi_krs" class="btn-submit-krs">Submit</button>
    </form>
</div>
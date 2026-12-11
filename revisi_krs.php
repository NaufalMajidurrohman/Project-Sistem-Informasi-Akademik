<?php
include_once __DIR__ . '/koneksi.php';

$pesanSubmit = "";
$tipePesan   = "";

// Saat tombol Submit ditekan: salin data dari reivsi_krs ke jadwal_kuliah
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_revisi_krs'])) {
    $ambilRevisi = mysqli_query($koneksi, "SELECT * FROM reivsi_krs ORDER BY Id ASC");

    if (!$ambilRevisi) {
        $pesanSubmit = "Gagal membaca data revisi KRS: " . mysqli_error($koneksi);
        $tipePesan   = "error";
    } elseif (mysqli_num_rows($ambilRevisi) === 0) {
        $pesanSubmit = "Belum ada mata kuliah di Revisi KRS untuk disubmit.";
        $tipePesan   = "error";
    } else {
        $berhasil = true;

        // Kosongkan jadwal_kuliah dulu agar hasil submit tidak dobel saat disubmit ulang
        if (!mysqli_query($koneksi, "TRUNCATE TABLE jadwal_kuliah")) {
            $pesanSubmit = "Gagal mengosongkan jadwal kuliah: " . mysqli_error($koneksi);
            $tipePesan   = "error";
            $berhasil    = false;
        }

        if ($berhasil) {
            $stmtInsert = mysqli_prepare(
                $koneksi,
                "INSERT INTO jadwal_kuliah (Hari, Waktu, Matakuliah, SKS, SMT, Kelas, Dosen, Ruang)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );

            if (!$stmtInsert) {
                $pesanSubmit = "Gagal menyiapkan query jadwal kuliah: " . mysqli_error($koneksi);
                $tipePesan   = "error";
                $berhasil    = false;
            } else {
                while ($row = mysqli_fetch_assoc($ambilRevisi)) {
                    mysqli_stmt_bind_param(
                        $stmtInsert,
                        "ssssssss",
                        $row['Hari'],
                        $row['Waktu'],
                        $row['Matakuliah'],
                        $row['SKS'],
                        $row['SMT'],
                        $row['Kelas'],
                        $row['Dosen'],
                        $row['Ruang']
                    );

                    if (!mysqli_stmt_execute($stmtInsert)) {
                        $pesanSubmit = "Gagal menyimpan ke jadwal kuliah: " . mysqli_stmt_error($stmtInsert);
                        $tipePesan   = "error";
                        $berhasil    = false;
                        break;
                    }
                }
                mysqli_stmt_close($stmtInsert);
            }
        }

        if ($berhasil) {
            header("Location: index.php?halaman=jadwal");
            exit;
        }
    }
}

$query = mysqli_query($koneksi, "SELECT * FROM reivsi_krs ORDER BY Id ASC");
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
.revisi-alert {
    margin-top: 14px;
    padding: 10px 14px;
    border-radius: 6px;
    font-size: 0.9rem;
}
.revisi-alert.error {
    background: #fee2e2;
    color: #991b1b;
    border: 1px solid #fca5a5;
}
</style>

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
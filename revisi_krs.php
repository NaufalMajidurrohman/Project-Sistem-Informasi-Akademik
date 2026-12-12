
<?php
include_once 'koneksi.php';

// Proses ketika tombol Submit ditekan
if (isset($_POST['submit_revisi_krs'])) {

    // Mengambil data dari tabel revisi
    $data = mysqli_query(
        $koneksi,
        "SELECT * FROM reivsi_krs ORDER BY Id ASC"
    );

    if (!$data) {
        die("Gagal mengambil data: " . mysqli_error($koneksi));
    }

    if (mysqli_num_rows($data) > 0) {

        // Memulai transaksi database
        mysqli_begin_transaction($koneksi);

        try {

            // Mengosongkan jadwal kuliah lama
            if (!mysqli_query($koneksi, "DELETE FROM jadwal_kuliah")) {
                throw new Exception(mysqli_error($koneksi));
            }

            // Menyiapkan query untuk menyimpan jadwal
            $stmt = mysqli_prepare($koneksi,
                "INSERT INTO jadwal_kuliah
                (Hari, Waktu, Matakuliah, SKS, SMT, Kelas, Dosen, Ruang)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );

            if (!$stmt) {
                throw new Exception(mysqli_error($koneksi));
            }

            // Menyalin semua data revisi ke jadwal kuliah
            while ($mk = mysqli_fetch_assoc($data)) {

                mysqli_stmt_bind_param(
                    $stmt,
                    "ssssssss",
                    $mk['Hari'],
                    $mk['Waktu'],
                    $mk['Matakuliah'],
                    $mk['SKS'],
                    $mk['SMT'],
                    $mk['Kelas'],
                    $mk['Dosen'],
                    $mk['Ruang']
                );

                if (!mysqli_stmt_execute($stmt)) {
                    throw new Exception(mysqli_stmt_error($stmt));
                }
            }

            mysqli_stmt_close($stmt);

            // Menyimpan seluruh perubahan
            mysqli_commit($koneksi);

            // Berpindah ke halaman jadwal kuliah
            header("Location: index.php?halaman=jadwal");
            exit;

        } catch (Exception $e) {

            // Membatalkan perubahan jika terjadi kesalahan
            mysqli_rollback($koneksi);

            echo "Gagal menyimpan KRS: " .
                 htmlspecialchars($e->getMessage());
        }

    } else {

        echo "<script>
                alert('Belum ada mata kuliah yang dipilih!');
                window.location='index.php?halaman=revisi';
              </script>";
        exit;
    }
}

// Mengambil data untuk ditampilkan
$query = mysqli_query(
    $koneksi,
    "SELECT * FROM reivsi_krs ORDER BY Id ASC"
);

if (!$query) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>

<h2>Revisi KRS</h2>

<p>Periksa dan ubah mata kuliah yang sudah dipilih.</p>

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

                    <!-- Tombol Edit kembali ke halaman KRS -->
                    <a href="index.php?halaman=krs&edit=<?= (int)$mk['Id']; ?>">
                        <button type="button" class="btn-edit">
                            Edit
                        </button>
                    </a>

                    <!-- Tombol Hapus -->
                    <form method="POST" action="hapus.php"
                        onsubmit="return confirm('Hapus mata kuliah ini?');">

                        <input
                            type="hidden"
                            name="Id"
                            value="<?= (int)$mk['Id']; ?>"
                        >

                        <button type="submit" class="btn-delete">
                            Hapus
                        </button>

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

<!-- Tombol Submit -->
<div style="text-align:right; margin-top:20px;">

    <form method="POST"
        action="index.php?halaman=revisi"
        onsubmit="return confirm('Submit Revisi KRS ke Jadwal Kuliah?');">

        <button
            type="submit"
            name="submit_revisi_krs"
            class="btn-submit-krs">

            Submit

        </button>

    </form>

</div>

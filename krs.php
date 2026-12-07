<?php
// Daftar contoh mata kuliah
$matakuliah = [
    [1, "Pemrograman Java", "Senin", "07.00 - 09.00", 3, 5, "A", "Naufal Majidurrahman", "Lantai 1 Ruang 3"],
    [2, "Basis Data", "Senin", "09.00 - 11.00", 3, 5, "A", "Alwan", "Lantai 1 Ruang 4"],
    [3, "Pemrograman Web", "Selasa", "07.00 - 09.00", 3, 5, "B", "Fauzan Aziman", "Lantai 2 Ruang 1"],
    [4, "Analisis dan Perancangan Sistem", "Selasa", "09.00 - 11.00", 3, 5, "B", "Adityo Rifanto", "Lantai 2 Ruang 2"],
    [5, "Rekayasa Perangkat Lunak", "Rabu", "07.00 - 09.00", 3, 5, "A", "Diki Nofriansah", "Lantai 1 Ruang 2"],
    [6, "Jaringan Komputer", "Rabu", "09.00 - 11.00", 3, 5, "B", "Rizky Pratama", "Lantai 2 Ruang 3"],
    [7, "Statistika", "Kamis", "07.00 - 09.00", 3, 5, "A", "Dimas Saputra", "Lantai 1 Ruang 1"],
    [8, "Sistem Informasi Manajemen", "Kamis", "09.00 - 11.00", 3, 5, "B", "Putri Maharani", "Lantai 2 Ruang 4"]
];
?>

<h2>Kartu Rencana Studi</h2>
<p>Pilih mata kuliah yang akan diambil.</p>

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
        <?php foreach ($matakuliah as $mk) { ?>
        <tr>
            <td><?php echo $mk[0]; ?></td>
            <td><?php echo htmlspecialchars($mk[1]); ?></td>
            <td><?php echo $mk[2]; ?></td>
            <td><?php echo $mk[3]; ?></td>
            <td><?php echo $mk[4]; ?></td>
            <td><?php echo $mk[5]; ?></td>
            <td><?php echo $mk[6]; ?></td>
            <td><?php echo htmlspecialchars($mk[7]); ?></td>
            <td><?php echo $mk[8]; ?></td>

            <td>
                <!-- Mengirim data mata kuliah dengan POST -->
                <form method="POST" action="tambah.php">
                    <input type="hidden" name="Id" value="<?php echo $mk[0]; ?>">
                    <input type="hidden" name="Matakuliah" value="<?php echo htmlspecialchars($mk[1]); ?>">
                    <input type="hidden" name="Hari" value="<?php echo $mk[2]; ?>">
                    <input type="hidden" name="Waktu" value="<?php echo $mk[3]; ?>">
                    <input type="hidden" name="SKS" value="<?php echo $mk[4]; ?>">
                    <input type="hidden" name="SMT" value="<?php echo $mk[5]; ?>">
                    <input type="hidden" name="Kelas" value="<?php echo $mk[6]; ?>">
                    <input type="hidden" name="Dosen" value="<?php echo $mk[7]; ?>">
                    <input type="hidden" name="Ruang" value="<?php echo $mk[8]; ?>">

                    <button type="submit" class="btn-add">Tambah</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>
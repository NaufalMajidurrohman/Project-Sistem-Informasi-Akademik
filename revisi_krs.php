<?php
// Contoh data KRS yang sudah dipilih
$pilihan = [
    [1, "Pemrograman Java", "Senin", "07.00 - 09.00", 3, 5, "A", "Naufal Majidurrahman", "Lantai 1 Ruang 3"],
    [2, "Basis Data", "Senin", "09.00 - 11.00", 3, 5, "A", "Alwan", "Lantai 1 Ruang 4"]
];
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
            <th>Kelas</th>
            <th>Dosen</th>
            <th>Ruang</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($pilihan as $mk) { ?>
        <tr>
            <td><?php echo $mk[0]; ?></td>
            <td><?php echo htmlspecialchars($mk[1]); ?></td>
            <td><?php echo $mk[2]; ?></td>
            <td><?php echo $mk[3]; ?></td>
            <td><?php echo $mk[4]; ?></td>
            <td><?php echo $mk[6]; ?></td>
            <td><?php echo htmlspecialchars($mk[7]); ?></td>
            <td><?php echo $mk[8]; ?></td>

            <td>
                <!-- Tombol edit mengirim ID melalui POST -->
                <form method="POST" action="edit.php">
                    <input type="hidden" name="Id" value="<?php echo $mk[0]; ?>">
                    <button type="submit" class="btn-edit">Edit</button>
                </form>

                <!-- Tombol hapus mengirim ID melalui POST -->
                <form method="POST" action="hapus.php">
                    <input type="hidden" name="Id" value="<?php echo $mk[0]; ?>">
                    <button type="submit" class="btn-delete">Hapus</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>
</div>
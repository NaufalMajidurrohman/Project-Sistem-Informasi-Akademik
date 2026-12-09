<?php
// Menentukan halaman yang dibuka
$halaman = $_GET['halaman'] ?? 'dashboard';

// Daftar file halaman
$halamanFile = [
    'profil' => 'profil.php',
    'krs' => 'krs.php',
    'revisi' => 'revisi_krs.php',
    'jadwal' => 'jadwal_kuliah.php'
];

// Memeriksa apakah halaman tersedia
if ($halaman != 'dashboard' && !isset($halamanFile[$halaman])) {
    $halaman = 'dashboard';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD - Sistem Informasi Akademik</title>
    <link rel="stylesheet" href="Frontend/style.css">
</head>

<body>

<div class="dashboard-container">

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">

        <div class="brand">
            <div class="brand-logo">
                <img src="Frontend/Img/logo.png" alt="">
            </div>
            <div>
                <h2>SIAKAD</h2>
                <p>UNIVERSITAS INFORMATION TECHNOLOGY</p>
            </div>
        </div>

        <div class="sidebar-profile">
            <div class="profile-avatar">M</div>
            <div>
                <h3>Mahasiswa</h3>
                <p>Semester 5</p>
            </div>
        </div>

        <!-- MENU NAVIGASI -->
        <nav class="navigation">
            <p class="nav-title">MENU UTAMA</p>

            <a href="index.php">Dashboard</a>
            <a href="index.php?halaman=profil">Profil Mahasiswa</a>
            <a href="index.php?halaman=krs">Kartu Rencana Studi</a>
            <a href="index.php?halaman=revisi">Revisi KRS</a>
            <a href="index.php?halaman=jadwal">Jadwal Kuliah</a>
        </nav>

        <div class="sidebar-footer">
            SIAKAD © 2026
        </div>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <!-- BAGIAN ATAS -->
        <header class="topbar">

            <button class="toggle-button" onclick="toggleSidebar()">
                ☰
            </button>

            <div class="topbar-right">
                <span>Semester Aktif</span>
                <strong>5</strong>
            </div>

        </header>

        <!-- ISI HALAMAN -->
        <section class="content-area">

            <?php if ($halaman == 'dashboard') { ?>

                <!-- SELAMAT DATANG -->
                <section class="welcome-section">
                    <p class="welcome-label">DASHBOARD MAHASISWA</p>
                    <h1>Selamat Datang di SIAKAD</h1>
                    <p>Sistem Informasi Akademik Mahasiswa</p>
                </section>

                <!-- RINGKASAN AKADEMIK -->
                <section class="summary-section">

                    <div class="section-heading">
                        <h2>Ringkasan Akademik</h2>
                        <p>Informasi akademik semester aktif</p>
                    </div>

                    <div class="summary-grid">

                        <div class="summary-card">
                            <div class="summary-icon">S</div>
                            <div>
                                <p>Semester</p>
                                <h3>5</h3>
                            </div>
                        </div>

                        <div class="summary-card">
                            <div class="summary-icon">✓</div>
                            <div>
                                <p>Total SKS</p>
                                <h3>24</h3>
                            </div>
                        </div>

                        <div class="summary-card">
                            <div class="summary-icon">M</div>
                            <div>
                                <p>Mata Kuliah</p>
                                <h3>8</h3>
                            </div>
                        </div>

                    </div>
                </section>

                <!-- FITUR AKADEMIK -->
                <section class="feature-section">

                    <div class="section-heading">
                        <h2>Fitur Akademik</h2>
                        <p>Pilih layanan akademik yang ingin dibuka</p>
                    </div>

                    <div class="feature-grid">

                        <a href="index.php?halaman=profil" class="feature-card">
                            <div class="feature-icon icon-profile">P</div>
                            <div class="feature-text">
                                <h3>Profil Mahasiswa</h3>
                                <p>Lihat informasi identitas mahasiswa</p>
                            </div>
                            <span class="feature-arrow">›</span>
                        </a>

                        <a href="index.php?halaman=krs" class="feature-card">
                            <div class="feature-icon icon-krs">K</div>
                            <div class="feature-text">
                                <h3>Kartu Rencana Studi</h3>
                                <p>Pilih mata kuliah semester aktif</p>
                            </div>
                            <span class="feature-arrow">›</span>
                        </a>

                        <a href="index.php?halaman=revisi" class="feature-card">
                            <div class="feature-icon icon-revisi">R</div>
                            <div class="feature-text">
                                <h3>Revisi KRS</h3>
                                <p>Periksa dan ubah pilihan mata kuliah</p>
                            </div>
                            <span class="feature-arrow">›</span>
                        </a>

                        <a href="index.php?halaman=jadwal" class="feature-card">
                            <div class="feature-icon icon-jadwal">J</div>
                            <div class="feature-text">
                                <h3>Jadwal Kuliah</h3>
                                <p>Lihat jadwal perkuliahan mahasiswa</p>
                            </div>
                            <span class="feature-arrow">›</span>
                        </a>

                    </div>
                </section>

            <?php } else { ?>

                <!-- MEMANGGIL HALAMAN YANG DIPILIH -->
                <?php include $halamanFile[$halaman]; ?>

            <?php } ?>

        </section>

    </main>
</div>

<!-- FUNGSI BUKA TUTUP SIDEBAR -->
<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('collapsed');
}
</script>

</body>
</html>
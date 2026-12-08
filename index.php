
<?php
$halaman = $_GET['halaman'] ?? 'dashboard';

$daftarHalaman = [
    'dashboard',
    'profil',
    'krs',
    'revisi',
    'jadwal'
];

if (!in_array($halaman, $daftarHalaman)) {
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

        <nav class="navigation">
            <p class="nav-title">MENU UTAMA</p>

            <a href="index.php"
               class="<?php echo $halaman == 'dashboard' ? 'active' : ''; ?>">
                Dashboard
            </a>

            <a href="index.php?halaman=profil"
               class="<?php echo $halaman == 'profil' ? 'active' : ''; ?>">
                Profil Mahasiswa
            </a>

            <a href="index.php?halaman=krs"
               class="<?php echo $halaman == 'krs' ? 'active' : ''; ?>">
                Kartu Rencana Studi
            </a>

            <a href="index.php?halaman=revisi"
               class="<?php echo $halaman == 'revisi' ? 'active' : ''; ?>">
                Revisi KRS
            </a>

            <a href="index.php?halaman=jadwal"
               class="<?php echo $halaman == 'jadwal' ? 'active' : ''; ?>">
                Jadwal Kuliah
            </a>
        </nav>

        <div class="sidebar-footer">
            SIAKAD © 2026
        </div>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="main-content">

        <header class="topbar">
            <button class="toggle-button" onclick="toggleSidebar()">
                ☰
            </button>

            <div class="topbar-right">
                <span>Semester Aktif</span>
                <strong>5</strong>
            </div>
        </header>

        <section class="content-area">

            <?php if ($halaman == 'dashboard') { ?>

                <!-- BANNER SELAMAT DATANG -->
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

            <?php } elseif ($halaman == 'profil') { ?>

                <?php include __DIR__ . '/profil.php'; ?>

            <?php } elseif ($halaman == 'krs') { ?>

                <?php include __DIR__ . '/krs.php'; ?>

            <?php } elseif ($halaman == 'revisi') { ?>

                <?php include __DIR__ . '/revisi_krs.php'; ?>

            <?php } elseif ($halaman == 'jadwal') { ?>

                <?php include __DIR__ . '/jadwal_kuliah.php'; ?>

            <?php } ?>

        </section>

    </main>
</div>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('collapsed');
}
</script>

</body>
</html>

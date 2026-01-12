<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TiketKonser - Jual Tiket Konser Online</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- Header -->
<header>
    <div class="container">
        <nav>
            <div class="logo">
                <h1><i class="fas fa-music"></i> TiketKonser</h1>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php" class="active"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="konser.php"><i class="fas fa-ticket-alt"></i> Konser</a></li>
                <li><a href="status.php"><i class="fas fa-search"></i> Cek Status</a></li>
                <li><a href="#kontak"><i class="fas fa-phone"></i> Kontak</a></li>
            </ul>
        </nav>
    </div>
</header>

<!-- Hero -->
<section class="hero">
    <div class="container">
        <h2>Temukan Konser Favoritmu</h2>
        <p>Beli tiket konser online dengan mudah dan aman</p>
        <a href="konser.php" class="btn-primary">Lihat Konser</a>
    </div>
</section>

<!-- Konser Populer -->
<section class="konser-section">
    <div class="container">
        <h2>Konser Populer</h2>
        <div class="konser-grid">

        <?php
        $sql = "SELECT * FROM konser WHERE status='aktif' ORDER BY tanggal DESC LIMIT 4";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {

                // Ambil harga termurah (AMAN)
                $harga_min = 0;
                $qHarga = $conn->query(
                    "SELECT MIN(harga) AS min FROM tiket WHERE konser_id = ".$row['id']
                );

                if ($qHarga) {
                    $dataHarga = $qHarga->fetch_assoc();
                    $harga_min = $dataHarga['min'] ?? 0;
                }
        ?>
            <div class="konser-card">
                <div class="konser-img">
                    <img src="<?= $row['gambar']; ?>" alt="<?= $row['nama']; ?>">
                    <span class="kategori"><?= $row['kategori']; ?></span>
                </div>
                <div class="konser-info">
                    <h3><?= $row['nama']; ?></h3>
                    <p class="artis"><?= $row['artis']; ?></p>
                    <div class="detail">
                        <p><i class="fas fa-calendar"></i> <?= tanggal($row['tanggal']); ?></p>
                        <p><i class="fas fa-map-marker-alt"></i> <?= $row['lokasi']; ?></p>
                    </div>
                    <div class="harga">
                        <p>Mulai dari</p>
                        <h4><?= rupiah($harga_min); ?></h4>
                    </div>
                    <a href="detail.php?id=<?= $row['id']; ?>" class="btn-beli">Beli Tiket</a>
                </div>
            </div>
        <?php
            }
        } else {
            echo "<p>Belum ada konser tersedia</p>";
        }
        ?>

        </div>
        <div class="text-center">
            <a href="konser.php" class="btn-secondary">Lihat Semua Konser</a>
        </div>
    </div>
</section>

<!-- Cara Pesan -->
<section class="cara-pesan">
    <div class="container">
        <h2>Cara Memesan Tiket</h2>
        <div class="steps">
            <div class="step">
                <div class="step-icon">1</div>
                <h3>Pilih Konser</h3>
                <p>Cari konser yang ingin kamu hadiri</p>
            </div>
            <div class="step">
                <div class="step-icon">2</div>
                <h3>Pilih Tiket</h3>
                <p>Tentukan jenis dan jumlah tiket</p>
            </div>
            <div class="step">
                <div class="step-icon">3</div>
                <h3>Isi Data</h3>
                <p>Isi nama, email, dan nomor telepon</p>
            </div>
            <div class="step">
                <div class="step-icon">4</div>
                <h3>Bayar</h3>
                <p>Transfer ke rekening yang tersedia</p>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer id="kontak">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h3>TiketKonser</h3>
                <p>Platform penjualan tiket konser online terpercaya.</p>
            </div>
            <div class="footer-section">
                <h3>Kontak</h3>
                <p><i class="fas fa-phone"></i> 0812-3456-7890</p>
                <p><i class="fas fa-envelope"></i> info@tiketkonser.com</p>
            </div>
            <div class="footer-section">
                <h3>Pembayaran</h3>
                <p>BCA: 1234567890</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2024 TiketKonser</p>
        </div>
    </div>
</footer>

<script src="script.js"></script>
</body>
</html>

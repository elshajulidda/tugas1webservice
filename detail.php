<?php
require_once 'config.php';

$id = $_GET['id'] ?? 0;

// Get concert details
$sql = "SELECT * FROM konser WHERE id=? AND status='aktif'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$konser = $result->fetch_assoc();

if (!$konser) {
    header("Location: konser.php");
    exit;
}

// Get ticket types
$tiket_sql = "SELECT * FROM tiket WHERE konser_id=? AND stok > 0 ORDER BY harga";
$tiket_stmt = $conn->prepare($tiket_sql);
$tiket_stmt->bind_param("i", $id);
$tiket_stmt->execute();
$tiket_result = $tiket_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $konser['nama']; ?> - TiketKonser</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <div class="logo">
                    <h1><i class="fas fa-music"></i> TiketKonser</h1>
                </div>
                <ul class="nav-menu">
                    <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="konser.php"><i class="fas fa-ticket-alt"></i> Konser</a></li>
                    <li><a href="status.php"><i class="fas fa-search"></i> Cek Status</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="detail-konser">
        <div class="container">
            <div class="breadcrumb">
                <a href="index.php">Home</a> > 
                <a href="konser.php">Konser</a> > 
                <span>Detail</span>
            </div>

            <div class="detail-header">
                <div class="detail-poster">
                    <img src="<?php echo $konser['gambar']; ?>" alt="<?php echo $konser['nama']; ?>">
                </div>
                <div class="detail-info">
                    <h1><?php echo $konser['nama']; ?></h1>
                    <p class="artis"><?php echo $konser['artis']; ?></p>
                    
                    <div class="info-grid">
                        <div class="info-item">
                            <i class="fas fa-calendar"></i>
                            <div>
                                <strong>Tanggal</strong>
                                <p><?php echo tanggal($konser['tanggal']); ?></p>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <div>
                                <strong>Waktu</strong>
                                <p><?php echo $konser['waktu']; ?> WIB</p>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <strong>Lokasi</strong>
                                <p><?php echo $konser['lokasi']; ?>, <?php echo $konser['kota']; ?></p>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-tag"></i>
                            <div>
                                <strong>Kategori</strong>
                                <p><?php echo ucfirst($konser['kategori']); ?></p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="deskripsi">
                        <h3>Deskripsi Konser</h3>
                        <p><?php echo nl2br($konser['deskripsi']); ?></p>
                    </div>
                </div>
            </div>

            <!-- Pilihan Tiket -->
            <div class="tiket-section">
                <h2>Pilihan Tiket</h2>
                
                <?php if ($tiket_result->num_rows > 0): ?>
                    <div class="tiket-list">
                        <?php while($tiket = $tiket_result->fetch_assoc()): ?>
                            <div class="tiket-item <?php echo $tiket['stok'] < 10 ? 'hampir-habis' : ''; ?>">
                                <div class="tiket-info">
                                    <h3><?php echo $tiket['nama']; ?></h3>
                                    <p><?php echo $tiket['deskripsi']; ?></p>
                                    <div class="stok">
                                        <i class="fas fa-ticket-alt"></i>
                                        <span>Tersisa <?php echo $tiket['stok']; ?> tiket</span>
                                        <?php if ($tiket['stok'] < 10): ?>
                                            <span class="peringatan">Hampir Habis!</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="tiket-harga">
                                    <div class="harga">
                                        <h4><?php echo rupiah($tiket['harga']); ?></h4>
                                        <p>per tiket</p>
                                    </div>
                                    <a href="pesan.php?konser=<?php echo $id; ?>&tiket=<?php echo $tiket['id']; ?>" 
                                       class="btn-beli">
                                        <i class="fas fa-shopping-cart"></i> Pesan
                                    </a>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="no-tiket">
                        <i class="fas fa-ticket-alt"></i>
                        <p>Tiket sudah habis terjual</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Syarat & Ketentuan -->
            <div class="syarat">
                <h3>Syarat & Ketentuan</h3>
                <ul>
                    <li><i class="fas fa-check-circle"></i> Tiket tidak dapat dikembalikan</li>
                    <li><i class="fas fa-check-circle"></i> Wajib membawa KTP dan e-ticket</li>
                    <li><i class="fas fa-check-circle"></i> Batas umur: <?php echo $konser['batas_umur']; ?>+</li>
                    <li><i class="fas fa-check-circle"></i> Pembayaran dalam 24 jam</li>
                    <li><i class="fas fa-check-circle"></i> E-ticket dikirim via email</li>
                </ul>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2024 TiketKonser | Hubungi: 0812-3456-7890</p>
        </div>
    </footer>
</body>
</html>
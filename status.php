<?php
require_once 'config.php';

$kode = $_GET['kode'] ?? '';
$email = $_GET['email'] ?? '';

// Cek status pemesanan
if (!empty($kode)) {
    $sql = "SELECT p.*, k.nama as konser_nama, k.tanggal, k.waktu, k.lokasi, 
                   t.nama as tiket_nama, t.harga
            FROM pemesanan p
            JOIN konser k ON p.konser_id = k.id
            JOIN tiket t ON p.tiket_id = t.id
            WHERE p.kode = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $kode);
    $stmt->execute();
    $result = $stmt->get_result();
    $pemesanan = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status - TiketKonser</title>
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
                    <li><a href="status.php" class="active"><i class="fas fa-search"></i> Cek Status</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="cek-status">
        <div class="container">
            <h1>Cek Status Pemesanan</h1>
            
            <!-- Form Cari -->
            <div class="form-cari">
                <form method="GET" action="">
                    <div class="input-group">
                        <input type="text" name="kode" placeholder="Masukkan kode pemesanan" 
                               value="<?php echo htmlspecialchars($kode); ?>" required>
                        <button type="submit"><i class="fas fa-search"></i> Cari</button>
                    </div>
                    <p class="info">Contoh kode: TKT20231201ABC123</p>
                </form>
            </div>

            <!-- Hasil Pencarian -->
            <?php if (!empty($kode)): ?>
                <?php if ($pemesanan): ?>
                    <div class="status-result">
                        <div class="status-header">
                            <h2>Status Pemesanan</h2>
                            <div class="status-badge <?php echo $pemesanan['status']; ?>">
                                <?php 
                                $status_text = [
                                    'pending' => 'Menunggu Pembayaran',
                                    'paid' => 'Sudah Dibayar',
                                    'confirmed' => 'Terkonfirmasi',
                                    'cancelled' => 'Dibatalkan'
                                ];
                                echo $status_text[$pemesanan['status']] ?? $pemesanan['status'];
                                ?>
                            </div>
                        </div>
                        
                        <div class="status-detail">
                            <div class="detail-section">
                                <h3>Informasi Pemesanan</h3>
                                <table>
                                    <tr>
                                        <td>Kode Pemesanan</td>
                                        <td><strong><?php echo $pemesanan['kode']; ?></strong></td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal Pemesanan</td>
                                        <td><?php echo tanggal($pemesanan['tanggal_pesan']); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Nama Pemesan</td>
                                        <td><?php echo $pemesanan['nama']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Email</td>
                                        <td><?php echo $pemesanan['email']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Telepon</td>
                                        <td><?php echo $pemesanan['telepon']; ?></td>
                                    </tr>
                                </table>
                            </div>
                            
                            <div class="detail-section">
                                <h3>Detail Konser</h3>
                                <table>
                                    <tr>
                                        <td>Konser</td>
                                        <td><strong><?php echo $pemesanan['konser_nama']; ?></strong></td>
                                    </tr>
                                    <tr>
                                        <td>Jenis Tiket</td>
                                        <td><?php echo $pemesanan['tiket_nama']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Tanggal Konser</td>
                                        <td><?php echo tanggal($pemesanan['tanggal']); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Waktu</td>
                                        <td><?php echo $pemesanan['waktu']; ?> WIB</td>
                                    </tr>
                                    <tr>
                                        <td>Lokasi</td>
                                        <td><?php echo $pemesanan['lokasi']; ?></td>
                                    </tr>
                                </table>
                            </div>
                            
                            <div class="detail-section">
                                <h3>Detail Pembayaran</h3>
                                <table>
                                    <tr>
                                        <td>Jumlah Tiket</td>
                                        <td><?php echo $pemesanan['jumlah']; ?> tiket</td>
                                    </tr>
                                    <tr>
                                        <td>Harga per Tiket</td>
                                        <td><?php echo rupiah($pemesanan['harga']); ?></td>
                                    </tr>
                                    <tr>
                                        <td>Total Pembayaran</td>
                                        <td><strong><?php echo rupiah($pemesanan['total']); ?></strong></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        
                        <!-- Informasi Pembayaran jika pending -->
                        <?php if ($pemesanan['status'] == 'pending'): ?>
                            <div class="pembayaran-card">
                                <h3>Informasi Pembayaran</h3>
                                <p>Lakukan transfer ke rekening berikut untuk menyelesaikan pemesanan:</p>
                                <div class="bank-info">
                                    <p><strong>Bank: BCA</strong></p>
                                    <p><strong>No. Rekening: 1234567890</strong></p>
                                    <p><strong>Atas Nama: TiketKonser Indonesia</strong></p>
                                    <p><strong>Jumlah: <?php echo rupiah($pemesanan['total']); ?></strong></p>
                                </div>
                                <p class="catatan">* Setelah transfer, kirim bukti ke WhatsApp: 0812-3456-7890</p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="status-tidak-ditemukan">
                        <i class="fas fa-search"></i>
                        <h3>Pemesanan tidak ditemukan</h3>
                        <p>Pastikan kode pemesanan yang dimasukkan benar.</p>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2024 TiketKonser | Butuh bantuan? WhatsApp: 0812-3456-7890</p>
        </div>
    </footer>
</body>
</html>
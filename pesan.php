<?php
require_once 'config.php';

$konser_id = $_GET['konser'] ?? 0;
$tiket_id = $_GET['tiket'] ?? 0;

// Get data konser dan tiket
$sql = "SELECT k.*, t.nama as tiket_nama, t.harga, t.stok 
        FROM konser k 
        JOIN tiket t ON k.id = t.konser_id 
        WHERE k.id=? AND t.id=? AND k.status='aktif' AND t.stok > 0";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $konser_id, $tiket_id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    header("Location: konser.php");
    exit;
}

// Proses form jika disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telepon = $_POST['telepon'];
    $jumlah = $_POST['jumlah'];
    $total = $data['harga'] * $jumlah;
    
    // Generate kode pemesanan
    $kode_pemesanan = 'TKT' . date('Ymd') . strtoupper(uniqid());
    
    // Insert ke database
    $conn->begin_transaction();
    
    try {
        // Insert pemesanan
        $sql_order = "INSERT INTO pemesanan (kode, konser_id, tiket_id, nama, email, telepon, jumlah, total, status) 
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')";
        $stmt_order = $conn->prepare($sql_order);
        $stmt_order->bind_param("siissidi", $kode_pemesanan, $konser_id, $tiket_id, $nama, $email, $telepon, $jumlah, $total);
        $stmt_order->execute();
        
        // Update stok tiket
        $sql_stok = "UPDATE tiket SET stok = stok - ? WHERE id = ?";
        $stmt_stok = $conn->prepare($sql_stok);
        $stmt_stok->bind_param("ii", $jumlah, $tiket_id);
        $stmt_stok->execute();
        
        $conn->commit();
        
        // Redirect ke halaman status
        header("Location: status.php?kode=" . $kode_pemesanan);
        exit;
        
    } catch (Exception $e) {
        $conn->rollback();
        $error = "Gagal memproses pemesanan. Silakan coba lagi.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Tiket - TiketKonser</title>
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
            </nav>
        </div>
    </header>

    <section class="pesan-tiket">
        <div class="container">
            <div class="pesan-header">
                <h1>Pesan Tiket</h1>
                <p>Isi data diri Anda untuk memesan tiket</p>
            </div>

            <div class="pesan-content">
                <!-- Ringkasan Pesanan -->
                <div class="ringkasan">
                    <h2>Ringkasan Pesanan</h2>
                    <div class="ringkasan-item">
                        <h3><?php echo $data['nama']; ?></h3>
                        <p><?php echo $data['tiket_nama']; ?></p>
                        <div class="detail">
                            <p><i class="fas fa-calendar"></i> <?php echo tanggal($data['tanggal']); ?></p>
                            <p><i class="fas fa-clock"></i> <?php echo $data['waktu']; ?> WIB</p>
                            <p><i class="fas fa-map-marker-alt"></i> <?php echo $data['lokasi']; ?></p>
                        </div>
                        <div class="harga-detail">
                            <p>Harga per tiket: <?php echo rupiah($data['harga']); ?></p>
                            <p>Stok tersedia: <?php echo $data['stok']; ?> tiket</p>
                        </div>
                    </div>
                </div>

                <!-- Form Pemesanan -->
                <div class="form-pesan">
                    <h2>Data Pemesan</h2>
                    
                    <?php if (isset($error)): ?>
                        <div class="error"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="nama">Nama Lengkap *</label>
                            <input type="text" id="nama" name="nama" required placeholder="Masukkan nama lengkap">
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required placeholder="contoh@email.com">
                        </div>
                        
                        <div class="form-group">
                            <label for="telepon">No. Telepon/WhatsApp *</label>
                            <input type="tel" id="telepon" name="telepon" required placeholder="081234567890">
                        </div>
                        
                        <div class="form-group">
                            <label for="jumlah">Jumlah Tiket *</label>
                            <select id="jumlah" name="jumlah" required onchange="hitungTotal()">
                                <option value="">Pilih jumlah</option>
                                <?php for($i = 1; $i <= min(4, $data['stok']); $i++): ?>
                                    <option value="<?php echo $i; ?>"><?php echo $i; ?> tiket</option>
                                <?php endfor; ?>
                            </select>
                            <small>Maksimal 4 tiket per pemesanan</small>
                        </div>
                        
                        <div class="total-bayar">
                            <p>Total Pembayaran:</p>
                            <h3 id="totalHarga">Rp 0</h3>
                        </div>
                        
                        <div class="pembayaran-info">
                            <h3>Informasi Pembayaran</h3>
                            <p>Transfer ke rekening berikut:</p>
                            <div class="bank-info">
                                <p><strong>BCA</strong></p>
                                <p>No. Rekening: <strong>1234567890</strong></p>
                                <p>Atas Nama: <strong>TiketKonser Indonesia</strong></p>
                            </div>
                            <p class="catatan">* Simpan bukti transfer untuk konfirmasi</p>
                        </div>
                        
                        <button type="submit" class="btn-bayar">
                            <i class="fas fa-lock"></i> Pesan Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2024 TiketKonser | Butuh bantuan? WhatsApp: 0812-3456-7890</p>
        </div>
    </footer>

    <script>
    function hitungTotal() {
        const jumlah = document.getElementById('jumlah').value;
        const hargaPerTiket = <?php echo $data['harga']; ?>;
        const total = jumlah * hargaPerTiket;
        
        if (jumlah > 0) {
            document.getElementById('totalHarga').textContent = 
                'Rp ' + total.toLocaleString('id-ID');
        } else {
            document.getElementById('totalHarga').textContent = 'Rp 0';
        }
    }
    
    // Hitung total saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        hitungTotal();
    });
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Konser - TiketKonser</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php require_once 'config.php'; ?>
    
    <header>
        <div class="container">
            <nav>
                <div class="logo">
                    <h1><i class="fas fa-music"></i> TiketKonser</h1>
                </div>
                <ul class="nav-menu">
                    <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="konser.php" class="active"><i class="fas fa-ticket-alt"></i> Konser</a></li>
                    <li><a href="status.php"><i class="fas fa-search"></i> Cek Status</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="konser-list">
        <div class="container">
            <h1>Daftar Konser</h1>
            
            <div class="filter">
                <form method="GET" action="">
                    <input type="text" name="cari" placeholder="Cari konser..." value="<?php echo $_GET['cari'] ?? ''; ?>">
                    <select name="kategori">
                        <option value="">Semua Kategori</option>
                        <option value="pop" <?php echo ($_GET['kategori'] ?? '') == 'pop' ? 'selected' : ''; ?>>Pop</option>
                        <option value="rock" <?php echo ($_GET['kategori'] ?? '') == 'rock' ? 'selected' : ''; ?>>Rock</option>
                        <option value="jazz" <?php echo ($_GET['kategori'] ?? '') == 'jazz' ? 'selected' : ''; ?>>Jazz</option>
                        <option value="kpop" <?php echo ($_GET['kategori'] ?? '') == 'kpop' ? 'selected' : ''; ?>>K-Pop</option>
                    </select>
                    <select name="kota">
                        <option value="">Semua Kota</option>
                        <?php
                        $kota = $conn->query("SELECT DISTINCT kota FROM konser ORDER BY kota");
                        while($k = $kota->fetch_assoc()) {
                            $selected = ($_GET['kota'] ?? '') == $k['kota'] ? 'selected' : '';
                            echo "<option value='{$k['kota']}' $selected>{$k['kota']}</option>";
                        }
                        ?>
                    </select>
                    <button type="submit" class="btn-filter"><i class="fas fa-search"></i> Cari</button>
                </form>
            </div>

            <div class="konser-container">
                <?php
                $where = "WHERE status='aktif'";
                $params = [];
                
                if (!empty($_GET['cari'])) {
                    $where .= " AND (nama LIKE ? OR artis LIKE ?)";
                    $search = "%" . $_GET['cari'] . "%";
                    $params[] = $search;
                    $params[] = $search;
                }
                
                if (!empty($_GET['kategori'])) {
                    $where .= " AND kategori=?";
                    $params[] = $_GET['kategori'];
                }
                
                if (!empty($_GET['kota'])) {
                    $where .= " AND kota=?";
                    $params[] = $_GET['kota'];
                }
                
                $sql = "SELECT * FROM konser $where ORDER BY tanggal DESC";
                
                if (!empty($params)) {
                    $stmt = $conn->prepare($sql);
                    $types = str_repeat('s', count($params));
                    $stmt->bind_param($types, ...$params);
                    $stmt->execute();
                    $result = $stmt->get_result();
                } else {
                    $result = $conn->query($sql);
                }
                
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        $harga_result = $conn->query("SELECT MIN(harga) as min FROM tiket WHERE konser_id=".$row['id']);
                        $harga_min = $harga_result->fetch_assoc()['min'];
                ?>
                <div class="konser-item">
                    <img src="<?php echo $row['gambar']; ?>" alt="<?php echo $row['nama']; ?>">
                    <div class="konser-content">
                        <div class="konser-header">
                            <span class="kategori"><?php echo $row['kategori']; ?></span>
                            <h3><?php echo $row['nama']; ?></h3>
                            <p class="artis"><?php echo $row['artis']; ?></p>
                        </div>
                        <div class="konser-detail">
                            <p><i class="fas fa-calendar"></i> <?php echo tanggal($row['tanggal']); ?></p>
                            <p><i class="fas fa-clock"></i> <?php echo $row['waktu']; ?> WIB</p>
                            <p><i class="fas fa-map-marker-alt"></i> <?php echo $row['lokasi']; ?>, <?php echo $row['kota']; ?></p>
                        </div>
                        <div class="konser-footer">
                            <div class="harga">
                                <p>Mulai dari</p>
                                <h4><?php echo rupiah($harga_min); ?></h4>
                            </div>
                            <a href="detail.php?id=<?php echo $row['id']; ?>" class="btn-beli">Pesan Tiket</a>
                        </div>
                    </div>
                </div>
                <?php
                    }
                } else {
                    echo '<div class="no-data"><i class="fas fa-music"></i><p>Tidak ada konser ditemukan</p></div>';
                }
                ?>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2024 TiketKonser | <i class="fas fa-phone"></
<?php 
session_start();
include "../config/koneksi-database.php";
include "../config/auth.php";

//pastikan yang masuk siswa
if ($_SESSION['role'] !== 'siswa'){
    header("Location: ../login.php?pesan=Anda tidak memiliki akses");
    exit();
}

$nis_login = $_SESSION['nis'];
$message = '';
$error = '';

//proses cari aspirasi
$where = "WHERE input_aspirasi.nis = '$nis_login'";

//jika ada pencarian
if(!empty($_GET['search'])){
    $search = mysqli_real_escape_string($koneksi, $_GET['search']);
    $where .= " AND (input_aspirasi.lokasi LIKE '%$search%' OR input_aspirasi.keterangan LIKE '%$search%' OR kategori.ket_kategori LIKE '%$search%')";
}

//jika kategori dipilih
if(isset($_GET['kategori']) && $_GET['kategori'] !== ''){
    $kategori = mysqli_real_escape_string($koneksi, $_GET['kategori']);
    $where .= " AND input_aspirasi.id_kategori = '$kategori'";
}

//jika status dipilih
if(isset($_GET['status']) && $_GET['status'] !== ''){
    $status = mysqli_real_escape_string($koneksi, $_GET['status']);
    $where .= " AND input_aspirasi.status = '$status'";
}

//jika tanggal diisi
if(!empty($_GET['tanggal'])){
    $tanggal = $_GET['tanggal'];
    $where .= " AND DATE(input_aspirasi.tanggal) = '$tanggal'";
}

//urutkan dari id_pelaporan ASC (yang pertama = yang terlama)
$sql = "SELECT input_aspirasi.*, kategori.ket_kategori 
        FROM `input aspirasi` as input_aspirasi 
        JOIN kategori ON input_aspirasi.id_kategori = kategori.id_kategori 
        $where 
        ORDER BY input_aspirasi.id_pelaporan ASC";

$query = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="data-aspirasi-css.php">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Data Aspirasi Saya</h1>
            <div>
                <a href="halaman-siswa.php" class="back-btn">← Kembali ke Menu</a>
            </div>
        </div>
        
        <!-- cari aspirasi -->
        <div class="filter-section">
            <form action="" method="GET" class="filter-form">
                <div class="filter-group">
                    <label>Cari</label>
                    <input type="text" name="search" placeholder="Cari berdasarkan lokasi, keterangan..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                </div>
                <div class="filter-group">
                    <label>Kategori</label>
                    <select name="kategori">
                        <option value="">Semua Kategori</option>
                        <option value="1" <?= isset($_GET['kategori']) && $_GET['kategori'] == '1' ? 'selected' : '' ?>>Sarana Kelas</option>
                        <option value="2" <?= isset($_GET['kategori']) && $_GET['kategori'] == '2' ? 'selected' : '' ?>>Sarana Kejuruan</option>
                        <option value="3" <?= isset($_GET['kategori']) && $_GET['kategori'] == '3' ? 'selected' : '' ?>>Sarana Eskul</option>
                        <option value="4" <?= isset($_GET['kategori']) && $_GET['kategori'] == '4' ? 'selected' : '' ?>>Lingkungan</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="">Semua Status</option>
                        <option value="menunggu" <?= isset($_GET['status']) && $_GET['status'] == 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
                        <option value="diproses" <?= isset($_GET['status']) && $_GET['status'] == 'diproses' ? 'selected' : '' ?>>Diproses</option>
                        <option value="selesai" <?= isset($_GET['status']) && $_GET['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                        <option value="ditolak" <?= isset($_GET['status']) && $_GET['status'] == 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" value="<?= isset($_GET['tanggal']) ? htmlspecialchars($_GET['tanggal']) : '' ?>">
                </div>
                <button type="submit" class="search-btn">Cari</button>
                <a href="data-aspirasi.php" class="reset-btn">↻ Reset</a>
            </form>
        </div>

        <div class="table-section">
            <div class="table-title">
                <h2>Daftar Aspirasi Saya</h2>
                <a href="pengaduan.php" class="new-btn">+ Buat Aspirasi Baru</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>TANGGAL</th>
                        <th>NOMOR URUT</th>
                        <th>KATEGORI</th>
                        <th>LOKASI</th>
                        <th>STATUS</th>
                        <th>KETERANGAN</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($query) > 0): ?>
                    <?php 
                    $no = 1;
                    //nomor urut per siswa berdasarkan urutan id_pelaporan
                    $nomor_urut = 1;
                    while($data = mysqli_fetch_assoc($query)):
                    //tentukan class status
                    $status_class = '';
                    switch($data['status']){
                        case 'menunggu':
                            $status_class = 'status-menunggu';
                            break;
                        case 'diproses':
                            $status_class = 'status-diproses';
                            break;
                        case 'selesai':
                            $status_class = 'status-selesai';
                            break;
                        case 'ditolak':
                            $status_class = 'status-ditolak';
                            break;
                    }
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= isset($data['tanggal']) ? date('d M Y, H:i', strtotime($data['tanggal'])) : date('d M Y, H:i') ?></td>
                        <td>#<?= str_pad($nomor_urut++, 3, '0', STR_PAD_LEFT) ?></td>
                        <td><?= htmlspecialchars($data['ket_kategori']) ?></td>
                        <td><?= htmlspecialchars($data['lokasi']) ?></td>
                        <td>
                            <span class="status-badge <?= $status_class ?>"><?= strtoupper($data['status']) ?></span>
                        </td>
                        <td>
                            <?= substr(htmlspecialchars($data['keterangan']), 0, 50) ?> 
                            <?= strlen($data['keterangan']) > 50 ? '...' : '' ?>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="detail-aspirasi.php?id=<?= $data['id_pelaporan'] ?>" class="btn btn-detail">Detail</a>
                                <?php if ($data['status'] == 'menunggu'): ?>
                                    <a href="edit-aspirasi.php?id=<?= $data['id_pelaporan'] ?>" class="btn btn-edit">Edit</a>
                                    <a href="hapus-aspirasi.php?id=<?= $data['id_pelaporan'] ?>" class="btn btn-hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus aspirasi ini?')">Hapus</a>
                                <?php else: ?>
                                    <button class="btn btn-edit" disabled title="Tidak dapat diedit karena sudah diproses">Edit</button>
                                    <button class="btn btn-hapus" disabled title="Tidak dapat dihapus karena sudah diproses">Hapus</button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="8" class="no-data">Tidak ada data aspirasi</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        setTimeout(function() {
            var alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.style.display = 'none';
                }, 500);
            });
        }, 3000);
    </script>
</body>
</html>
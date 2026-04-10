<?php
session_start();
include "../config/koneksi-database.php";
include "../config/auth.php";

//buat debug: cek session
if (!isset($_SESSION['role'])) {
    header("Location: ../login.php?pesan=Session tidak ditemukan, silahkan login ulang");
    exit();
}

//pastikan yang masuk admin
if ($_SESSION['role'] !== 'admin'){
    header("Location: ../login.php?pesan=Anda tidak memiliki akses");
    exit();
}

$message = '';
$error = '';

//proses cari aspirasi
$where = "WHERE 1=1";

//jika ada pencarian
if(!empty($_GET['search'])){
    $search = mysqli_real_escape_string($koneksi, $_GET['search']);
    $where .= " AND (input_aspirasi.nis LIKE '%$search%' OR siswa.nama LIKE '%$search%' OR input_aspirasi.lokasi LIKE '%$search%')";
}

//jika kategori dipilih
if(!empty($_GET['kategori'])){
    $kategori = $_GET['kategori'];
    $where .= " AND input_aspirasi.id_kategori = '$kategori'";
}

//jika status dipilih
if(!empty($_GET['status'])){
    $status = $_GET['status'];
    $where .= " AND input_aspirasi.status = '$status'";
}

//jika tanggal diisi
if(!empty($_GET['tanggal'])){
    $tanggal = $_GET['tanggal'];
    $where .= " AND DATE(input_aspirasi.tanggal) = '$tanggal'";
}

//urutkan dari id_pelaporan ASC (yang pertama = yang terlama)
$sql = "SELECT input_aspirasi.*, kategori.ket_kategori, siswa.nama, siswa.kelas 
        FROM `input aspirasi` as input_aspirasi
        JOIN kategori ON input_aspirasi.id_kategori = kategori.id_kategori 
        JOIN siswa ON input_aspirasi.nis = siswa.nis 
        $where 
        ORDER BY input_aspirasi.id_pelaporan ASC";

$query = mysqli_query($koneksi, $sql);   

//cek apakah query berhasil
if (!$query) {
    die("Error query: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="data-aspirasi-siswa-css.php">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Data Aspirasi Siswa</h1>
            <div>
                <a href="halaman-admin.php" class="back-btn">← Kembali ke Menu</a>
            </div>
        </div>

        <!-- cari aspirasi -->
        <div class="filter-section">
            <form action="" method="GET" class="filter-form">
                <div class="filter-group">
                    <label>Cari</label>
                    <input type="text" name="search" placeholder="Cari NIS, Nama, Lokasi..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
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
                <a href="data-aspirasi-siswa.php" class="reset-btn">↻ Reset</a>
            </form>
        </div>

        <div class="table-section">
            <div class="table-title">
                <h2>Daftar Aspirasi Siswa</h2>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>TANGGAL</th>
                        <th>NIS</th>
                        <th>NAMA</th>
                        <th>KELAS</th>
                        <th>KATEGORI</th>
                        <th>LOKASI</th>
                        <th>STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- cek apakah query ada datanya -->
                    <?php if(mysqli_num_rows($query) > 0): ?>
                    <?php 
                    $no = 1;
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
                        <td><?= htmlspecialchars($data['nis']) ?></td>
                        <td><?= htmlspecialchars($data['nama']) ?></td>
                        <td><?= htmlspecialchars($data['kelas']) ?></td>
                        <td><?= htmlspecialchars($data['ket_kategori']) ?></td>
                        <td><?= htmlspecialchars($data['lokasi']) ?></td>
                        <td>
                            <span class="status-badge <?= $status_class ?>"><?= strtoupper($data['status']) ?></span>
                        </td>
                        <td>
                            <a href="detail-aspirasi-siswa.php?id=<?= $data['id_pelaporan'] ?>" class="btn btn-detail">Detail & Feedback</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="9" class="no-data">Tidak ada data aspirasi</td>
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
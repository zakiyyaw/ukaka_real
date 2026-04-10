<?php
session_start();
include "../config/koneksi-database.php";
include "../config/auth.php";

//pastikan yang masuk admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../login.php?pesan=Anda tidak memiliki akses");
    exit();
}

//proses pencarian
$where = "WHERE input_aspirasi.status IN ('selesai', 'ditolak')";

if (!empty($_GET['search'])) {
    $search = mysqli_real_escape_string($koneksi, $_GET['search']);
    $where .= " AND (input_aspirasi.nis LIKE '%$search%' OR input_aspirasi.lokasi LIKE '%$search%' OR kategori.ket_kategori LIKE '%$search%' OR siswa.nama LIKE '%$search%')";
}

if (!empty($_GET['kategori'])) {
    $kategori = $_GET['kategori'];
    $where .= " AND input_aspirasi.id_kategori = '$kategori'";
}

if (!empty($_GET['status'])) {
    $status = $_GET['status'];
    $where .= " AND input_aspirasi.status = '$status'";
}

if (!empty($_GET['tanggal'])) {
    $tanggal = $_GET['tanggal'];
    $where .= " AND DATE(input_aspirasi.tanggal) = '$tanggal'";
}

//urutkan dari yang terlama
$sql = "SELECT input_aspirasi.*, kategori.ket_kategori, siswa.nama, siswa.kelas 
        FROM `input aspirasi` as input_aspirasi 
        JOIN kategori ON input_aspirasi.id_kategori = kategori.id_kategori 
        JOIN siswa ON input_aspirasi.nis = siswa.nis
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
    <style>
        * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
    background: #f8f0fc;
    min-height: 100vh;
    padding: 40px;
}

.container {
    max-width: 1600px;
    margin: 0 auto;
}

/* Header */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #b397ff;
    padding: 30px 45px;
    border-radius: 25px;
    margin-bottom: 40px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.2);
}

.header h1 {
    color: white;
    font-size: 2.8em;
    font-weight: 700;
    letter-spacing: 1px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
}

.back-btn {
    background: #cdbaff;
    color: white;
    padding: 18px 35px;
    border: none;
    border-radius: 15px;
    cursor: pointer;
    font-weight: bold;
    font-size: 1.3em;
    text-decoration: none;
    transition: all 0.3s;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.back-btn:hover {
    background: #a584ff;
    transform: scale(1.05);
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
}

/* Filter Section */
.filter-section {
    background: #b397ff;
    padding: 35px 40px;
    border-radius: 25px;
    margin-bottom: 40px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.15);
}

.filter-form {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    align-items: end;
}

.filter-group {
    display: flex;
    flex-direction: column;
}

.filter-group label {
    font-weight: bold;
    color: white;
    margin-bottom: 10px;
    font-size: 1.2em;
}

.filter-group input,
.filter-group select {
    padding: 15px 18px;
    border: 2px solid #e0e0e0;
    border-radius: 12px;
    font-size: 1.1em;
    transition: all 0.3s;
}

.filter-group input:focus,
.filter-group select:focus {
    border-color: #b397ff;
    outline: none;
    box-shadow: 0 0 0 4px rgba(179, 151, 255, 0.2);
}

.search-btn {
    background: #68a5ff;
    color: white;
    padding: 15px 30px;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    font-weight: bold;
    font-size: 1.2em;
    transition: all 0.3s;
    height: fit-content;
    box-shadow: 0 5px 15px rgba(104, 165, 255, 0.3);
}

.search-btn:hover {
    background: #558ee2;
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(85, 142, 226, 0.5);
}

.reset-btn {
    background: #6c757d;
    color: white;
    padding: 15px 30px;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    font-weight: bold;
    font-size: 1.2em;
    text-decoration: none;
    text-align: center;
    transition: all 0.3s;
    box-shadow: 0 5px 15px rgba(108, 117, 125, 0.3);
}

.reset-btn:hover {
    background: #5a6268;
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(90, 98, 104, 0.5);
}

/* Table Section */
.table-section {
    background: #b397ff;
    padding: 35px 40px;
    border-radius: 25px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    overflow-x: auto;
}

.table-title {
    margin-bottom: 30px;
}

.table-title h2 {
    color: white;
    font-size: 2.2em;
    font-weight: 600;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #956fff;
    color: white;
    padding: 20px 18px;
    text-align: left;
    font-weight: bold;
    font-size: 1.2em;
    letter-spacing: 0.5px;
}

td {
    padding: 18px 18px;
    background: white;
    border-bottom: 2px solid #f0f0f0;
    font-size: 1.1em;
    color: #333;
}

tr:hover {
    background-color: #f8f9fa;
}

tr:hover td {
    background-color: #f8f9fa;
}

.status-badge {
    padding: 10px 20px;
    border-radius: 30px;
    font-size: 1em;
    font-weight: bold;
    text-align: center;
    display: inline-block;
    min-width: 140px;
    letter-spacing: 0.5px;
}

.status-selesai {
    background: #d4edda;
    color: #155724;
    border: 2px solid #c3e6cb;
}

.status-ditolak {
    background: #f8d7da;
    color: #721c24;
    border: 2px solid #f5c6cb;
}

.btn {
    padding: 12px 24px;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-size: 1.1em;
    font-weight: bold;
    text-decoration: none;
    color: white;
    transition: all 0.3s;
    background: #17a2b8;
    display: inline-block;
    box-shadow: 0 5px 15px rgba(23, 162, 184, 0.3);
}

.btn:hover {
    transform: scale(1.05);
    opacity: 0.9;
    box-shadow: 0 8px 25px rgba(23, 162, 184, 0.5);
}

.no-data {
    text-align: center;
    padding: 80px;
    color: #666;
    font-size: 1.5em;
    background: white;
    border-radius: 15px;
}

/* Kolom Feedback */
td:nth-child(8) {
    max-width: 250px;
    word-wrap: break-word;
    color: #666;
}

/* Responsive */
@media (max-width: 1200px) {
    body {
        padding: 30px;
    }

    .header h1 {
        font-size: 2.2em;
    }

    .table-title h2 {
        font-size: 1.8em;
    }

    th {
        font-size: 1.1em;
        padding: 15px;
    }

    td {
        font-size: 1em;
        padding: 15px;
    }

    .btn {
        padding: 10px 20px;
        font-size: 1em;
    }

    .status-badge {
        padding: 8px 15px;
        min-width: 120px;
        font-size: 0.9em;
    }
}

@media (max-width: 768px) {
    body {
        padding: 20px;
    }

    .header {
        flex-direction: column;
        gap: 20px;
        text-align: center;
        padding: 25px;
    }

    .header h1 {
        font-size: 2em;
    }

    .filter-form {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    .filter-group label {
        font-size: 1.1em;
    }

    .filter-group input,
    .filter-group select {
        padding: 12px 15px;
        font-size: 1em;
    }

    .search-btn,
    .reset-btn {
        padding: 12px 25px;
        font-size: 1.1em;
    }

    .table-title h2 {
        font-size: 1.5em;
    }

    table {
        font-size: 0.9em;
    }

    th, td {
        padding: 12px;
    }

    .status-badge {
        padding: 6px 12px;
        min-width: 100px;
        font-size: 0.85em;
    }

    .btn {
        padding: 8px 16px;
        font-size: 0.9em;
    }
}

/* Untuk layar sangat besar */
@media (min-width: 1800px) {
    .container {
        max-width: 1800px;
    }

    .header {
        padding: 35px 50px;
    }

    .header h1 {
        font-size: 3.2em;
    }

    .back-btn {
        padding: 20px 40px;
        font-size: 1.5em;
    }

    .filter-section {
        padding: 40px 45px;
    }

    .filter-group label {
        font-size: 1.4em;
    }

    .filter-group input,
    .filter-group select {
        padding: 18px 22px;
        font-size: 1.3em;
    }

    .search-btn,
    .reset-btn {
        padding: 18px 35px;
        font-size: 1.4em;
    }

    .table-section {
        padding: 40px 45px;
    }

    .table-title h2 {
        font-size: 2.5em;
    }

    th {
        padding: 25px 20px;
        font-size: 1.4em;
    }

    td {
        padding: 22px 20px;
        font-size: 1.3em;
    }

    .status-badge {
        padding: 12px 25px;
        min-width: 160px;
        font-size: 1.2em;
    }

    .btn {
        padding: 15px 30px;
        font-size: 1.3em;
    }
}
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Histori Aspirasi</h1>
            <div>
                <a href="halaman-admin.php" class="back-btn">← Kembali ke Menu</a>
            </div>
        </div>

        <div class="filter-section">
            <form action="" method="GET" class="filter-form">
                <div class="filter-group">
                    <label>Cari</label>
                    <input type="text" name="search" placeholder="Cari NIS, nama, lokasi..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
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
                        <option value="selesai" <?= isset($_GET['status']) && $_GET['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                        <option value="ditolak" <?= isset($_GET['status']) && $_GET['status'] == 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" value="<?= isset($_GET['tanggal']) ? htmlspecialchars($_GET['tanggal']) : '' ?>">
                </div>
                <button type="submit" class="search-btn">Cari</button>
                <a href="histori.php" class="reset-btn">↻ Reset</a>
            </form>
        </div>

        <div class="table-section">
            <div class="table-title">
                <h2>Daftar Histori Aspirasi Yang Telah Selesai dan Ditolak</h2>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>TANGGAL</th>
                        <th>NIS</th>
                        <th>NAMA</th>
                        <th>KATEGORI</th>
                        <th>LOKASI</th>
                        <th>STATUS</th>
                        <th>FEEDBACK</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($query) > 0): ?>
                        <?php 
                        $no = 1;
                        while ($data = mysqli_fetch_assoc($query)):
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= isset($data['tanggal']) ? date('d M Y, H:i', strtotime($data['tanggal'])) : date('d M Y, H:i') ?></td>
                            <td><?= htmlspecialchars($data['nis']) ?></td>
                            <td><?= htmlspecialchars($data['nama']) ?></td>
                            <td><?= htmlspecialchars($data['ket_kategori']) ?></td>
                            <td><?= htmlspecialchars($data['lokasi']) ?></td>
                            <td>
                                <span class="status-badge <?= $data['status'] == 'selesai' ? 'status-selesai' : 'status-ditolak' ?>">
                                    <?= strtoupper($data['status']) ?>
                                </span>
                            </td>
                            <td>
                                <?= !empty($data['feedback']) ? substr(htmlspecialchars($data['feedback']), 0, 30) . (strlen($data['feedback']) > 30 ? '...' : '') : '-' ?>
                            </td>
                            <td>
                                <a href="detail-aspirasi-siswa.php?id=<?= $data['id_pelaporan'] ?>&from=histori" class="btn">Detail</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="no-data">Tidak ada histori aspirasi</td>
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
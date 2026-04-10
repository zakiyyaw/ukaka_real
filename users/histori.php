<?php
    session_start(); 
    include "../config/koneksi-database.php";
    include "../config/auth.php";

    //pastikan yang masuk siswa
    if ($_SESSION['role'] !== 'siswa') {
        header("Location: ../login.php?pesan=Anda tidak memiliki akses");
        exit();
    }

    //ambil nis dari session login
    $nis_login = $_SESSION['nis'];
    
    //filter pencarian selesai dan ditolak
    $where = "WHERE input_aspirasi.nis = '$nis_login' AND input_aspirasi.status IN ('selesai', 'ditolak')";

    //filter berdasarkan pencarian teks
    if(!empty($_GET['search'])) {
        $search = mysqli_real_escape_string($koneksi, $_GET['search']);
        $where .= " AND (input_aspirasi.lokasi LIKE '%$search%' OR input_aspirasi.keterangan LIKE '%$search%' OR kategori.ket_kategori LIKE '%$search%')";
    }

    //ilter berdasarkan kategori
    if(isset($_GET['kategori']) && $_GET['kategori'] !== '') {
        $kategori = mysqli_real_escape_string($koneksi, $_GET['kategori']);
        $where .= " AND input_aspirasi.id_kategori = '$kategori'";
    }

    //filter berdasarkan status
    if(isset($_GET['status']) && $_GET['status'] !== '') {
        $status = mysqli_real_escape_string($koneksi, $_GET['status']);
        $where .= " AND input_aspirasi.status = '$status'";
    }

    //jika tanggal diisi
    if(!empty($_GET['tanggal'])){
        $tanggal = $_GET['tanggal'];
        $where .= " AND DATE(input_aspirasi.tanggal) = '$tanggal'";
    }

    //urutkan dari yang terlama
    $query = mysqli_query($koneksi, "SELECT input_aspirasi.*, kategori.ket_kategori 
                                     FROM `input aspirasi` as input_aspirasi 
                                     JOIN `kategori` ON input_aspirasi.id_kategori = kategori.id_kategori 
                                     $where 
                                     ORDER BY input_aspirasi.id_pelaporan ASC");

    //hitung total data
    $total_data = mysqli_num_rows($query);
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
            max-width: 1400px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #b397ff;
            padding: 25px 35px;
            border-radius: 20px;
            margin-bottom: 35px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        .header h1 {
            color: white;
            font-size: 2.3em;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .back-btn {
            background: #cdbaff;
            color: white;
            padding: 14px 30px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1.2em;
            text-decoration: none;
            transition: all 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .back-btn:hover {
            background: #a584ff;
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(0,0,0,0.3);
        }

        .filter-section {
            background: #b397ff;
            padding: 30px;
            border-radius: 20px;
            margin-bottom: 35px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .filter-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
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
            margin-bottom: 8px;
            font-size: 1.1em;
        }

        .filter-group input,
        .filter-group select {
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1.1em;
            transition: all 0.3s;
        }

        .filter-group input:focus,
        .filter-group select:focus {
            border-color: #b397ff;
            outline: none;
            box-shadow: 0 0 0 3px rgba(179, 151, 255, 0.2);
        }

        .search-btn {
            background: #68a5ff;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1.2em;
            transition: all 0.3s;
            height: fit-content;
            box-shadow: 0 5px 15px rgba(179, 151, 255, 0.4);
        }

        .search-btn:hover {
            background: #558ee2;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(179, 151, 255, 0.6);
        }

        .reset-btn {
            background: #6c757d;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1.2em;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s;
        }

        .reset-btn:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        .table-section {
            background: #b397ff;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            overflow-x: auto;
        }

        .table-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .table-title h2 {
            color: white;
            font-size: 2em;
        }

        .total-count {
            background: #28a745;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 1.1em;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 15px;
            overflow: hidden;
        }

        th {
            background: #956fff;
            color: white;
            padding: 18px;
            text-align: left;
            font-weight: bold;
            font-size: 1.2em;
        }

        td {
            padding: 15px 18px;
            border-bottom: 2px solid #e0e0e0;
            color: #333;
            font-size: 1.1em;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover {
            background: #f5f5f5;
        }

        .status-badge {
            padding: 8px 15px;
            border-radius: 25px;
            font-size: 1em;
            font-weight: bold;
            text-align: center;
            display: inline-block;
            min-width: 130px;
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

        .feedback-text {
            max-width: 280px;
            word-wrap: break-word;
            color: #666;
            font-size: 1.05em;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1em;
            font-weight: bold;
            text-decoration: none;
            color: white;
            transition: all 0.3s;
            display: inline-block;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .btn-detail {
            background: #17a2b8;
        }

        .btn:hover {
            transform: scale(1.05);
            opacity: 0.9;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .no-data {
            text-align: center;
            padding: 60px;
            color: #666;
            font-size: 1.4em;
            background: white;
            border-radius: 15px;
        }

        @media (max-width: 768px) {
            body {
                padding: 20px;
            }

            .header {
                flex-direction: column;
                gap: 20px;
                text-align: center;
                padding: 20px;
            }

            .header h1 {
                font-size: 2em;
            }

            .back-btn {
                padding: 12px 25px;
                font-size: 1.1em;
            }

            .filter-form {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .filter-group label {
                font-size: 1em;
            }

            .filter-group input,
            .filter-group select {
                padding: 12px;
                font-size: 1em;
            }

            .search-btn,
            .reset-btn {
                padding: 12px 25px;
                font-size: 1.1em;
            }

            .table-title {
                flex-direction: column;
                gap: 15px;
            }

            .table-title h2 {
                font-size: 1.8em;
            }

            .total-count {
                padding: 8px 16px;
                font-size: 1em;
            }

            table {
                font-size: 0.95em;
            }

            th {
                padding: 15px;
                font-size: 1.1em;
            }

            td {
                padding: 12px 15px;
                font-size: 1em;
            }

            .status-badge {
                min-width: 110px;
                padding: 6px 12px;
                font-size: 0.9em;
            }
        }

        @media (min-width: 1400px) {
            .container {
                max-width: 1600px;
            }

            .header {
                padding: 30px 40px;
            }

            .header h1 {
                font-size: 2.5em;
            }

            .filter-section {
                padding: 35px;
            }

            .filter-group label {
                font-size: 1.2em;
            }

            .filter-group input,
            .filter-group select {
                padding: 18px;
                font-size: 1.2em;
            }

            .search-btn,
            .reset-btn {
                padding: 18px 35px;
                font-size: 1.3em;
            }

            .table-section {
                padding: 35px;
            }

            .table-title h2 {
                font-size: 2.2em;
            }

            th {
                padding: 20px;
                font-size: 1.3em;
            }

            td {
                padding: 18px 20px;
                font-size: 1.2em;
            }

            .status-badge {
                min-width: 150px;
                padding: 10px 18px;
                font-size: 1.1em;
            }

            .btn {
                padding: 12px 22px;
                font-size: 1.1em;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Histori Aspirasi Saya</h1>
            <div>
                <a href="halaman-siswa.php" class="back-btn">← Kembali ke Menu</a>
            </div>
        </div>

        <!-- filter section -->
        <div class="filter-section">
            <form action="" method="GET" class="filter-form">
                <div class="filter-group">
                    <label>Cari</label>
                    <input type="text" name="search" placeholder="Cari lokasi, keterangan..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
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
                        <option value="">-- Semua Status --</option>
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
                <span class="total-count">Total: <?= $total_data ?></span>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nomor Urut</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Keterangan</th>
                        <th>Status</th>
                        <th>Feedback Admin</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($query) > 0): ?>
                        <?php 
                        $no = 1;
                        $nomor_urut = 1;
                        while($data = mysqli_fetch_assoc($query)): 
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= isset($data['tanggal']) ? date('d M Y, H:i', strtotime($data['tanggal'])) : '-' ?></td>
                            <td>#<?= str_pad($nomor_urut++, 3, '0', STR_PAD_LEFT) ?></td>
                            <td><?= htmlspecialchars($data["ket_kategori"]); ?></td>
                            <td><?= htmlspecialchars($data["lokasi"]); ?></td>
                            <td>
                                <?= substr(htmlspecialchars($data["keterangan"]), 0, 50) ?>
                                <?= strlen($data["keterangan"]) > 50 ? '...' : '' ?>
                            </td>
                            <td>
                                <span class="status-badge <?= $data['status'] == 'selesai' ? 'status-selesai' : 'status-ditolak' ?>">
                                    <?= strtoupper($data['status']) ?>
                                </span>
                            </td>
                            <td class="feedback-text">
                                <?= !empty($data["feedback"]) ? substr(htmlspecialchars($data["feedback"]), 0, 50) . (strlen($data["feedback"]) > 50 ? '...' : '') : "Tidak ada feedback"; ?>
                            </td>
                            <td>
                                <!-- Kirim parameter from=histori.php -->
                                <a href="detail-aspirasi.php?id=<?= $data['id_pelaporan'] ?>&from=histori.php" class="btn btn-detail">Detail</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="no-data">
                                <div style="text-align: center;">
                                    <p style="font-size: 1.2em; margin-bottom: 10px;">Belum ada histori aspirasi</p>
                                    <p style="color: #999; font-size: 0.9em;">Aspirasi yang sudah selesai atau ditolak akan muncul di sini</p>
                                </div>
                            </td>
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
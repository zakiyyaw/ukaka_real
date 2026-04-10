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

//ambil id dari url
if(!isset($_GET['id'])){
    header("Location: data-aspirasi.php");
    exit();
}

$id_pelaporan = $_GET['id'];

// Ambil halaman asal (default ke data-aspirasi.php)
$from_page = isset($_GET['from']) ? $_GET['from'] : 'data-aspirasi.php';

//ambil data aspirasi
$query = mysqli_query($koneksi, "SELECT input_aspirasi.*, kategori.ket_kategori FROM `input aspirasi` as input_aspirasi JOIN kategori ON input_aspirasi.id_kategori = kategori.id_kategori WHERE input_aspirasi.id_pelaporan='$id_pelaporan' AND input_aspirasi.nis='$nis_login'");

//cek apakah query berhasil
if (!$query) {
    die("Error: " . mysqli_error($koneksi));
}

$data = mysqli_fetch_assoc($query);

//jika data tidak ditemukan
if(!$data){
    echo "<script>alert('Data tidak ditemukan');window.location='data-aspirasi.php';</script>";
    exit();
}

//hitung nomor urut untuk siswa ini
$query_urut = mysqli_query($koneksi, "SELECT id_pelaporan FROM `input aspirasi` WHERE nis='$nis_login' AND id_pelaporan <= '$id_pelaporan' ORDER BY id_pelaporan ASC");

$nomor_urut = mysqli_num_rows($query_urut);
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
            background: #b397ff;
            min-height: 100vh;
            padding: 30px;
        }

        .container {
            width: 100%;
            max-width: 850px;
            background: #f8f0fc;
            padding: 40px;
            border-radius: 15px;
            margin: 0 auto;
        }

        h1 {
            color: #333;
            font-size: 2.2em;
            text-align: center;
            position: relative;
            padding-bottom: 10px;
            margin-bottom: 35px;
        }

        h1:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: #b397ff;
            border-radius: 2px;
        }

        .back-btn {
            display: inline-block;
            background: #cdbaff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s;
            margin-bottom: 20px;
        }

        .back-btn:hover {
            background: #a584ff;
            transform: scale(1.05);
        }

        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from {
                transform: translateX(-100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .detail-content {
            margin: 30px 0;
        }

        .detail-item {
            display: flex;
            margin-bottom: 15px;
            padding: 12px;
            background: #f8f9fa;
            border-radius: 10px;
        }

        .detail-label {
            width: 150px;
            font-weight: bold;
            color: #b397ff;
        }

        .detail-value {
            flex: 1;
            color: #333;
        }

        .status-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            display: inline-block;
            font-size: 0.9em;
        }

        .status-menunggu {
            background: #fff3cd;
            color: #856404;
        }

        .status-diproses {
            background: #cce5ff;
            color: #004085;
        }

        .status-selesai {
            background: #d4edda;
            color: #155724;
        }

        .status-ditolak {
            background: #f8d7da;
            color: #721c24;
        }

        .current-feedback {
            margin-top: 20px;
            padding: 15px;
            background: #e8f4fd;
            border-radius: 10px;
            border-left: 4px solid #b397ff;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            justify-content: flex-end;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-edit {
            background: #ffc107;
            color: white;
        }

        .btn-edit:hover {
            background: #e0a905;
            transform: scale(1.05);
        }

        .btn-hapus {
            background: #ff4848;
            color: white;
        }

        .btn-hapus:hover {
            background: #ff2121;
            transform: scale(1.05);
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            
            .container {
                padding: 45px 20px 30px 20px;
            }
            
            h1 {
                font-size: 1.8em;
            }
            
            .detail-item {
                flex-direction: column;
            }
            
            .detail-label {
                width: 100%;
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="<?= htmlspecialchars($from_page) ?>" class="back-btn">← Kembali</a>
        <h1>Detail Aspirasi Saya</h1>

        <div class="detail-content">
                <div class="detail-item">
                    <div class="detail-label">Tanggal</div>
                    <div class="detail-value">: <?= isset($data['tanggal']) ? date('d M Y, H:i', strtotime($data['tanggal'])) : date('d M Y, H:i') ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">ID Pelaporan</div>
                    <div class="detail-value">: #<?= str_pad($nomor_urut, 3, '0', STR_PAD_LEFT) ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">NIS</div>
                    <div class="detail-value">: <?= htmlspecialchars($data['nis']) ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Kategori</div>
                    <div class="detail-value">: <?= htmlspecialchars($data['ket_kategori']) ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Lokasi</div>
                    <div class="detail-value">: <?= htmlspecialchars($data['lokasi']) ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Keterangan</div>
                    <div class="detail-value">: <?= nl2br(htmlspecialchars($data['keterangan'])) ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Status Saat Ini</div>
                    <div class="detail-value">: 
                        <?php
                        $status_class = '';
                        switch($data['status']) {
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
                        <span class="status-badge <?= $status_class ?>"><?= strtoupper($data['status']) ?></span>
                    </div>
                </div>

                <?php if (!empty($data['feedback'])): ?>
                <div class="current-feedback">
                    <strong style="color: #b397ff;">Feedback Admin:</strong>
                    <p style="margin-top: 10px;"><?= nl2br(htmlspecialchars($data['feedback'])) ?></p>
                </div>
                <?php else: ?>
                <div class="current-feedback">
                    <strong style="color: #b397ff;">Feedback Admin:</strong>
                    <p style="margin-top: 10px;">Belum ada respon dari admin</p>
                </div>
                <?php endif; ?>

            <?php if ($data['status'] == 'menunggu'): ?>
                <div class="action-buttons">
                    <a href="hapus-aspirasi.php?id=<?= $data['id_pelaporan'] ?>" class="btn btn-hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus aspirasi ini?')">Hapus</a>
                    <a href="edit-aspirasi.php?id=<?= $data['id_pelaporan'] ?>" class="btn btn-edit">Edit</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
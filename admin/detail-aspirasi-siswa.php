<?php 
session_start();
include "../config/koneksi-database.php";
include "../config/auth.php";

//pastikan yang masuk admin
if ($_SESSION['role'] !== 'admin'){
    header("Location: ../login.php?pesan=Anda tidak memiliki akses");
    exit();
}

//ambil id dari url
if(!isset($_GET['id'])){
    header("Location: data-aspirasi-siswa.php");
    exit();
}

$id_pelaporan = $_GET['id'];
$message ='';
$error ='';

//proses update status dan feedback
if(isset($_POST['update'])){
    $status = $_POST['status'];
    $feedback = mysqli_real_escape_string($koneksi, $_POST['feedback']);
    
    //query update
    $update = mysqli_query($koneksi, "UPDATE `input aspirasi` SET status='$status', feedback='$feedback' WHERE id_pelaporan='$id_pelaporan'");
       
    if($update){
        $message = "Update status dan feedback berhasil dikirim!";
    } else {
        $error = "Gagal mengupdate status dan feedback: " . mysqli_error($koneksi);
    }
}

//ambil data aspirasi
$query = mysqli_query($koneksi, "SELECT input_aspirasi.*, kategori.ket_kategori, siswa.nama, siswa.kelas 
                                 FROM `input aspirasi` as input_aspirasi 
                                 JOIN kategori ON input_aspirasi.id_kategori = kategori.id_kategori 
                                 JOIN siswa ON input_aspirasi.nis = siswa.nis 
                                 WHERE input_aspirasi.id_pelaporan='$id_pelaporan'");

//cek apakah query berhasil
if (!$query) {
    die("Error: " . mysqli_error($koneksi));
}

$data = mysqli_fetch_assoc($query);

//jika data tidak ditemukan
if(!$data){
    echo "<script>alert('Data tidak ditemukan');window.location='data-aspirasi-siswa.php';</script>";
    exit();
}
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

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .btn-update {
            background: #42ff58;
            color: white;
            padding: 14px 30px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1.1em;
            transition: all 0.3s;
            flex: 1;
        }

        .btn-update:hover {
            background: #2bc93d;
            transform: translateY(-2px);
        }

        .btn-batal {
            background: #dc3545;
            color: white;
            padding: 14px 30px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1.1em;
            transition: all 0.3s;
            text-decoration: none;
            text-align: center;
            display: inline-block;
            flex: 1;
        }

        .btn-batal:hover {
            background: #c82333;
            transform: translateY(-2px);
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

        .feedback-section {
            margin-top: 30px;
            padding: 25px;
            background: #f0f8ff;
            border-radius: 15px;
            border: 2px solid #b397ff;
        }

        .feedback-section h3 {
            color: #b397ff;
            margin-bottom: 20px;
            font-size: 1.3em;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            color: #555;
            margin-bottom: 8px;
        }

        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.3s;
        }

        .form-group select:focus,
        .form-group textarea:focus {
            border-color: #b397ff;
            outline: none;
            box-shadow: 0 0 0 3px rgba(179, 151, 255, 0.2);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }

        .btn-submit {
            background: #42ff58;
            color: white;
            padding: 14px 30px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1em;
            transition: all 0.3s;
            width: 100%;
        }

        .btn-submit:hover {
            background: #2bc93d;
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
        <a href="<?= isset($_GET['from']) && $_GET['from'] == 'histori' ? 'histori.php' : 'data-aspirasi-siswa.php' ?>" class="back-btn">← Kembali</a>
        <h1>Detail Aspirasi Siswa</h1>

            <?php if ($message): ?>
                <div class="alert success"><?= $message ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert error"><?= $error ?></div>
            <?php endif; ?>

            <div class="detail-content">
                <div class="detail-item">
                    <div class="detail-label">Tanggal</div>
                    <div class="detail-value">: <?= isset($data['tanggal']) ? date('d M Y, H:i', strtotime($data['tanggal'])) : date('d M Y, H:i') ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">ID Pelaporan</div>
                    <div class="detail-value">: <?= $data['id_pelaporan'] ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">NIS</div>
                    <div class="detail-value">: <?= htmlspecialchars($data['nis']) ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Nama Siswa</div>
                    <div class="detail-value">: <?= htmlspecialchars($data['nama']) ?></div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Kelas</div>
                    <div class="detail-value">: <?= htmlspecialchars($data['kelas']) ?></div>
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

            <div class="feedback-section">
                <h3>Berikan Feedback :</h3>
                <form action="" method="POST">
                    <div class="form-group">
                        <label>Ubah Status :</label>
                        <select name="status" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="menunggu" <?= $data['status'] == 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
                            <option value="diproses" <?= $data['status'] == 'diproses' ? 'selected' : '' ?>>Diproses</option>
                            <option value="selesai" <?= $data['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                            <option value="ditolak" <?= $data['status'] == 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Feedback :</label>
                        <textarea name="feedback" placeholder="Tuliskan tanggapan Anda untuk aspirasi ini..."><?= htmlspecialchars($data['feedback']) ?></textarea>
                    </div>

                    <div class="button-group">
                        <a href="data-aspirasi-siswa.php" class="btn-batal">Batal</a>
                        <button type="submit" name="update" class="btn-update">Update Status & Feedback</button>
                    </div>
                </form>
            </div>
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
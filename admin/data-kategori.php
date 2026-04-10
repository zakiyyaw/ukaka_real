<?php
session_start();
include "../config/koneksi-database.php";
include "../config/auth.php";

//pastikan yang masuk admin
if ($_SESSION['role'] !== 'admin'){
    header("Location: ../login.php?pesan=Anda tidak memiliki akses");
    exit();
}

$message = '';
$error = '';

//proses hapus kategori
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];

    //cek apakah kategori masih digunakan
    $cek = mysqli_query($koneksi, "SELECT * FROM `input aspirasi` WHERE id_kategori='$id'");
    if(mysqli_num_rows($cek) > 0){
        $error = "Kategori tidak dapat dihapus karena masih digunakan dalam aspirasi";
    } else {
        $hapus = mysqli_query($koneksi, "DELETE FROM kategori WHERE id_kategori='$id'");
        if($hapus){
            $messege = "Kategori berhasil dihapus!";
        } else {
            $error = "Gagal menghapus kategori: ".mysqli_error($koneksi);
        }
    }
}

//ambil semua kategori
$query = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY id_kategori ASC");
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
        max-width: 1200px;
        margin: 0 auto;
        }   

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #b397ff;
            padding: 30px 40px;
            border-radius: 20px;
            margin-bottom: 40px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }

        .header h1 {
            color: white;
            font-size: 2.5em;
        }

        .back-btn {
            background: #cdbaff;
            color: white;
            padding: 15px 35px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1.2em;
            text-decoration: none;
            transition: all 0.3s;
        }

        .back-btn:hover {
            background: #a584ff;
            transform: scale(1.05);
        }

        .alert {
            padding: 20px 30px;
            border-radius: 12px;
            margin-bottom: 30px;
            font-size: 1.2em;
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

        .card {
            background: #b397ff;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .table-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .table-title h2 {
            color: white;
            font-size: 2em;
        }

        .btn-tambah {
            background: #28a745;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1.2em;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-tambah:hover {
            background: #218838;
            transform: scale(1.05);
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
            border-radius: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        th {
            background: #956fff;
            color: white;
            padding: 20px;
            text-align: left;
            font-size: 1.2em;
        }

        td {
            padding: 18px 20px;
            background: white;
            border-bottom: 1px solid #e0e0e0;
            font-size: 1.1em;
        }

        tr:hover {
            background: #f5f5f5;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1em;
            font-weight: bold;
            text-decoration: none;
            color: white;
            transition: all 0.3s;
        }

        .btn-edit {
            background: #ffc107;
            color: #333;
        }

        .btn-hapus {
            background: #dc3545;
        }

        .btn:hover {
            transform: scale(1.05);
            opacity: 0.9;
        }

        .no-data {
            text-align: center;
            padding: 60px;
            color: #666;
            font-size: 1.3em;
        }

        /* Responsive design */
        @media (max-width: 992px) {
            .container {
                max-width: 95%;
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
            
            .table-title {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .table-title h2 {
                font-size: 1.8em;
            }

            .action-buttons {
                flex-direction: column;
                gap: 5px;
            }

            .btn {
                text-align: center;
                padding: 12px;
            }
            
            th, td {
                padding: 15px;
                font-size: 1em;
            }
            
            .back-btn, .btn-tambah {
                padding: 12px 25px;
                font-size: 1.1em;
            }
        }

        /* Untuk layar besar */
        @media (min-width: 1400px) {
            .container {
                max-width: 1400px;
            }
            
            .header {
                padding: 35px 45px;
            }
            
            .header h1 {
                font-size: 2.8em;
            }
            
            .card {
                padding: 40px;
            }
            
            th {
                padding: 22px;
                font-size: 1.3em;
            }
            
            td {
                padding: 20px 22px;
                font-size: 1.2em;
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
            <h1>Data Kategori</h1>
            <div>
                <a href="halaman-admin.php" class="back-btn">← Kembali ke Menu</a>
            </div>
        </div>

        <?php if ($message): ?>
            <div class="alert success"><?= $message ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert error"><?= $error ?></div>
        <?php endif; ?>

        <div class="card">
            <div class="table-title">
                <h2>Daftar Kategori</h2>
                <a href="tambah-kategori.php" class="btn-tambah">+ Tambah Kategori</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Id Kategori</th>
                        <th>Nama Kategori</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- cek ada data ga -->
                    <?php if (mysqli_num_rows($query) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td><?= $row['id_kategori'] ?></td>
                            <td><?= htmlspecialchars($row['ket_kategori']) ?></td>
                            <td><?= date('d M Y, H:i', strtotime($row['tanggal'])) ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="edit-kategori.php?id=<?= $row['id_kategori'] ?>" class="btn btn-edit">Edit</a>
                                    <a href="?hapus=<?= $row['id_kategori'] ?>" class="btn btn-hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="no-data">Tidak ada data kategori</td>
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
                alert.style.display = 'none';
            });
        }, 5000);
    </script>
</body>
</html>
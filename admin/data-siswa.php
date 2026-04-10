<?php
session_start();
include "../config/koneksi-database.php";
include "../config/auth.php";

//pastikan yang masuk admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../login.php?pesan=Anda tidak memiliki akses");
    exit();
}

$message = '';
$error = '';

//proses hapus siswa
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    
    //cek apakah siswa masih memiliki aspirasi
    $cek = mysqli_query($koneksi, "SELECT * FROM `input aspirasi` WHERE nis=(SELECT nis FROM siswa WHERE id='$id')");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Siswa tidak dapat dihapus karena masih memiliki aspirasi!";
    } else {
        $hapus = mysqli_query($koneksi, "DELETE FROM siswa WHERE id='$id'");
        if ($hapus) {
            $message = "Data siswa berhasil dihapus!";
        } else {
            $error = "Gagal menghapus data siswa: " . mysqli_error($koneksi);
        }
    }
}

//proses pencarian berdasarkan id
$where = "WHERE 1=1";
if (!empty($_GET['search_id'])) {
    $search_id = mysqli_real_escape_string($koneksi, $_GET['search_id']);
    $where .= " AND id LIKE '%$search_id%'";
}

//ambil semua data siswa dengan urutan id ASC
$query = mysqli_query($koneksi, "SELECT * FROM siswa $where ORDER BY id ASC");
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
            padding: 0;
            width: 100%;
        }

        .container {
            max-width: 100%;
            margin: 0 auto;
            padding: 40px 50px;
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
            font-size: 1.1em;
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
            font-size: 1.1em;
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

        .filter-section {
            background: #b397ff;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .filter-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            align-items: end;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
        }

        .filter-group label {
            font-weight: bold;
            color: white;
            margin-bottom: 5px;
            font-size: 1.1em;
        }

        .filter-group input {
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.3s;
        }

        .filter-group input:focus {
            border-color: #4a90e2;
            outline: none;
        }

        .search-btn {
            background: #4a90e2;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1em;
            transition: all 0.3s;
            height: fit-content;
        }

        .search-btn:hover {
            background: #357abd;
            transform: translateY(-2px);
        }

        .reset-btn {
            background: #6c757d;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1em;
            text-decoration: none;
            text-align: center;
            transition: all 0.3s;
        }

        .reset-btn:hover {
            background: #5a6268;
            transform: translateY(-2px);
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
            font-size: 1.1em;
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
            min-width: 1000px;
        }

        th {
            background: #956fff;
            color: white;
            padding: 20px 18px;
            text-align: left;
            font-size: 1.1em;
        }

        td {
            padding: 18px;
            background: white;
            border-bottom: 1px solid #e0e0e0;
            font-size: 1.05em;
        }

        tr:hover {
            background: #f5f5f5;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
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
            font-size: 1.2em;
            background: white;
        }

        .role-badge {
            padding: 6px 15px;
            border-radius: 25px;
            font-size: 0.95em;
            font-weight: bold;
            display: inline-block;
        }

        .role-admin {
            background: #cce5ff;
            color: #004085;
        }

        .role-siswa {
            background: #d4edda;
            color: #155724;
        }

        @media (max-width: 1200px) {
            .container {
                padding: 30px;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 0;
            }
            
            .container {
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
            
            .filter-form {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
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
                font-size: 1em;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Data Siswa</h1>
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

        <!-- filter section untuk search id -->
        <div class="filter-section">
            <form action="" method="GET" class="filter-form">
                <div class="filter-group">
                    <label>Cari berdasarkan ID</label>
                    <input type="text" name="search_id" placeholder="Masukkan ID siswa" value="<?= isset($_GET['search_id']) ? htmlspecialchars($_GET['search_id']) : '' ?>">
                </div>
                <button type="submit" class="search-btn">Cari</button>
                <a href="data-siswa.php" class="reset-btn">↻ Reset</a>
            </form>
        </div>

        <div class="card">
            <div class="table-title">
                <h2>Daftar Siswa</h2>
                <a href="tambah-data-siswa.php" class="btn-tambah">+ Tambah Siswa</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Kelas</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- cek ada data ga -->
                    <?php if (mysqli_num_rows($query) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['nis']) ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['username']) ?></td>
                            <td><?= htmlspecialchars($row['kelas']) ?></td>
                            <td>
                                <span class="role-badge <?= $row['role'] == 'admin' ? 'role-admin' : 'role-siswa' ?>">
                                    <?= strtoupper($row['role']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="action-buttons">
                                    <a href="edit-data-siswa.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
                                    <a href="?hapus=<?= $row['id'] ?>" class="btn btn-hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus siswa ini?')">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="no-data">Tidak ada data siswa</td>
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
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
$error = '';

//ambil id dari url
if(!isset($_GET['id'])){
    header("Location: data-aspirasi.php");
    exit();
}

$id = $_GET['id'];

//ambil data aspirasi
$query = mysqli_query($koneksi, "SELECT * FROM `input aspirasi` WHERE id_pelaporan='$id' AND nis='$nis_login'");

$data = mysqli_fetch_assoc($query);

//jika data tidak ditemukan
if(!$data){
    echo "<script>alert('Data tidak ditemukan');window.location='data-aspirasi.php';</script>";
    exit();
}

//proteksi tambahan: Jika status sudah bukan 'menunggu', tendang balik
if ($data['status'] !== 'menunggu') {
    echo "<script>alert('Maaf, data yang sudah diproses tidak bisa diedit'); window.location='data-aspirasi.php';</script>";
    exit();
}

//proses edit data
if(isset($_POST['update'])){
    $id_kategori = $_POST['id_kategori'];
    $lokasi = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

    $update = mysqli_query($koneksi, "UPDATE `input aspirasi` SET id_kategori='$id_kategori',
        lokasi ='$lokasi',
        keterangan ='$keterangan'
        WHERE id_pelaporan='$id'");
       
    if($update){
        echo "<script>alert('Perubahan berhasil disimpan'); window.location='detail-aspirasi.php?id=$id';</script>";
    } else {
        $error = "Gagal menyimpan perubahan: ".mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 0;
            margin: 0;
            background: #b397ff;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        .container {
            width: 100%;
            max-width: 850px;
            margin: 0 auto;
            background: #f8f0fc;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            position: relative;
        }

        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 35px;
            font-size: 2.2em;
            position: relative;
            padding-bottom: 10px;
            margin-top: 10px;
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
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-size: 1em;
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }

        .back-btn:hover {
            background: #a584ff;
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #555;
            font-size: 1.1em;
        }

        input, textarea, select {
            width: 100%;
            padding: 14px;
            margin-bottom: 20px;
            border: 2px solid #ddd;
            border-radius: 10px;
            box-sizing: border-box;
            font-size: 1em;
            transition: all 0.3s ease;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #b397ff;
            box-shadow: 0 0 0 3px rgba(179, 151, 255, 0.2);
        }

        input:hover, textarea:hover, select:hover {
            border-color: #cdbaff;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23555' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 15px;
        }

        button {
            background: #b397ff;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            width: 100%;
            font-size: 1.1em;
            font-weight: bold;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(179, 151, 255, 0.4);
        }

        button:hover {
            background: #9e7bff;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(179, 151, 255, 0.6);
        }

        .btn-primary {
            background: #42ff58;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            flex: 1;
            transition: all 0.3s ease;
            font-size: 1.1em;
        }

        .btn-primary:hover {
            background: #2bc93d;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(179, 151, 255, 0.6);
        }

        .btn-secondary {
            background: #ff4848;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            text-align: center;
            flex: 1;
            transition: all 0.3s ease;
            font-size: 1.1em;
        }

        .btn-secondary:hover {
            background: #ff2121;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 68, 68, 0.6);
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .alert {
            padding: 15px 20px;
            margin-bottom: 25px;
            border-radius: 10px;
            font-size: 1.1em;
            text-align: center;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .success {
            background: #d4edda;
            color: #155724;
            border: 2px solid #c3e6cb;
        }

        .error, .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 2px solid #f5c6cb;
        }

        ::placeholder {
            color: #aaa;
            font-style: italic;
        }

        @media (max-width: 768px) {
            body {
                padding: 15px;
                align-items: flex-start;
            }
            
            .container {
                padding: 45px 20px 30px 20px;
                margin-top: 10px;
            }
            
            h1 {
                font-size: 1.8em;
                margin-top: 15px;
                margin-bottom: 30px;
            }
            
            .back-btn {
                padding: 8px 16px;
                font-size: 0.9em;
                margin-bottom: 15px;
            }
            
            label {
                font-size: 1em;
            }
            
            input, textarea, select {
                padding: 12px;
                margin-bottom: 15px;
                font-size: 0.95em;
            }
            
            button {
                padding: 12px;
                font-size: 1em;
            }
            
            .alert {
                padding: 12px 15px;
                font-size: 1em;
            }

            .form-actions {
                flex-direction: column;
                gap: 10px;
            }
        }
    </style>

</head>
<body>
    <div class="container">
        <a href="detail-aspirasi.php?id=<?= $id ?>" class="back-btn">← Kembali</a>
        <h1>Edit Data Aspirasi</h1>

        <?php if($error): ?>
            <div class="alert error"><?= $error ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <label for="id_kategori">Kategori</label>
            <select name="id_kategori" id="id_kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <option value="1" <?= $data['id_kategori'] == 1 ? 'selected' : '' ?>>Sarana Kelas</option>
                <option value="2" <?= $data['id_kategori'] == 2 ? 'selected' : '' ?>>Sarana Kejuruan</option>
                <option value="3" <?= $data['id_kategori'] == 3 ? 'selected' : '' ?>>Sarana Eskul</option>
                <option value="4" <?= $data['id_kategori'] == 4 ? 'selected' : '' ?>>Lingkungan</option>
            </select>

            <label for="lokasi">Lokasi :</label>
            <input type="text" name="lokasi" id="lokasi" value="<?= htmlspecialchars($data['lokasi']) ?>" required>

            <label for="keterangan">Keterangan :</label>
            <textarea name="keterangan" id="keterangan" required><?= htmlspecialchars($data['keterangan']) ?></textarea>

            <div class="form-actions">
                <a href="detail-aspirasi.php?id=<?= $id ?>" class="btn-secondary">Batal</a>
                <button type="submit" name="update" class="btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</body>
</html>
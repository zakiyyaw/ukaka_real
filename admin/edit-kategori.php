<?php
session_start();
include "../config/koneksi-database.php";
include "../config/auth.php";

//pastikan yang masuk admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: ../login.php?pesan=Anda tidak memiliki akses");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: data-kategori.php");
    exit();
}

$id = $_GET['id'];
$error = '';

//ambil data kategori
$query = mysqli_query($koneksi, "SELECT * FROM kategori WHERE id_kategori='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='data-kategori.php';</script>";
    exit();
}

//proses update
if (isset($_POST['update'])) {
    $ket_kategori = mysqli_real_escape_string($koneksi, $_POST['ket_kategori']);
    
    $update = mysqli_query($koneksi, "UPDATE kategori SET ket_kategori='$ket_kategori' WHERE id_kategori='$id'");
    
    if ($update) {
        echo "<script>
            alert('Kategori berhasil diupdate!');
            window.location='data-kategori.php';
        </script>";
    } else {
        $error = "Gagal mengupdate kategori: " . mysqli_error($koneksi);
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

        .form-group {
            margin-bottom: 20px;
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

        .btn-submit {
            flex: 1;
            background: #42ff58;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            width: 100%;
            font-size: 1.1em;
            font-weight: bold;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(167, 255, 151, 0.4);
        }

        .btn-submit:hover {
            background: #2bc93d;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(151, 255, 154, 0.6);
        }

        .btn-cancel {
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

        .btn-cancel:hover {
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

        .error {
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
                top: 12px;
                left: 12px;
                padding: 8px 16px;
                font-size: 0.9em;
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
        <a href="data-kategori.php" class="back-btn">← Kembali</a>
        <h1>Edit Kategori</h1>

        <?php if ($error): ?>
            <div class="alert error"><?= $error ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <label>Nama Kategori :</label>
            <input type="text" name="ket_kategori" value="<?= htmlspecialchars($data['ket_kategori']) ?>" required>

            <div class="form-actions">
                <a href="data-kategori.php" class="btn-cancel">Batal</a>
                <button type="submit" name="update" class="btn-submit">Kirim</button>
            </div>
        </form>
    </div>
</body>
</html>
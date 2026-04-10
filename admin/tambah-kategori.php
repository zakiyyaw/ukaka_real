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

if (isset($_POST['simpan'])) {
    $ket_kategori = mysqli_real_escape_string($koneksi, $_POST['ket_kategori']);
    
    $query = mysqli_query($koneksi, "INSERT INTO kategori (ket_kategori) VALUES ('$ket_kategori')");
    
    if ($query) {
        echo "<script>
            alert('Kategori berhasil ditambahkan!');
            window.location='data-kategori.php';
        </script>";
    } else {
        $error = "Gagal menambahkan kategori: " . mysqli_error($koneksi);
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

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }

        .btn-simpan {
            background: #42ff58;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            flex: 1;
            font-size: 1.1em;
            font-weight: bold;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(156, 255, 151, 0.4);
        }

        .btn-simpan:hover {
            background: #2bc93d;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(175, 255, 151, 0.6);
        }

        .btn-batal {
            background: #dc3545;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            flex: 1;
            font-size: 1.1em;
            font-weight: bold;
            transition: all 0.3s ease;
            text-decoration: none;
            text-align: center;
            display: inline-block;
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
        }

        .btn-batal:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(220, 53, 69, 0.5);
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
            
            .btn-simpan, .btn-batal {
                padding: 12px;
                font-size: 1em;
            }
            
            .alert {
                padding: 12px 15px;
                font-size: 1em;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="data-kategori.php" class="back-btn">← Kembali</a>
        <h1>Tambah Kategori</h1>

        <?php if ($error): ?>
            <div class="alert error"><?= $error ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <label>Nama Kategori :</label>
            <input type="text" name="ket_kategori" placeholder="Contoh: Sarana Kelas, Lingkungan, dll" required>

            <div class="button-group">
                <a href="data-kategori.php" class="btn-batal">Batal</a>
                <button type="submit" name="simpan" class="btn-simpan">Simpan</button>
            </div>
        </form>
    </div>
</body>
</html>
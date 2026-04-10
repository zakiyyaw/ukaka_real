<?php
        session_start(); 
        include '../config/koneksi-database.php';
        include '../config/auth.php';

        //pastikan yang masuk siswa
        if ($_SESSION['role'] !== 'siswa') {
            header("Location: ../login.php?pesan=Anda tidak memiliki akses");
            exit();
        }

        $nis_login = $_SESSION['nis'];

        if(isset($_POST['simpan'])){
            $id_kategori = $_POST['id_kategori'];
            $lokasi = mysqli_real_escape_string($koneksi, $_POST['lokasi']);
            $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);

            // HAPUS query nomor urut, langsung insert biasa
            $query = mysqli_query($koneksi, "INSERT INTO `input aspirasi`(`nis`, `id_kategori`, `lokasi`, `keterangan`, `status`, `feedback`) VALUES ('$nis_login', '$id_kategori','$lokasi','$keterangan', 'menunggu', '')");

            if($query){
                //ambil id yang baru diinsert
                $id_baru = mysqli_insert_id($koneksi);
                echo "<script>alert('Berhasil mengirim aspirasi');window.location='detail-aspirasi.php?id=$id_baru';</script>";
                exit();
            } else {
                echo '<div class="alert error">Gagal mengirim aspirasi: ' . mysqli_error($koneksi) . '</div>';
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
        background: #b397ff;
        min-height: 100vh;
        margin: 0;
        padding: 20px;
        display: flex;
        justify-content: center;
        align-items: center;
        box-sizing: border-box;
    }

        .container {
            width: 100%;
            max-width: 850px;
            margin: 0 auto;
            background: #f8f0fc;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            position: relative;
        }

        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 40px;
            font-size: 2.2em;
            position: relative;
            padding-bottom: 15px;
        }

        h1:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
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
            font-size: 0.95em;
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }

        .back-btn:hover {
            background: #a584ff;
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 600;
            font-size: 1.05em;
        }

        input, textarea, select {
            width: 100%;
            padding: 14px;
            margin-bottom: 5px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            box-sizing: border-box;
            font-size: 1em;
            transition: all 0.3s ease;
            background: white;
        }

        input:focus, textarea:focus, select:focus {
            outline: none;
            border-color: #b397ff;
            box-shadow: 0 0 0 4px rgba(179, 151, 255, 0.15);
        }

        input:hover, textarea:hover, select:hover {
            border-color: #cdbaff;
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23555' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 15px;
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .btn-simpan {
            background: #42ff58;
            color: white;
            padding: 14px 25px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            flex: 1;
            font-size: 1em;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-simpan:hover {
            background: #2bc93d;
            transform: translateY(-2px);
        }

        .btn-batal {
            background: #dc3545;
            color: white;
            padding: 14px 25px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            flex: 1;
            font-size: 1em;
            font-weight: bold;
            transition: all 0.3s ease;
            text-decoration: none;
            text-align: center;
            display: inline-block;
        }

        .btn-batal:hover {
            background: #c82333;
            transform: translateY(-2px);
        }

        .btn-simpan:active, .btn-batal:active {
            opacity: 0.9;
        }

        /* Efek ripple untuk button */
        .alert {
            padding: 15px 20px;
            margin-bottom: 25px;
            border-radius: 12px;
            font-size: 1.05em;
            font-weight: 500;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .success {
            background: #d4edda;
            color: #155724;
            border: none;
            border-left: 5px solid #28a745;
            box-shadow: 0 3px 10px rgba(40, 167, 69, 0.1);
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            border: none;
            border-left: 5px solid #dc3545;
            box-shadow: 0 3px 10px rgba(220, 53, 69, 0.1);
        }

        /* styling untuk placeholder */
        ::placeholder {
            color: #aaa;
            font-style: italic;
            opacity: 0.8;
        }

        /* styling untuk input readonly */
        input[readonly] {
            background: #f8f9fa;
            cursor: not-allowed;
            border-color: #ddd;
            color: #666;
        }

        /* responsive design */
        @media (max-width: 768px) {
            body {
                padding: 15px;
                align-items: flex-start;
            }
            
            .container {
                padding: 45px 20px 30px 20px;
                margin: 20px 0;
            }
            
            h1 {
                font-size: 1.8em;
                margin-top: 15px;
                margin-bottom: 30px;
            }
            
            h1:after {
                width: 60px;
                height: 3px;
            }
            
            .back-btn {
                top: 15px;
                left: 15px;
                padding: 8px 16px;
                font-size: 0.9em;
            }
            
            label {
                font-size: 1em;
            }
            
            input, textarea, select {
                padding: 12px;
                font-size: 0.95em;
            }
            
            .btn-simpan, .btn-batal {
                padding: 12px 20px;
                font-size: 0.95em;
            }
        }

        /* untuk layar yang lebih besar */
        @media (min-width: 1200px) {
            .container {
                max-width: 850px;
                padding: 40px;
            }
            
            h1 {
                font-size: 2.2em;
                margin-bottom: 35px;
            }
            
            label {
                font-size: 1.1em;
                margin-bottom: 8px;
            }
            
            input, textarea, select {
                padding: 14px;
                font-size: 1em;
            }
            
            .btn-simpan, .btn-batal {
                padding: 14px 25px;
                font-size: 1em;
            }
        }

        /* animasi loading untuk button */
        button.loading {
            position: relative;
            color: transparent;
            pointer-events: none;
        }

        button.loading:before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            margin-top: -10px;
            margin-left: -10px;
            border: 3px solid white;
            border-top-color: transparent;
            border-radius: 50%;
            animation: spinner 0.8s linear infinite;
        }

        @keyframes spinner {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="halaman-siswa.php" class="back-btn">← Kembali</a>
        <h1>Buat Aspirasi</h1>

        
        <form action="" method="POST">
            <div>
                <label for="nis">Nis</label>
                <input type="text" id="nis" name="nis" value="<?= isset($_SESSION['nis']) ? $_SESSION['nis'] : '' ?>" required>
            </div>

            <div>
                <label for="id_kategori">Kategori</label>
                <select name="id_kategori" id="id_kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php
                    //ngambil semua kategori
                    $query_kategori = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY id_kategori ASC");
                    while ($kat = mysqli_fetch_assoc($query_kategori)) {
                        echo '<option value="' . $kat['id_kategori'] . '">' . htmlspecialchars($kat['ket_kategori']) . '</option>';
                    }
                    ?>
                </select>
            </div>


            <div>
                <label for="lokasi">Lokasi</label>
                <input type="text" id="lokasi" name="lokasi" required>
            </div>

            <div>
                <label for="keterangan">Keterangan</label>
                <textarea name="keterangan" id="keterangan" rows="5" required></textarea>
            </div>
            
            <div class="button-group">
                <a href="halaman-siswa.php" class="btn-batal">Batal</a>
                <button type="submit" name="simpan" class="btn-simpan">Kirim</button>
            </div>
        </form>
    </div>
</body>
</html>
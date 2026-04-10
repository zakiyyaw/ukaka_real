<?php
        session_start();
        include "../config/koneksi-database.php";
        include "../config/auth.php";

        //proses ganti password
        if(isset($_POST['ganti'])){
        $id_user = $_SESSION['id_user'];
        $password_lama = $_POST['password_lama'];
        $password_baru = $_POST['password_baru'];
        $konfirmasi = $_POST['konfirmasi_password_baru'];

        //ambil password lama dari database berdasarkan id user
        $query = mysqli_query($koneksi, "SELECT password FROM siswa WHERE id = '$id_user'");
        $data = mysqli_fetch_assoc($query);

        //cek apakah password lama benar
        if($password_lama == $data['password']){
            //cek apakah password baru dan konfirmasi cocok
            if($password_baru === $konfirmasi){
                //update ke database
                $update = mysqli_query($koneksi, "UPDATE siswa SET password = '$password_baru' WHERE id = '$id_user'");

                if($update){
                    echo "<script>alert('Berhasil mengubah password, silahkan login ulang untuk mencobanya');window.location='../login.php';</script>";
                    } else {
                        echo "<script>alert('Gagal mengubah password'); window.history.back();</script>";
                    }
                } else {
                    echo '<div class="alert error"> Konfirmasi password baru tidak cocok</div>';
                }
            } else {
                echo '<div class="alert error"> Password lama anda salah</div>';
            }
        }
        ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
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
            margin-top: 10px; /* tambahan margin atas karena ada back button */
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
            position: absolute;
            top: 20px;
            left: 20px;
            background: #cdbaff;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-size: 1em;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            z-index: 10;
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

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .btn-simpan {
            background: #42ff58;
            color: white;
            padding: 16px 20px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            flex: 1;
            font-size: 1.2em;
            font-weight: bold;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(179, 151, 255, 0.4);
        }

        .btn-simpan:hover {
            background: #2bc93d;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(179, 151, 255, 0.6);
        }

        .btn-batal {
            background: #dc3545;
            color: white;
            padding: 16px 20px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            flex: 1;
            font-size: 1.2em;
            font-weight: bold;
            letter-spacing: 1px;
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

        .password-wrapper {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 45%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #888;
            font-size: 1.3em;
        }

        .toggle-password:hover {
            color: #b397ff;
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

        /* Styling untuk placeholder */
        ::placeholder {
            color: #aaa;
            font-style: italic;
        }

        /* Responsive design */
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
        }

        /* Untuk layar yang lebih besar */
        @media (min-width: 1200px) {
            .container {
                max-width: 800px;
                padding: 45px;
            }
            
            h1 {
                font-size: 2.4em;
                margin-bottom: 40px;
            }
            
            .back-btn {
                padding: 12px 25px;
                font-size: 1.1em;
            }
            
            label {
                font-size: 1.2em;
            }
            
            input, textarea, select {
                padding: 16px;
                font-size: 1.1em;
            }
            
            .btn-simpan, .btn-batal {
                padding: 16px;
                font-size: 1.2em;
            }
        }
    </style>
</head>
<body>
    <div class = "container">
        <h1> Ganti Password </h1>
        <a href="halaman-siswa.php" class="back-btn">← Kembali</a>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert error"><?= htmlspecialchars($_GET['error'])?></div>
        <?php endif; ?>
    
        <form action="" method="POST">
            <label>Password Lama</label>
            <input type="password" name="password_lama" required>

            <label>Password Baru</label>
            <div class="password-wrapper">
                <input type="password" name="password_baru" id="password_baru" required>
                <i class="bi bi-eye-slash toggle-password" onclick="togglePassword('password_baru', this)"></i>
            </div>

            <label>Konfirmasi Password Baru</label>
            <div class="password-wrapper">
                <input type="password" name="konfirmasi_password_baru" id="konfirmasi_password_baru" required>
                <i class="bi bi-eye-slash toggle-password" onclick="togglePassword('konfirmasi_password_baru', this)"></i>
            </div>

            <div class="button-group">
                <a href="halaman-siswa.php" class="btn-batal">Batal</a>
                <button type="submit" name="ganti" class="btn-simpan">Simpan Password Baru</button>
            </div>
        </form>
    </div>

    <script>
    function togglePassword(id, icon) {
        const input = document.getElementById(id);
        
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("bi-eye-slash");
            icon.classList.add("bi-eye");
        } else {
            input.type = "password";
            icon.classList.remove("bi-eye");
            icon.classList.add("bi-eye-slash");
        }
    }
</script>
</body>
</html>
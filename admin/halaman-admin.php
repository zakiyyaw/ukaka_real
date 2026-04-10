<?php
    session_start();
    include "../config/koneksi-database.php";
    include "../config/auth.php";

    //pastikan yang masuk admin
    if($_SESSION['role']!== 'admin'){
        header("Location: ../login.php?pesan=Anda tidak memiliki akses");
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
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        body {
            background: #b397ff;
            min-height: 100vh;
            padding: 40px;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Top Bar */
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 4px solid #b397ff;
            border-radius: 30px;
            padding: 25px 40px;
            margin-bottom: 40px;
            background: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .welcome-text {
            font-size: 2.5em;
            font-weight: bold;
            background: #b397ff;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .akun {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .user-info {
            background: #b397ff;
            padding: 15px 30px;
            border-radius: 50px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 5px;
            min-width: 250px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }

        .nama {
            font-size: 1.3em;
            font-weight: bold;
            color: white;
            letter-spacing: 0.5px;
        }

        .kelas {
            font-size: 1.1em;
            font-weight: bold;
            color: rgba(255,255,255,0.9);
            background: rgba(255,255,255,0.2);
            padding: 4px 15px;
            border-radius: 25px;
            display: inline-block;
        }

        .logout-btn {
            background: #dc3545;
            color: white;
            padding: 15px 32px;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-weight: bold;
            font-size: 1.2em;
            border: 3px solid #fff;
            box-shadow: 0 8px 20px rgba(220, 53, 69, 0.3);
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logout-btn:hover {
            background: #c82333;
            transform: scale(1.05);
            box-shadow: 0 12px 25px rgba(220, 53, 69, 0.4);
        }

        /* Menu Box */
        .menu-box {
            border: 4px solid #b397ff;
            border-radius: 35px;
            padding: 45px;
            background: white;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
        }

        .menu-item {
            border: 4px solid #b397ff;
            border-radius: 25px;
            padding: 45px 25px;
            text-align: center;
            font-weight: bold;
            font-size: 1.6em;
            cursor: pointer;
            transition: all 0.4s;
            background: #b397ff;
            color: white;
            box-shadow: 0 10px 25px rgba(0,0,0,0.25);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1.5;
            min-height: 180px;
        }

        .menu-item:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 35px rgba(0,0,0,0.35);
            border-color: #956fff;
        }

        /* Welcome Message */
        .welcome-message {
            text-align: center;
            margin-bottom: 30px;
        }

        .welcome-message h1 {
            font-size: 2.5em;
            color: white;
            text-shadow: 3px 3px 6px rgba(0,0,0,0.3);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .menu-grid {
                gap: 25px;
            }
            
            .menu-item {
                font-size: 1.4em;
                min-height: 160px;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 20px;
            }

            .container {
                max-width: 100%;
            }

            .top-bar {
                flex-direction: column;
                gap: 20px;
                padding: 25px;
                border-width: 3px;
            }

            .welcome-text {
                font-size: 2em;
            }

            .akun {
                flex-direction: column;
                width: 100%;
                gap: 15px;
            }

            .user-info {
                width: 100%;
                align-items: center;
                text-align: center;
                min-width: auto;
                padding: 12px 20px;
            }
            
            .nama {
                font-size: 1.2em;
            }
            
            .kelas {
                font-size: 1em;
            }
            
            .logout-btn {
                width: 100%;
                justify-content: center;
                padding: 12px 25px;
                font-size: 1.1em;
            }

            .menu-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .menu-item {
                padding: 35px 20px;
                font-size: 1.3em;
                min-height: 140px;
                border-width: 3px;
            }

            .menu-box {
                padding: 30px;
                border-width: 3px;
            }
            
            .welcome-message h1 {
                font-size: 2em;
            }
        }

        /* Untuk layar yang lebih besar */
        @media (min-width: 1400px) {
            .container {
                max-width: 1600px;
            }
            
            .top-bar {
                padding: 30px 45px;
            }
            
            .welcome-text {
                font-size: 3em;
            }
            
            .user-info {
                padding: 18px 35px;
                min-width: 280px;
            }
            
            .nama {
                font-size: 1.5em;
            }
            
            .kelas {
                font-size: 1.2em;
            }
            
            .logout-btn {
                padding: 18px 38px;
                font-size: 1.4em;
            }
            
            .menu-box {
                padding: 50px;
            }
            
            .menu-grid {
                gap: 35px;
            }
            
            .menu-item {
                padding: 55px 30px;
                font-size: 1.8em;
                min-height: 200px;
                border-width: 5px;
            }
        }

        /* Animasi */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .top-bar, .menu-box {
            animation: fadeIn 0.8s ease-out;
        }

        .menu-item {
            position: relative;
            overflow: hidden;
        }

        .menu-item::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(255,255,255,0.15) 0%, rgba(255,255,255,0) 100%);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .menu-item:hover::after {
            opacity: 1;
        }
    </style>
</head>
<body>    
    <div class="container">
        <div class="top-bar">
            <span class="welcome-text">Selamat Datang</span>
            <div class="akun">
                <div class="user-info">
                    <span class="nama">
                        <?= htmlspecialchars($_SESSION['nama']) ?><br>
                    </span>
                    <span class="kelas">
                        <?= htmlspecialchars($_SESSION['kelas']) ?>
                    </span>
                </div>
                <button class="logout-btn" onclick="window.location.href='../logout.php'">Logout</button>
            </div>
        </div>

        <div class="menu-box">
            <div class="menu-grid">
                <div class="menu-item" onclick="window.location.href='data-aspirasi-siswa.php'">DATA ASPIRASI SISWA</div>
                <div class="menu-item" onclick="window.location.href='data-kategori.php'">DATA KATEGORI</div>
                <div class="menu-item" onclick="window.location.href='data-siswa.php'">DATA SISWA</div>
                <div class="menu-item" onclick="window.location.href='histori.php'">HISTORI ASPIRASI</div>
            </div>
        </div>
    </div>
</body>
</html>
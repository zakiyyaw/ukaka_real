<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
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
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            background: #f8f0fc;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px;
            width: 100%;
            max-width: 400px;
            margin: 20px;
            border: 3px solid #d0bfff;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 2em;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: bold;
            font-size: 1.1em;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1em;
            transition: border-color 0.3s;
        }

        input:focus {
            outline: none;
            border-color: #4a90e2;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: #b397ff;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.2em;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
            border: 2px solid #a17fff;
            letter-spacing: 2px;
            margin-top: 10px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }

        .alert {
            background: #f8d7da;
            border: 2px solid #f5c6cb;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: bold;
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: #666;
            text-decoration: none;
            font-size: 0.9em;
        }

        .back-link a:hover {
            color: #4a90e2;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>LOGIN</h1>
        <?php
        //mulai session untuk melihat siapa saja yang login
        session_start();
        include 'config/koneksi-database.php'; 

        //tampikan pesan jika ada
        if (isset($_GET['pesan']) && $_GET['pesan'] != ''):
        ?>
        <div class="alert">
            <?= htmlspecialchars($_GET['pesan'])?>
        </div>
        <?php endif; ?>
        
        <?php
        if(isset($_POST['login'])){
            $username = $_POST['username'];
            $password = $_POST['password'];

            //ambil data user dari tabel siswa berdasarkan username
            $query = mysqli_query($koneksi, "SELECT * FROM siswa WHERE username='$username' AND password='$password'");

            //cek apakah data ditemukan
            $cek = mysqli_num_rows($query);

            if($cek > 0){
                //jika ditemukan, maka ambil data user
                $data = mysqli_fetch_assoc($query);

                //simpan informasi user ke dalam session
                $_SESSION['id_user'] = $data['id'];
                $_SESSION['nama'] = $data['nama'];
                $_SESSION['role'] = $data['role']; //admin atau siswa
                $_SESSION['nis'] = $data['nis']; // penting untuk histori pengaduan
                $_SESSION['kelas'] = $data['kelas'];

                if ($data['role'] == 'admin'){
                    header("Location: admin/halaman-admin.php");
                    exit();
                } else if ($data['role'] == 'siswa'){
                    header("Location: users/halaman-siswa.php");
                    exit();
                } else {
                    //jika salah, arahkan ke halaman login
                    header("Location: login.php?pesan= Username atau Password salah");
                    exit();
                } 
            } else {
                    echo "<script>alert('Username atau Password salah');window.location='login.php';</script>";
                }
        }
        ?>

        <form action="" method="POST">
            <div class="form-group">
                <div>
                    <label for="username">Username</label><br/>
                    <input type="text" id="username" name="username" placeholder="Masukkan username" required>
                </div>
            </div>

            <div class="form-group">
                <div>
                    <label for="password">Password</label></br>
                    <div style="position: relative;">
                        <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                        
                        <i class="bi bi-eye-slash"
                        id="togglePassword"
                        style="position:absolute; right:12px; top:50%; transform:translateY(-50%); cursor:pointer; font-size:18px; color:#555;">
                        </i>
                    </div>
                    
                </div>
            </div>

                <button type="submit" name="login" class="btn-login">Login</button>
        </form>

            <div class="back-link">
                <a href="halaman-awal.php"> Kembali ke halaman awal </a>
            </div>
    </div>

    <script>
    const togglePassword = document.getElementById("togglePassword");
    const password = document.getElementById("password");

    togglePassword.addEventListener("click", function () {
        // Toggle type
        const type = password.getAttribute("type") === "password" ? "text" : "password";
        password.setAttribute("type", type);

        // Toggle icon
        this.classList.toggle("bi-eye");
        this.classList.toggle("bi-eye-slash");
    });
</script>
</body>
</html>
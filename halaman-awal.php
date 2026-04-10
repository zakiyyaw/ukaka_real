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
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: #f8f0fc;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 50px;
            max-width: 800px;
            margin: 20px;
            text-align: center;
            border: 3px solid #b397ff;
        }

        h1 {
            color: #b397ff;
            font-size: 2.5em;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        h2 {
            color: #b397ff;
            font-size: 1.8em;
            margin-bottom: 40px;
            line-height: 1.4;
            border-bottom: 3px solid #f0f0f0;
            padding-bottom: 20px;
        }

        .btn-login {
            background: #b397ff;
            color: white;
            border: none;
            padding: 15px 60px;
            font-size: 1.5em;
            border-radius: 50px;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
            border: 2px solid #a686ff;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>SELAMAT DATANG</h1>
        <h2>DI APLIKASI PENGADUAN SARANA DAN PRASARANA SMKS TI MUHAMMADIYAH CIKAMPEK</h2>
        
        <button class="btn-login" onclick="window.location.href='login.php'">Login</button>
    </div>
</body>
</html>
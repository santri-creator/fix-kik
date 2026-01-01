<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Santri - PP. Kunuuzul Imam Kauman</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #1e524e; /* Hijau Tua Pesantren */
            --secondary-color: #2a9d8f;
            --accent-color: #e76f51; /* Oranye Tombol */
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .login-container {
            background: white;
            width: 100%;
            max-width: 400px;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            text-align: center;
        }

        .logo-pondok {
            width: 120px; /* Ukuran Logo */
            margin-bottom: 20px;
        }

        .login-container h2 {
            margin: 0;
            color: var(--primary-color);
            font-weight: 600;
        }

        .login-container p {
            color: #666;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-group {
            text-align: left;
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #444;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px 12px 40px; /* Space untuk icon */
            border: 2px solid #eee;
            border-radius: 10px;
            box-sizing: border-box;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: var(--secondary-color);
            outline: none;
        }

        .form-group i {
            position: absolute;
            left: 15px;
            top: 41px;
            color: #888;
        }

        .btn-login {
            width: 100%;
            padding: 13px;
            background-color: var(--accent-color);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(231, 111, 81, 0.3);
        }

        .btn-login:hover {
            background-color: #d65d40;
            transform: translateY(-2px);
        }

        .error-box {
            background: #ffe5e5;
            color: #cc0000;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            border: 1px solid #ffcccc;
        }

        .footer-text {
            margin-top: 25px;
            font-size: 12px;
            color: #888;
        }
    </style>
</head>
<body>

<div class="login-container">
    <img src="{{ asset('logo_pesantren.png') }}" alt="Logo Pondok" class="logo-pondok">
    
    <h2>Login Santri</h2>
    <p>PP. Kunuuzul Imam Kauman</p>

    @if(session('error'))
        <div class="error-box">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    <form action="{{ url('/proses-login') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>NIS Santri</label>
            <i class="fas fa-user"></i>
            <input type="text" name="nis" placeholder="Masukkan NIS Anda" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <i class="fas fa-lock"></i>
            <input type="password" name="password" placeholder="Masukkan Password" required>
        </div>

        <button type="submit" class="btn-login">
            <i class="fas fa-sign-in-alt"></i> MASUK SISTEM
        </button>
    </form>

    <div class="footer-text">
        Lupa password? Silakan hubungi <b>Bagian Kesantrian</b>
    </div>
</div>

</body>
</html>
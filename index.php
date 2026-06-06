<?php
session_start();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Rental Mobil</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', 'Segoe UI', sans-serif;
        }
        body {
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-card {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            border-radius: 32px;
            padding: 2.5rem 2rem;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 25px 45px rgba(0,0,0,0.2);
            transition: 0.3s;
            text-align: center;
        }
        .login-card h2 {
            color: #0f2027;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        .login-card p {
            color: #5a6e7a;
            margin-bottom: 2rem;
            font-size: 0.9rem;
        }
        .input-group {
            text-align: left;
            margin-bottom: 1.5rem;
        }
        .input-group label {
            font-weight: 500;
            color: #1e2f3a;
            display: block;
            margin-bottom: 6px;
        }
        .input-group input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #cbd5e1;
            border-radius: 24px;
            font-size: 1rem;
            transition: 0.2s;
            background: #f9fafb;
        }
        .input-group input:focus {
            outline: none;
            border-color: #2c5364;
            box-shadow: 0 0 0 3px rgba(44,83,100,0.2);
            background: white;
        }
        button {
            background: #1e3c72;
            color: white;
            border: none;
            padding: 12px 20px;
            width: 100%;
            border-radius: 30px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }
        button:hover {
            background: #2a5298;
            transform: translateY(-2px);
        }
        .error-msg {
            background: #fee2e2;
            color: #b91c1c;
            padding: 10px;
            border-radius: 28px;
            margin-bottom: 1rem;
            font-size: 0.85rem;
        }
        .footer-note {
            margin-top: 1.5rem;
            font-size: 0.75rem;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <h2>🔐 Login Rental Mobil</h2>
        <p>Silakan masuk untuk melanjutkan</p>

        <?php if(isset($_GET['error'])): ?>
            <div class="error-msg">
                ⚠️ Username atau password salah!
            </div>
        <?php endif; ?>

        <form action="proses_login.php" method="POST">
            <div class="input-group">
                <label>👤 Username</label>
                <input type="text" name="username" required autofocus>
            </div>
            <div class="input-group">
                <label>🔒 Password</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit">Login Sekarang</button>
        </form>
        <div class="footer-note">
            Demo: penyewa / password123
        </div>
    </div>
</body>
</html>
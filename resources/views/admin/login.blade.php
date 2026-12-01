
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Makanan Sehat Anak</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #e8f5e9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .login-box {
            background: white;
            width: 90%;
            max-width: 400px;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 5px 20px #0002;
        }
        h2 { text-align: center; color: #2e7d32; }
        p { text-align: center; color: #666; }
        label { display: block; margin-top: 18px; font-weight: bold; }
        input {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }
        button {
            width: 100%;
            padding: 13px;
            margin-top: 25px;
            border: none;
            background: #2e7d32;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }
        .error { color: red; text-align: center; }
        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #2e7d32;
            text-decoration: none;
        }
    </style>
</head>
<body>
<div class="login-box">
    <h2>🥗 Login Admin</h2>
    <p>Makanan Sehat Anak</p>

    @if(session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    @if($errors->any())
        <p class="error">Username dan password wajib diisi.</p>
    @endif

    <form action="/login" method="POST">
        @csrf
        <label>Username</label>
        <input type="text" name="username" placeholder="Masukkan username" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Masukkan password" required>

        <button type="submit">Masuk</button>
    </form>

    <a href="/">Kembali ke Beranda</a>
</div>
</body>
</html>

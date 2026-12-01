
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail {{ $vegetable->name }} - Piring Ceria</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f8e9;
            color: #333;
        }

        header {
            background: #2e7d32;
            color: white;
            text-align: center;
            padding: 25px;
        }

        .container {
            max-width: 750px;
            margin: 35px auto;
            padding: 25px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 3px 12px #00000012;
        }

        .foto-sayuran {
            width: 100%;
            max-height: 350px;
            object-fit: cover;
            border-radius: 12px;
            display: block;
            margin: 0 auto 20px;
        }

        .emoji {
            font-size: 90px;
            text-align: center;
            margin: 20px 0;
        }

        h2 {
            color: #2e7d32;
        }

        .benefit {
            background: #f1f8e9;
            padding: 15px;
            margin: 10px 0;
            border-radius: 10px;
            line-height: 1.5;
        }

        .back {
            display: inline-block;
            background: #2e7d32;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 20px;
        }

        @media(max-width:600px) {
            .container {
                margin: 20px 12px;
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<header>
    <h1>🥗 Piring Ceria</h1>
    <p>Mengenal Manfaat Sayuran Sehat</p>
</header>

<div class="container">

    @if($vegetable->image)
        <img
            src="{{ asset($vegetable->image) }}"
            alt="Foto {{ $vegetable->name }}"
            class="foto-sayuran">
    @else
        <div class="emoji">{{ $vegetable->emoji }}</div>
    @endif

    <h2>{{ $vegetable->name }}</h2>

    <p>{{ $vegetable->summary }}</p>

    <h2>🌱 Manfaat Sayuran</h2>

    <div class="benefit">✅ {{ $vegetable->benefit1 }}</div>
    <div class="benefit">✅ {{ $vegetable->benefit2 }}</div>
    <div class="benefit">✅ {{ $vegetable->benefit3 }}</div>

    <h2>🍽️ Cara Penyajian</h2>

    <p>{{ $vegetable->serving }}</p>

    <a href="/" class="back">← Kembali ke Halaman Utama</a>

</div>

</body>
</html>

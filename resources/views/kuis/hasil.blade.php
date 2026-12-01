<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Kuis - Piring Ceria</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f8f1;
            color: #263b2d;
        }

        .card {
            max-width: 550px;
            margin: 80px auto;
            padding: 35px 25px;
            background: white;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 5px 20px #00000012;
        }

        h1 { color: #176b45; }

        .score {
            font-size: 65px;
            font-weight: bold;
            color: #176b45;
            margin: 20px 0;
        }

        .message {
            font-size: 18px;
            margin-bottom: 25px;
        }

        a {
            display: inline-block;
            background: #176b45;
            color: white;
            padding: 13px 22px;
            border-radius: 9px;
            text-decoration: none;
        }

        a:hover { background: #105536; }
    </style>
</head>

<body>

<div class="card">
    <h1>🎉 Hasil Kuis Piring Ceria</h1>

    <p>Kamu sudah menyelesaikan kuis!</p>

    <div class="score">{{ $nilai }}</div>

    <p><strong>Jawaban benar:</strong> {{ $score }} dari {{ $total }}</p>

    <div class="message">
        @if ($nilai == 100)
            Hebat sekali! Semua jawabanmu benar! 🌟
        @elseif ($nilai >= 60)
            Bagus! Terus belajar tentang sayuran sehat! 🥕
        @else
            Jangan menyerah! Ayo belajar dan coba lagi! 💚
        @endif
    </div>

    <a href="{{ url('/kuis') }}">Main Kuis Lagi</a>
    <br><br>
    <a href="{{ url('/') }}">Kembali ke Beranda</a>
</div>

</body>
</html>
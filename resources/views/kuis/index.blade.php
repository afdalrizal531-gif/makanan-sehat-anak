<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuis Anak - Piring Ceria</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f8f1;
            color: #263b2d;
        }

        header {
            background: #176b45;
            color: white;
            padding: 22px;
            text-align: center;
        }

        .container {
            max-width: 850px;
            margin: 30px auto;
            padding: 20px;
        }

        .intro {
            text-align: center;
            margin-bottom: 25px;
        }

        .intro h2 { color: #176b45; }

        .question {
            background: white;
            padding: 22px;
            border-radius: 14px;
            margin-bottom: 20px;
            box-shadow: 0 3px 12px #0000000d;
        }

        .question h3 {
            color: #176b45;
            margin-top: 0;
        }

        .option {
            display: block;
            padding: 12px;
            margin: 9px 0;
            border: 1px solid #dce9df;
            border-radius: 9px;
            cursor: pointer;
        }

        .option:hover {
            background: #eaf6ed;
        }

        .option input {
            margin-right: 10px;
        }

        button {
            background: #176b45;
            color: white;
            border: none;
            padding: 14px 25px;
            border-radius: 9px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover { background: #105536; }

        .back {
            display: inline-block;
            margin-top: 20px;
            color: #176b45;
            text-decoration: none;
        }
    </style>
</head>
<body>

<header>
    <h1>🌱 Piring Ceria</h1>
    <p>Ayo bermain sambil belajar tentang sayuran sehat!</p>
</header>

<div class="container">
    <div class="intro">
        <h2>🥕 Kuis Makanan Sehat</h2>
        <p>Jawab pertanyaan berikut dengan benar, ya!</p>
    </div>

    <form action="{{ url('/kuis') }}" method="POST">
        @csrf

        @foreach ($quizzes as $index => $quiz)
            <div class="question">
                <h3>Pertanyaan {{ $index + 1 }}</h3>
                <p>{{ $quiz->question }}</p>

                @foreach (['a', 'b', 'c', 'd'] as $option)
                    <label class="option">
                        <input
                            type="radio"
                            name="answers[{{ $quiz->id }}]"
                            value="{{ $option }}"
                            required
                        >
                        {{ strtoupper($option) }}.
                        {{ $quiz->{'option_' . $option} }}
                    </label>
                @endforeach
            </div>
        @endforeach

        <button type="submit">Periksa Jawaban 🎉</button>
    </form>

    <a class="back" href="{{ url('/') }}">← Kembali ke Beranda</a>
</div>

</body>
</html>
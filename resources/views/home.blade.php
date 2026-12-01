
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Piring Ceria - Makanan Sehat Anak</title>

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Trebuchet MS', Arial, sans-serif;
            background: #f7fff2;
            color: #344536;
        }

        header {
            background: #24864b;
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        nav { display: flex; gap: 18px; flex-wrap: wrap; }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .hero {
            text-align: center;
            padding: 60px 20px;
            background: linear-gradient(135deg, #d8f8bd, #fff2b8);
        }

        .hero-icon { font-size: 60px; margin-bottom: 15px; }

        .hero h1 {
            color: #176b39;
            font-size: 38px;
            margin-bottom: 15px;
        }

        .hero p { line-height: 1.7; }

        .button {
            display: inline-block;
            background: #279653;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            margin-top: 12px;
        }

        .container {
            max-width: 1150px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .heading {
            text-align: center;
            margin-bottom: 25px;
        }

        .heading h2 {
            color: #21834a;
            margin-bottom: 10px;
        }

        .search-box {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            max-width: 650px;
            margin: 0 auto 30px;
        }

        .search-input {
            flex: 1;
            min-width: 200px;
            padding: 13px;
            border: 2px solid #d5e8d2;
            border-radius: 25px;
            font-size: 15px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 22px;
        }

        .card {
            background: white;
            border-radius: 18px;
            padding: 17px;
            text-align: center;
            box-shadow: 0 4px 15px #00000012;
            transition: .2s;
        }

        .card:hover { transform: translateY(-5px); }

        .foto-sayuran, .emoji {
            width: 100%;
            height: 180px;
            border-radius: 14px;
            margin-bottom: 15px;
        }

        .foto-sayuran { object-fit: cover; }

        .emoji {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f0f9e9;
            font-size: 75px;
        }

        .card h3 {
            color: #21834a;
            margin-bottom: 10px;
        }

        .card p {
            color: #657268;
            line-height: 1.6;
            min-height: 45px;
        }

        .quiz {
            margin: 50px auto;
            padding: 35px 20px;
            background: #fff0c5;
            border-radius: 22px;
            text-align: center;
        }

        .quiz h2 { color: #89551c; margin-bottom: 12px; }

        .tips {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 18px;
        }

        .tip {
            background: white;
            padding: 22px;
            border-radius: 15px;
            text-align: center;
            line-height: 1.6;
        }

        .tip span { font-size: 38px; }

        footer {
            background: #176b39;
            color: white;
            text-align: center;
            padding: 25px;
            line-height: 1.8;
        }

        @media(max-width: 600px) {
            header { justify-content: center; }
            .hero h1 { font-size: 29px; }
            nav { justify-content: center; }
        }
    </style>
</head>

<body>

<header>
    <h2>🥗 Piring Ceria</h2>
    <nav>
        <a href="/">🏠 Beranda</a>
        <a href="#daftar-sayuran">🥦 Sayuran</a>
        <a href="/kuis">🎮 Kuis</a>
        <a href="/login">🔐 Admin</a>
    </nav>
</header>

<section class="hero">
    <div class="hero-icon">🥕 🥦 🍅</div>
    <h1>Yuk, Kenali Makanan Sehat!</h1>
    <p>Tubuh kuat dimulai dari piring penuh warna.</p>
    <a href="#daftar-sayuran" class="button">🌱 Mulai Belajar</a>
</section>

<div class="container" id="daftar-sayuran">

    <div class="heading">
        <h2>🌱 Kenali Sayuran Sehat</h2>
        <p>Yuk, belajar mengenal sayuran dan manfaatnya!</p>
    </div>

    <form action="/" method="GET" class="search-box">
        <input
            type="text"
            name="q"
            value="{{ $search ?? '' }}"
            class="search-input"
            placeholder="Cari sayuran, misalnya wortel..."
        >
        <button type="submit" class="button">Cari</button>
        <a href="/" class="button" style="background:#82918a;">Reset</a>
    </form>

    @if($vegetables->isEmpty())
        <div class="card">
            <h3>🥺 Sayuran tidak ditemukan</h3>
            <p>Coba kata pencarian lainnya.</p>
        </div>
    @else
        <div class="grid">
            @foreach($vegetables as $vegetable)
                <div class="card">

                    @if($vegetable->image && file_exists(public_path($vegetable->image)))
                        <img
                            src="{{ asset($vegetable->image) }}"
                            alt="Foto {{ $vegetable->name }}"
                            class="foto-sayuran"
                        >
                    @else
                        <div class="emoji">
                            {{ $vegetable->emoji ?: '🥬' }}
                        </div>
                    @endif

                    <h3>{{ $vegetable->emoji ?: '🥬' }} {{ $vegetable->name }}</h3>
                    <p>{{ $vegetable->summary }}</p>

                    <a href="{{ url('/sayuran/'.$vegetable->id) }}" class="button">
                        Lihat Manfaat →
                    </a>
                </div>
            @endforeach
        </div>
    @endif

</div>

<section class="container quiz">
    <h2>🎮 Ayo Uji Pengetahuanmu!</h2>
    <p>Sudah mengenal sayuran sehat? Yuk, coba kerjakan kuis!</p>
    <a href="/kuis" class="button" style="background:#e58b27;">
        Mulai Kuis Sekarang →
    </a>
</section>

<div class="container">
    <div class="heading">
        <h2>💚 Kebiasaan Sehat Anak</h2>
        <p>Biasakan hidup sehat mulai dari sekarang.</p>
    </div>

    <div class="tips">
        <div class="tip"><span>🥦</span><h3>Makan Sayur</h3><p>Makan sayuran setiap hari.</p></div>
        <div class="tip"><span>💧</span><h3>Minum Air</h3><p>Minum air putih yang cukup.</p></div>
        <div class="tip"><span>🏃</span><h3>Rajin Bergerak</h3><p>Berolahraga agar tubuh bugar.</p></div>
        <div class="tip"><span>😴</span><h3>Tidur Cukup</h3><p>Istirahat agar tubuh segar.</p></div>
    </div>
</div>

<footer>
    <h3>🥗 Piring Ceria - Makanan Sehat Anak</h3>
    <p>Belajar Mengenal Sayuran, Hidup Sehat Sejak Dini.</p>
    <p>© 2026 Piring Ceria</p>
</footer>

</body>
</html>

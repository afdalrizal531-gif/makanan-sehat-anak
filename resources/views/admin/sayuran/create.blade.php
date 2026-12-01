
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Sayuran - Makanan Sehat Anak</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 25px;
            font-family: Arial, sans-serif;
            background: #f1f8e9;
        }
        .container {
            max-width: 700px;
            margin: 20px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px #0002;
        }
        h2 { color: #2e7d32; }
        label {
            display: block;
            margin-top: 17px;
            font-weight: bold;
        }
        input, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-family: Arial, sans-serif;
        }
        textarea { min-height: 85px; resize: vertical; }
        button, .back {
            display: inline-block;
            margin-top: 22px;
            padding: 12px 20px;
            border: none;
            border-radius: 7px;
            background: #2e7d32;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 15px;
        }
        .back { background: #777; margin-left: 8px; }
        .error { color: red; font-size: 14px; }
        .petunjuk { color: #666; font-size: 13px; }
    </style>
</head>
<body>

<div class="container">
    <h2>🥬 Tambah Data Sayuran</h2>
    <p>Masukkan informasi sayuran sehat untuk anak-anak.</p>

    @if($errors->any())
        <div class="error">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/admin/sayuran" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Nama Sayuran</label>
        <input type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: Bayam" required>

        <label>Emoji</label>
        <input type="text" name="emoji" value="{{ old('emoji') }}" placeholder="Contoh: 🥬" required>

        <label>Foto Sayuran</label>
        <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
        <p class="petunjuk">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</p>

        <label>Ringkasan</label>
        <textarea name="summary" required>{{ old('summary') }}</textarea>

        <label>Manfaat 1</label>
        <textarea name="benefit1" required>{{ old('benefit1') }}</textarea>

        <label>Manfaat 2</label>
        <textarea name="benefit2" required>{{ old('benefit2') }}</textarea>

        <label>Manfaat 3</label>
        <textarea name="benefit3" required>{{ old('benefit3') }}</textarea>

        <label>Cara Penyajian</label>
        <textarea name="serving" required>{{ old('serving') }}</textarea>

        <button type="submit">Simpan Sayuran</button>
        <a href="/admin/dashboard" class="back">Kembali</a>
    </form>
</div>

</body>
</html>

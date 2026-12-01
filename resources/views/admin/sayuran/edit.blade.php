
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Sayuran - Piring Ceria</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f7f0;
            padding: 25px;
        }
        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
        }
        h2 { color: #24834b; }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        input, textarea {
            width: 100%;
            padding: 11px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 7px;
            box-sizing: border-box;
        }
        textarea { min-height: 80px; }
        button {
            margin-top: 20px;
            padding: 12px 20px;
            background: #24834b;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
        }
        a { color: #24834b; }
        .foto-lama {
            width: 180px;
            height: 140px;
            object-fit: cover;
            border-radius: 10px;
            margin-top: 10px;
            display: block;
        }
        .petunjuk { color: #666; font-size: 13px; }
        .error { color: red; }
    </style>
</head>
<body>
<div class="container">

    <h2>🥬 Edit Data Sayuran</h2>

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

    <form action="{{ url('/admin/sayuran/'.$vegetable->id) }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label>Nama Sayuran</label>
        <input type="text" name="name"
               value="{{ old('name', $vegetable->name) }}" required>

        <label>Emoji</label>
        <input type="text" name="emoji"
               value="{{ old('emoji', $vegetable->emoji) }}" required>

        <label>Foto Saat Ini</label>

        @if($vegetable->image)
            <img src="{{ asset($vegetable->image) }}"
                 alt="Foto {{ $vegetable->name }}"
                 class="foto-lama">
        @else
            <p>Belum ada foto untuk sayuran ini.</p>
        @endif

        <label>Ganti Foto Sayuran</label>
        <input type="file" name="image"
               accept="image/jpeg,image/png,image/webp">
        <p class="petunjuk">
            Format JPG, PNG, atau WEBP. Maksimal 2 MB.
            Kosongkan jika tidak ingin mengganti foto.
        </p>

        <label>Ringkasan</label>
        <textarea name="summary" required>{{ old('summary', $vegetable->summary) }}</textarea>

        <label>Manfaat 1</label>
        <textarea name="benefit1" required>{{ old('benefit1', $vegetable->benefit1) }}</textarea>

        <label>Manfaat 2</label>
        <textarea name="benefit2" required>{{ old('benefit2', $vegetable->benefit2) }}</textarea>

        <label>Manfaat 3</label>
        <textarea name="benefit3" required>{{ old('benefit3', $vegetable->benefit3) }}</textarea>

        <label>Cara Penyajian</label>
        <textarea name="serving" required>{{ old('serving', $vegetable->serving) }}</textarea>

        <button type="submit">Simpan Perubahan</button>
    </form>

    <p><a href="{{ url('/admin/dashboard') }}">Kembali ke Dashboard</a></p>

</div>
</body>
</html>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - Piring Ceria</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f7f4;
            color: #263b2e;
        }
        .layout { display: flex; min-height: 100vh; }
        .sidebar {
            width: 245px;
            background: #153e2b;
            color: white;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }
        .brand {
            padding: 0 12px 25px;
            border-bottom: 1px solid #456451;
        }
        .brand h2 { margin: 0 0 8px; font-size: 23px; }
        .brand p { color: #b8d4c2; font-size: 12px; }
        .menu-title {
            color: #9fbea9;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            margin: 28px 12px 12px;
        }
        .menu a {
            display: block;
            text-decoration: none;
            color: #dcebe1;
            padding: 13px 14px;
            border-radius: 8px;
            margin-bottom: 7px;
            font-size: 14px;
        }
        .menu a:hover, .menu a.active {
            background: #2e704b;
            color: white;
        }
        .sidebar-bottom { margin-top: auto; padding-top: 25px; }
        .sidebar-bottom button {
            width: 100%;
            padding: 12px;
            border: 1px solid #759b82;
            border-radius: 8px;
            background: transparent;
            color: white;
            cursor: pointer;
        }
        .sidebar-bottom button:hover { background: #a52f35; }
        .main { flex: 1; min-width: 0; padding: 30px; }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 28px;
        }
        .topbar h1 { margin: 0 0 7px; font-size: 26px; }
        .topbar p { margin: 0; color: #718078; font-size: 14px; }
        .admin {
            background: white;
            padding: 11px 16px;
            border-radius: 10px;
            font-size: 13px;
            box-shadow: 0 3px 12px #183c2410;
        }
        .welcome {
            background: linear-gradient(120deg, #1d6841, #39965d);
            color: white;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 25px;
        }
        .welcome h2 { margin: 0 0 9px; font-size: 22px; }
        .welcome p { margin: 0; color: #e1f3e7; line-height: 1.6; }
        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 25px;
        }
        .stat {
            background: white;
            border-radius: 13px;
            padding: 20px;
            box-shadow: 0 3px 14px #183c240b;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 13px;
            display: grid;
            place-items: center;
            font-size: 27px;
            flex-shrink: 0;
        }
        .green { background: #e1f4e8; }
        .blue { background: #e4f0ff; }
        .orange { background: #fff0dc; }
        .purple { background: #f0e9ff; }
        .stat h3 { margin: 0 0 7px; font-size: 25px; }
        .stat p { margin: 0; color: #77847b; font-size: 12px; }
        .panel {
            background: white;
            border-radius: 13px;
            padding: 22px;
            margin-bottom: 24px;
            box-shadow: 0 3px 14px #183c240b;
        }
        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
        }
        .panel-heading h2 { margin: 0; font-size: 18px; }
        .muted { color: #7b887f; font-size: 13px; }
        .progress-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-size: 13px;
            margin: 13px 0 8px;
        }
        .track {
            height: 11px;
            border-radius: 20px;
            background: #edf1ee;
            overflow: hidden;
        }
        .fill { height: 100%; background: #32945b; border-radius: 20px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 650px; }
        th, td {
            text-align: left;
            padding: 14px 12px;
            border-bottom: 1px solid #edf0ed;
            font-size: 13px;
        }
        th { color: #758178; background: #f8faf8; }
        .food-image {
            width: 48px;
            height: 48px;
            object-fit: cover;
            border-radius: 9px;
            background: #edf3ed;
        }
        .emoji { font-size: 29px; }
        .btn {
            display: inline-block;
            text-decoration: none;
            padding: 8px 11px;
            border-radius: 7px;
            font-size: 12px;
            margin: 2px;
        }
        .btn-add { background: #23834b; color: white; }
        .btn-edit { background: #e5f0ff; color: #2463a5; }
        .btn-delete { background: #ffe8e8; color: #b52d35; border: 0; cursor: pointer; }
        .empty { text-align: center; color: #879188; padding: 25px; }
        @media(max-width: 1050px) {
            .stats { grid-template-columns: repeat(2, 1fr); }
        }
        @media(max-width: 700px) {
            .layout { display: block; }
            .sidebar { width: 100%; }
            .sidebar-bottom { margin-top: 20px; }
            .main { padding: 18px; }
            .stats { grid-template-columns: 1fr 1fr; gap: 10px; }
            .stat { padding: 13px; gap: 9px; }
            .stat-icon { width: 42px; height: 42px; font-size: 22px; }
            .stat h3 { font-size: 21px; }
            .topbar { align-items: flex-start; flex-direction: column; }
        }
        @media(max-width: 390px) {
            .stats { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <div class="brand">
            <h2>🥗 Piring Ceria</h2>
            <p>Panel Administrasi</p>
        </div>

        <div class="menu-title">MENU UTAMA</div>
        <nav class="menu">
            <a href="/admin/dashboard" class="active">📊 Dashboard</a>
            <a href="/">🏠 Lihat Website</a>
            <a href="/admin/sayuran/tambah">➕ Tambah Sayuran</a>
            <a href="/kuis">🧩 Kuis Anak</a>
        </nav>

        <div class="sidebar-bottom">
            <form action="/admin/logout" method="POST">
                @csrf
                <button type="submit">↪ Keluar</button>
            </form>
        </div>
    </aside>

    <main class="main">
        <header class="topbar">
            <div>
                <h1>Dashboard Admin</h1>
                <p>Kelola informasi makanan sehat untuk anak-anak.</p>
            </div>
            <div class="admin">👤 {{ session('admin_username', 'Administrator') }}</div>
        </header>

        <section class="welcome">
            <h2>Selamat Datang di Piring Ceria! 👋</h2>
            <p>Pastikan anak-anak mendapatkan informasi sayuran yang sehat,
            menarik, dan mudah dipahami.</p>
        </section>

        <section class="stats">
            <div class="stat">
                <div class="stat-icon green">🥬</div>
                <div><h3>{{ $total }}</h3><p>Total Sayuran</p></div>
            </div>
            <div class="stat">
                <div class="stat-icon blue">🖼️</div>
                <div><h3>{{ $withImage }}</h3><p>Foto Terpasang</p></div>
            </div>
            <div class="stat">
                <div class="stat-icon orange">⚠️</div>
                <div><h3>{{ $withoutImage }}</h3><p>Belum Ada Foto</p></div>
            </div>
            <div class="stat">
                <div class="stat-icon purple">🧩</div>
                <div><h3>{{ \App\Models\Quiz::count() }}</h3><p>Kuis Anak</p></div>
            </div>
        </section>

        <section class="panel">
            <div class="panel-heading">
                <h2>📷 Statistik Foto Sayuran</h2>
                <span class="muted">{{ $photoPercent }}% foto terpasang</span>
            </div>
            <div class="progress-row">
                <span>Foto sudah tersedia</span>
                <strong>{{ $withImage }} dari {{ $total }}</strong>
            </div>
            <div class="track">
                <div class="fill" style="width: {{ $photoPercent }}%"></div>
            </div>
            <p class="muted" style="margin-top:12px">
                Foto membantu anak mengenali bentuk dan warna sayuran.
            </p>
        </section>

        <section class="panel">
            <div class="panel-heading">
                <div>
                    <h2>Daftar Sayuran</h2>
                    <span class="muted">Data makanan sehat yang tersedia di website</span>
                </div>
                <a href="/admin/sayuran/tambah" class="btn btn-add">+ Tambah Sayuran</a>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Nama Sayuran</th>
                            <th>Ringkasan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($vegetables as $vegetable)
                        <tr>
                            <td>
                                @if($vegetable->image)
                                    <img class="food-image"
                                         src="{{ asset('images/sayuran/' . $vegetable->image) }}"
                                         alt="{{ $vegetable->name }}">
                                @else
                                    <span class="emoji">{{ $vegetable->emoji }}</span>
                                @endif
                            </td>
                            <td><strong>{{ $vegetable->name }}</strong></td>
                            <td>{{ $vegetable->summary }}</td>
                            <td>
                                <a class="btn btn-edit"
                                   href="/admin/sayuran/{{ $vegetable->id }}/edit">✏️ Edit</a>
                                <form action="/admin/sayuran/{{ $vegetable->id }}"
                                      method="POST" style="display:inline"
                                      onsubmit="return confirm('Yakin ingin menghapus sayuran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-delete" type="submit">🗑️ Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty">Belum ada data sayuran.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>
</body>
</html>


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
            background: #f3f8f4;
            color: #263b30;
        }

        .layout { display: flex; min-height: 100vh; }

        .sidebar {
            width: 245px;
            flex-shrink: 0;
            background: #176b45;
            color: white;
            padding: 28px 18px;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            margin: 5px 10px 35px;
        }

        .brand small {
            display: block;
            font-size: 12px;
            font-weight: normal;
            color: #d5f0df;
            margin-top: 7px;
        }

        .menu-title {
            font-size: 11px;
            color: #b9dfc9;
            margin: 24px 10px 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .menu a {
            display: block;
            padding: 13px 14px;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 8px;
            font-size: 14px;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active { background: #2d8b5d; }

        .main {
            flex: 1;
            min-width: 0;
            padding: 30px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 28px;
        }

        .topbar h1 {
            margin: 0 0 8px;
            font-size: 27px;
        }

        .muted {
            color: #84938a;
            font-size: 13px;
        }

        .admin {
            background: white;
            padding: 12px 18px;
            border-radius: 12px;
            font-size: 13px;
            box-shadow: 0 3px 12px rgba(0,0,0,.04);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: white;
            padding: 19px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(30,70,45,.06);
            border: 1px solid #edf3ee;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 14px;
            background: #e7f5eb;
        }

        .stat-number {
            font-size: 27px;
            font-weight: bold;
            color: #176b45;
            margin: 5px 0;
        }

        .stat-label {
            font-size: 12px;
            color: #84938a;
        }

        .stat-action {
            display: inline-block;
            margin-top: 8px;
            color: #176b45;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 20px;
            margin-bottom: 22px;
        }

        .panel {
            background: white;
            padding: 23px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(30,70,45,.05);
            margin-bottom: 22px;
            border: 1px solid #edf3ee;
        }

        .panel-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .panel-heading h2 {
            margin: 0 0 7px;
            font-size: 18px;
        }

        .btn {
            border: 0;
            padding: 10px 13px;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-size: 12px;
            display: inline-block;
        }

        .btn-add {
            background: #176b45;
            color: white;
        }

        .btn-add:hover { background: #105536; }

        .btn-edit {
            background: #e6f3e9;
            color: #176b45;
        }

        .btn-delete {
            background: #fdeaea;
            color: #c03939;
        }

        /* GRAFIK JUMLAH SAYURAN */
        .chart-area {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 35px;
            min-height: 190px;
            flex-wrap: wrap;
        }

        .donut {
            width: 155px;
            height: 155px;
            flex-shrink: 0;
            border-radius: 50%;
            background: conic-gradient(
                #27965c 0%,
                #27965c var(--jumlah-percent),
                #e9efe9 var(--jumlah-percent),
                #e9efe9 100%
            );
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.5s ease;
        }

        .donut-inner {
            width: 112px;
            height: 112px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            text-align: center;
        }

        .donut-inner strong {
            font-size: 25px;
            color: #176b45;
        }

        .legend p {
            font-size: 13px;
            margin: 13px 0;
        }

        .dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 8px;
        }

        .green { background: #27965c; }
        .gray { background: #e9efe9; }

        .quick-item {
            padding: 14px;
            background: #f2f8f3;
            border-radius: 11px;
            margin-bottom: 11px;
            font-size: 13px;
            border: 1px solid #e6f0e8;
        }

        .quick-item a {
            color: #176b45;
            text-decoration: none;
            font-weight: bold;
        }

        .tips {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .tips-picture {
            min-width: 125px;
            height: 115px;
            border-radius: 15px;
            background: #e7f5eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
        }

        .tips h3 {
            margin-top: 0;
            font-size: 17px;
            color: #176b45;
        }

        .tips p {
            color: #718078;
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 0;
        }

        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            min-width: 600px;
        }

        th, td {
            padding: 14px 11px;
            border-bottom: 1px solid #edf1ed;
            text-align: left;
            vertical-align: middle;
        }

        th {
            color: #607267;
            background: #f4f8f4;
        }

        .food-image {
            width: 55px;
            height: 55px;
            object-fit: cover;
            border-radius: 11px;
            border: 2px solid #e7f0e8;
        }

        .emoji { font-size: 30px; }

        .empty {
            text-align: center;
            padding: 25px;
            color: #84938a;
        }

        .food-name {
            color: #245a3c;
            font-weight: bold;
        }

        @media(max-width: 1150px) {
            .stats { grid-template-columns: repeat(3, 1fr); }
        }

        @media(max-width: 750px) {
            .layout { display: block; }
            .sidebar { width: 100%; }
            .main { padding: 18px; }
            .stats { grid-template-columns: repeat(2, 1fr); }
            .content-grid { grid-template-columns: 1fr; }
            .tips {
                align-items: flex-start;
                flex-direction: column;
            }
            .topbar {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        @media(max-width: 420px) {
            .stats { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>
<div class="layout">

    <aside class="sidebar">
        <div class="brand">
            &#127807; Piring Ceria
            <small>Admin Panel</small>
        </div>

        <div class="menu-title">Menu Utama</div>

        <nav class="menu">
            <a href="/admin/dashboard" class="active">&#127968; Dashboard</a>
            <a href="/admin/sayuran/tambah">&#127793; Tambah Sayuran</a>
            <a href="/kuis">&#128221; Halaman Kuis</a>
            <a href="/">&#127760; Lihat Website</a>
        </nav>

        <div class="menu-title">Informasi</div>

        <nav class="menu">
            <a href="/sayuran">&#129367; Daftar Sayuran</a>
        </nav>
    </aside>

    <main class="main">

        <div class="topbar">
            <div>
                <h1>Dashboard Admin</h1>
                <span class="muted">
                    Selamat datang di pengelolaan website Piring Ceria
                </span>
            </div>

            <div class="admin">&#128100; Administrator</div>
        </div>

        <!-- LIMA KARTU STATISTIK -->
        <section class="stats">

            <div class="stat-card">
                <div class="stat-icon">&#129367;</div>
                <div class="stat-label">Total Sayuran</div>
                <div class="stat-number">{{ $total }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">&#128247;</div>
                <div class="stat-label">Foto Terpasang</div>
                <div class="stat-number">{{ $withImage }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">&#128196;</div>
                <div class="stat-label">Belum Ada Foto</div>
                <div class="stat-number">{{ $withoutImage }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">&#128200;</div>
                <div class="stat-label">Kelengkapan Foto</div>
                <div class="stat-number">{{ $photoPercent }}%</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">&#128214;</div>
                <div class="stat-label">Kuis Edukasi</div>
                <a class="stat-action" href="/kuis">Buka halaman kuis &rarr;</a>
            </div>

        </section>

        <!-- GRAFIK DAN MENU CEPAT -->
        <div class="content-grid">

            <!-- GRAFIK JUMLAH SAYURAN -->
            <section class="panel">

                @php
                    $targetSayuran = 10;
                    $jumlahPercent = min(100, round(($total / $targetSayuran) * 100));
                @endphp

                <div class="panel-heading">
                    <div>
                        <h2>Grafik Jumlah Sayuran</h2>
                        <span class="muted">
                            Statistik berdasarkan jumlah data sayuran
                        </span>
                    </div>
                </div>

                <div class="chart-area">

                    <div class="donut"
                         style="--jumlah-percent: {{ $jumlahPercent }}%;">
                        <div class="donut-inner">
                            <strong>{{ $total }}</strong>
                            <span class="muted">Total Sayuran</span>
                        </div>
                    </div>

                    <div class="legend">
                        <p>
                            <span class="dot green"></span>
                            Jumlah sayuran:
                            <strong>{{ $total }}</strong>
                        </p>

                        <p>
                            <span class="dot gray"></span>
                            Target sayuran:
                            <strong>{{ $targetSayuran }}</strong>
                        </p>

                        <p>
                            Persentase pencapaian:
                            <strong>{{ $jumlahPercent }}%</strong>
                        </p>

                        <p>
                            Sisa target:
                            <strong>{{ max(0, $targetSayuran - $total) }}</strong>
                            sayuran
                        </p>
                    </div>

                </div>
            </section>

            <!-- MENU CEPAT -->
            <section class="panel">
                <div class="panel-heading">
                    <div>
                        <h2>Menu Cepat</h2>
                        <span class="muted">Akses pengelolaan website</span>
                    </div>
                </div>

                <div class="quick-item">
                    &#10133;
                    <a href="/admin/sayuran/tambah">Tambah data sayuran</a>
                </div>

                <div class="quick-item">
                    &#128221;
                    <a href="/kuis">Lihat halaman kuis</a>
                </div>

                <div class="quick-item">
                    &#127760;
                    <a href="/">Buka halaman utama website</a>
                </div>
            </section>

        </div>

        <!-- TIPS SEHAT -->
        <section class="panel">
            <div class="panel-heading">
                <div>
                    <h2>Tips Sehat untuk Anak</h2>
                    <span class="muted">Edukasi makanan sehat</span>
                </div>
            </div>

            <div class="tips">
                <div class="tips-picture">&#129367;&#129365;</div>

                <div>
                    <h3>Ayo Makan Sayur Setiap Hari!</h3>
                    <p>
                        Sayuran mengandung vitamin, mineral, dan serat
                        yang dibutuhkan tubuh untuk tumbuh sehat.
                        Biasakan anak mengonsumsi sayuran dengan
                        berbagai warna agar kebutuhan gizinya lebih
                        beragam. Sajikan makanan dengan tampilan
                        menarik supaya anak semakin semangat mencoba
                        sayuran.
                    </p>
                </div>
            </div>
        </section>

        <!-- TABEL DATA SAYURAN -->
        <section class="panel">
            <div class="panel-heading">
                <div>
                    <h2>Data Sayuran</h2>
                    <span class="muted">
                        Kelola informasi makanan sehat di website
                    </span>
                </div>

                <a href="/admin/sayuran/tambah" class="btn btn-add">
                    + Tambah Sayuran
                </a>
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
                                @if($vegetable->image && file_exists(public_path($vegetable->image)))
                                    <img
                                        class="food-image"
                                        src="{{ asset($vegetable->image) }}"
                                        alt="{{ $vegetable->name }}"
                                    >
                                @else
                                    <span class="emoji">
                                        {{ $vegetable->emoji ?? '🥬' }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <span class="food-name">
                                    {{ $vegetable->name }}
                                </span>
                            </td>

                            <td>{{ $vegetable->summary }}</td>

                            <td>
                                <a
                                    class="btn btn-edit"
                                    href="/admin/sayuran/{{ $vegetable->id }}/edit"
                                >Edit</a>

                                <form
                                    action="/admin/sayuran/{{ $vegetable->id }}"
                                    method="POST"
                                    style="display:inline"
                                    onsubmit="return confirm('Yakin ingin menghapus sayuran ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-delete" type="submit">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="empty">
                                Belum ada data sayuran.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>

    </main>
</div>
</body>
</html>

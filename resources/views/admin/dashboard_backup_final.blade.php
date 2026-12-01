<!-- TIPS SEHAT UNTUK ANAK -->
<section class="panel">
    <div class="panel-heading">
        <h2>🌱 Tips Sehat untuk Anak</h2>
        <span class="muted">Edukasi makanan sehat</span>
    </div>

    <div class="tips">
        <div class="tips-picture">🥗🥕🥦🍅</div>
        <div>
            <h3>Ayo Makan Sayur Setiap Hari!</h3>
            <p>
                Sayuran mengandung vitamin, mineral, dan serat yang
                dibutuhkan tubuh untuk tumbuh sehat. Biasakan anak
                mengonsumsi sayuran dengan berbagai warna agar kebutuhan
                gizinya lebih beragam. Sajikan makanan dengan tampilan
                menarik supaya anak semakin semangat mencoba sayuran.
            </p>
        </div>
    </div>
</section>

<!-- TABEL DATA SAYURAN -->
<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>📋 Data Sayuran</h2>
            <span class="muted">
                Kelola informasi makanan sehat yang tersedia di website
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
                        @if($vegetable->image)
                            <img class="food-image"
                                 src="{{ asset('images/sayuran/' . $vegetable->image) }}"
                                 alt="{{ $vegetable->name }}">
                        @else
                            <span class="emoji">{{ $vegetable->emoji }}</span>
                        @endif
                    </td>

                    <td>
                        <strong>{{ $vegetable->name }}</strong>
                    </td>

                    <td>{{ $vegetable->summary }}</td>

                    <td>
                        <a class="btn btn-edit"
                           href="/admin/sayuran/{{ $vegetable->id }}/edit">
                            ✏️ Edit
                        </a>

                        <form action="/admin/sayuran/{{ $vegetable->id }}"
                              method="POST"
                              style="display:inline"
                              onsubmit="return confirm('Yakin ingin menghapus sayuran ini?')">
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-delete" type="submit">
                                🗑️ Hapus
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
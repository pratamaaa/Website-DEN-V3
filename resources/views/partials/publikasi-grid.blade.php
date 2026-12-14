<main class="publikasi-arsip">
    <div class="container publikasi-arsip-container">
        <div class="publikasi-arsip-heading">
            <nav aria-label="Breadcrumb">
                <a href="{{ url('/') }}">Home</a>
                <span>/</span>
                <span>Media dan Publikasi</span>
            </nav>
            <h1>{{ $judulhalaman }}</h1>
        </div>

        <div class="publikasi-arsip-toolbar">
            <form action="{{ url('/publikasi-cari') }}" method="post" class="publikasi-arsip-search">
                @csrf
                <input type="hidden" name="slug" value="{{ $slug }}">
                <label class="sr-only" for="katakunci">Cari publikasi</label>
                <input class="form-control" placeholder="Cari publikasi..." name="katakunci" id="katakunci" type="search">
                <button class="btn" type="submit" aria-label="Cari publikasi">
                    <i class="fas fa-search" aria-hidden="true"></i>
                </button>
            </form>

            <label class="sr-only" for="publikasi-kategori">Pilih kategori</label>
            <select class="form-control publikasi-arsip-category" id="publikasi-kategori">
                <option value="">Semua Kategori</option>
                @foreach ($katpublikasi->get() as $kat)
                    @php
                        $alamatKategori = $kat->is_page == 'yes' ? url($kat->url) : $kat->url;
                        $slugKategori = strtolower((string) ($kat->slug ?? ''));
                        $slugAktif = strtolower((string) $slug);
                    @endphp
                    <option value="{{ $alamatKategori }}" {{ $slugKategori === $slugAktif ? 'selected' : '' }}>
                        {{ $kat->nama_kategori }}
                    </option>
                @endforeach
            </select>

            <a class="publikasi-arsip-reset" href="{{ url('/publikasi/'.$slug) }}">Reset</a>
        </div>

        @if ($data->count() == 0)
            <div class="alert alert-info">Data yang Anda cari tidak ditemukan.</div>
        @else
            <div class="publikasi-arsip-grid">
                @foreach ($data as $brt)
                    @php
                        $gambarSampul = $brt->gambar_sampul == ''
                            ? asset('uploads/default-image/sampul-rb.jpg')
                            : asset('uploads/publikasi-image/'.$brt->gambar_sampul);
                        $ringkasan = \Illuminate\Support\Str::limit(
                            trim(preg_replace('/\s+/', ' ', strip_tags($brt->deskripsi ?? ''))),
                            155
                        );
                        $detailUrl = url('/publikasi-detail/'.$brt->detail_slug);
                    @endphp
                    <article class="publikasi-arsip-card">
                        <a class="publikasi-arsip-cover" href="{{ $detailUrl }}" aria-label="Buka detail {{ $brt->judul_publikasi }}">
                            <img src="{{ $gambarSampul }}" alt="Sampul {{ $brt->judul_publikasi }}" loading="lazy">
                            @if (!empty($brt->nama_kategori))
                                <span class="publikasi-arsip-badge">{{ $brt->nama_kategori }}</span>
                            @endif
                        </a>
                        <div class="publikasi-arsip-card-content">
                            <h2><a href="{{ $detailUrl }}">{{ $brt->judul_publikasi }}</a></h2>
                            <p>{{ $ringkasan }}</p>
                            <a class="publikasi-arsip-read" href="{{ $detailUrl }}">
                                Baca Dokumen <span aria-hidden="true">&raquo;</span>
                            </a>
                        </div>
                        <footer class="publikasi-arsip-date">
                            {{ App\Helpers\Gudangfungsi::tanggalindo_hari($brt->tanggal_publikasi) }}
                        </footer>
                    </article>
                @endforeach
            </div>

            <div class="publikasi-arsip-pagination">
                {{ $data->links() }}
            </div>
        @endif
    </div>
</main>

<style>
    .publikasi-arsip { min-height: 65vh; padding: 28px 0 56px; background: #f3f7fa; }
    .publikasi-arsip-container { max-width: 1180px; }
    .publikasi-arsip-heading { margin-bottom: 20px; }
    .publikasi-arsip-heading nav { display: flex; gap: 9px; margin-bottom: 8px; color: #82909b; font-size: 11px; text-transform: uppercase; }
    .publikasi-arsip-heading nav a { color: #438c39; }
    .publikasi-arsip-heading h1 { margin: 0; color: #243548; font-size: 25px; font-weight: 600; }
    .publikasi-arsip-toolbar { display: grid; grid-template-columns: minmax(260px, 1fr) minmax(200px, 250px) 90px; gap: 12px; margin-bottom: 22px; }
    .publikasi-arsip-search { display: flex; min-width: 0; }
    .publikasi-arsip-search .form-control,
    .publikasi-arsip-category { height: 40px; border-color: #d7e0e6; border-radius: 4px; background-color: #fff; font-size: 12px; }
    .publikasi-arsip-search .form-control { min-width: 0; border-top-right-radius: 0; border-bottom-right-radius: 0; }
    .publikasi-arsip-search .btn { width: 44px; flex: 0 0 44px; border-radius: 0 4px 4px 0; background: #3f8d3c; color: #fff; }
    .publikasi-arsip-reset { display: flex; align-items: center; justify-content: center; border-radius: 4px; background: #aeb8bf; color: #fff; font-size: 12px; }
    .publikasi-arsip-reset:hover { background: #8e9ba4; color: #fff; }
    .publikasi-arsip-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 24px 18px; }
    .publikasi-arsip-card { display: flex; min-width: 0; flex-direction: column; overflow: hidden; border: 1px solid #e1e7eb; background: #fff; box-shadow: 0 3px 12px rgba(27, 47, 64, .1); }
    .publikasi-arsip-cover { position: relative; aspect-ratio: 3 / 4; overflow: hidden; background: #e8eef2; }
    .publikasi-arsip-cover img { display: block; width: 100%; height: 100%; object-fit: cover; }
    .publikasi-arsip-badge { position: absolute; top: 10px; left: 10px; max-width: calc(100% - 20px); overflow: hidden; padding: 5px 10px; border-radius: 16px; background: #75b74d; color: #fff; font-size: 9px; font-weight: 700; text-overflow: ellipsis; text-transform: uppercase; white-space: nowrap; }
    .publikasi-arsip-card-content { display: flex; flex: 1; flex-direction: column; padding: 12px 12px 10px; }
    .publikasi-arsip-card-content h2 { display: -webkit-box; overflow: hidden; margin: 0 0 7px; color: #293b4d; font-size: 14px; font-weight: 600; line-height: 1.35; -webkit-box-orient: vertical; -webkit-line-clamp: 3; }
    .publikasi-arsip-card-content h2 a { color: inherit; text-decoration: none; }
    .publikasi-arsip-card-content h2 a:hover { color: #3e8537; }
    .publikasi-arsip-card-content p { display: -webkit-box; overflow: hidden; margin: 0 0 10px; color: #6d7983; font-size: 11px; line-height: 1.55; -webkit-box-orient: vertical; -webkit-line-clamp: 5; }
    .publikasi-arsip-read { margin-top: auto; color: #3e8537; font-size: 9px; font-weight: 700; text-transform: uppercase; }
    .publikasi-arsip-date { padding: 8px 12px; border-top: 1px solid #e7ecef; color: #64727c; font-size: 10px; }
    .publikasi-arsip-pagination { margin-top: 28px; }
    @media (max-width: 991.98px) {
        .publikasi-arsip-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 575.98px) {
        .publikasi-arsip { padding-top: 22px; }
        .publikasi-arsip-toolbar { grid-template-columns: 1fr; gap: 9px; }
        .publikasi-arsip-reset { min-height: 38px; }
        .publikasi-arsip-grid { grid-template-columns: 1fr; gap: 16px; }
        .publikasi-arsip-cover { aspect-ratio: 4 / 3; }
    }
</style>

<script>
document.getElementById('publikasi-kategori').addEventListener('change', function () {
    if (this.value) {
        window.location.href = this.value;
    }
});
</script>

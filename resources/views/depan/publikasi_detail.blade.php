@extends('layout.depan.app')

@section('content')
    @php
        $gambarSampul = $publikasi->gambar_sampul == ''
            ? asset('uploads/default-image/sampul-rb.jpg')
            : asset('uploads/publikasi-image/'.$publikasi->gambar_sampul);
        $tautanBerkas = $publikasi->berkas_sumber == 'internal'
            ? asset('uploads/publikasi/'.$publikasi->berkas)
            : $publikasi->berkas;
        $metadataBerkas = $publikasi->file_metadata;
        $ukuranBerkas = $metadataBerkas['size_bytes'] === null
            ? 'Ukuran tidak tersedia'
            : ($metadataBerkas['size_bytes'] >= 1048576
                ? number_format($metadataBerkas['size_bytes'] / 1048576, 2, ',', '.').' MB'
                : ($metadataBerkas['size_bytes'] >= 1024
                    ? number_format($metadataBerkas['size_bytes'] / 1024, 1, ',', '.').' KB'
                    : number_format($metadataBerkas['size_bytes'], 0, ',', '.').' B'));
    @endphp

    <main class="publikasi-detail-page">
        <div class="container publikasi-detail-container">
            <div class="publikasi-detail-layout">
                <figure class="publikasi-detail-cover">
                    <img src="{{ $gambarSampul }}" alt="Sampul {{ $publikasi->judul_publikasi }}">
                </figure>

                <article class="publikasi-detail-content">
                    <a class="publikasi-detail-category" href="{{ url('/publikasi/'.$publikasi->slug) }}">
                        {{ $publikasi->nama_kategori }}
                    </a>
                    <h1>{{ $publikasi->judul_publikasi }}</h1>
                    <p class="publikasi-detail-date">
                        <i class="far fa-calendar-alt" aria-hidden="true"></i>
                        {{ App\Helpers\Gudangfungsi::tanggalindo_hari($publikasi->tanggal_publikasi) }}
                    </p>

                    @if (!empty($publikasi->deskripsi))
                        <div class="publikasi-detail-description">
                            {!! $publikasi->deskripsi !!}
                        </div>
                    @endif

                    @if (!empty($publikasi->berkas))
                        <div class="publikasi-detail-document">
                            <i class="far fa-file-pdf" aria-hidden="true"></i>
                            <div class="publikasi-detail-document-info">
                                <strong>{{ $publikasi->judul_publikasi }}</strong>
                                <small class="publikasi-detail-document-meta">
                                    <span>{{ $metadataBerkas['type'] }}</span>
                                    <span aria-hidden="true">&middot;</span>
                                    <span>{{ $ukuranBerkas }}</span>
                                </small>
                            </div>
                            <a href="{{ $tautanBerkas }}" target="_blank" rel="noopener noreferrer">
                                Unduh
                            </a>
                        </div>
                    @endif
                </article>
            </div>
        </div>
    </main>

    <style>
        .publikasi-detail-page { min-height: 75vh; padding: 60px 0 76px; background: #f2f7fa; }
        .publikasi-detail-container { max-width: 1280px; }
        .publikasi-detail-layout { display: grid; grid-template-columns: minmax(240px, 340px) minmax(0, 780px); justify-content: center; align-items: start; gap: 36px; }
        .publikasi-detail-cover { margin: 0; }
        .publikasi-detail-cover img { display: block; width: 100%; height: auto; box-shadow: 0 4px 16px rgba(32, 49, 66, .12); }
        .publikasi-detail-category { display: inline-block; margin: 3px 0 14px; color: #536575; font-size: 15px; }
        .publikasi-detail-category:hover { color: #3f8d3c; }
        .publikasi-detail-content h1 { margin: 0 0 20px; color: #202b38; font-size: clamp(34px, 3.5vw, 48px); font-weight: 600; line-height: 1.12; }
        .publikasi-detail-date { margin-bottom: 26px; color: #7b8791; font-size: 14px; }
        .publikasi-detail-date i { margin-right: 5px; }
        .publikasi-detail-description { color: #485762; font-size: 16px; line-height: 1.85; }
        .publikasi-detail-description p { margin-bottom: 20px; }
        .publikasi-detail-description p:last-child { margin-bottom: 0; }
        .publikasi-detail-document { display: flex; align-items: center; gap: 18px; margin-top: 36px; padding: 19px 20px; border-radius: 7px; background: #202b3d; color: #fff; }
        .publikasi-detail-document > i { flex: 0 0 auto; color: #f36f64; font-size: 34px; }
        .publikasi-detail-document-info { display: flex; min-width: 0; flex: 1; flex-direction: column; }
        .publikasi-detail-document-info strong { overflow: hidden; color: #9eb9e9; font-size: 16px; text-overflow: ellipsis; white-space: nowrap; }
        .publikasi-detail-document-info small { color: #c6cfd8; font-size: 13px; }
        .publikasi-detail-document-meta { display: flex; flex-wrap: wrap; gap: 3px 7px; }
        .publikasi-detail-document > a { flex: 0 0 auto; padding: 10px 18px; border-radius: 3px; background: #3f5e9d; color: #fff; font-size: 14px; }
        .publikasi-detail-document > a:hover { background: #4d70b4; color: #fff; }
        @media (max-width: 767.98px) {
            .publikasi-detail-page { padding: 32px 0 48px; }
            .publikasi-detail-layout { grid-template-columns: minmax(0, 380px); gap: 30px; }
            .publikasi-detail-content h1 { font-size: clamp(32px, 7vw, 40px); }
        }
        @media (max-width: 479.98px) {
            .publikasi-detail-document { flex-wrap: wrap; }
            .publikasi-detail-document > a { margin-left: 43px; }
        }
    </style>
@endsection

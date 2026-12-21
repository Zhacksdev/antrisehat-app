@extends('layouts.app')

@section('title', 'Layar Antrean')

@push('head')
    <meta http-equiv="refresh" content="10">
    <style>
        .clock { color: var(--primary-dark); font-size: 2.25rem; font-weight: 700; line-height: 1; font-variant-numeric: tabular-nums; }
        .display-grid { display: grid; gap: 1.25rem; grid-template-columns: repeat(auto-fit, minmax(min(100%, 300px), 1fr)); }
        .display-card { overflow: hidden; background: #fff; border: 1px solid var(--border); border-radius: 16px; box-shadow: var(--shadow); text-align: center; }
        .display-card.aktif { border-color: var(--primary); box-shadow: 0 0 0 3px var(--primary-soft), var(--shadow); }
        .display-head { display: flex; align-items: center; justify-content: center; gap: .6rem; padding: .9rem; background: var(--primary-soft); border-bottom: 1px solid var(--border); }
        .display-head h2 { margin: 0; font-size: 1.3rem; }
        .display-label { margin: 1.25rem 0 0; color: var(--muted); font-size: .85rem; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; }
        .display-number { margin: 0 0 1.1rem; color: var(--primary); font-size: clamp(3.5rem, 9vw, 6rem); font-weight: 800; line-height: 1.1; font-variant-numeric: tabular-nums; }
        .display-number.kosong { color: #b9c6c5; }
        .display-foot { display: grid; grid-template-columns: 1fr 1fr; margin: 0; border-top: 1px solid var(--border); }
        .display-foot div { padding: .85rem; }
        .display-foot div + div { border-left: 1px solid var(--border); }
        .display-foot dt { color: var(--muted); font-size: .78rem; letter-spacing: .05em; text-transform: uppercase; }
        .display-foot dd { margin: 0; font-size: 1.6rem; font-weight: 700; font-variant-numeric: tabular-nums; }
    </style>
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1>Layar Antrean</h1>
            <p class="lead">{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>
        <div class="clock" aria-label="Jam sekarang">{{ now()->format('H:i') }}</div>
    </div>

    <div class="display-grid">
        @forelse ($ringkasan as $baris)
            @php($format = fn (?int $nomor) => $nomor ? sprintf('%s-%03d', $baris['kode'], $nomor) : '—')
            <section class="display-card {{ $baris['nomor_dipanggil'] ? 'aktif' : '' }}" aria-label="{{ $baris['poli'] }}">
                <header class="display-head">
                    <span class="kode" aria-hidden="true">{{ $baris['kode'] }}</span>
                    <h2>{{ $baris['poli'] }}</h2>
                </header>
                <p class="display-label">Sedang dipanggil</p>
                <p class="display-number {{ $baris['nomor_dipanggil'] ? '' : 'kosong' }}">{{ $format($baris['nomor_dipanggil']) }}</p>
                <dl class="display-foot">
                    <div>
                        <dt>Berikutnya</dt>
                        <dd>{{ $format($baris['nomor_berikutnya']) }}</dd>
                    </div>
                    <div>
                        <dt>Menunggu</dt>
                        <dd>{{ $baris['jumlah_menunggu'] }}</dd>
                    </div>
                </dl>
            </section>
        @empty
            <section class="card empty">Belum ada data poli.</section>
        @endforelse
    </div>

    <p class="muted small center">Diperbarui otomatis setiap 10 detik.</p>
@endsection

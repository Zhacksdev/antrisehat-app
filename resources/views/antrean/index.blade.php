@extends('layouts.app')

@section('title', 'Ambil Antrean')

@push('head')
    <style>
        .choices { display: grid; gap: .6rem; grid-template-columns: repeat(auto-fit, minmax(min(100%, 180px), 1fr)); }
        .choice { position: relative; display: block; margin: 0; font-weight: 400; cursor: pointer; }
        .choice input { position: absolute; width: 1px; height: 1px; opacity: 0; }
        .choice-body { display: flex; align-items: center; gap: .75rem; padding: .75rem; border: 2px solid var(--border); border-radius: 10px; background: #fff; transition: border-color .15s, background .15s; }
        .choice:hover .choice-body { border-color: #9fd9d1; }
        .choice input:checked + .choice-body { border-color: var(--primary); background: var(--primary-soft); }
        .choice input:focus-visible + .choice-body { outline: 3px solid var(--ring); outline-offset: 2px; }
        .choice-meta { display: block; color: var(--muted); font-size: .85rem; }

        .ticket { margin-bottom: 1.25rem; padding: 1.5rem; border-radius: 16px; background: linear-gradient(135deg, #0f766e, #14958a); color: #fff; text-align: center; box-shadow: var(--shadow); }
        .ticket p { margin: 0; }
        .ticket-label { font-weight: 600; opacity: .9; }
        .ticket-number { margin: .25rem 0; font-size: clamp(3rem, 12vw, 5rem); font-weight: 800; letter-spacing: .04em; line-height: 1.1; font-variant-numeric: tabular-nums; }
        .ticket-poli { font-size: 1.15rem; font-weight: 600; }
        .ticket-info { margin-top: .75rem !important; }
        .ticket a { color: #fff; font-weight: 600; }

        .poli-list { margin: 0; padding: 0; list-style: none; }
        .poli-item { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .75rem; padding: .9rem 0; border-top: 1px solid var(--line); }
        .poli-item:first-child { padding-top: 0; border-top: 0; }
        .poli-name { display: flex; align-items: center; gap: .65rem; }
        .stats { display: flex; flex-wrap: wrap; gap: .1rem 1rem; margin-top: .15rem; color: var(--muted); font-size: .9rem; }
        .stats b { color: var(--text); font-variant-numeric: tabular-nums; }
    </style>
@endpush

@section('content')
    @php
        $perPoli = collect($ringkasan)->keyBy('poli_id');
        $format = fn (array $baris, ?int $nomor) => $nomor ? sprintf('%s-%03d', $baris['kode'], $nomor) : '—';
    @endphp

    <div class="page-head">
        <div>
            <h1>Antrean Hari Ini</h1>
            <p class="lead">{{ now()->translatedFormat('l, d F Y') }}</p>
        </div>
        <a class="btn btn-outline" href="{{ route('antrean.berjalan') }}">Buka Layar Antrean</a>
    </div>

    @if ($tiket = session('tiket'))
        <section class="ticket" role="status" aria-live="polite">
            <p class="ticket-label">Nomor antrean Anda</p>
            <p class="ticket-number">{{ $tiket['kode'] }}</p>
            <p class="ticket-poli">{{ $tiket['poli'] }}</p>
            <p class="ticket-info">
                {{ $tiket['di_depan'] === 0 ? 'Tidak ada antrean di depan Anda.' : "Ada {$tiket['di_depan']} orang di depan Anda." }}
                Pantau panggilan di <a href="{{ route('antrean.berjalan') }}">Layar Antrean</a>.
            </p>
        </section>
    @endif

    <div class="grid-2">
        <section class="card">
            <h2 class="card-title">Ambil nomor antrean</h2>
            <p class="card-desc">Pilih poli tujuan, lalu tekan <strong>Ambil Nomor</strong>.</p>

            <form method="POST" action="{{ route('antrean.store') }}">
                @csrf
                <fieldset class="field">
                    <legend>Poli tujuan <span class="req" aria-hidden="true">*</span></legend>
                    <div class="choices">
                        @forelse ($polis as $poli)
                            <label class="choice">
                                <input type="radio" name="poli_id" value="{{ $poli->id }}" required
                                       @checked(old('poli_id', $polis->first()->id) == $poli->id)>
                                <span class="choice-body">
                                    <span class="kode" aria-hidden="true">{{ $poli->kode }}</span>
                                    <span>
                                        <strong>{{ $poli->nama }}</strong>
                                        <span class="choice-meta">{{ $perPoli[$poli->id]['jumlah_menunggu'] ?? 0 }} orang menunggu</span>
                                    </span>
                                </span>
                            </label>
                        @empty
                            <p class="muted">Belum ada data poli.</p>
                        @endforelse
                    </div>
                    @error('poli_id') <p class="field-error">{{ $message }}</p> @enderror
                </fieldset>

                <div class="field-row">
                    <div class="field">
                        <label for="nama">Nama pasien <span class="opt">(opsional)</span></label>
                        <input id="nama" name="nama" value="{{ old('nama') }}" autocomplete="name"
                               @error('nama') aria-invalid="true" aria-describedby="nama-error" @enderror>
                        @error('nama') <p class="field-error" id="nama-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="field">
                        <label for="no_hp">No. HP <span class="opt">(opsional)</span></label>
                        <input id="no_hp" name="no_hp" type="tel" inputmode="tel" autocomplete="tel" placeholder="08xxxxxxxxxx"
                               value="{{ old('no_hp') }}"
                               @error('no_hp') aria-invalid="true" aria-describedby="no_hp-error" @enderror>
                        @error('no_hp') <p class="field-error" id="no_hp-error">{{ $message }}</p> @enderror
                    </div>
                </div>
                <p class="hint">Isi nama dan No. HP bersamaan agar data pasien tersimpan.</p>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-lg btn-block">Ambil Nomor</button>
                </div>
            </form>
        </section>

        <section class="card">
            <div class="card-head">
                <h2 class="card-title">Status poli</h2>
                <span class="badge" title="Tombol Panggil meminta login petugas">🔒 Panggil khusus petugas</span>
            </div>

            <ul class="poli-list">
                @forelse ($ringkasan as $baris)
                    <li class="poli-item">
                        <div>
                            <div class="poli-name">
                                <span class="kode" aria-hidden="true">{{ $baris['kode'] }}</span>
                                <strong>{{ $baris['poli'] }}</strong>
                            </div>
                            <div class="stats">
                                <span>Dipanggil <b>{{ $format($baris, $baris['nomor_dipanggil']) }}</b></span>
                                <span>Berikutnya <b>{{ $format($baris, $baris['nomor_berikutnya']) }}</b></span>
                                <span>Menunggu <b>{{ $baris['jumlah_menunggu'] }}</b></span>
                                <span>Total <b>{{ $baris['total_hari_ini'] }}</b></span>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('antrean.panggil') }}">
                            @csrf
                            <input type="hidden" name="poli_id" value="{{ $baris['poli_id'] }}">
                            <button type="submit" class="btn btn-outline btn-sm"
                                    title="{{ $baris['jumlah_menunggu'] ? 'Panggil nomor berikutnya' : 'Tidak ada yang menunggu; menutup nomor yang sedang dipanggil' }}">
                                Panggil berikutnya
                            </button>
                        </form>
                    </li>
                @empty
                    <li class="empty">Belum ada data poli. Jalankan seeder terlebih dahulu.</li>
                @endforelse
            </ul>
        </section>
    </div>
@endsection

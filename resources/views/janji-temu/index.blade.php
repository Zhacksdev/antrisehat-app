@extends('layouts.app')

@section('title', 'Janji Temu')

@section('content')
    @php
        $badgeStatus = ['DIJADWALKAN' => 'badge-info', 'SELESAI' => 'badge-ok', 'BATAL' => ''];
        $jadwalPerPoli = $jadwals->groupBy(fn ($j) => $j->dokter->poli->nama)->sortKeys();
    @endphp

    <div class="page-head">
        <div>
            <h1>Janji Temu</h1>
            <p class="lead">Pesan waktu konsultasi sesuai jadwal praktik dokter.</p>
        </div>
    </div>

    <section class="card">
        <h2 class="card-title">Buat janji temu</h2>
        <p class="card-desc">Kolom bertanda <span class="req">*</span> wajib diisi.</p>

        <form method="POST" action="{{ route('janji-temu.store') }}">
            @csrf

            <div class="section">
                <h3 class="section-title"><span class="step">1</span> Pilih dokter &amp; jadwal</h3>
                <div class="field">
                    <label for="jadwal_dokter_id">Dokter &amp; jadwal praktik <span class="req" aria-hidden="true">*</span></label>
                    <select id="jadwal_dokter_id" name="jadwal_dokter_id" required aria-describedby="jadwal-hint"
                            @error('jadwal_dokter_id') aria-invalid="true" @enderror>
                        @foreach ($jadwalPerPoli as $namaPoli => $daftar)
                            <optgroup label="{{ $namaPoli }}">
                                @foreach ($daftar as $jadwal)
                                    <option value="{{ $jadwal->id }}"
                                            data-hari="{{ $jadwal->hari }}"
                                            data-nama-hari="{{ $jadwal->nama_hari }}"
                                            data-mulai="{{ substr($jadwal->jam_mulai, 0, 5) }}"
                                            data-selesai="{{ substr($jadwal->jam_selesai, 0, 5) }}"
                                            @selected(old('jadwal_dokter_id') == $jadwal->id)>
                                        {{ $jadwal->dokter->nama }} — {{ $jadwal->label }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                    <p class="hint" id="jadwal-hint" aria-live="polite"></p>
                    @error('jadwal_dokter_id') <p class="field-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="section">
                <h3 class="section-title"><span class="step">2</span> Waktu kunjungan</h3>
                <div class="field-row">
                    <div class="field">
                        <label for="tanggal">Tanggal <span class="req" aria-hidden="true">*</span></label>
                        <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal') }}" min="{{ today()->toDateString() }}" required
                               @error('tanggal') aria-invalid="true" aria-describedby="tanggal-error" @enderror>
                        <button type="button" class="btn btn-outline btn-sm" id="tanggal-terdekat" style="margin-top:.5rem" hidden>
                            Pilih tanggal praktik terdekat
                        </button>
                        @error('tanggal') <p class="field-error" id="tanggal-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="field">
                        <label for="jam_mulai">Jam mulai <span class="req" aria-hidden="true">*</span></label>
                        <input type="time" id="jam_mulai" name="jam_mulai" value="{{ old('jam_mulai') }}" required
                               @error('jam_mulai') aria-invalid="true" aria-describedby="jam_mulai-error" @enderror>
                        @error('jam_mulai') <p class="field-error" id="jam_mulai-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="field">
                        <label for="jam_selesai">Jam selesai <span class="opt">(opsional)</span></label>
                        <input type="time" id="jam_selesai" name="jam_selesai" value="{{ old('jam_selesai') }}" aria-describedby="jam_selesai-hint"
                               @error('jam_selesai') aria-invalid="true" @enderror>
                        <p class="hint" id="jam_selesai-hint">Kosongkan untuk durasi {{ config('antrisehat.durasi_slot_menit') }} menit.</p>
                        @error('jam_selesai') <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="section">
                <h3 class="section-title"><span class="step">3</span> Data pasien</h3>
                <div class="field-row">
                    <div class="field">
                        <label for="nama">Nama pasien <span class="req" aria-hidden="true">*</span></label>
                        <input id="nama" name="nama" value="{{ old('nama') }}" autocomplete="name" required
                               @error('nama') aria-invalid="true" aria-describedby="nama-error" @enderror>
                        @error('nama') <p class="field-error" id="nama-error">{{ $message }}</p> @enderror
                    </div>
                    <div class="field">
                        <label for="no_hp">No. HP <span class="req" aria-hidden="true">*</span></label>
                        <input id="no_hp" name="no_hp" type="tel" inputmode="tel" autocomplete="tel" placeholder="08xxxxxxxxxx"
                               value="{{ old('no_hp') }}" required
                               @error('no_hp') aria-invalid="true" aria-describedby="no_hp-error" @enderror>
                        @error('no_hp') <p class="field-error" id="no_hp-error">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-lg">Buat Janji Temu</button>
            </div>
        </form>
    </section>

    <section class="card">
        <div class="card-head">
            <h2 class="card-title">Janji temu mendatang</h2>
            <span class="badge">{{ $janjiTemus->count() }} janji</span>
        </div>
        @if ($janjiTemus->isEmpty())
            <p class="empty">Belum ada janji temu mendatang.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr><th>Tanggal</th><th>Jam</th><th>Dokter</th><th>Poli</th><th>Pasien</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                    @foreach ($janjiTemus as $janji)
                        <tr>
                            <td>{{ \Illuminate\Support\Carbon::parse($janji->tanggal)->translatedFormat('D, d M Y') }}</td>
                            <td>{{ substr($janji->jam_mulai, 0, 5) }}–{{ substr($janji->jam_selesai, 0, 5) }}</td>
                            <td>{{ $janji->dokter->nama }}</td>
                            <td>{{ $janji->dokter->poli->nama }}</td>
                            <td>{{ $janji->pasien->nama }}</td>
                            <td><span class="badge {{ $badgeStatus[$janji->status->value] ?? '' }}">{{ ucfirst(strtolower($janji->status->value)) }}</span></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection

@push('scripts')
    <script>
        (() => {
            const jadwal = document.getElementById('jadwal_dokter_id');
            const tanggal = document.getElementById('tanggal');
            const jam = [document.getElementById('jam_mulai'), document.getElementById('jam_selesai')];
            const hint = document.getElementById('jadwal-hint');
            const tombolTerdekat = document.getElementById('tanggal-terdekat');
            const namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
            if (!jadwal || !jadwal.options.length) return;

            // Hari ISO: 1 = Senin ... 7 = Minggu (sama dengan kolom jadwal_dokters.hari).
            const hariIso = (ymd) => new Date(ymd + 'T00:00:00').getDay() || 7;
            const keYmd = (d) => [d.getFullYear(), String(d.getMonth() + 1).padStart(2, '0'), String(d.getDate()).padStart(2, '0')].join('-');

            function perbarui() {
                const opt = jadwal.selectedOptions[0];
                const hari = Number(opt.dataset.hari);
                jam.forEach((input) => { input.min = opt.dataset.mulai; input.max = opt.dataset.selesai; });

                let pesan = `Praktik setiap ${opt.dataset.namaHari}, pukul ${opt.dataset.mulai}–${opt.dataset.selesai}.`;
                let salahHari = false;
                if (tanggal.value) {
                    salahHari = hariIso(tanggal.value) !== hari;
                    pesan += salahHari
                        ? ` Tanggal yang dipilih jatuh pada hari ${namaHari[hariIso(tanggal.value) % 7]}; pilih tanggal hari ${opt.dataset.namaHari}.`
                        : ' Tanggal sudah sesuai.';
                }
                hint.textContent = pesan;
                hint.classList.toggle('hint-warn', salahHari);
                tombolTerdekat.hidden = false;
            }

            tombolTerdekat.addEventListener('click', () => {
                const hari = Number(jadwal.selectedOptions[0].dataset.hari);
                const d = new Date(tanggal.min + 'T00:00:00');
                while ((d.getDay() || 7) !== hari) d.setDate(d.getDate() + 1);
                tanggal.value = keYmd(d);
                perbarui();
            });

            jadwal.addEventListener('change', perbarui);
            tanggal.addEventListener('change', perbarui);
            perbarui();
        })();
    </script>
@endpush

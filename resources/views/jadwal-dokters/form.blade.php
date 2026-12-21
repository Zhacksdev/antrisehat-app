@extends('layouts.app')

@section('title', $jadwal->exists ? 'Ubah Jadwal' : 'Tambah Jadwal')

@section('content')
    @php($maks = config('antrisehat.maks_pasien_per_sesi'))

    <div class="page-head">
        <div>
            <h1>{{ $jadwal->exists ? 'Ubah Jadwal Praktik' : 'Tambah Jadwal Praktik' }}</h1>
            <p class="lead"><a href="{{ route('jadwal-dokters.index') }}">← Kembali ke jadwal praktik</a></p>
        </div>
    </div>

    <section class="card card-narrow">
        <form method="POST" action="{{ $jadwal->exists ? route('jadwal-dokters.update', $jadwal) : route('jadwal-dokters.store') }}">
            @csrf
            @if ($jadwal->exists) @method('PUT') @endif

            <div class="field">
                <label for="dokter_id">Dokter <span class="req" aria-hidden="true">*</span></label>
                <select id="dokter_id" name="dokter_id" required @error('dokter_id') aria-invalid="true" aria-describedby="dokter_id-error" @enderror>
                    @foreach ($dokters->groupBy(fn ($d) => $d->poli->nama)->sortKeys() as $namaPoli => $daftar)
                        <optgroup label="{{ $namaPoli }}">
                            @foreach ($daftar as $dokter)
                                <option value="{{ $dokter->id }}" @selected(old('dokter_id', $jadwal->dokter_id) == $dokter->id)>{{ $dokter->nama }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
                @error('dokter_id') <p class="field-error" id="dokter_id-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="hari">Hari <span class="req" aria-hidden="true">*</span></label>
                <select id="hari" name="hari" required @error('hari') aria-invalid="true" aria-describedby="hari-error" @enderror>
                    @foreach (\App\Models\JadwalDokter::NAMA_HARI as $nilai => $nama)
                        <option value="{{ $nilai }}" @selected(old('hari', $jadwal->hari) == $nilai)>{{ $nama }}</option>
                    @endforeach
                </select>
                @error('hari') <p class="field-error" id="hari-error">{{ $message }}</p> @enderror
            </div>

            <div class="field-row">
                <div class="field">
                    <label for="jam_mulai">Jam mulai <span class="req" aria-hidden="true">*</span></label>
                    <input type="time" id="jam_mulai" name="jam_mulai" required
                           value="{{ old('jam_mulai', $jadwal->jam_mulai ? substr($jadwal->jam_mulai, 0, 5) : '') }}"
                           @error('jam_mulai') aria-invalid="true" aria-describedby="jam_mulai-error" @enderror>
                    @error('jam_mulai') <p class="field-error" id="jam_mulai-error">{{ $message }}</p> @enderror
                </div>
                <div class="field">
                    <label for="jam_selesai">Jam selesai <span class="req" aria-hidden="true">*</span></label>
                    <input type="time" id="jam_selesai" name="jam_selesai" required
                           value="{{ old('jam_selesai', $jadwal->jam_selesai ? substr($jadwal->jam_selesai, 0, 5) : '') }}"
                           @error('jam_selesai') aria-invalid="true" aria-describedby="jam_selesai-error" @enderror>
                    @error('jam_selesai') <p class="field-error" id="jam_selesai-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="field">
                <label for="maks_pasien">Kuota pasien per sesi</label>
                <input type="number" id="maks_pasien" name="maks_pasien" min="1" max="{{ $maks }}" inputmode="numeric"
                       value="{{ old('maks_pasien', $jadwal->maks_pasien) }}" aria-describedby="maks_pasien-hint"
                       @error('maks_pasien') aria-invalid="true" @enderror>
                <p class="hint" id="maks_pasien-hint">Maksimal {{ $maks }} pasien. Kosongkan untuk memakai {{ $maks }}.</p>
                @error('maks_pasien') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a class="btn btn-outline" href="{{ route('jadwal-dokters.index') }}">Batal</a>
            </div>
        </form>
    </section>
@endsection

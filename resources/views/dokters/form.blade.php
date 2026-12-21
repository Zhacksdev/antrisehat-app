@extends('layouts.app')

@section('title', $dokter->exists ? 'Ubah Dokter' : 'Tambah Dokter')

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $dokter->exists ? 'Ubah Dokter' : 'Tambah Dokter' }}</h1>
            <p class="lead"><a href="{{ route('dokters.index') }}">← Kembali ke daftar dokter</a></p>
        </div>
    </div>

    <section class="card card-narrow">
        <form method="POST" action="{{ $dokter->exists ? route('dokters.update', $dokter) : route('dokters.store') }}">
            @csrf
            @if ($dokter->exists) @method('PUT') @endif

            <div class="field">
                <label for="nama">Nama dokter <span class="req" aria-hidden="true">*</span></label>
                <input id="nama" name="nama" value="{{ old('nama', $dokter->nama) }}" placeholder="contoh: dr. Andi Pratama" required
                       @error('nama') aria-invalid="true" aria-describedby="nama-error" @enderror>
                @error('nama') <p class="field-error" id="nama-error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="poli_id">Poli <span class="req" aria-hidden="true">*</span></label>
                <select id="poli_id" name="poli_id" required @error('poli_id') aria-invalid="true" aria-describedby="poli_id-error" @enderror>
                    @foreach ($polis as $poli)
                        <option value="{{ $poli->id }}" @selected(old('poli_id', $dokter->poli_id) == $poli->id)>{{ $poli->nama }}</option>
                    @endforeach
                </select>
                @error('poli_id') <p class="field-error" id="poli_id-error">{{ $message }}</p> @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a class="btn btn-outline" href="{{ route('dokters.index') }}">Batal</a>
            </div>
        </form>
    </section>
@endsection

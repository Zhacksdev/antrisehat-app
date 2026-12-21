@extends('layouts.app')

@section('title', 'Dokter')

@section('content')
    <div class="page-head">
        <div>
            <h1>Data Dokter</h1>
            <p class="lead">{{ $dokters->count() }} dokter terdaftar.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('dokters.create') }}">+ Tambah Dokter</a>
    </div>

    <section class="card">
        @if ($dokters->isEmpty())
            <p class="empty">Belum ada dokter. Tekan <strong>Tambah Dokter</strong> untuk mulai.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr><th>Nama</th><th>Poli</th><th>Jadwal praktik</th><th><span class="sr-only">Aksi</span></th></tr>
                    </thead>
                    <tbody>
                    @foreach ($dokters as $dokter)
                        <tr>
                            <td><strong>{{ $dokter->nama }}</strong></td>
                            <td><span class="badge badge-primary">{{ $dokter->poli->nama }}</span></td>
                            <td>
                                @if ($dokter->jadwals->isEmpty())
                                    <span class="muted small">Belum ada jadwal</span>
                                @else
                                    <div class="badge-list">
                                        @foreach ($dokter->jadwals->sortBy(['hari', 'jam_mulai']) as $jadwal)
                                            <span class="badge">{{ $jadwal->label }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="actions" style="justify-content:flex-end">
                                    <a class="btn btn-outline btn-sm" href="{{ route('dokters.edit', $dokter) }}">Ubah</a>
                                    <form method="POST" action="{{ route('dokters.destroy', $dokter) }}"
                                          onsubmit="return confirm(@js("Hapus {$dokter->nama}? Jadwal praktiknya ikut terhapus."))">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection

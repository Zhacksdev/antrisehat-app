@extends('layouts.app')

@section('title', 'Jadwal Praktik')

@section('content')
    <div class="page-head">
        <div>
            <h1>Jadwal Praktik</h1>
            <p class="lead">Sesi praktik mingguan setiap dokter.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('jadwal-dokters.create') }}">+ Tambah Jadwal</a>
    </div>

    <section class="card">
        @if ($jadwals->isEmpty())
            <p class="empty">Belum ada jadwal. Tekan <strong>Tambah Jadwal</strong> untuk mulai.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr><th>Hari</th><th>Jam</th><th>Dokter</th><th>Poli</th><th>Kuota</th><th><span class="sr-only">Aksi</span></th></tr>
                    </thead>
                    <tbody>
                    @foreach ($jadwals as $jadwal)
                        <tr>
                            <td><strong>{{ $jadwal->nama_hari }}</strong></td>
                            <td>{{ substr($jadwal->jam_mulai, 0, 5) }}–{{ substr($jadwal->jam_selesai, 0, 5) }}</td>
                            <td>{{ $jadwal->dokter->nama }}</td>
                            <td><span class="badge badge-primary">{{ $jadwal->dokter->poli->nama }}</span></td>
                            <td>{{ $jadwal->maks_pasien }} pasien</td>
                            <td>
                                <div class="actions" style="justify-content:flex-end">
                                    <a class="btn btn-outline btn-sm" href="{{ route('jadwal-dokters.edit', $jadwal) }}">Ubah</a>
                                    <form method="POST" action="{{ route('jadwal-dokters.destroy', $jadwal) }}"
                                          onsubmit="return confirm(@js("Hapus jadwal {$jadwal->dokter->nama} ({$jadwal->label})?"))">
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

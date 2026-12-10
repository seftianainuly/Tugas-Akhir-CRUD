@extends('layouts.app')

@section('title', 'Data Dokter')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Data Dokter</h1>
            <p>Daftar dokter dan spesialisasi yang terdaftar.</p>
        </div>
        <a class="button button-primary" href="{{ route('doctors.create') }}">+ Tambah Dokter</a>
    </div>

    <section class="panel">
        <div class="panel-heading">
            <h2>Daftar Dokter</h2>
            <form class="search-form" method="GET" action="{{ route('doctors.index') }}">
                <input class="search-input" type="search" name="search" value="{{ $search }}"
                    placeholder="Cari nama atau spesialisasi..." aria-label="Cari dokter">
                <button class="button button-primary" type="submit">Cari</button>
                @if ($search !== '')
                    <a class="button button-muted" href="{{ route('doctors.index') }}">Reset</a>
                @endif
            </form>
        </div>
        <div class="panel-body">
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>ID</th>
                            <th>Nama Dokter</th>
                            <th>Spesialisasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($doctors as $doctor)
                            <tr>
                                <td>{{ $doctors->firstItem() + $loop->index }}</td>
                                <td>{{ $doctor->id }}</td>
                                <td>{{ $doctor->name }}</td>
                                <td>{{ $doctor->specialization }}</td>
                                <td>
                                    <div class="table-actions">
                                        <a class="button button-warning" href="{{ route('doctors.edit', $doctor) }}">Edit</a>
                                        <form method="POST" action="{{ route('doctors.destroy', $doctor) }}"
                                            onsubmit="return confirm('Yakin ingin menghapus data dokter ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="button button-danger" type="submit">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="empty-state" colspan="5">
                                    {{ $search !== '' ? 'Data dokter tidak ditemukan.' : 'Belum ada data dokter.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pagination">{{ $doctors->links() }}</div>
        </div>
    </section>
@endsection

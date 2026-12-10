@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Dashboard</h1>
            <p>Ringkasan pengelolaan data dokter.</p>
        </div>
        <a class="button button-primary" href="{{ route('doctors.create') }}">+ Tambah Dokter</a>
    </div>

    <section class="summary-grid" aria-label="Ringkasan data">
        <article class="summary-card">
            <span class="summary-icon" aria-hidden="true">✚</span>
            <div>
                <p class="summary-label">Jumlah Dokter</p>
                <p class="summary-value">{{ $doctorCount }}</p>
            </div>
        </article>
        <article class="summary-card">
            <span class="summary-icon" aria-hidden="true">▤</span>
            <div>
                <p class="summary-label">Jenis Spesialisasi</p>
                <p class="summary-value">{{ $specializationCount }}</p>
            </div>
        </article>
    </section>

    <section class="panel">
        <div class="panel-heading">
            <h2>Dokter Terbaru</h2>
            <a class="button button-muted" href="{{ route('doctors.index') }}">Lihat semua</a>
        </div>
        <div class="panel-body table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Dokter</th>
                        <th>Spesialisasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentDoctors as $doctor)
                        <tr>
                            <td>{{ $doctor->id }}</td>
                            <td>{{ $doctor->name }}</td>
                            <td>{{ $doctor->specialization }}</td>
                        </tr>
                    @empty
                        <tr><td class="empty-state" colspan="3">Belum ada data dokter.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

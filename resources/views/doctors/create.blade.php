@extends('layouts.app')

@section('title', 'Tambah Dokter')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Tambah Dokter</h1>
            <p>Masukkan informasi dokter baru ke dalam daftar.</p>
        </div>
    </div>

    <section class="panel form-panel">
        <div class="panel-heading"><h2>Form Data Dokter</h2></div>
        <div class="panel-body">
            @include('doctors.form', [
                'action' => route('doctors.store'),
                'buttonText' => 'Simpan Data',
                'method' => 'POST',
            ])
        </div>
    </section>
@endsection

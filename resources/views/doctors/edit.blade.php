@extends('layouts.app')

@section('title', 'Edit Dokter')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Edit Data Dokter</h1>
            <p>Perbarui nama dan spesialisasi dokter.</p>
        </div>
    </div>

    <section class="panel form-panel">
        <div class="panel-heading"><h2>Form Data Dokter</h2></div>
        <div class="panel-body">
            @include('doctors.form', [
                'action' => route('doctors.update', $doctor),
                'buttonText' => 'Simpan Perubahan',
                'method' => 'PUT',
                'doctor' => $doctor,
            ])
        </div>
    </section>
@endsection

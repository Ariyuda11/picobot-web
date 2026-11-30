@extends('layouts.picobot')

@section('title', 'Tambah Pengguna | PICOBOT')

@section('content')

    <section class="welcome">
        <h1>Tambah Akun Pengguna</h1>
        <p>
            Buat akun baru untuk admin atau pasien. Akun pasien perlu dihubungkan
            dengan data pasien melalui menu Data Pasien.
        </p>
    </section>

    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span>/</span>
        <a href="{{ route('users.index') }}">Kelola Pengguna</a>
        <span>/</span>
        <span>Tambah Pengguna</span>
    </div>

    <section class="form-card">

        <div class="form-header">
            <h2>Formulir Akun Pengguna</h2>
            <p>
                Lengkapi data akun pada formulir berikut.
                Kolom bertanda <span class="required">*</span> wajib diisi.
            </p>
        </div>

        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            @include('users._form', ['user' => null])

            <div class="form-actions">
                <a href="{{ route('users.index') }}" class="btn btn-cancel">Batal</a>
                <button type="submit" class="btn btn-submit">Simpan Akun</button>
            </div>
        </form>

    </section>

@endsection

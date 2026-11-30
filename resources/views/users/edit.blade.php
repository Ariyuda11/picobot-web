@extends('layouts.picobot')

@section('title', 'Edit Pengguna | PICOBOT')

@section('content')

    <section class="welcome">
        <h1>Edit Akun Pengguna</h1>
        <p>
            Perbarui data akun, ubah role, reset password, atau atur status aktif akun.
        </p>
    </section>

    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span>/</span>
        <a href="{{ route('users.index') }}">Kelola Pengguna</a>
        <span>/</span>
        <span>{{ $user->name }}</span>
    </div>

    <section class="form-card">

        <div class="form-header">
            <h2>{{ $user->name }}</h2>
            <p>
                Isi kolom Password Baru hanya jika ingin mereset password akun ini.
            </p>
        </div>

        <form action="{{ route('users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            @include('users._form', ['user' => $user])

            <div class="form-actions">
                <a href="{{ route('users.index') }}" class="btn btn-cancel">Batal</a>
                <button type="submit" class="btn btn-submit">Simpan Perubahan</button>
            </div>
        </form>

    </section>

@endsection

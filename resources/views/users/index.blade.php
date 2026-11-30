@extends('layouts.picobot')

@section('title', 'Kelola Pengguna | PICOBOT')

@push('styles')
    <style>
        .muted {
            color: #8493a5;
            font-size: 11px;
        }

        .toolbar select.search-box {
            max-width: 180px;
        }

        .badge-role-admin {
            background: #e7f0fb;
            color: #1f5f9e;
        }

        .badge-role-pasien {
            background: #e8f6f5;
            color: #087e8b;
        }

        .badge-inactive {
            background: #edf1f5;
            color: #647b8e;
        }

        .btn-toggle {
            background: #fff7ed;
            color: #c2410c;
            border: none;
            cursor: pointer;
        }

        .btn-toggle.activate {
            background: #ecfdf5;
            color: #15803d;
        }

        tr.inactive td {
            opacity: .6;
        }

        tr.inactive td:last-child {
            opacity: 1;
        }

        .stats.four {
            grid-template-columns: repeat(4, 1fr);
        }

        @media(max-width: 900px) {
            .stats.four {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
@endpush

@section('content')

    <section class="welcome">
        <h1>Kelola Pengguna</h1>
        <p>
            Atur akun yang dapat mengakses PICOBOT: tambah akun, ubah role,
            reset password, dan aktifkan atau nonaktifkan akun.
        </p>
    </section>

    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span>/</span>
        <span>Kelola Pengguna</span>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    <section class="stats four">
        <div class="stat-card">
            <small>Total Akun</small>
            <h2>{{ $stats['total'] }}</h2>
        </div>

        @foreach(\App\Models\User::ROLE_LABELS as $roleValue => $roleLabel)
            <div class="stat-card">
                <small>Akun {{ $roleLabel }}</small>
                <h2>{{ $stats['per_role'][$roleValue] ?? 0 }}</h2>
            </div>
        @endforeach

        <div class="stat-card">
            <small>Akun Nonaktif</small>
            <h2>{{ $stats['inactive'] }}</h2>
        </div>
    </section>

    <section class="content-card">

        <div class="card-header">
            <div>
                <h3>Daftar Akun Pengguna</h3>
                <p>Akun nonaktif tidak dapat login sampai diaktifkan kembali.</p>
            </div>

            <a href="{{ route('users.create') }}" class="btn btn-primary">
                + Tambah Pengguna
            </a>
        </div>

        <form action="{{ route('users.index') }}" method="GET" class="toolbar">
            <input
                type="text"
                name="search"
                class="search-box"
                value="{{ $search }}"
                placeholder="Cari nama, username, atau email..."
            >

            <select name="role" class="search-box">
                <option value="">Semua Role</option>
                @foreach(\App\Models\User::ROLE_LABELS as $roleValue => $roleLabel)
                    <option value="{{ $roleValue }}" {{ $role === $roleValue ? 'selected' : '' }}>
                        {{ $roleLabel }}
                    </option>
                @endforeach
            </select>

            <select name="status" class="search-box">
                <option value="">Semua Status</option>
                <option value="aktif" {{ $status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ $status === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>

            <button type="submit" class="btn btn-detail">Filter</button>
        </form>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Data Pasien</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $index => $user)
                        @php
                            $isSelf = $user->id === Auth::id();
                        @endphp

                        <tr class="{{ $user->is_active ? '' : 'inactive' }}">
                            <td>{{ $users->firstItem() + $index }}</td>

                            <td>
                                <strong>{{ $user->name }}</strong>
                                @if($isSelf)
                                    <span class="muted">(Anda)</span>
                                @endif
                                <br>
                                <span class="muted">{{ $user->email }}</span>
                            </td>

                            <td>{{ $user->username }}</td>

                            <td>
                                <span class="badge badge-role-{{ $user->role }}">
                                    {{ $user->role_label }}
                                </span>
                            </td>

                            <td>
                                @if($user->isPasien())
                                    @if($user->patient)
                                        <a href="{{ route('patients.show', $user->patient->id) }}">
                                            {{ $user->patient->name }}
                                        </a>
                                        <br>
                                        <span class="muted">{{ $user->patient->medical_record_number }}</span>
                                    @else
                                        <span class="muted">Belum terhubung</span>
                                    @endif
                                @else
                                    <span class="muted">-</span>
                                @endif
                            </td>

                            <td>
                                @if($user->is_active)
                                    <span class="badge badge-ringan">Aktif</span>
                                @else
                                    <span class="badge badge-inactive">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                <div class="actions">
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-edit">Edit</a>

                                    @unless($isSelf)
                                        <form
                                            action="{{ route('users.toggle-active', $user->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('{{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }} akun {{ addslashes($user->name) }}?')"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="btn btn-toggle {{ $user->is_active ? '' : 'activate' }}"
                                            >
                                                {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">
                                Akun pengguna tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $users->links() }}
        </div>

    </section>

@endsection

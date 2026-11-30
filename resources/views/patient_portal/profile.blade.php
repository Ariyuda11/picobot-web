@extends('layouts.picobot')

@section('title', 'Profil Saya | PICOBOT')

@include('patient_follow_ups._assets')

@section('content')
<div class="fu-page">
    <nav class="fu-breadcrumb">
        <a href="{{ route('dashboard') }}">Beranda</a>
        <span>/</span>
        <span>Profil Saya</span>
    </nav>

    <header class="fu-hero">
        <div>
            <h1>Profil Saya</h1>
            <p>Lengkapi identitas dan kontak Anda.</p>
        </div>
    </header>

    @if(session('success'))
        <div class="fu-notice success" role="status">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="fu-notice" role="alert">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="fu-notice danger" role="alert">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @unless($patient)
        <div class="fu-notice">
            Jika sudah memiliki rekam medis di PICOBOT, minta admin menghubungkan akun ini.
            Untuk pasien baru, simpan formulir berikut untuk membuat profil registrasi.
        </div>
    @endunless

    <section class="fu-card">
        <p>Username: <strong>{{ auth()->user()->username }}</strong></p>

        @if($patient)
            <p>Nomor registrasi / rekam medis:
                <strong>{{ $patient->medical_record_number }}</strong>
            </p>

            @if(str_starts_with($patient->medical_record_number, 'REG-'))
                <p class="fu-muted">
                    Nomor REG adalah nomor registrasi aplikasi.
                    Admin dapat memperbaruinya dengan nomor rekam medis yang telah diverifikasi.
                </p>
            @endif
        @endif

        <form method="POST" action="{{ route('patient-profile.update') }}">
            @csrf
            @method('PUT')

            <div class="fu-grid">
                <div class="fu-field">
                    <label for="name">Nama lengkap *</label>
                    <input class="fu-input" id="name" name="name"
                           value="{{ old('name', $patient?->name ?? auth()->user()->name) }}"
                           maxlength="255" autocomplete="name" required>
                </div>

                <div class="fu-field">
                    <label for="gender">Jenis kelamin</label>
                    <select class="fu-input" id="gender" name="gender">
                        <option value="">Belum diisi</option>
                        @foreach(['Laki-laki', 'Perempuan'] as $gender)
                            <option value="{{ $gender }}"
                                @selected(old('gender', $patient?->gender) === $gender)>
                                {{ $gender }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="fu-field">
                    <label for="birth_date">Tanggal lahir</label>
                    <input class="fu-input" id="birth_date" name="birth_date"
                           type="date" max="{{ today()->toDateString() }}"
                           value="{{ old('birth_date', $patient?->birth_date?->format('Y-m-d')) }}">
                </div>

                <div class="fu-field">
                    <label for="phone">Nomor telepon</label>
                    <input class="fu-input" id="phone" name="phone"
                           type="tel" maxlength="20" autocomplete="tel"
                           value="{{ old('phone', $patient?->phone) }}">
                </div>

                <div class="fu-field fu-full">
                    <label for="address">Alamat</label>
                    <textarea class="fu-input" id="address" name="address"
                              rows="3" maxlength="2000">{{ old('address', $patient?->address) }}</textarea>
                </div>
            </div>

            <div class="fu-actions">
                <button class="fu-button" type="submit">Simpan Profil</button>
                <a class="fu-button secondary" href="{{ route('dashboard') }}">Kembali</a>
            </div>
        </form>
    </section>
</div>
@endsection

@extends('layouts.picobot')

@section('title', 'Beranda Pasien | PICOBOT')

@include('patient_follow_ups._assets')

@push('styles')
<style>
    /* BACKGROUND FOTO RUMAH SAKIT */
    body {
        background-image:
            linear-gradient(
                rgba(235, 245, 249, 0.83),
                rgba(235, 245, 249, 0.93)
            ),
            url("{{ asset('images/rsud-soetomo.png') }}");

        background-size: cover;
        background-position: center center;
        background-repeat: no-repeat;
        background-attachment: fixed;
    }

    .fu-page .fu-hero {
        position: relative;
        overflow: hidden;
        min-height: 250px;

        background-image:
            linear-gradient(
                105deg,
                rgba(8, 43, 69, 0.94),
                rgba(8, 126, 139, 0.72)
            ),
            url("{{ asset('images/rsud-soetomo.png') }}");

        background-size: cover;
        background-position: center 46%;
        background-repeat: no-repeat;
    }

    .fu-page .fu-hero h1,
    .fu-page .fu-hero p,
    .fu-page .fu-hero .fu-eyebrow {
        position: relative;
        z-index: 1;
        color: white;
    }

    .fu-page .fu-hero .fu-button {
        position: relative;
        z-index: 1;
        background: white;
        color: #075b65 !important;
    }

    .fu-page .fu-card,
    .fu-page .fu-stat {
        background: rgba(255, 255, 255, 0.97);
        box-shadow: 0 5px 20px rgba(11, 56, 76, 0.06);
    }

    .patient-quick-links {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin: 25px 0;
    }

    .patient-quick-links a {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 45px;
        padding: 11px 16px;
        border: 1px solid #dce6ed;
        border-radius: 9px;
        background: rgba(255,255,255,.95);
        color: #173b5c;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
    }

    .patient-quick-links a:hover {
        background: #e5f8f6;
        border-color: #087e8b;
        color: #087e8b;
    }

    .patient-quick-links i {
        margin-right: 8px;
        color: #087e8b;
    }

    .patient-progress-highlight {
        padding: 20px;
        margin-top: 20px;
        background: #f0f9fa;
        border: 1px solid #cce8e9;
        border-radius: 12px;
    }

    .patient-progress-highlight h3 {
        font-size: 16px;
        margin-bottom: 12px;
    }

    .patient-progress-highlight p {
        margin-bottom: 8px;
        font-size: 14px;
    }

    @media (max-width: 768px) {
        body {
            background-attachment: scroll;
        }

        .fu-page .fu-hero {
            min-height: 220px;
            background-position: center;
        }

        .patient-quick-links {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 480px) {
        .patient-quick-links {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

@php
    $options = \App\Support\FollowUpOptions::class;

    $latestMotor = $latestFollowUp?->motor_abilities ?? [];

    $movementResult = data_get(
        $latestMotor,
        'movement_10min'
    );

    $walkingResult = data_get(
        $latestMotor,
        'walk_30steps'
    );
@endphp

<div class="fu-page">

    {{-- PESAN SUKSES --}}
    @if(session('success'))
        <div class="fu-notice success" role="status">
            {{ session('success') }}
        </div>
    @endif

    {{-- PESAN ERROR --}}
    @if(session('error'))
        <div class="fu-notice danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    {{-- HEADER DENGAN FOTO RUMAH SAKIT --}}
    <header class="fu-hero">

        <div>
            <span class="fu-eyebrow">
                RUANG PEMULIHAN ANDA
            </span>

            <h1>
                Selamat datang,<br>
                {{ auth()->user()->name }}.
            </h1>

            <p>
                Pantau perkembangan rehabilitasi kaki pascastroke,
                isi follow-up, dan lihat hasil evaluasi dari
                tim rehabilitasi.
            </p>
        </div>

        <a
            class="fu-button"
            href="{{ route(
                $patient
                    ? 'patient-follow-ups.create'
                    : 'patient-profile.edit'
            ) }}"
        >
            <i class="fa-solid fa-clipboard-check"></i>
            &nbsp;
            {{ $patient ? 'Isi Follow-up' : 'Lengkapi Profil' }}
        </a>

    </header>

    {{-- NAVIGASI CEPAT --}}
    <nav class="patient-quick-links" aria-label="Menu pasien">

        <a href="{{ route('patient-follow-ups.index') }}">
            <i class="fa-solid fa-clipboard-question"></i>
            Follow-up Saya
        </a>

        <a href="{{ route('progress.mine') }}">
            <i class="fa-solid fa-chart-line"></i>
            Progres Saya
        </a>

        <a href="{{ route('my-exercise-histories.index') }}">
            <i class="fa-solid fa-person-walking"></i>
            Riwayat Latihan
        </a>

        <a href="{{ route('patient-profile.edit') }}">
            <i class="fa-solid fa-user"></i>
            Profil Saya
        </a>

    </nav>

    {{-- PROFIL BELUM ADA --}}
    @unless($patient)
        <div class="fu-notice">
            <strong>Lengkapi profil pasien</strong>

            <p>
                Akun Anda belum terhubung dengan data pasien.
                Lengkapi profil atau hubungi admin jika
                sudah mempunyai rekam medis.
            </p>

            <a
                class="fu-button"
                href="{{ route('patient-profile.edit') }}"
            >
                Lengkapi Profil
            </a>
        </div>
    @endunless

    {{-- STATISTIK --}}
    <section class="fu-stats">

        <div class="fu-stat">
            <small>Follow-up Terkirim</small>

            <strong>
                {{ $followUpCount }}
            </strong>

            <small>Total laporan yang sudah dikirim</small>
        </div>

        <div class="fu-stat">
            <small>Menunggu Tinjauan</small>

            <strong>
                {{ $pendingCount }}
            </strong>

            <small>Belum ditinjau tim rehabilitasi</small>
        </div>

        <div class="fu-stat">
            <small>Sesi Latihan 30 Hari</small>

            <strong>
                {{ $exerciseCount }}
            </strong>

            <small>Latihan yang tercatat oleh petugas</small>
        </div>

    </section>

    {{-- DUA KOLOM INFORMASI --}}
    <div class="fu-grid">

        {{-- FOLLOW-UP TERAKHIR --}}
        <section class="fu-card">

            <h2>Catatan Follow-up Terakhir</h2>

            @if($latestFollowUp)

                <p>
                    Tanggal:
                    <strong>
                        {{ $latestFollowUp->reported_on->format('d/m/Y') }}
                    </strong>
                </p>

                <p>
                    Kaki yang terdampak:
                    <strong>
                        {{ $options::SIDES[
                            $latestFollowUp->affected_side
                        ] ?? 'Belum diketahui' }}
                    </strong>
                </p>

                <span class="fu-badge {{ $latestFollowUp->reviewed_at ? 'reviewed' : '' }}">
                    {{ $latestFollowUp->status_label }}
                </span>

                <div class="patient-progress-highlight">

                    <h3>Kondisi Terakhir</h3>

                    <p>
                        Tingkat Nyeri:
                        <strong>
                            {{ $latestFollowUp->pain_level }}/10
                        </strong>
                    </p>

                    <p>
                        Tingkat Kekakuan:
                        <strong>
                            {{ $latestFollowUp->stiffness_level }}/10
                        </strong>
                    </p>

                    <p>
                        Kemampuan Berjalan:
                        <strong>
                            {{ $options::WALKING_ABILITIES[
                                $latestFollowUp->walking_ability
                            ] ?? 'Belum dinilai' }}
                        </strong>
                    </p>

                </div>

                <div class="fu-actions">
                    <a
                        class="fu-button"
                        href="{{ route(
                            'patient-follow-ups.show',
                            $latestFollowUp
                        ) }}"
                    >
                        Lihat Jawaban Lengkap
                    </a>
                </div>

            @else

                <p>
                    Belum ada follow-up yang dikirim.
                </p>

                <p class="fu-muted">
                    Mulai dengan melaporkan kondisi kaki
                    yang terdampak stroke.
                </p>

                @if($patient)
                    <a
                        class="fu-button"
                        href="{{ route('patient-follow-ups.create') }}"
                    >
                        Isi Follow-up Pertama
                    </a>
                @endif

            @endif

        </section>

        {{-- FOLLOW-UP BERIKUTNYA --}}
        <section class="fu-card">

            <h2>Follow-up Berikutnya</h2>

            @if($latestReview?->next_follow_up_date)

                <h3>
                    {{ $latestReview->next_follow_up_date->format('d/m/Y') }}
                </h3>

                <p class="fu-muted">
                    Jadwal yang ditentukan tim rehabilitasi.
                </p>

            @else

                <p>
                    Belum dijadwalkan oleh tim rehabilitasi.
                </p>

            @endif

            @if($latestReview)

                <div class="patient-progress-highlight">

                    <h3>Arahan Terakhir</h3>

                    <p class="fu-text">
                        {{ $latestReview->review_notes }}
                    </p>

                </div>

                <div class="fu-actions">
                    <a
                        class="fu-button secondary"
                        href="{{ route(
                            'patient-follow-ups.show',
                            $latestReview
                        ) }}"
                    >
                        Lihat Tinjauan
                    </a>
                </div>

            @endif

        </section>

    </div>

    {{-- HASIL TES REHABILITASI --}}
    <section class="fu-card">

        <div class="fu-heading">
            <div>
                <h2>Hasil Tes Rehabilitasi Kaki</h2>

                <p class="fu-muted">
                    Hasil kegiatan rehabilitasi terakhir
                    yang dilaporkan pasien.
                </p>
            </div>

            <a
                class="fu-button secondary"
                href="{{ route('progress.mine') }}"
            >
                Lihat Progres
            </a>
        </div>

        <div class="fu-grid">

            {{-- TES GERAK 10 MENIT --}}
            <div class="fu-stat">

                <small>
                    <i class="fa-solid fa-person-walking"></i>
                    Tes Gerak Kaki 10 Menit
                </small>

                <h3 style="margin-top:12px">
                    {{ $movementResult !== null
                        ? ($options::TEST_RESULTS[$movementResult]
                            ?? 'Belum dinilai')
                        : 'Belum dinilai' }}
                </h3>

                <p class="fu-muted">
                    Hasil kegiatan gerak kaki yang
                    dilaporkan pada follow-up terakhir.
                </p>

            </div>

            {{-- TES JALAN 30 LANGKAH --}}
            <div class="fu-stat">

                <small>
                    <i class="fa-solid fa-shoe-prints"></i>
                    Tes Jalan 30 Langkah
                </small>

                <h3 style="margin-top:12px">
                    {{ $walkingResult !== null
                        ? ($options::TEST_RESULTS[$walkingResult]
                            ?? 'Belum dinilai')
                        : 'Belum dinilai' }}
                </h3>

                <p class="fu-muted">
                    Hasil kegiatan berjalan yang
                    dilaporkan pada follow-up terakhir.
                </p>

            </div>

        </div>

        <p class="fu-muted" style="margin-top:20px">
            Hasil ini adalah laporan kegiatan pasien.
            Pemeriksaan kekuatan otot, spastisitas,
            dan analisis gait dilakukan oleh petugas.
        </p>

    </section>

    {{-- INFORMASI --}}
    <section class="fu-card">
        <h2>Informasi Rehabilitasi</h2>

        <p>
            PICOBOT digunakan untuk membantu pencatatan
            dan pemantauan perkembangan pasien pascastroke.
        </p>

        <p>
            Lakukan latihan hanya sesuai petunjuk
            dan pengawasan tenaga rehabilitasi.
            Jangan mencoba tes berjalan sendiri
            apabila belum dinyatakan aman oleh terapis.
        </p>
    </section>

</div>

@endsection

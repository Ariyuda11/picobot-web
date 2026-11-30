
@extends('layouts.picobot')

@section('title', 'Detail Follow-up | PICOBOT')

@include('patient_follow_ups._assets')

@section('content')
@php
    $options = \App\Support\FollowUpOptions::class;
@endphp

<div class="fu-page">

    <nav class="fu-breadcrumb">
        <a href="{{ route('dashboard') }}">Beranda</a>
        <span>/</span>

        <a href="{{ $isAdmin
            ? route('progress.show', $patient)
            : route('patient-follow-ups.index') }}">
            {{ $isAdmin ? 'Monitoring Progres' : 'Follow-up Saya' }}
        </a>

        <span>/</span>
        <span>Detail Follow-up</span>
    </nav>

    <header class="fu-hero">
        <div>
            <span class="fu-eyebrow">
                LAPORAN REHABILITASI STROKE
            </span>

            <h1>
                Follow-up {{ $followUp->reported_on->format('d/m/Y') }}
            </h1>

            <p>
                {{ $patient->name }}
                &middot;
                Kaki
                {{ $options::SIDES[$followUp->affected_side]
                    ?? ($followUp->affected_side === 'both'
                        ? 'Kanan dan Kiri'
                        : 'Belum diketahui') }}
            </p>
        </div>

        @if($isAdmin)
            <a class="fu-button" href="#tinjauan">
                Tinjau Laporan
            </a>
        @else
            <a
                class="fu-button"
                href="{{ route('patient-follow-ups.create') }}"
            >
                Isi Follow-up Baru
            </a>
        @endif
    </header>

    @if(session('success'))
        <div class="fu-notice success" role="status">
            {{ session('success') }}
        </div>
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

    @if($followUp->has_red_flags)
        <div class="fu-notice danger" role="alert">
            <h2>Gejala Baru Dilaporkan</h2>

            <p>{{ $options::EMERGENCY_MESSAGE }}</p>

            <ul>
                @foreach($followUp->red_flags as $flag)
                    @if($flag !== 'none')
                        <li>
                            {{ $options::RED_FLAGS[$flag] ?? $flag }}
                        </li>
                    @endif
                @endforeach
            </ul>
        </div>
    @endif

    {{-- KELUHAN --}}
    <section class="fu-card">
        <h2>Keluhan Pasien</h2>

        <p>
            {{ collect($followUp->complaints)
                ->map(fn($value) => $options::COMPLAINTS[$value] ?? $value)
                ->join(', ') }}
        </p>

        <div class="fu-stats">
            <div class="fu-stat">
                <small>Nyeri</small>
                <strong>{{ $followUp->pain_level }}/10</strong>
            </div>

            <div class="fu-stat">
                <small>Kekakuan</small>
                <strong>{{ $followUp->stiffness_level }}/10</strong>
            </div>

            <div class="fu-stat">
                <small>Kelelahan</small>
                <strong>
                    {{ $followUp->fatigue_level !== null
                        ? $followUp->fatigue_level.'/10'
                        : '-' }}
                </strong>
            </div>
        </div>

        <p class="fu-text">
            {{ $followUp->complaint_notes ?: 'Tidak ada catatan keluhan.' }}
        </p>
    </section>

    {{-- GERAK KAKI --}}
    <section class="fu-card">
        <h2>Kemampuan Gerak Kaki yang Terdampak</h2>

        <p class="fu-muted">
            Hasil laporan mandiri pasien, bukan nilai MMT.
        </p>

        <dl class="fu-definition">
            @foreach($options::MOTOR_TASKS as $key => $label)
                <dt>{{ $label }}</dt>

                <dd>
                    {{ $options::MOTOR_ABILITIES[
                        data_get($followUp->motor_abilities, $key, '')
                    ] ?? 'Belum dinilai' }}
                </dd>
            @endforeach
        </dl>
    </section>

    {{-- HASIL TES REHABILITASI --}}
    <section class="fu-card">
        <h2>Hasil Tes Rehabilitasi Kaki</h2>

        <div class="fu-grid">
            @foreach($options::TEST_TASKS as $key => $label)

                @php
                    $result = data_get(
                        $followUp->motor_abilities,
                        $key
                    );
                @endphp

                <div class="fu-stat">
                    <small>{{ $label }}</small>

                    <h3 style="margin-top:10px">
                        {{ $result !== null
                            ? ($options::TEST_RESULTS[$result] ?? 'Belum dinilai')
                            : 'Belum dinilai' }}
                    </h3>
                </div>

            @endforeach
        </div>

        <p class="fu-muted" style="margin-top:20px">
            Data ini menunjukkan hasil kegiatan yang dilaporkan pasien.
            Hasil pemeriksaan dan penilaian klinis tetap dicatat oleh petugas.
        </p>
    </section>

    {{-- KEMAMPUAN BERJALAN --}}
    <section class="fu-card">
        <h2>Kemampuan Berjalan</h2>

        <dl class="fu-definition">
            <dt>Kemampuan Berjalan</dt>
            <dd>
                {{ $options::WALKING_ABILITIES[
                    $followUp->walking_ability
                ] ?? 'Belum dinilai' }}
            </dd>

            <dt>Alat Bantu</dt>
            <dd>
                {{ $options::WALKING_AIDS[
                    $followUp->walking_aid
                ] ?? 'Belum dinilai' }}
            </dd>

            <dt>Keluhan Saat Berjalan</dt>
            <dd>
                {{ collect($followUp->gait_observations ?? [])
                    ->map(fn($value) =>
                        $options::GAIT_OBSERVATIONS[$value] ?? $value
                    )->join(', ') ?: 'Belum diisi' }}
            </dd>

            <dt>Jumlah Jatuh</dt>
            <dd>{{ $followUp->falls_count }} kali</dd>

            <dt>Jumlah Hampir Jatuh</dt>
            <dd>{{ $followUp->near_falls_count }} kali</dd>
        </dl>
    </section>

    {{-- AKTIVITAS HARIAN --}}
    <section class="fu-card">
        <h2>Aktivitas Sehari-hari</h2>

        <dl class="fu-definition">
            @foreach($options::ACTIVITIES as $key => $label)
                <dt>{{ $label }}</dt>

                <dd>
                    {{ $options::ACTIVITY_ABILITIES[
                        data_get($followUp->activities, $key, '')
                    ] ?? 'Belum diisi' }}
                </dd>
            @endforeach
        </dl>
    </section>

    {{-- LATIHAN --}}
    <section class="fu-card">
        <h2>Riwayat Latihan</h2>

        <p>
            Jumlah Hari Latihan:
            <strong>{{ $followUp->exercise_days }} hari</strong>
        </p>

        <p>
            Total Durasi:
            <strong>
                {{ $followUp->exercise_minutes !== null
                    ? $followUp->exercise_minutes.' menit'
                    : 'Belum diisi' }}
            </strong>
        </p>

        <h3>Catatan Pasien</h3>

        <p class="fu-text">
            {{ $followUp->patient_notes ?: 'Tidak ada catatan.' }}
        </p>
    </section>

    {{-- TINJAUAN ADMIN --}}
    <section class="fu-card">
        <h2>Tindak Lanjut Tim Rehabilitasi</h2>

        @if($followUp->reviewed_at)

            <span class="fu-badge reviewed">
                Sudah Ditinjau
            </span>

            <p style="margin-top:16px">
                Petugas:
                <strong>
                    {{ $followUp->reviewer?->name ?? 'Petugas' }}
                </strong>
            </p>

            <p class="fu-text">
                {{ $followUp->review_notes }}
            </p>

            <p>
                Jadwal Follow-up Berikutnya:
                <strong>
                    {{ $followUp->next_follow_up_date?->format('d/m/Y')
                        ?? 'Belum dijadwalkan' }}
                </strong>
            </p>

        @else

            <span class="fu-badge">
                Menunggu Tinjauan
            </span>

            <p style="margin-top:15px">
                Jawaban sudah masuk ke sistem dan belum ditinjau petugas.
            </p>

        @endif
    </section>

    {{-- HASIL PEMERIKSAAN KLINIS --}}
    @if($followUp->reviewed_at)

        <section class="fu-card">
            <h2>Pemeriksaan Klinis Anggota Gerak Bawah</h2>

            <p>
                Pemeriksa:
                <strong>
                    {{ $followUp->clinician_name ?: 'Belum dicatat' }}
                </strong>
            </p>

            <p>
                Tanggal Pemeriksaan:
                {{ $followUp->examined_on?->format('d/m/Y')
                    ?? 'Belum dicatat' }}
            </p>

            @foreach([
                'mmt_scores' => [
                    'title' => 'Manual Muscle Testing (MMT)',
                    'muscles' => $options::MMT_MUSCLES,
                ],
                'mas_scores' => [
                    'title' => 'Modified Ashworth Scale (MAS)',
                    'muscles' => $options::MAS_MUSCLES,
                ],
            ] as $field => $assessment)

                <h3 style="margin-top:25px">
                    {{ $assessment['title'] }}
                </h3>

                <div class="fu-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Gerakan / Kelompok Otot</th>
                                <th>Kiri</th>
                                <th>Kanan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($assessment['muscles'] as $muscle => $label)
                                <tr>
                                    <td>{{ $label }}</td>

                                    @foreach(['left', 'right'] as $side)
                                        @php
                                            $score = data_get(
                                                $followUp->{$field},
                                                $side.'.'.$muscle
                                            );
                                        @endphp

                                        <td>
                                            {{ $score !== null
                                                ? $score
                                                : 'Belum dinilai' }}
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            @endforeach

            <h3 style="margin-top:25px">
                Observasi Klinis Gait
            </h3>

            <p class="fu-text">
                {{ $followUp->clinical_gait_notes
                    ?: 'Belum ada hasil observasi.' }}
            </p>

            @if($followUp->gait_speed !== null)
                <p>
                    Kecepatan berjalan terukur:
                    <strong>
                        {{ number_format(
                            $followUp->gait_speed,
                            3,
                            ',',
                            '.'
                        ) }} m/detik
                    </strong>
                </p>
            @endif
        </section>

    @endif

    {{-- FORM TINJAUAN KHUSUS ADMIN --}}
    @if($isAdmin)
        @include('patient_follow_ups._clinical_form')
    @endif

    <div class="fu-actions">
        <a
            class="fu-button secondary"
            href="{{ $isAdmin
                ? route('progress.show', $patient)
                : route('progress.mine') }}"
        >
            Lihat Monitoring Progres
        </a>

        <button
            type="button"
            class="fu-button secondary"
            data-print-follow-up
            hidden
        >
            Cetak Laporan
        </button>
    </div>

</div>
@endsection

@extends('layouts.picobot')

@section('title', 'Follow-up Rehabilitasi PICOBOT')

@include('patient_follow_ups._assets')

@section('content')

@php
    $options = \App\Support\FollowUpOptions::class;

    $selectedFlags = array_filter(
        (array) old('red_flags', []),
        'is_string'
    );

    $hasEmergency = count(
        array_diff($selectedFlags, ['none'])
    ) > 0;
@endphp

<div class="fu-page">

    {{-- BREADCRUMB --}}
    <nav class="fu-breadcrumb">
        <a href="{{ route('dashboard') }}">Beranda</a>
        <span>/</span>
        <a href="{{ route('patient-follow-ups.index') }}">
            Follow-up Saya
        </a>
        <span>/</span>
        <span>Isi Follow-up</span>
    </nav>

    {{-- HEADER --}}
    <header class="fu-hero">
        <div>
            <span class="fu-eyebrow">
                PICOBOT REHABILITATION SYSTEM
            </span>

            <h1>Follow-up Rehabilitasi Kaki</h1>

            <p>
                Pemantauan gerakan kaki yang terdampak stroke,
                latihan gerak 10 menit, dan latihan berjalan
                30 langkah menggunakan alat PICOBOT.
            </p>
        </div>
    </header>

    {{-- ERROR VALIDASI --}}
    @if($errors->any())
        <div class="fu-notice danger" role="alert">
            <h2>Periksa Kembali Jawaban Anda</h2>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- PETUNJUK --}}
    <div class="fu-notice">
        <h3>Petunjuk Pengisian</h3>

        <p>
            Formulir ini mencatat kondisi pasien dan hasil
            kegiatan rehabilitasi menggunakan alat PICOBOT.
        </p>

        <p>
            Jawablah berdasarkan latihan yang telah dilakukan
            dengan pendampingan terapis atau sesuai arahan
            tenaga rehabilitasi.
        </p>

        <p>
            Jangan melakukan tes gerak atau tes berjalan sendiri
            hanya untuk mengisi formulir.
        </p>
    </div>

    {{-- FORM --}}
    <form
        method="POST"
        action="{{ route('patient-follow-ups.store') }}"
        data-follow-up-form
    >
        @csrf

        <input
            type="hidden"
            name="submission_token"
            value="{{ old('submission_token', $submissionToken) }}"
        >

        {{-- BAGIAN 1 --}}
        <fieldset class="fu-section" id="identitas">
            <legend>1. Identitas dan Kondisi Pasien</legend>

            <p>
                Nama Pasien:
                <strong>{{ $patient->name }}</strong>
            </p>

            <div class="fu-grid">

                <div class="fu-field">
                    <label for="reported_on">
                        Tanggal Follow-up *
                    </label>

                    <input
                        type="date"
                        class="fu-input"
                        id="reported_on"
                        name="reported_on"
                        max="{{ today()->toDateString() }}"
                        value="{{ old(
                            'reported_on',
                            today()->toDateString()
                        ) }}"
                        required
                    >

                    @error('reported_on')
                        <span class="fu-error">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="fu-field">
                    <label for="affected_side">
                        Kaki yang Terdampak Stroke *
                    </label>

                    <select
                        class="fu-input"
                        id="affected_side"
                        name="affected_side"
                        required
                    >
                        <option value="">
                            -- Pilih Kaki --
                        </option>

                        @foreach($options::SIDES as $value => $label)
                            <option
                                value="{{ $value }}"
                                @selected(
                                    old('affected_side') === $value
                                )
                            >
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    @error('affected_side')
                        <span class="fu-error">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

            </div>

            {{-- SKRINING GEJALA BARU --}}
            <div style="margin-top:24px">
                <span class="fu-label" id="red-flags-label">
                    Apakah Ada Gejala Baru atau Mendadak? *
                </span>

                <div
                    class="fu-choices"
                    role="group"
                    aria-labelledby="red-flags-label"
                    data-exclusive-choices="none"
                    data-required-choice-group
                >
                    @foreach($options::RED_FLAGS as $value => $label)
                        <label class="fu-choice">
                            <input
                                type="checkbox"
                                name="red_flags[]"
                                value="{{ $value }}"
                                @checked(in_array(
                                    $value,
                                    $selectedFlags,
                                    true
                                ))
                            >
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>

                @error('red_flags')
                    <span class="fu-error">
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <div
                id="follow-up-emergency"
                class="fu-notice danger"
                role="alert"
                @if(!$hasEmergency) hidden @endif
            >
                <h3>Segera Cari Pertolongan Medis</h3>

                <p>
                    {{ $options::EMERGENCY_MESSAGE }}
                </p>

                <p>
                    Formulir ini tidak menghubungi layanan
                    darurat secara otomatis.
                </p>
            </div>
        </fieldset>

        {{-- BAGIAN 2 --}}
        <fieldset class="fu-section" id="keluhan">
            <legend>2. Keluhan Pasien</legend>

            <p class="fu-muted">
                Pilih keluhan yang dirasakan saat ini.
            </p>

            <span class="fu-label" id="complaints-label">
                Keluhan yang Dialami *
            </span>

            <div
                class="fu-choices"
                role="group"
                aria-labelledby="complaints-label"
                data-exclusive-choices="none"
                data-required-choice-group
            >
                @foreach($options::COMPLAINTS as $value => $label)
                    <label class="fu-choice">
                        <input
                            type="checkbox"
                            name="complaints[]"
                            value="{{ $value }}"
                            @checked(in_array(
                                $value,
                                (array) old('complaints', []),
                                true
                            ))
                        >

                        <span>{{ $label }}</span>
                    </label>
                @endforeach
            </div>

            @error('complaints')
                <span class="fu-error">
                    {{ $message }}
                </span>
            @enderror

            <div class="fu-grid three" style="margin-top:24px">

                @foreach([
                    'pain_level' => 'Tingkat Nyeri',
                    'stiffness_level' => 'Tingkat Kekakuan',
                    'fatigue_level' => 'Tingkat Kelelahan'
                ] as $field => $label)

                    <div class="fu-field">
                        <label for="{{ $field }}">
                            {{ $label }}
                            {{ $field === 'fatigue_level'
                                ? '(opsional)'
                                : '*' }}
                        </label>

                        <select
                            class="fu-input"
                            id="{{ $field }}"
                            name="{{ $field }}"
                            @if($field !== 'fatigue_level') required @endif
                        >
                            <option value="">
                                Pilih Skala
                            </option>

                            @for($score = 0; $score <= 10; $score++)
                                <option
                                    value="{{ $score }}"
                                    @selected(
                                        old($field) !== null
                                        && (string) old($field)
                                        === (string) $score
                                    )
                                >
                                    {{ $score }}
                                    {{ $score === 0
                                        ? '- Tidak Ada'
                                        : '' }}
                                    {{ $score === 10
                                        ? '- Sangat Berat'
                                        : '' }}
                                </option>
                            @endfor
                        </select>

                        @error($field)
                            <span class="fu-error">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                @endforeach

            </div>

            <div class="fu-field" style="margin-top:24px">
                <label for="complaint_notes">
                    Catatan Keluhan Tambahan
                </label>

                <textarea
                    class="fu-input"
                    id="complaint_notes"
                    name="complaint_notes"
                    rows="3"
                    maxlength="2000"
                    placeholder="Contoh: kaki kiri terasa kaku setelah latihan."
                >{{ old('complaint_notes') }}</textarea>
            </div>
        </fieldset>

        {{-- BAGIAN 3 --}}
        <fieldset class="fu-section" id="gerak-kaki">
            <legend>3. Kemampuan Gerak Kaki yang Terdampak Stroke</legend>

            <div class="fu-notice">
                <p>
                    Bagian ini khusus untuk kaki yang terdampak
                    stroke, yaitu kaki kanan atau kaki kiri.
                </p>

                <p>
                    Tidak ada pemeriksaan gerak tangan
                    pada formulir ini.
                </p>
            </div>

            <h3>Gerakan Anggota Gerak Bawah</h3>

            <div class="fu-grid">

                @foreach($options::MOTOR_TASKS as $task => $label)

                    <div class="fu-field">
                        <label for="motor_{{ $task }}">
                            {{ $label }} *
                        </label>

                        <select
                            class="fu-input"
                            id="motor_{{ $task }}"
                            name="motor_abilities[{{ $task }}]"
                            required
                        >
                            <option value="">
                                Pilih Kemampuan
                            </option>

                            @foreach($options::MOTOR_ABILITIES as $value => $ability)
                                <option
                                    value="{{ $value }}"
                                    @selected(
                                        old(
                                            'motor_abilities.'.$task
                                        ) === $value
                                    )
                                >
                                    {{ $ability }}
                                </option>
                            @endforeach
                        </select>

                        @error('motor_abilities.'.$task)
                            <span class="fu-error">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                @endforeach

            </div>
        </fieldset>

        {{-- BAGIAN 4 --}}
        <fieldset class="fu-section" id="tes-picobot">
            <legend>4. Tes Rehabilitasi Menggunakan PICOBOT</legend>

            <div class="fu-notice">
                <h3>Penggunaan Alat PICOBOT</h3>

                <p>
                    Alat rehabilitasi yang digunakan pada
                    kegiatan ini adalah PICOBOT, seperti
                    demonstrasi latihan yang telah dilakukan.
                </p>

                <p>
                    Dua kegiatan yang dicatat:
                    tes gerak kaki 10 menit dan
                    tes jalan 30 langkah.
                </p>

                <p>
                    Pilih hasil sesuai kegiatan yang
                    benar-benar sudah dilakukan.
                </p>
            </div>

            <div class="fu-grid">

                {{-- TES GERAK 10 MENIT --}}
                <div class="fu-field">
                    <label for="movement_10min">
                        Tes Gerak Kaki 10 Menit Menggunakan PICOBOT *
                    </label>

                    <select
                        class="fu-input"
                        id="movement_10min"
                        name="motor_abilities[movement_10min]"
                        required
                    >
                        <option value="">
                            Pilih Hasil Tes
                        </option>

                        @foreach($options::TEST_RESULTS as $value => $label)
                            <option
                                value="{{ $value }}"
                                @selected(
                                    old(
                                        'motor_abilities.movement_10min'
                                    ) === $value
                                )
                            >
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    <span class="fu-hint">
                        Target kegiatan adalah 10 menit
                        gerakan kaki menggunakan PICOBOT
                        sesuai arahan terapis.
                    </span>

                    @error('motor_abilities.movement_10min')
                        <span class="fu-error">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- TES JALAN 30 LANGKAH --}}
                <div class="fu-field">
                    <label for="walk_30steps">
                        Tes Jalan 30 Langkah Menggunakan PICOBOT *
                    </label>

                    <select
                        class="fu-input"
                        id="walk_30steps"
                        name="motor_abilities[walk_30steps]"
                        required
                    >
                        <option value="">
                            Pilih Hasil Tes
                        </option>

                        @foreach($options::TEST_RESULTS as $value => $label)
                            <option
                                value="{{ $value }}"
                                @selected(
                                    old(
                                        'motor_abilities.walk_30steps'
                                    ) === $value
                                )
                            >
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    <span class="fu-hint">
                        Target kegiatan adalah 30 langkah
                        menggunakan PICOBOT dengan
                        pendampingan sesuai kebutuhan.
                    </span>

                    @error('motor_abilities.walk_30steps')
                        <span class="fu-error">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- ALAT BANTU --}}
                <div class="fu-field fu-full">
                    <label for="walking_aid">
                        Penggunaan Alat Rehabilitasi *
                    </label>

                    <select
                        class="fu-input"
                        id="walking_aid"
                        name="walking_aid"
                        required
                    >
                        <option value="">
                            Pilih Penggunaan Alat
                        </option>

                        <option
                            value="picobot"
                            @selected(
                                old('walking_aid') === 'picobot'
                            )
                        >
                            Menggunakan alat rehabilitasi PICOBOT
                        </option>

                        <option
                            value="not_assessed"
                            @selected(
                                old('walking_aid') === 'not_assessed'
                            )
                        >
                            Belum melakukan tes menggunakan PICOBOT
                        </option>
                    </select>

                    <span class="fu-hint">
                        Pilih PICOBOT apabila minimal satu
                        kegiatan tes sudah dilakukan.
                        Pilih belum dilakukan hanya apabila
                        kedua tes belum dilaksanakan.
                    </span>

                    @error('walking_aid')
                        <span class="fu-error">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

            </div>
        </fieldset>

        {{-- BAGIAN 5 --}}
        <fieldset class="fu-section" id="berjalan">
            <legend>5. Kemampuan Berjalan</legend>

            <div class="fu-grid">

                <div class="fu-field">
                    <label for="walking_ability">
                        Kemampuan Berjalan Pasien *
                    </label>

                    <select
                        class="fu-input"
                        id="walking_ability"
                        name="walking_ability"
                        required
                    >
                        <option value="">
                            Pilih Kemampuan
                        </option>

                        @foreach($options::WALKING_ABILITIES as $value => $label)
                            <option
                                value="{{ $value }}"
                                @selected(
                                    old('walking_ability') === $value
                                )
                            >
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    @error('walking_ability')
                        <span class="fu-error">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="fu-field">
                    <label>
                        Alat yang Digunakan pada Tes
                    </label>

                    <div
                        class="fu-notice"
                        style="margin:0"
                    >
                        <strong>PICOBOT</strong>

                        <p class="fu-muted">
                            Alat rehabilitasi kaki
                            pada tes gerak dan tes jalan.
                        </p>
                    </div>
                </div>

            </div>

            <h3 style="margin-top:25px">
                Keluhan Saat Berjalan
            </h3>

            <div
                class="fu-choices"
                data-exclusive-choices="none,not_assessed"
            >
                @foreach($options::GAIT_OBSERVATIONS as $value => $label)

                    <label class="fu-choice">
                        <input
                            type="checkbox"
                            name="gait_observations[]"
                            value="{{ $value }}"
                            @checked(in_array(
                                $value,
                                (array) old(
                                    'gait_observations',
                                    []
                                ),
                                true
                            ))
                        >

                        <span>{{ $label }}</span>
                    </label>

                @endforeach
            </div>

            <div class="fu-grid" style="margin-top:24px">

                <div class="fu-field">
                    <label for="falls_count">
                        Jumlah Jatuh dalam 7 Hari *
                    </label>

                    <input
                        type="number"
                        class="fu-input"
                        id="falls_count"
                        name="falls_count"
                        min="0"
                        max="100"
                        step="1"
                        value="{{ old('falls_count', 0) }}"
                        required
                    >
                </div>

                <div class="fu-field">
                    <label for="near_falls_count">
                        Jumlah Hampir Jatuh dalam 7 Hari *
                    </label>

                    <input
                        type="number"
                        class="fu-input"
                        id="near_falls_count"
                        name="near_falls_count"
                        min="0"
                        max="100"
                        step="1"
                        value="{{ old('near_falls_count', 0) }}"
                        required
                    >
                </div>

            </div>
        </fieldset>

        {{-- BAGIAN 6 --}}
        <fieldset class="fu-section" id="aktivitas">
            <legend>6. Aktivitas Sehari-hari</legend>

            <p class="fu-muted">
                Laporkan kebutuhan bantuan pasien
                dalam kegiatan sehari-hari.
            </p>

            <div class="fu-grid">

                @foreach($options::ACTIVITIES as $task => $label)

                    <div class="fu-field">
                        <label for="activity_{{ $task }}">
                            {{ $label }}
                        </label>

                        <select
                            class="fu-input"
                            id="activity_{{ $task }}"
                            name="activities[{{ $task }}]"
                        >
                            <option value="">
                                Belum Diisi
                            </option>

                            @foreach($options::ACTIVITY_ABILITIES as $value => $ability)
                                <option
                                    value="{{ $value }}"
                                    @selected(
                                        old(
                                            'activities.'.$task
                                        ) === $value
                                    )
                                >
                                    {{ $ability }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                @endforeach

            </div>
        </fieldset>

        {{-- BAGIAN 7 --}}
        <fieldset class="fu-section" id="latihan">
            <legend>7. Riwayat Latihan Rehabilitasi</legend>

            <div class="fu-grid">

                <div class="fu-field">
                    <label for="exercise_days">
                        Jumlah Hari Latihan dalam 7 Hari *
                    </label>

                    <input
                        type="number"
                        class="fu-input"
                        id="exercise_days"
                        name="exercise_days"
                        min="0"
                        max="7"
                        step="1"
                        value="{{ old('exercise_days', 0) }}"
                        required
                    >
                </div>

                <div class="fu-field">
                    <label for="exercise_minutes">
                        Total Durasi Latihan (Menit)
                    </label>

                    <input
                        type="number"
                        class="fu-input"
                        id="exercise_minutes"
                        name="exercise_minutes"
                        min="0"
                        max="10080"
                        step="1"
                        value="{{ old('exercise_minutes') }}"
                    >
                </div>

                <div class="fu-field fu-full">
                    <label for="patient_notes">
                        Catatan Hasil Latihan PICOBOT
                    </label>

                    <textarea
                        class="fu-input"
                        id="patient_notes"
                        name="patient_notes"
                        rows="4"
                        maxlength="3000"
                        placeholder="Contoh: Tes gerak kaki menggunakan PICOBOT selesai 10 menit. Tes jalan baru mencapai sebagian dari target 30 langkah dengan bantuan terapis."
                    >{{ old('patient_notes') }}</textarea>
                </div>

            </div>

            <div class="fu-notice">
                <strong>Perhatian</strong>

                <p>
                    Pastikan seluruh jawaban sesuai
                    dengan kegiatan yang telah dilakukan.
                </p>

                <p>
                    Setelah dikirim, hasil follow-up akan
                    tersimpan dalam sistem dan dapat
                    ditinjau admin.
                </p>
            </div>

            <div class="fu-actions">

                <button
                    type="submit"
                    class="fu-button"
                    data-submit-follow-up
                >
                    Kirim follow-up
                </button>

                <a
                    href="{{ route('patient-follow-ups.index') }}"
                    class="fu-button secondary"
                >
                    Batal
                </a>

            </div>
        </fieldset>

    </form>

</div>

@endsection


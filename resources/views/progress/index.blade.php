
@extends('layouts.picobot')

@section('title', 'Monitoring Progres Pasien | PICOBOT')

@include('patient_follow_ups._assets')

@push('styles')
<style>
    .monitoring-page {
        --primary: #087e8b;
        --dark: #173b5c;
        --muted: #64748b;
        --border: #e2e8f0;
        --surface: #ffffff;
        color: var(--dark);
        padding-bottom: 40px;
    }

    .monitoring-page * {
        box-sizing: border-box;
    }

    .monitoring-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 25px;
        padding: 28px;
        border-radius: 16px;
        background: linear-gradient(120deg, #173b5c, #087e8b);
        color: white;
    }

    .monitoring-header h1 {
        margin: 0 0 8px;
        font-size: clamp(24px, 4vw, 32px);
        color: white;
    }

    .monitoring-header p {
        margin: 0;
        color: #d9f2f4;
    }

    .monitoring-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .monitoring-breadcrumb a {
        color: var(--primary);
        text-decoration: none;
    }

    .monitoring-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 28px;
    }

    .monitoring-stat {
        padding: 22px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 14px;
    }

    .monitoring-stat-label {
        display: block;
        margin-bottom: 10px;
        color: var(--muted);
        font-size: 14px;
    }

    .monitoring-stat-value {
        display: block;
        font-size: 32px;
        font-weight: 700;
        line-height: 1.3;
    }

    .monitoring-stat-description {
        display: block;
        margin-top: 8px;
        color: var(--muted);
        font-size: 13px;
    }

    .monitoring-card {
        padding: 24px;
        margin-bottom: 26px;
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 14px;
    }

    .monitoring-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
    }

    .monitoring-card-header h2 {
        margin: 0 0 5px;
        font-size: 21px;
    }

    .monitoring-description {
        margin: 0;
        color: var(--muted);
        font-size: 14px;
    }

    .monitoring-form {
        display: flex;
        align-items: flex-end;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 22px;
    }

    .monitoring-field {
        flex: 1;
        min-width: 200px;
    }

    .monitoring-field label {
        display: block;
        margin-bottom: 7px;
        font-size: 14px;
        font-weight: 600;
    }

    .monitoring-input {
        width: 100%;
        min-height: 45px;
        padding: 10px 13px;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        background: white;
        color: var(--dark);
        font: inherit;
        font-size: 15px;
    }

    .monitoring-input:focus {
        outline: 3px solid #b5e4e7;
        border-color: var(--primary);
    }

    .monitoring-button {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        min-height: 44px;
        padding: 10px 17px;
        border: 1px solid transparent;
        border-radius: 9px;
        background: var(--primary);
        color: white !important;
        font: inherit;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .monitoring-button:hover {
        background: #066b76;
        color: white;
    }

    .monitoring-button.secondary {
        background: #edf4f6;
        border-color: #dce6ed;
        color: var(--dark) !important;
    }

    .monitoring-table-container {
        width: 100%;
        overflow-x: auto;
    }

    .monitoring-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    .monitoring-table th,
    .monitoring-table td {
        padding: 15px 13px;
        text-align: left;
        vertical-align: middle;
        border-bottom: 1px solid var(--border);
    }

    .monitoring-table th {
        background: #f1f6f8;
        color: #334155;
        font-weight: 700;
        white-space: nowrap;
    }

    .monitoring-table tbody tr:hover {
        background: #f8fbfc;
    }

    .monitoring-patient-name {
        font-weight: 700;
        color: var(--dark);
    }

    .monitoring-muted {
        color: var(--muted);
        font-size: 13px;
    }

    .monitoring-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 7px;
        background: #e8f6ef;
        color: #176744;
        font-size: 12px;
        font-weight: 600;
    }

    .monitoring-badge.warning {
        background: #fff2d6;
        color: #835b12;
    }

    .monitoring-badge.danger {
        background: #ffe8eb;
        color: #a12b3b;
    }

    .monitoring-empty {
        padding: 36px;
        text-align: center;
        color: var(--muted);
    }

    .monitoring-pagination {
        margin-top: 22px;
    }

    .monitoring-pagination svg {
        width: 20px;
        height: 20px;
    }

    .monitoring-alert {
        padding: 15px 18px;
        margin-bottom: 20px;
        border-radius: 10px;
        background: #fff1f2;
        border: 1px solid #fecdd3;
        color: #9f1239;
    }

    .monitoring-section-title {
        margin: 32px 0 18px;
        font-size: 23px;
        font-weight: 700;
    }

    @media (max-width: 900px) {
        .monitoring-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .monitoring-header {
            padding: 22px;
        }

        .monitoring-stats {
            grid-template-columns: 1fr;
        }

        .monitoring-card {
            padding: 17px;
        }

        .monitoring-field {
            min-width: 100%;
        }

        .monitoring-form {
            flex-direction: column;
            align-items: stretch;
        }

        .monitoring-button {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

<div class="monitoring-page">

    {{-- BREADCRUMB --}}
    <nav class="monitoring-breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('dashboard') }}">
            Dashboard
        </a>

        <span>/</span>

        <span>Monitoring Progres</span>
    </nav>

    {{-- HEADER --}}
    <header class="monitoring-header">

        <div>
            <h1>Monitoring Progres Pasien</h1>

            <p>
                Pantau perkembangan rehabilitasi,
                riwayat latihan, serta laporan follow-up pasien.
            </p>
        </div>

        <a
            href="{{ route('patients.index') }}"
            class="monitoring-button secondary"
        >
            Data Pasien
        </a>

    </header>

    {{-- ERROR VALIDASI --}}
    @if($errors->any())

        <div class="monitoring-alert" role="alert">

            <strong>Filter tidak valid:</strong>

            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>

    @endif

    {{-- STATISTIK UTAMA --}}
    <section class="monitoring-stats" aria-label="Ringkasan monitoring">

        <article class="monitoring-stat">

            <span class="monitoring-stat-label">
                Total Pasien
            </span>

            <strong class="monitoring-stat-value">
                {{ number_format($stats['patients'] ?? 0, 0, ',', '.') }}
            </strong>

            <span class="monitoring-stat-description">
                Seluruh pasien terdaftar
            </span>

        </article>

        <article class="monitoring-stat">

            <span class="monitoring-stat-label">
                Pasien Aktif
            </span>

            <strong class="monitoring-stat-value">
                {{ number_format($stats['active_7_days'] ?? 0, 0, ',', '.') }}
            </strong>

            <span class="monitoring-stat-description">
                Memiliki sesi latihan dalam 7 hari terakhir
            </span>

        </article>

        <article class="monitoring-stat">

            <span class="monitoring-stat-label">
                Total Sesi Latihan
            </span>

            <strong class="monitoring-stat-value">
                {{ number_format($stats['sessions_30_days'] ?? 0, 0, ',', '.') }}
            </strong>

            <span class="monitoring-stat-description">
                Sesi latihan dalam 30 hari terakhir
            </span>

        </article>

        <article class="monitoring-stat">

            <span class="monitoring-stat-label">
                Follow-up 30 Hari
            </span>

            <strong class="monitoring-stat-value">
                {{ number_format($stats['follow_ups_30_days'] ?? 0, 0, ',', '.') }}
            </strong>

            <span class="monitoring-stat-description">
                Laporan kondisi pasien
            </span>

        </article>

        <article class="monitoring-stat">

            <span class="monitoring-stat-label">
                Menunggu Tinjauan
            </span>

            <strong class="monitoring-stat-value">
                {{ number_format($stats['pending_follow_ups'] ?? 0, 0, ',', '.') }}
            </strong>

            <span class="monitoring-stat-description">
                Seluruh laporan yang belum ditinjau
            </span>

        </article>

        <article class="monitoring-stat">

            <span class="monitoring-stat-label">
                Tanda Bahaya Belum Ditinjau
            </span>

            <strong class="monitoring-stat-value">
                {{ number_format($stats['urgent_follow_ups'] ?? 0, 0, ',', '.') }}
            </strong>

            <span class="monitoring-stat-description">
                Memerlukan perhatian segera
            </span>

        </article>

    </section>

    {{-- DAFTAR PASIEN --}}
    <section class="monitoring-card" id="daftar-pasien">

        <div class="monitoring-card-header">

            <div>
                <h2>Daftar Progres Pasien</h2>

                <p class="monitoring-description">
                    Lihat aktivitas latihan dan status follow-up setiap pasien.
                </p>
            </div>

        </div>

        {{-- FILTER PENCARIAN --}}
        <form
            method="GET"
            action="{{ route('progress.index') }}#daftar-pasien"
            class="monitoring-form"
        >

            <div class="monitoring-field">

                <label for="search-patient">
                    Cari Pasien
                </label>

                <input
                    type="search"
                    id="search-patient"
                    name="search"
                    class="monitoring-input"
                    placeholder="Nama atau nomor rekam medis..."
                    maxlength="120"
                    value="{{ $search ?? '' }}"
                >

                <input
                    type="hidden"
                    name="follow_up_status"
                    value="{{ $followUpFilter ?? 'pending' }}"
                >

            </div>

            <button
                type="submit"
                class="monitoring-button"
            >
                Cari
            </button>

            <a
                href="{{ route('progress.index') }}#daftar-pasien"
                class="monitoring-button secondary"
            >
                Reset
            </a>

        </form>

        {{-- TABEL PASIEN --}}
        <div class="monitoring-table-container">

            <table class="monitoring-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>No. Rekam Medis</th>
                        <th>Nama Pasien</th>
                        <th>Jenis Kelamin</th>
                        <th>Total Sesi</th>
                        <th>Follow-up</th>
                        <th>Status Follow-up</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($patients as $patient)

                        @php
                            $totalSessions = $patient->exerciseHistories->count();

                            $totalFollowUps = $patient->follow_ups_count ?? 0;

                            $pendingFollowUps = $patient->pending_follow_ups_count ?? 0;
                        @endphp

                        <tr>

                            {{-- NOMOR --}}
                            <td>
                                {{ $patients->firstItem() + $loop->index }}
                            </td>

                            {{-- NOMOR REKAM MEDIS --}}
                            <td>
                                <strong>
                                    {{ $patient->medical_record_number }}
                                </strong>
                            </td>

                            {{-- NAMA PASIEN --}}
                            <td>
                                <span class="monitoring-patient-name">
                                    {{ $patient->name }}
                                </span>
                            </td>

                            {{-- JENIS KELAMIN --}}
                            <td>
                                {{ $patient->gender ?: 'Belum diisi' }}
                            </td>

                            {{-- TOTAL SESI --}}
                            <td>

                                <strong>
                                    {{ $totalSessions }}
                                </strong>

                                <br>

                                <span class="monitoring-muted">
                                    Sesi tercatat
                                </span>

                            </td>

                            {{-- JUMLAH FOLLOW-UP --}}
                            <td>

                                <strong>
                                    {{ $totalFollowUps }} laporan
                                </strong>

                                <br>

                                <span class="monitoring-muted">
                                    {{ $pendingFollowUps }} menunggu tinjauan
                                </span>

                            </td>

                            {{-- STATUS FOLLOW-UP --}}
                            <td>

                                @if($pendingFollowUps > 0)

                                    <span class="monitoring-badge warning">
                                        Perlu Ditinjau
                                    </span>

                                @elseif($totalFollowUps > 0)

                                    <span class="monitoring-badge">
                                        Semua Ditinjau
                                    </span>

                                @else

                                    <span class="monitoring-badge warning">
                                        Belum Ada Follow-up
                                    </span>

                                @endif

                            </td>

                            {{-- AKSI --}}
                            <td>

                                <a
                                    href="{{ route('progress.show', $patient) }}"
                                    class="monitoring-button"
                                >
                                    Lihat Progres
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="8"
                                class="monitoring-empty"
                            >
                                Belum ada data pasien yang sesuai.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($patients->hasPages())

            <div class="monitoring-pagination">
                {{ $patients->links() }}
            </div>

        @endif

    </section>

    {{-- ANTREAN FOLLOW-UP --}}
    <h2 class="monitoring-section-title">
        Monitoring Follow-up Pasien
    </h2>

    {{-- 
        Partial ini menampilkan:
        - Statistik laporan follow-up
        - Laporan yang menunggu tinjauan
        - Laporan dengan tanda bahaya
        - Filter tanggal dan status
        - Link pemeriksaan MMT, MAS, dan gait
    --}}
    @include('progress._follow_up_queue')

</div>

@endsection

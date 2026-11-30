@extends('layouts.picobot')

@section('title', 'Follow-up Saya | PICOBOT')

@include('patient_follow_ups._assets')

@section('content')
@php
    $options = \App\Support\FollowUpOptions::class;
    $latest = $followUpSummary['latest'] ?? null;
    $latestReview = $followUpSummary['latest_review'] ?? null;
@endphp

<div class="fu-page">
    <nav class="fu-breadcrumb">
        <a href="{{ route('dashboard') }}">Beranda</a>
        <span>/</span>
        <span>Follow-up Saya</span>
    </nav>

    <header class="fu-hero">
        <div>
            <h1>Follow-up Saya</h1>
            <p>Riwayat jawaban dan tindak lanjut dari tim rehabilitasi.</p>
        </div>

        @if($patient)
            <a class="fu-button" href="{{ route('patient-follow-ups.create') }}">
                Isi Follow-up
            </a>
        @endif
    </header>

    @if(session('success'))
        <div class="fu-notice success" role="status">{{ session('success') }}</div>
    @endif

    @unless($patient)
        <section class="fu-card">
            <h2>Lengkapi profil pasien terlebih dahulu</h2>
            <a class="fu-button" href="{{ route('patient-profile.edit') }}">
                Lengkapi Profil
            </a>
        </section>
    @else
        <section class="fu-stats">
            <div class="fu-stat">
                <small>Follow-up 30 hari</small>
                <strong>{{ $followUpSummary['total'] }}</strong>
            </div>
            <div class="fu-stat">
                <small>Menunggu tinjauan dalam 30 hari</small>
                <strong>{{ $followUpSummary['pending'] }}</strong>
            </div>
            <div class="fu-stat">
                <small>Nyeri terakhir dalam 30 hari</small>
                <strong>{{ $latest ? $latest->pain_level.'/10' : '—' }}</strong>
            </div>
        </section>

        @if($latestReview)
            <section class="fu-card">
                <h2>Tinjauan terbaru dalam 30 hari</h2>
                <p class="fu-text">{{ \Illuminate\Support\Str::limit($latestReview->review_notes, 280) }}</p>
                <a href="{{ route('patient-follow-ups.show', $latestReview) }}">
                    Baca tinjauan lengkap
                </a>
            </section>
        @endif

        <section class="fu-card">
            <h2>Riwayat jawaban</h2>

            <form class="fu-filter" method="GET"
                  action="{{ route('patient-follow-ups.index') }}">
                <div>
                    <label for="status">Status laporan</label>
                    <select class="fu-input" id="status" name="status">
                        @foreach([
                            'all' => 'Semua laporan',
                            'pending' => 'Menunggu tinjauan',
                            'reviewed' => 'Sudah ditinjau',
                            'urgent' => 'Ada gejala baru',
                        ] as $value => $label)
                            <option value="{{ $value }}" @selected($status === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button class="fu-button secondary" type="submit">Terapkan</button>
            </form>

            <div class="fu-table">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Keluhan</th>
                            <th>Nyeri / kaku</th>
                            <th>Status</th>
                            <th>Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($followUps as $followUp)
                            <tr>
                                <td>{{ $followUp->reported_on->format('d/m/Y') }}</td>
                                <td>
                                    {{ collect($followUp->complaints)->map(fn($value) => $options::COMPLAINTS[$value] ?? $value)->join(', ') }}
                                </td>
                                <td>{{ $followUp->pain_level }}/10 · {{ $followUp->stiffness_level }}/10</td>
                                <td>
                                    <span class="fu-badge {{ $followUp->reviewed_at ? 'reviewed' : '' }}">
                                        {{ $followUp->status_label }}
                                    </span>
                                    @if($followUp->has_red_flags)
                                        <br><span class="fu-badge urgent">Gejala baru dilaporkan</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('patient-follow-ups.show', $followUp) }}">
                                        Lihat
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">Belum ada laporan yang sesuai dengan filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="fu-pagination">{{ $followUps->links() }}</div>
        </section>

        <a class="fu-button secondary" href="{{ route('progress.mine') }}">
            Lihat Progres Saya
        </a>
    @endunless
</div>
@endsection
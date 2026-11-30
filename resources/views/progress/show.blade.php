
@extends('layouts.picobot')

@section('title', ($isOwnProgress ? 'Progres Saya' : 'Progres Pasien') . ' | PICOBOT')

@include('patient_follow_ups._assets')

@push('styles')
<style>
    .progress-page { color: #19344d; }
    .progress-page * { box-sizing: border-box; }
    .progress-page .muted { color: #64748b; font-size: 13px; }
    .progress-page .section-title { font-size: 21px; margin: 28px 0 16px; }
    .progress-page .period-tabs { display: flex; gap: 8px; flex-wrap: wrap; }
    .progress-page .period-tabs a {
        display: inline-block; padding: 10px 15px; border-radius: 8px;
        text-decoration: none; font-size: 13px; font-weight: 600;
        background: #edf1f5; color: #526a7e;
    }
    .progress-page .period-tabs a.active { background: #087e8b; color: white; }
    .progress-page .stats.four {
        display: grid; grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px; margin: 22px 0;
    }
    .progress-page .stat-card {
        min-width: 0; background: white; border: 1px solid #e2e8f0;
        border-radius: 13px; padding: 20px;
    }
    .progress-page .stat-card small { font-size: 13px; color: #64748b; }
    .progress-page .stat-card h2 { margin: 10px 0; font-size: 27px; }
    .progress-page .stat-card .sub { font-size: 12px; color: #64748b; }
    .progress-page .status-panel {
        padding: 22px; margin: 22px 0; background: white;
        border: 1px solid #e2e8f0; border-radius: 12px;
    }
    .progress-page .status-panel.membaik { border-left: 5px solid #218653; }
    .progress-page .status-panel.stabil { border-left: 5px solid #087e8b; }
    .progress-page .status-panel.perlu_perhatian { border-left: 5px solid #dc4545; }
    .progress-page .status-panel.belum_cukup_data { border-left: 5px solid #a4b1be; }
    .progress-page .status-panel ul { margin: 12px 0 0 22px; line-height: 1.8; }
    .progress-page .disclaimer { margin-top: 14px; font-size: 12px; color: #64748b; }
    .progress-page .trend-grid {
        display: grid; grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px; margin-bottom: 24px;
    }
    .progress-page .trend-card {
        background: white; padding: 22px;
        border: 1px solid #e2e8f0; border-radius: 13px;
    }
    .progress-page .trend-card small { font-size: 13px; color: #64748b; }
    .progress-page .trend-card .values {
        display: flex; align-items: center; flex-wrap: wrap;
        gap: 10px; margin: 15px 0; font-size: 25px; font-weight: 700;
    }
    .progress-page .trend-good { color: #218653; }
    .progress-page .trend-bad { color: #dc4545; }
    .progress-page .trend-flat { color: #64748b; }
    .progress-page .chart-grid {
        display: grid; grid-template-columns: 3fr 2fr;
        gap: 18px; margin-bottom: 24px;
    }
    .progress-page .chart-box { height: 280px; position: relative; }
    .progress-page .two-col {
        display: grid; grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px; margin-top: 24px;
    }
    .progress-page .content-card {
        min-width: 0; background: white; border: 1px solid #e2e8f0;
        border-radius: 13px; padding: 22px;
    }
    .progress-page .card-header { margin-bottom: 20px; }
    .progress-page .card-header h3 { font-size: 18px; margin-bottom: 7px; }
    .progress-page .card-header p { color: #64748b; font-size: 13px; }
    .progress-page .table-wrapper { overflow-x: auto; }
    .progress-page table { width: 100%; border-collapse: collapse; font-size: 13px; }
    .progress-page th, .progress-page td {
        padding: 12px; border-bottom: 1px solid #e2e8f0;
        text-align: left; vertical-align: top;
    }
    .progress-page th { background: #f1f6f8; }
    .progress-page .form-actions {
        display: flex; flex-wrap: wrap; gap: 12px; margin-top: 28px;
    }
    .progress-page .action-link {
        display: inline-flex; align-items: center; padding: 12px 18px;
        border-radius: 8px; text-decoration: none; font-size: 13px;
        font-weight: 600; background: #087e8b; color: white;
    }
    .progress-page .action-link.secondary {
        background: #edf1f5; color: #19344d;
    }
    .progress-page .empty { padding: 28px; text-align: center; color: #64748b; }
    @media(max-width: 950px) {
        .progress-page .stats.four { grid-template-columns: repeat(2, 1fr); }
        .progress-page .trend-grid, .progress-page .chart-grid,
        .progress-page .two-col { grid-template-columns: 1fr; }
    }
    @media(max-width: 600px) {
        .progress-page .stats.four { grid-template-columns: 1fr; }
        .progress-page .content-card { padding: 17px; }
    }
</style>
@endpush

@section('content')
<div class="progress-page">

    @php
        $indexRoute = $isOwnProgress ? 'progress.mine' : 'progress.show';
        $routeParams = $isOwnProgress ? [] : [$patient?->id];
        $periodOptions = [
            7 => '7 Hari',
            30 => '30 Hari',
            90 => '90 Hari',
            'all' => 'Semua'
        ];
        $activePeriod = $period ?? 'all';
    @endphp

    <section class="welcome">
        <h1>
            {{ $isOwnProgress ? 'Progres Rehabilitasi Saya' : 'Progres Rehabilitasi Pasien' }}
        </h1>
        <p>
            Monitoring hasil follow-up pasien dan perkembangan
            latihan rehabilitasi berdasarkan periode yang dipilih.
        </p>
    </section>

    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <span>/</span>

        @if($isOwnProgress)
            <span>Progres Saya</span>
        @else
            <a href="{{ route('progress.index') }}">Monitoring Progres</a>
            <span>/</span>
            <span>{{ $patient?->name }}</span>
        @endif
    </nav>

    @if(!$patient)
        <section class="content-card">
            <div class="empty">
                Akun Anda belum terhubung dengan data pasien.
                <p>
                    <a href="{{ route('patient-profile.edit') }}">
                        Lengkapi Profil Pasien
                    </a>
                </p>
            </div>
        </section>
    @else

        @php
            $totals = $summary['totals'];
            $pain = $summary['trend']['pain'];
            $duration = $summary['trend']['duration'];
            $status = $summary['status'];
        @endphp

        <section class="content-card" style="margin-bottom:24px">
            <div class="card-header">
                <h3>{{ $patient->name }}</h3>
                <p>
                    {{ $patient->medical_record_number }} &middot;

                    @if($period === null)
                        Seluruh riwayat
                    @else
                        Periode
                        {{ $summary['period']['start']->format('d/m/Y') }}
                        &ndash;
                        {{ $summary['period']['end']->format('d/m/Y') }}
                    @endif
                </p>
            </div>

            <nav class="period-tabs" aria-label="Pilih periode monitoring">
                @foreach($periodOptions as $value => $label)
                    <a
                        href="{{ route($indexRoute, array_merge($routeParams, ['period' => $value])) }}"
                        class="{{ (string) $activePeriod === (string) $value ? 'active' : '' }}"
                        @if((string) $activePeriod === (string) $value)
                            aria-current="page"
                        @endif
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </section>

        {{-- MONITORING JAWABAN FOLLOW-UP PASIEN --}}
        @if($followUpSummary)
            @include('progress._follow_up_summary')
        @endif

        <h2 class="section-title">
            Progres Berdasarkan Sesi Latihan
        </h2>

        @if($totals['sessions'] === 0)
            <section class="content-card">
                <div class="empty">
                    <p>Belum ada latihan yang tercatat pada periode ini.</p>

                    @if($totals['last_session_at'])
                        <p>
                            Latihan terakhir:
                            {{ $totals['last_session_at']->format('d/m/Y') }}
                        </p>
                    @endif

                    @if($isOwnProgress)
                        <p>
                            Sesi latihan akan dicatat oleh petugas rehabilitasi.
                        </p>
                    @endif
                </div>
            </section>
        @else

            {{-- STATUS PROGRES --}}
            <section class="status-panel {{ $status['key'] }}">
                <h3>
                    Status Progres:
                    @include('progress._status_badge', ['status' => $status])
                </h3>

                <ul>
                    @foreach($status['reasons'] as $reason)
                        <li>{{ $reason }}</li>
                    @endforeach
                </ul>

                <p class="disclaimer">
                    Status ini merupakan indikator otomatis berdasarkan
                    data latihan, bukan diagnosis atau keputusan klinis.
                    Evaluasi terapi tetap dilakukan oleh tenaga kesehatan.
                </p>
            </section>

            {{-- STATISTIK LATIHAN --}}
            <section class="stats four">
                <div class="stat-card">
                    <small>Total Sesi</small>
                    <h2>{{ $totals['sessions'] }}</h2>
                    <span class="sub">
                        {{ $totals['sessions_per_week'] }} sesi/minggu
                    </span>
                </div>

                <div class="stat-card">
                    <small>Total Durasi</small>
                    <h2>
                        {{ $totals['total_minutes'] }}
                        <span style="font-size:14px">menit</span>
                    </h2>
                    <span class="sub">
                        Rata-rata {{ $totals['average_duration'] }} menit/sesi
                    </span>
                </div>

                <div class="stat-card">
                    <small>Hari Aktif Berlatih</small>
                    <h2>
                        {{ $totals['active_days'] }}
                        @if($summary['period']['length_days'] !== null)
                            <span style="font-size:14px">
                                / {{ $summary['period']['length_days'] }} hari
                            </span>
                        @endif
                    </h2>
                    <span class="sub">
                        @if($totals['days_since_last'] !== null)
                            Terakhir
                            {{ $totals['days_since_last'] === 0
                                ? 'hari ini'
                                : $totals['days_since_last'].' hari lalu' }}
                        @else
                            Belum ada tanggal latihan
                        @endif
                    </span>
                </div>

                <div class="stat-card">
                    <small>Rata-rata Tingkat Nyeri</small>
                    <h2>
                        {{ $totals['average_pain'] ?? '-' }}
                        <span style="font-size:14px">/ 10</span>
                    </h2>
                    <span class="sub">
                        Berdasarkan sesi latihan yang memiliki data nyeri.
                    </span>
                </div>
            </section>

            {{-- TREN PROGRES --}}
            <section class="trend-grid">
                <article class="trend-card">
                    <small>Tren Nyeri — Paruh Awal ke Paruh Akhir</small>

                    @if($pain)
                        @php
                            $painClass = match($pain['direction']) {
                                'turun' => 'trend-good',
                                'naik' => 'trend-bad',
                                default => 'trend-flat',
                            };
                        @endphp

                        <div class="values">
                            {{ $pain['earlier'] }}
                            <span>→</span>
                            <span class="{{ $painClass }}">
                                {{ $pain['recent'] }}
                            </span>
                        </div>

                        <p class="muted">
                            Selisih
                            {{ $pain['delta'] > 0 ? '+' : '' }}{{ $pain['delta'] }}
                            poin ({{ ucfirst($pain['direction']) }})
                        </p>
                    @else
                        <div class="values trend-flat">
                            Belum cukup data
                        </div>
                        <p class="muted">
                            Minimal 4 sesi yang memiliki skor nyeri.
                        </p>
                    @endif
                </article>

                <article class="trend-card">
                    <small>Tren Durasi — Paruh Awal ke Paruh Akhir</small>

                    @if($duration)
                        @php
                            $durationClass = match($duration['direction']) {
                                'naik' => 'trend-good',
                                'turun' => 'trend-bad',
                                default => 'trend-flat',
                            };
                        @endphp

                        <div class="values">
                            {{ $duration['earlier'] }}
                            <span>→</span>
                            <span class="{{ $durationClass }}">
                                {{ $duration['recent'] }}
                            </span>
                            <span style="font-size:13px">menit</span>
                        </div>

                        <p class="muted">
                            Perubahan
                            {{ $duration['change_percent'] > 0 ? '+' : '' }}{{ $duration['change_percent'] }}%
                        </p>
                    @else
                        <div class="values trend-flat">
                            Belum cukup data
                        </div>
                        <p class="muted">
                            Minimal 4 sesi latihan untuk perbandingan.
                        </p>
                    @endif
                </article>
            </section>

            {{-- GRAFIK SESI --}}
            <section class="chart-grid">
                <div class="content-card">
                    <div class="card-header">
                        <h3>Durasi dan Nyeri per Sesi</h3>
                        <p>Batang: durasi. Garis: tingkat nyeri (0–10).</p>
                    </div>

                    <div class="chart-box">
                        <canvas
                            id="sessionChart"
                            role="img"
                            aria-label="Grafik durasi dan tingkat nyeri setiap sesi"
                        ></canvas>
                    </div>
                </div>

                <div class="content-card">
                    <div class="card-header">
                        <h3>Distribusi Intensitas</h3>
                        <p>Jumlah sesi berdasarkan intensitas latihan.</p>
                    </div>

                    <div class="chart-box">
                        <canvas
                            id="intensityChart"
                            role="img"
                            aria-label="Grafik distribusi intensitas latihan"
                        ></canvas>
                    </div>
                </div>
            </section>

            {{-- REKAP MINGGUAN --}}
            <section class="two-col">
                <div class="content-card">
                    <div class="card-header">
                        <h3>Rekap Mingguan</h3>
                        <p>Periode Senin sampai Minggu.</p>
                    </div>

                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Minggu</th>
                                    <th>Sesi</th>
                                    <th>Durasi</th>
                                    <th>Nyeri</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($summary['weekly'] as $week)
                                    <tr>
                                        <td>
                                            {{ $week['week_start']->format('d/m') }}
                                            –
                                            {{ $week['week_end']->format('d/m/Y') }}
                                        </td>
                                        <td>{{ $week['sessions'] }}</td>
                                        <td>{{ $week['minutes'] }} menit</td>
                                        <td>
                                            {{ $week['average_pain'] !== null
                                                ? $week['average_pain'].' / 10'
                                                : '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4">Belum ada rekap.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="content-card">
                    <div class="card-header">
                        <h3>Per Jenis Latihan</h3>
                        <p>Diurutkan berdasarkan frekuensi latihan.</p>
                    </div>

                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Jenis</th>
                                    <th>Sesi</th>
                                    <th>Rata-rata Durasi</th>
                                    <th>Nyeri</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($summary['by_exercise'] as $exercise)
                                    <tr>
                                        <td>
                                            {{ $exercise['name'] }}
                                            <br>
                                            <span class="muted">
                                                Terakhir
                                                {{ $exercise['last_at']->format('d/m/Y') }}
                                            </span>
                                        </td>
                                        <td>{{ $exercise['sessions'] }}</td>
                                        <td>
                                            {{ $exercise['average_duration'] }}
                                            menit
                                        </td>
                                        <td>
                                            {{ $exercise['average_pain'] !== null
                                                ? $exercise['average_pain'].' / 10'
                                                : '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4">Belum ada data.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

        @endif

        <div class="form-actions">
            @if($isOwnProgress)
                <a href="{{ route('dashboard') }}"
                   class="action-link secondary">
                    Kembali
                </a>

                <a href="{{ route('my-exercise-histories.index') }}"
                   class="action-link">
                    Riwayat Latihan Saya
                </a>
            @else
                <a href="{{ route('progress.index') }}"
                   class="action-link secondary">
                    Kembali
                </a>

                <a href="{{ route('patients.show', $patient) }}"
                   class="action-link">
                    Data Pasien
                </a>

                <a
                    href="{{ route('exercise-histories.index', ['search' => $patient->medical_record_number]) }}"
                    class="action-link"
                >
                    Riwayat Latihan
                </a>
            @endif
        </div>

    @endif
</div>
@endsection

@if($patient && $summary && $summary['totals']['sessions'] > 0)
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (typeof Chart === 'undefined') return;

                const chartData = @json($summary['chart']);
                const intensity = @json($summary['intensity']);

                Chart.defaults.font.family = "'Inter', sans-serif";
                Chart.defaults.color = '#64748b';

                const sessionCanvas = document.getElementById('sessionChart');

                if (sessionCanvas) {
                    new Chart(sessionCanvas, {
                        data: {
                            labels: chartData.labels,
                            datasets: [
                                {
                                    type: 'bar',
                                    label: 'Durasi (menit)',
                                    data: chartData.duration,
                                    backgroundColor: 'rgba(8,126,139,0.25)',
                                    borderColor: '#087e8b',
                                    borderWidth: 1,
                                    borderRadius: 4,
                                    yAxisID: 'yDuration',
                                    order: 2
                                },
                                {
                                    type: 'line',
                                    label: 'Tingkat Nyeri',
                                    data: chartData.pain,
                                    borderColor: '#dc4545',
                                    backgroundColor: '#dc4545',
                                    tension: 0.3,
                                    spanGaps: true,
                                    yAxisID: 'yPain',
                                    order: 1
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: {
                                mode: 'index',
                                intersect: false
                            },
                            plugins: {
                                legend: { position: 'bottom' }
                            },
                            scales: {
                                yDuration: {
                                    position: 'left',
                                    beginAtZero: true,
                                    title: {
                                        display: true,
                                        text: 'Menit'
                                    }
                                },
                                yPain: {
                                    position: 'right',
                                    min: 0,
                                    max: 10,
                                    title: {
                                        display: true,
                                        text: 'Nyeri'
                                    },
                                    grid: {
                                        drawOnChartArea: false
                                    }
                                }
                            }
                        }
                    });
                }

                const intensityCanvas = document.getElementById('intensityChart');

                if (intensityCanvas) {
                    new Chart(intensityCanvas, {
                        type: 'doughnut',
                        data: {
                            labels: Object.keys(intensity),
                            datasets: [{
                                data: Object.values(intensity),
                                backgroundColor: [
                                    '#34b37a',
                                    '#e3a63b',
                                    '#dc4545'
                                ],
                                borderWidth: 0
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '62%',
                            plugins: {
                                legend: { position: 'bottom' }
                            }
                        }
                    });
                }
            });
        </script>
    @endpush
@endif

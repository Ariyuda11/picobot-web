
@include('patient_follow_ups._assets')

@php
    $options = \App\Support\FollowUpOptions::class;

    $records = $followUpSummary['records'];

    $latest = $followUpSummary['latest'];

    $latestReview = $followUpSummary['latest_review'];

    $chartReports = $records->take(-60)->values();

    $chartCount = $chartReports->count();

    $painPoints = $chartReports->map(
        fn($row, $i) =>
            (56 + (
                $chartCount > 1
                    ? $i * 640 / ($chartCount - 1)
                    : 320
            ))
            .','.
            (200 - $row->pain_level * 16)
    )->implode(' ');

    $stiffnessPoints = $chartReports->map(
        fn($row, $i) =>
            (56 + (
                $chartCount > 1
                    ? $i * 640 / ($chartCount - 1)
                    : 320
            ))
            .','.
            (200 - $row->stiffness_level * 16)
    )->implode(' ');
@endphp

<section class="fu-page" id="follow-up-progress">

    <div class="fu-card">

        {{-- HEADER --}}
        <div class="fu-heading">

            <div>
                <h2>Monitoring Perkembangan Follow-up</h2>

                <p class="fu-muted">
                    Pemantauan kondisi kaki yang terdampak stroke,
                    tes gerak 10 menit, tes jalan 30 langkah,
                    serta keluhan pasien.
                </p>
            </div>

            @if($isOwnProgress)
                <a
                    class="fu-button"
                    href="{{ route('patient-follow-ups.create') }}"
                >
                    Isi Follow-up
                </a>
            @endif

        </div>

        {{-- BELUM ADA DATA --}}
        @if($followUpSummary['total'] === 0)

            <div class="fu-empty">

                <h3>Belum Ada Data Follow-up</h3>

                <p>
                    Belum ada laporan kondisi pasien
                    pada periode yang dipilih.
                </p>

                @if($isOwnProgress)
                    <a
                        class="fu-button"
                        href="{{ route('patient-follow-ups.create') }}"
                    >
                        Isi Follow-up Pertama
                    </a>
                @endif

            </div>

        @else

            {{-- STATISTIK --}}
            <div class="fu-stats">

                <div class="fu-stat">

                    <small>Total Follow-up</small>

                    <strong>
                        {{ $followUpSummary['total'] }}
                    </strong>

                    <small>Laporan dalam periode</small>

                </div>

                <div class="fu-stat">

                    <small>Menunggu Tinjauan</small>

                    <strong>
                        {{ $followUpSummary['pending'] }}
                    </strong>

                    <small>Belum ditinjau petugas</small>

                </div>

                <div class="fu-stat">

                    <small>Tingkat Nyeri Terakhir</small>

                    <strong>
                        {{ $latest ? $latest->pain_level.'/10' : '-' }}
                    </strong>

                    <small>Skala laporan mandiri pasien</small>

                </div>

            </div>

            {{-- HASIL TES TERAKHIR --}}
            @if($latest)

                @php
                    $latestMotor = $latest->motor_abilities ?? [];

                    $movementResult = data_get(
                        $latestMotor,
                        'movement_10min'
                    );

                    $walkingResult = data_get(
                        $latestMotor,
                        'walk_30steps'
                    );
                @endphp

                <h3 style="margin-top:25px">
                    Hasil Tes Rehabilitasi Terakhir
                </h3>

                <p class="fu-muted">
                    Tanggal laporan:
                    {{ $latest->reported_on->format('d/m/Y') }}

                    &middot;

                    Kaki:
                    {{ $options::SIDES[$latest->affected_side]
                        ?? 'Belum diketahui' }}
                </p>

                <div class="fu-grid" style="margin-top:16px">

                    {{-- TES GERAK 10 MENIT --}}
                    <div class="fu-stat">

                        <small>
                            Tes Gerak Kaki 10 Menit
                        </small>

                        <h3 style="margin-top:12px">
                            {{ $movementResult !== null
                                ? ($options::TEST_RESULTS[$movementResult]
                                    ?? 'Belum dinilai')
                                : 'Belum dinilai' }}
                        </h3>

                        <p class="fu-muted">
                            Hasil kegiatan gerakan kaki
                            yang terdampak stroke.
                        </p>

                    </div>

                    {{-- TES JALAN 30 LANGKAH --}}
                    <div class="fu-stat">

                        <small>
                            Tes Jalan 30 Langkah
                        </small>

                        <h3 style="margin-top:12px">
                            {{ $walkingResult !== null
                                ? ($options::TEST_RESULTS[$walkingResult]
                                    ?? 'Belum dinilai')
                                : 'Belum dinilai' }}
                        </h3>

                        <p class="fu-muted">
                            Hasil kegiatan berjalan sesuai
                            laporan pasien.
                        </p>

                    </div>

                </div>

            @endif

            {{-- GRAFIK NYERI DAN KEKAKUAN --}}
            <h3 style="margin-top:30px">
                Grafik Nyeri dan Kekakuan
            </h3>

            <p class="fu-muted">
                Garis biru: tingkat nyeri.
                Garis ungu: tingkat kekakuan.
                Skala 0–10.
            </p>

            @if($records->count() > 60)
                <p class="fu-muted">
                    Grafik menampilkan 60 laporan terakhir.
                </p>
            @endif

            <svg
                class="fu-chart"
                viewBox="0 0 750 250"
                role="img"
                aria-labelledby="follow-chart-title"
            >
                <title id="follow-chart-title">
                    Grafik perkembangan tingkat nyeri
                    dan kekakuan berdasarkan laporan follow-up pasien.
                </title>

                {{-- GARIS SKALA --}}
                @foreach([0, 5, 10] as $tick)

                    <line
                        x1="56"
                        x2="696"
                        y1="{{ 200 - $tick * 16 }}"
                        y2="{{ 200 - $tick * 16 }}"
                    />

                    <text
                        x="24"
                        y="{{ 205 - $tick * 16 }}"
                    >
                        {{ $tick }}
                    </text>

                @endforeach

                {{-- GARIS KEKAKUAN --}}
                <polyline
                    points="{{ $stiffnessPoints }}"
                    style="
                        stroke:#7c519b;
                        stroke-width:3;
                        stroke-dasharray:7 5;
                        fill:none;
                    "
                />

                {{-- GARIS NYERI --}}
                <polyline
                    points="{{ $painPoints }}"
                    style="
                        stroke:#087e8b;
                        stroke-width:3;
                        fill:none;
                    "
                />

                {{-- TITIK DATA --}}
                @foreach($chartReports as $i => $report)

                    @php
                        $x = 56 + (
                            $chartCount > 1
                                ? $i * 640 / ($chartCount - 1)
                                : 320
                        );
                    @endphp

                    <circle
                        cx="{{ $x }}"
                        cy="{{ 200 - $report->pain_level * 16 }}"
                        r="4"
                        fill="#087e8b"
                    />

                    <circle
                        cx="{{ $x }}"
                        cy="{{ 200 - $report->stiffness_level * 16 }}"
                        r="3"
                        fill="#7c519b"
                    />

                @endforeach

                {{-- LABEL TANGGAL --}}
                @if($chartReports->isNotEmpty())

                    <text x="56" y="232">
                        {{ $chartReports->first()->reported_on->format('d/m/Y') }}
                    </text>

                    <text
                        x="696"
                        y="232"
                        text-anchor="end"
                    >
                        {{ $chartReports->last()->reported_on->format('d/m/Y') }}
                    </text>

                @endif

            </svg>

            {{-- SELISIH NYERI --}}
            <p class="fu-muted">

                Selisih nyeri antara laporan awal dan akhir:

                @if($followUpSummary['pain_change'] === null)

                    Perlu minimal dua laporan.

                @else

                    <strong>
                        {{ $followUpSummary['pain_change'] > 0 ? '+' : '' }}
                        {{ $followUpSummary['pain_change'] }}
                    </strong>

                    poin.

                @endif

            </p>

            {{-- TABEL RIWAYAT --}}
            <h3 style="margin-top:30px">
                Riwayat Follow-up Pasien
            </h3>

            <div class="fu-table">

                <table>

                    <thead>
                        <tr>
                            <th>Tanggal</th>

                            <th>Kaki Terdampak</th>

                            <th>Nyeri</th>

                            <th>Kekakuan</th>

                            <th>Tes Gerak 10 Menit</th>

                            <th>Tes Jalan 30 Langkah</th>

                            <th>Kemampuan Berjalan</th>

                            <th>Jatuh / 7 Hari</th>

                            <th>Status</th>

                            <th>Detail</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($records->reverse() as $report)

                            @php
                                $motor = $report->motor_abilities ?? [];

                                $movementResult = data_get(
                                    $motor,
                                    'movement_10min'
                                );

                                $walkingResult = data_get(
                                    $motor,
                                    'walk_30steps'
                                );

                                $movementLabel = $movementResult !== null
                                    ? ($options::TEST_RESULTS[$movementResult]
                                        ?? 'Belum dinilai')
                                    : 'Belum dinilai';

                                $walkingLabel = $walkingResult !== null
                                    ? ($options::TEST_RESULTS[$walkingResult]
                                        ?? 'Belum dinilai')
                                    : 'Belum dinilai';
                            @endphp

                            <tr>

                                {{-- TANGGAL --}}
                                <td>
                                    {{ $report->reported_on->format('d/m/Y') }}

                                    @if($report->has_red_flags)
                                        <br>

                                        <span class="fu-badge urgent">
                                            Tanda Bahaya
                                        </span>
                                    @endif
                                </td>

                                {{-- KAKI TERDAMPAK --}}
                                <td>
                                    {{ $options::SIDES[
                                        $report->affected_side
                                    ] ?? 'Belum diketahui' }}
                                </td>

                                {{-- NYERI --}}
                                <td>
                                    {{ $report->pain_level }}/10
                                </td>

                                {{-- KEKAKUAN --}}
                                <td>
                                    {{ $report->stiffness_level }}/10
                                </td>

                                {{-- TES GERAK --}}
                                <td>
                                    {{ $movementLabel }}
                                </td>

                                {{-- TES JALAN --}}
                                <td>
                                    {{ $walkingLabel }}
                                </td>

                                {{-- KEMAMPUAN BERJALAN --}}
                                <td>
                                    {{ $options::WALKING_ABILITIES[
                                        $report->walking_ability
                                    ] ?? 'Belum dinilai' }}
                                </td>

                                {{-- JATUH --}}
                                <td>
                                    {{ $report->falls_count }}
                                </td>

                                {{-- STATUS TINJAUAN --}}
                                <td>
                                    <span class="fu-badge {{ $report->reviewed_at ? 'reviewed' : '' }}">
                                        {{ $report->status_label }}
                                    </span>
                                </td>

                                {{-- DETAIL --}}
                                <td>
                                    <a
                                        href="{{ route(
                                            $isOwnProgress
                                                ? 'patient-follow-ups.show'
                                                : 'follow-up-reviews.show',
                                            $report
                                        ) }}"
                                    >
                                        Buka
                                    </a>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            {{-- TINJAUAN TERBARU --}}
            @if($latestReview)

                <div style="
                    margin-top:30px;
                    padding:20px;
                    background:#f0f9fa;
                    border:1px solid #cce8e9;
                    border-radius:12px;
                ">

                    <h3>
                        Tinjauan Terakhir Tim Rehabilitasi
                    </h3>

                    <p class="fu-text" style="margin-top:12px">
                        {{ $latestReview->review_notes }}
                    </p>

                    @if($latestReview->next_follow_up_date)
                        <p>
                            Follow-up berikutnya:

                            <strong>
                                {{ $latestReview->next_follow_up_date->format('d/m/Y') }}
                            </strong>
                        </p>
                    @endif

                    <a
                        href="{{ route(
                            $isOwnProgress
                                ? 'patient-follow-ups.show'
                                : 'follow-up-reviews.show',
                            $latestReview
                        ) }}"
                    >
                        Lihat Hasil MMT, MAS, dan Observasi Gait
                    </a>

                </div>

            @endif

        @endif

    </div>

</section>

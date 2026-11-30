@include('patient_follow_ups._assets')

<section class="fu-page" id="follow-up">
    <div class="fu-stats">
        <div class="fu-stat">
            <small>Follow-up 30 hari</small>
            <strong>{{ $stats['follow_ups_30_days'] }}</strong>
        </div>

        <div class="fu-stat">
            <small>Menunggu tinjauan — seluruh periode</small>
            <strong>{{ $stats['pending_follow_ups'] }}</strong>
        </div>

        <div class="fu-stat">
            <small>Tanda bahaya belum ditinjau</small>
            <strong>{{ $stats['urgent_follow_ups'] }}</strong>
        </div>
    </div>

    <div class="fu-card">
        <h2>Tinjauan Follow-up Pasien</h2>
        <p class="fu-muted">
            Jawaban pasien tersedia setelah dikirim.
            Buka laporan untuk mengisi tindak lanjut, MMT, MAS, dan observasi gait.
        </p>

        @if($errors->any())
            <div class="fu-notice danger" role="alert">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="fu-filter" method="GET"
              action="{{ route('progress.index') }}#follow-up">
            <div>
                <label for="follow-search">Nama / nomor pasien</label>
                <input class="fu-input" id="follow-search"
                       name="search" value="{{ $search }}" maxlength="120">
            </div>

            <div>
                <label for="follow-status">Status</label>
                <select class="fu-input" id="follow-status" name="follow_up_status">
                    @foreach([
                        'pending' => 'Menunggu tinjauan',
                        'urgent' => 'Tanda bahaya belum ditinjau',
                        'reviewed' => 'Sudah ditinjau',
                        'all' => 'Semua laporan',
                    ] as $value => $label)
                        <option value="{{ $value }}" @selected($followUpFilter === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="report-from">Dari tanggal</label>
                <input class="fu-input" type="date" id="report-from"
                       name="report_from" value="{{ $reportFrom }}"
                       max="{{ today()->toDateString() }}">
            </div>

            <div>
                <label for="report-to">Sampai tanggal</label>
                <input class="fu-input" type="date" id="report-to"
                       name="report_to" value="{{ $reportTo }}"
                       max="{{ today()->toDateString() }}">
            </div>

            <button class="fu-button" type="submit">Terapkan</button>
            <a class="fu-button secondary" href="{{ route('progress.index') }}#follow-up">
                Reset
            </a>
        </form>

        <div class="fu-table">
            <table>
                <thead>
                    <tr>
                        <th>Pasien</th>
                        <th>Tanggal kondisi</th>
                        <th>Nyeri / kaku</th>
                        <th>Perhatian</th>
                        <th>Status</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($followUpQueue as $report)
                        <tr>
                            <td>
                                <strong>{{ $report->patient->name }}</strong><br>
                                {{ $report->patient->medical_record_number }}
                            </td>

                            <td>{{ $report->reported_on->format('d/m/Y') }}</td>

                            <td>{{ $report->pain_level }}/10 · {{ $report->stiffness_level }}/10</td>

                            <td>
                                @if($report->has_red_flags)
                                    <span class="fu-badge urgent">Tanda bahaya dilaporkan</span>
                                @elseif($report->falls_count > 0)
                                    <span class="fu-badge">{{ $report->falls_count }} kali jatuh</span>
                                @else
                                    <span class="fu-muted">Tidak ada tanda bahaya dilaporkan</span>
                                @endif
                            </td>

                            <td>
                                <span class="fu-badge {{ $report->reviewed_at ? 'reviewed' : '' }}">
                                    {{ $report->status_label }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('follow-up-reviews.show', $report) }}">
                                    {{ $report->reviewed_at ? 'Lihat Tinjauan' : 'Tinjau Laporan' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Belum ada laporan yang sesuai dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="fu-pagination">
            {{ $followUpQueue->fragment('follow-up')->links() }}
        </div>
    </div>
</section>
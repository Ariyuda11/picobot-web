<section class="fu-card fu-clinical-form" id="tinjauan">
    <h2>Tinjauan Admin / Tenaga Kesehatan</h2>
    <p>Catatan dan hasil pemeriksaan yang disimpan dapat dibaca pasien.</p>

    <form method="POST"
          action="{{ route('follow-up-reviews.update', $followUp) }}">
        @csrf
        @method('PATCH')

        <input type="hidden" name="review_version"
               value="{{ old('review_version', $followUp->review_version) }}">

        @error('review_version')
            <div class="fu-notice danger" role="alert">
                {{ $message }}
                <a href="{{ route('follow-up-reviews.show', $followUp) }}">
                    Muat ulang tinjauan terbaru
                </a>
            </div>
        @enderror

        <div class="fu-grid">
            <div class="fu-field fu-full">
                <label for="review_notes">Catatan tindak lanjut untuk pasien *</label>
                <textarea class="fu-input" id="review_notes"
                          name="review_notes" rows="4"
                          maxlength="5000" required>{{ old('review_notes', $followUp->review_notes) }}</textarea>
                @error('review_notes')
                    <span class="fu-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="fu-field">
                <label for="next_follow_up_date">Jadwal follow-up berikutnya</label>
                <input class="fu-input" type="date"
                       id="next_follow_up_date" name="next_follow_up_date"
                       value="{{ old('next_follow_up_date', $followUp->next_follow_up_date?->format('Y-m-d')) }}">
                <span class="fu-hint">Opsional. Jadwal baru mulai hari ini.</span>
            </div>
        </div>

        <div class="fu-notice">
            Isi asesmen berikut hanya berdasarkan pemeriksaan tenaga kesehatan.
            Biarkan kosong apabila belum dinilai. Nilai 0 merupakan hasil pemeriksaan.
        </div>

        <div class="fu-grid">
            <div class="fu-field">
                <label for="clinician_name">Nama tenaga kesehatan pemeriksa</label>
                <input class="fu-input" id="clinician_name"
                       name="clinician_name" maxlength="255"
                       value="{{ old('clinician_name', $followUp->clinician_name) }}">
                <span class="fu-hint">Wajib jika mencatat hasil MMT, MAS, atau gait.</span>
            </div>

            <div class="fu-field">
                <label for="examined_on">Tanggal pemeriksaan</label>
                <input class="fu-input" type="date" id="examined_on"
                       name="examined_on" max="{{ today()->toDateString() }}"
                       value="{{ old('examined_on', $followUp->examined_on?->format('Y-m-d')) }}">
            </div>
        </div>

        @foreach([
            'mmt_scores' => [
                'title' => 'Kekuatan otot — Manual Muscle Testing',
                'muscles' => $options::MMT_MUSCLES,
                'grades' => $options::MMT_GRADES,
            ],
            'mas_scores' => [
                'title' => 'Spastisitas — Modified Ashworth Scale',
                'muscles' => $options::MAS_MUSCLES,
                'grades' => $options::MAS_GRADES,
            ],
        ] as $field => $assessment)
            <details @if($followUp->{$field} || $errors->any()) open @endif>
                <summary>{{ $assessment['title'] }}</summary>

                <div class="fu-details-body">
                    <div class="fu-table">
                        <table class="fu-clinical-table">
                            <thead>
                                <tr>
                                    <th>Gerakan / kelompok otot</th>
                                    <th>Sisi kiri</th>
                                    <th>Sisi kanan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($assessment['muscles'] as $muscle => $muscleLabel)
                                    <tr>
                                        <th scope="row">{{ $muscleLabel }}</th>

                                        @foreach(['left' => 'kiri', 'right' => 'kanan'] as $side => $sideLabel)
                                            @php
                                                $currentScore = old(
                                                    $field.'.'.$side.'.'.$muscle,
                                                    data_get($followUp->{$field}, $side.'.'.$muscle)
                                                );
                                            @endphp

                                            <td>
                                                <select class="fu-input"
                                                        name="{{ $field }}[{{ $side }}][{{ $muscle }}]"
                                                        aria-label="{{ $muscleLabel }}, sisi {{ $sideLabel }}">
                                                    <option value="">Belum dinilai</option>

                                                    @foreach($assessment['grades'] as $value => $label)
                                                        <option value="{{ $value }}"
                                                            @selected(
                                                                $currentScore !== null
                                                                && $currentScore !== ''
                                                                && (string) $currentScore === (string) $value
                                                            )>
                                                            {{ $label }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                                @error($field.'.'.$side.'.'.$muscle)
                                                    <span class="fu-error">{{ $message }}</span>
                                                @enderror
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </details>
        @endforeach

        <details @if($followUp->clinical_gait_notes || $errors->any()) open @endif>
            <summary>Asesmen fungsional — Observasi gait</summary>

            <div class="fu-details-body">
                <p class="fu-muted">
                    Catat postur batang tubuh, simetri langkah, fase tumpuan dan ayunan,
                    kontrol panggul–lutut–pergelangan kaki, clearance kaki, kontak awal,
                    keseimbangan, serta bantuan yang digunakan.
                </p>

                <div class="fu-field">
                    <label for="clinical_gait_notes">Hasil observasi klinis gait</label>
                    <textarea class="fu-input" id="clinical_gait_notes"
                              name="clinical_gait_notes" rows="4"
                              maxlength="4000">{{ old('clinical_gait_notes', $followUp->clinical_gait_notes) }}</textarea>
                </div>

                <div class="fu-grid" style="margin-top:20px">
                    <div class="fu-field">
                        <label for="gait_distance_m">Jarak uji berjalan (meter)</label>
                        <input class="fu-input" type="number"
                               id="gait_distance_m" name="gait_distance_m"
                               min="0.01" max="1000" step="0.01"
                               value="{{ old('gait_distance_m', $followUp->gait_distance_m) }}">
                    </div>

                    <div class="fu-field">
                        <label for="gait_duration_seconds">Waktu uji berjalan (detik)</label>
                        <input class="fu-input" type="number"
                               id="gait_duration_seconds" name="gait_duration_seconds"
                               min="0.01" max="86400" step="0.01"
                               value="{{ old('gait_duration_seconds', $followUp->gait_duration_seconds) }}">
                    </div>
                </div>

                <p class="fu-hint">
                    Isi jarak dan waktu pengukuran aktual bersama-sama,
                    atau kosongkan keduanya jika belum diukur.
                </p>
            </div>
        </details>

        <div class="fu-actions">
            <button class="fu-button" type="submit">
                {{ $followUp->reviewed_at ? 'Perbarui Tinjauan' : 'Simpan Tinjauan' }}
            </button>
        </div>
    </form>
</section>
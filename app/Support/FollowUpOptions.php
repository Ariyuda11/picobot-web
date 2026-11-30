<?php

namespace App\Support;

class FollowUpOptions
{
    /*
    |--------------------------------------------------------------------------
    | Sisi kaki yang terdampak stroke
    |--------------------------------------------------------------------------
    */

    public const SIDES = [
        'left' => 'Kaki Kiri',
        'right' => 'Kaki Kanan',
    ];

    /*
    |--------------------------------------------------------------------------
    | Keluhan yang dirasakan pasien
    |--------------------------------------------------------------------------
    */

    public const COMPLAINTS = [
        'none' => 'Tidak ada keluhan',
        'pain' => 'Nyeri',
        'stiffness' => 'Kaku',
        'weakness' => 'Kelemahan otot',
        'numbness' => 'Kebas atau kesemutan',
        'swelling' => 'Bengkak',
        'fatigue' => 'Mudah lelah',
        'other' => 'Keluhan lainnya',
    ];

    /*
    |--------------------------------------------------------------------------
    | Gerakan kaki yang terdampak stroke
    |--------------------------------------------------------------------------
    */

    public const MOTOR_TASKS = [
        'hip' => 'Panggul (Hip): mengangkat paha',
        'knee' => 'Lutut (Knee): menekuk dan meluruskan lutut',
        'ankle' => 'Pergelangan kaki (Ankle): mengangkat ujung kaki',
        'toes' => 'Jari kaki (Toes): menggerakkan jari kaki',
    ];

    public const MOTOR_ABILITIES = [
        'unable' => 'Belum dapat digerakkan',
        'assisted' => 'Dapat digerakkan dengan bantuan',
        'difficult' => 'Dapat bergerak sendiri tetapi masih sulit',
        'independent' => 'Dapat bergerak secara mandiri',
        'not_assessed' => 'Belum dicoba atau belum dinilai',
    ];

    /*
    |--------------------------------------------------------------------------
    | Tes rehabilitasi menggunakan PICOBOT
    |--------------------------------------------------------------------------
    */

    public const TEST_TASKS = [
        'movement_10min' =>
            'Tes gerak kaki selama 10 menit menggunakan PICOBOT',

        'walk_30steps' =>
            'Tes berjalan 30 langkah menggunakan PICOBOT',
    ];

    public const TEST_RESULTS = [
        'completed' => 'Selesai sesuai target',
        'partial' => 'Dilakukan sebagian, belum mencapai target',
        'assisted' => 'Dilakukan dengan bantuan pendamping',
        'unable' => 'Dicoba, tetapi belum mampu menyelesaikan',
        'not_assessed' => 'Belum dilakukan atau belum dinilai',
    ];

    /*
    |--------------------------------------------------------------------------
    | Alat rehabilitasi
    |--------------------------------------------------------------------------
    | Hanya PICOBOT sesuai kegiatan yang dilaporkan.
    |--------------------------------------------------------------------------
    */

    public const WALKING_AIDS = [
        'picobot' => 'Menggunakan alat rehabilitasi PICOBOT',
        'not_assessed' => 'Belum melakukan tes menggunakan PICOBOT',
    ];

    /*
    |--------------------------------------------------------------------------
    | Kemampuan berjalan
    |--------------------------------------------------------------------------
    */

    public const WALKING_ABILITIES = [
        'unable' => 'Belum dapat berjalan',
        'human_assistance' => 'Berjalan dengan bantuan pendamping',
        'aid' => 'Berjalan menggunakan PICOBOT',
        'independent' => 'Dapat berjalan secara mandiri',
        'not_assessed' => 'Belum dilakukan atau belum dinilai',
    ];

    /*
    |--------------------------------------------------------------------------
    | Kondisi saat berjalan
    |--------------------------------------------------------------------------
    */

    public const GAIT_OBSERVATIONS = [
        'none' => 'Tidak ada kesulitan yang dirasakan',
        'uneven_steps' => 'Langkah kaki tidak seimbang',
        'foot_drag' => 'Kaki yang terdampak terseret',
        'knee_unstable' => 'Lutut terasa tidak stabil',
        'balance_problem' => 'Sulit menjaga keseimbangan',
        'not_assessed' => 'Belum dilakukan atau belum dinilai',
    ];

    /*
    |--------------------------------------------------------------------------
    | Aktivitas sehari-hari
    |--------------------------------------------------------------------------
    */

    public const ACTIVITIES = [
        'eating' => 'Makan dan minum',
        'dressing' => 'Berpakaian',
        'bathing' => 'Mandi',
        'toileting' => 'Menggunakan toilet',
        'transfers' => 'Berpindah dari tempat tidur ke kursi',
    ];

    public const ACTIVITY_ABILITIES = [
        'independent' => 'Mandiri',
        'assisted' => 'Dengan sebagian bantuan',
        'dependent' => 'Dengan bantuan penuh',
        'not_assessed' => 'Belum dicoba atau belum dinilai',
    ];

    /*
    |--------------------------------------------------------------------------
    | Gejala yang memerlukan perhatian medis
    |--------------------------------------------------------------------------
    */

    public const RED_FLAGS = [
        'none' => 'Tidak ada gejala baru',
        'face_droop' => 'Wajah tiba-tiba mencong',
        'sudden_weakness' => 'Kelemahan mendadak pada satu sisi tubuh',
        'speech_difficulty' => 'Tiba-tiba sulit berbicara',
        'sudden_balance_vision' =>
            'Gangguan keseimbangan atau penglihatan mendadak',
        'severe_headache' =>
            'Sakit kepala sangat hebat secara mendadak',
        'chest_pain_breathlessness' =>
            'Nyeri dada atau sesak napas berat',
    ];

    /*
    |--------------------------------------------------------------------------
    | Manual Muscle Testing anggota gerak bawah
    |--------------------------------------------------------------------------
    */

    public const MMT_MUSCLES = [
        'hip_flexion' => 'Panggul - Fleksi',
        'hip_extension' => 'Panggul - Ekstensi',
        'knee_flexion' => 'Lutut - Fleksi',
        'knee_extension' => 'Lutut - Ekstensi',
        'ankle_dorsiflexion' =>
            'Pergelangan kaki - Dorsifleksi',
        'ankle_plantarflexion' =>
            'Pergelangan kaki - Plantarfleksi',
        'toe_extension' => 'Jari kaki - Ekstensi',
    ];

    public const MMT_GRADES = [
        0 => '0 - Tidak ada kontraksi',
        1 => '1 - Kontraksi otot tanpa gerakan',
        2 => '2 - Gerakan aktif dengan gravitasi dieliminasi',
        3 => '3 - Gerakan aktif melawan gravitasi',
        4 => '4 - Gerakan melawan gravitasi dan tahanan',
        5 => '5 - Kekuatan otot normal',
    ];

    /*
    |--------------------------------------------------------------------------
    | Modified Ashworth Scale anggota gerak bawah
    |--------------------------------------------------------------------------
    */

    public const MAS_MUSCLES = [
        'hip_adductors' => 'Adduktor panggul',
        'knee_flexors' => 'Fleksor lutut',
        'knee_extensors' => 'Ekstensor lutut',
        'ankle_plantar_flexors' =>
            'Plantarfleksor pergelangan kaki',
        'toe_flexors' => 'Fleksor jari kaki',
    ];

    public const MAS_GRADES = [
        '0' => '0 - Tidak ada peningkatan tonus',
        '1' => '1 - Peningkatan ringan pada akhir rentang gerak',
        '1+' => '1+ - Catch diikuti tahanan ringan',
        '2' => '2 - Peningkatan tonus jelas',
        '3' => '3 - Peningkatan tonus besar, gerakan pasif sulit',
        '4' => '4 - Bagian tubuh kaku',
    ];

    public const EMERGENCY_MESSAGE =
        'Jika gejala baru sedang terjadi atau baru saja muncul, '
        .'segera cari pertolongan medis darurat atau ke IGD. '
        .'Jangan menunggu balasan admin atau melanjutkan latihan.';
}

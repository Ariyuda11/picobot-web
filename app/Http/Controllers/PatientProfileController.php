<?php

namespace App\Http\Controllers;

use App\Services\PatientProfileService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PatientProfileController extends Controller
{
    public function edit(Request $request)
    {
        $patient = $request->user()->patient;

        return view('patient_portal.profile', compact('patient'));
    }

    public function update(
        Request $request,
        PatientProfileService $profiles
    ) {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'gender' => [
                'nullable',
                Rule::in(['Laki-laki', 'Perempuan']),
            ],
            'birth_date' => [
                'nullable', 'date_format:Y-m-d', 'before_or_equal:today',
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:2000'],
        ], [], [
            'name' => 'nama lengkap',
            'gender' => 'jenis kelamin',
            'birth_date' => 'tanggal lahir',
            'phone' => 'nomor telepon',
            'address' => 'alamat',
        ]);

        DB::transaction(function () use ($request, $profiles, $data) {
            $patient = $profiles->ensureFor($request->user());

            $patient->update($data);

            $request->user()->update([
                'name' => $data['name'],
            ]);
        });

        return redirect()
            ->route('patient-profile.edit')
            ->with('success', 'Profil pasien berhasil disimpan.');
    }
}
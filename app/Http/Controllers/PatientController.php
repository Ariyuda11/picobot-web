<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PatientController extends Controller
{
    // Menampilkan seluruh data pasien
    public function index()
    {
        $patients = Patient::latest()->paginate(10);

        return view('patients.index', compact('patients'));
    }

    // Menampilkan halaman tambah pasien
    public function create()
    {
        // Hanya akun pasien yang belum terhubung dengan data pasien mana pun
        $patientUsers = User::where('role', 'pasien')
            ->whereDoesntHave('patient')
            ->orderBy('name')
            ->get();

        return view('patients.create', compact('patientUsers'));
    }

    // Menyimpan data pasien baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'medical_record_number' => [
                'required',
                'string',
                'max:50',
                'unique:patients,medical_record_number'
            ],
            'name' => [
                'required',
                'string',
                'max:255'
            ],
            'gender' => [
                'required',
                Rule::in(['Laki-laki', 'Perempuan'])
            ],
            'birth_date' => [
                'nullable',
                'date',
                'before_or_equal:today'
            ],
            'address' => [
                'nullable',
                'string'
            ],
            'phone' => [
                'nullable',
                'string',
                'max:20'
            ],
            'user_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', 'pasien'),
                'unique:patients,user_id',
            ],
        ]);

        Patient::create($validated);

        return redirect()
            ->route('patients.index')
            ->with('success', 'Data pasien berhasil ditambahkan.');
    }

    // Menampilkan detail pasien
    public function show(Patient $patient)
    {
        return view('patients.show', compact('patient'));
    }

    // Menampilkan halaman edit pasien
    public function edit(Patient $patient)
    {
        // Akun yang belum terhubung + akun yang saat ini terhubung ke pasien ini
        $patientUsers = User::where('role', 'pasien')
            ->where(function ($query) use ($patient) {
                $query->whereDoesntHave('patient')
                    ->orWhere('id', $patient->user_id);
            })
            ->orderBy('name')
            ->get();

        return view('patients.edit', compact('patient', 'patientUsers'));
    }

    // Memperbarui data pasien
    public function update(Request $request, Patient $patient)
    {
        $validated = $request->validate([
            'medical_record_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('patients', 'medical_record_number')
                    ->ignore($patient->id)
            ],
            'name' => [
                'required',
                'string',
                'max:255'
            ],
            'gender' => [
                'required',
                Rule::in(['Laki-laki', 'Perempuan'])
            ],
            'birth_date' => [
                'nullable',
                'date',
                'before_or_equal:today'
            ],
            'address' => [
                'nullable',
                'string'
            ],
            'phone' => [
                'nullable',
                'string',
                'max:20'
            ],
            'user_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', 'pasien'),
                Rule::unique('patients', 'user_id')->ignore($patient->id),
            ],
        ]);

        $patient->update($validated);

        return redirect()
            ->route('patients.index')
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    // Menghapus data pasien
    public function destroy(Patient $patient)
    {
        $patient->delete();

        return redirect()
            ->route('patients.index')
            ->with('success', 'Data pasien berhasil dihapus.');
    }
}

{{--
    Field formulir akun pengguna, dipakai bersama oleh create & edit.
    Variabel: $user (null saat tambah akun)
--}}
@php
    $isEdit = isset($user) && $user;
    $isSelf = $isEdit && $user->id === Auth::id();
    $linkedPatient = $isEdit ? $user->patient : null;
@endphp

<div class="form-grid">

    <div class="form-group">
        <label for="name">Nama Lengkap <span class="required">*</span></label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $user->name ?? '') }}"
            class="form-control @error('name') is-invalid @enderror"
            placeholder="Masukkan nama lengkap"
            maxlength="255"
            required
        >
        @error('name')
            <span class="error-message">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="username">Username <span class="required">*</span></label>
        <input
            type="text"
            id="username"
            name="username"
            value="{{ old('username', $user->username ?? '') }}"
            class="form-control @error('username') is-invalid @enderror"
            placeholder="Contoh: budi_santoso"
            minlength="3"
            maxlength="50"
            autocomplete="off"
            required
        >
        @error('username')
            <span class="error-message">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="email">Email <span class="required">*</span></label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email', $user->email ?? '') }}"
            class="form-control @error('email') is-invalid @enderror"
            placeholder="nama@email.com"
            required
        >
        @error('email')
            <span class="error-message">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="role">Role <span class="required">*</span></label>

        @if($isSelf || $linkedPatient)
            {{-- Role dikunci: akun sendiri / akun yang terhubung ke data pasien --}}
            <input type="hidden" name="role" value="{{ $user->role }}">
            <select id="role" class="form-control" disabled>
                <option>{{ $user->role_label }}</option>
            </select>
            <span class="field-hint">
                @if($isSelf)
                    Role akun Anda sendiri tidak dapat diubah.
                @else
                    Terhubung dengan data pasien {{ $linkedPatient->name }}, role tidak dapat diubah.
                @endif
            </span>
        @else
            <select
                id="role"
                name="role"
                class="form-control @error('role') is-invalid @enderror"
                required
            >
                <option value="">-- Pilih Role --</option>
                @foreach(\App\Models\User::ROLE_LABELS as $roleValue => $roleLabel)
                    <option
                        value="{{ $roleValue }}"
                        {{ old('role', $user->role ?? '') === $roleValue ? 'selected' : '' }}
                    >
                        {{ $roleLabel }}
                    </option>
                @endforeach
            </select>
        @endif

        @error('role')
            <span class="error-message">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="password">
            {{ $isEdit ? 'Password Baru' : 'Password' }}
            @unless($isEdit) <span class="required">*</span> @endunless
        </label>
        <input
            type="password"
            id="password"
            name="password"
            class="form-control @error('password') is-invalid @enderror"
            placeholder="{{ $isEdit ? 'Kosongkan jika tidak ingin mengganti' : 'Minimal 8 karakter' }}"
            minlength="8"
            autocomplete="new-password"
            {{ $isEdit ? '' : 'required' }}
        >
        @error('password')
            <span class="error-message">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="password_confirmation">Konfirmasi Password</label>
        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            class="form-control"
            placeholder="Ulangi password"
            minlength="8"
            autocomplete="new-password"
            {{ $isEdit ? '' : 'required' }}
        >
    </div>

    <div class="form-group full">
        <label class="checkbox-label">
            @if($isSelf)
                <input type="hidden" name="is_active" value="1">
                <input type="checkbox" checked disabled>
            @else
                <input type="hidden" name="is_active" value="0">
                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    {{ old('is_active', $isEdit ? (int) $user->is_active : 1) ? 'checked' : '' }}
                >
            @endif
            Akun aktif (dapat digunakan untuk login)
        </label>

        @if($isSelf)
            <span class="field-hint">Anda tidak dapat menonaktifkan akun Anda sendiri.</span>
        @endif

        @error('is_active')
            <span class="error-message">{{ $message }}</span>
        @enderror
    </div>

</div>

@once
    @push('styles')
        <style>
            .field-hint {
                display: block;
                margin-top: 6px;
                font-size: 11px;
                color: #8493a5;
            }

            .checkbox-label {
                display: flex !important;
                align-items: center;
                gap: 10px;
                cursor: pointer;
                font-weight: 500 !important;
            }

            .checkbox-label input {
                width: 16px;
                height: 16px;
                accent-color: #087e8b;
            }
        </style>
    @endpush
@endonce

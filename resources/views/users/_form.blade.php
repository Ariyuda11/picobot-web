
{{--
    Form tambah dan edit akun pengguna.

    Digunakan oleh:
    - resources/views/users/create.blade.php
    - resources/views/users/edit.blade.php
--}}

@php
    $isEdit = isset($user) && $user;
    $isSelf = $isEdit && $user->id === Auth::id();
    $linkedPatient = $isEdit ? $user->patient : null;
@endphp

<div class="form-grid">

    {{-- NAMA LENGKAP --}}
    <div class="form-group">

        <label for="name">
            Nama Lengkap <span class="required">*</span>
        </label>

        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $user->name ?? '') }}"
            class="form-control @error('name') is-invalid @enderror"
            placeholder="Masukkan nama lengkap"
            maxlength="255"
            autocomplete="name"
            required
        >

        @error('name')
            <span class="error-message">{{ $message }}</span>
        @enderror

    </div>

    {{-- USERNAME --}}
    <div class="form-group">

        <label for="username">
            Username <span class="required">*</span>
        </label>

        <input
            type="text"
            id="username"
            name="username"
            value="{{ old('username', $user->username ?? '') }}"
            class="form-control @error('username') is-invalid @enderror"
            placeholder="Contoh: pasien123"
            minlength="3"
            maxlength="50"
            autocomplete="username"
            required
        >

        <span class="field-hint">
            Minimal 3 karakter.
            Gunakan huruf, angka, underscore, atau tanda hubung.
        </span>

        @error('username')
            <span class="error-message">{{ $message }}</span>
        @enderror

    </div>

    {{-- EMAIL OPSIONAL --}}
    <div class="form-group">

        <label for="email">
            Email (opsional)
        </label>

        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email', $user->email ?? '') }}"
            class="form-control @error('email') is-invalid @enderror"
            placeholder="nama@email.com"
            maxlength="255"
            autocomplete="email"
        >

        @error('email')
            <span class="error-message">{{ $message }}</span>
        @enderror

    </div>

    {{-- ROLE --}}
    <div class="form-group">

        <label for="role">
            Jenis Pengguna <span class="required">*</span>
        </label>

        @if($isSelf || $linkedPatient)

            <input
                type="hidden"
                name="role"
                value="{{ $user->role }}"
            >

            <select
                id="role"
                class="form-control"
                disabled
            >
                <option>
                    {{ $user->role_label }}
                </option>
            </select>

            <span class="field-hint">
                @if($isSelf)
                    Anda tidak dapat mengubah role akun sendiri.
                @else
                    Akun terhubung dengan pasien
                    {{ $linkedPatient->name }}.
                    Role tidak dapat diubah.
                @endif
            </span>

        @else

            <select
                id="role"
                name="role"
                class="form-control @error('role') is-invalid @enderror"
                required
            >
                <option value="">
                    -- Pilih Jenis Pengguna --
                </option>

                @foreach(\App\Models\User::ROLE_LABELS as $roleValue => $roleLabel)

                    <option
                        value="{{ $roleValue }}"
                        @selected(old('role', $user->role ?? '') === $roleValue)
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

    {{-- PASSWORD --}}
    <div class="form-group">

        <label for="password">
            {{ $isEdit ? 'Password Baru' : 'Password' }}

            @unless($isEdit)
                <span class="required">*</span>
            @endunless
        </label>

        <input
            type="password"
            id="password"
            name="password"
            class="form-control @error('password') is-invalid @enderror"
            placeholder="{{ $isEdit ? 'Kosongkan jika tidak diganti' : 'Minimal 8 karakter' }}"
            minlength="8"
            autocomplete="new-password"
            @unless($isEdit) required @endunless
        >

        @error('password')
            <span class="error-message">{{ $message }}</span>
        @enderror

    </div>

    {{-- KONFIRMASI PASSWORD --}}
    <div class="form-group">

        <label for="password_confirmation">
            Konfirmasi Password
        </label>

        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            class="form-control"
            placeholder="Ulangi password"
            minlength="8"
            autocomplete="new-password"
            @unless($isEdit) required @endunless
        >

    </div>

    {{-- STATUS AKUN --}}
    <div class="form-group full">

        <label class="checkbox-label">

            @if($isSelf)

                <input
                    type="hidden"
                    name="is_active"
                    value="1"
                >

                <input
                    type="checkbox"
                    checked
                    disabled
                >

            @else

                <input
                    type="hidden"
                    name="is_active"
                    value="0"
                >

                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    @checked(old('is_active', $isEdit ? (int) $user->is_active : 1))
                >

            @endif

            Akun aktif (dapat digunakan untuk login)

        </label>

        @if($isSelf)
            <span class="field-hint">
                Anda tidak dapat menonaktifkan akun sendiri.
            </span>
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
                margin-top: 7px;
                color: #64748b;
                font-size: 12px;
                line-height: 1.6;
            }

            .checkbox-label {
                display: flex !important;
                align-items: center;
                gap: 10px;
                cursor: pointer;
                font-weight: 500 !important;
                font-size: 14px !important;
            }

            .checkbox-label input[type="checkbox"] {
                width: 18px;
                height: 18px;
                accent-color: #087e8b;
            }
        </style>
    @endpush
@endonce

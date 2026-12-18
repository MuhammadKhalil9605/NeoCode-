@php
    $isRegister = ($mode ?? 'login') === 'register';
@endphp
<!DOCTYPE html>
<html lang="id" class="theme-adaptive">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light dark">
    <script>
        try {
            const savedScheme = localStorage.getItem('neocode-color-scheme');
            if (savedScheme === 'light' || savedScheme === 'dark') {
                document.querySelector('meta[name="color-scheme"]').content = savedScheme;
            }
        } catch (e) {}
    </script>
    <title>{{ $isRegister ? 'Daftar' : 'Masuk' }} | NeoCode</title>
    <meta
        name="description"
        content="{{ $isRegister ? 'Buat akun NeoCode untuk mulai berlatih pemrograman Java dengan bimbingan AI tutor Socratic.' : 'Masuk ke NeoCode untuk melanjutkan misi latihan pemrograman Java.' }}"
    >

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="auth-page min-h-dvh">
    <a href="#form-autentikasi" class="skip-link visually-hidden">
        Langsung ke formulir {{ $isRegister ? 'pendaftaran' : 'masuk' }}
    </a>

    <div class="grid min-h-dvh grid-cols-1 lg:grid-cols-2">
        <aside class="auth-brand-panel flex flex-col justify-between gap-10 px-7 py-8 text-white sm:px-12 sm:py-12 lg:px-14 lg:py-14 xl:px-16">
            <div>
                <a
                    href="{{ route('home') }}"
                    class="inline-flex items-center gap-3 text-[1.25rem] font-bold tracking-[-0.02em] text-white hover:opacity-90 transition-opacity"
                >
                    <svg
                        class="size-10 shrink-0"
                        viewBox="0 0 40 40"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                        aria-hidden="true"
                    >
                        <rect width="40" height="40" rx="10" fill="#FFFFFF" />
                        <path
                            d="M12 29.5V10.5H16L24 23.25V10.5H28V29.5H24L16 16.75V29.5H12Z"
                            fill="#3B349E"
                        />
                    </svg>
                    <span>NeoCode</span>
                </a>
            </div>

            <div class="my-auto py-4 lg:py-0">
                <p class="max-w-[14ch] text-[2.25rem] font-extrabold leading-[1.1] tracking-[-0.03em] text-white sm:text-[2.75rem] xl:text-[3.125rem]">
                    @if ($isRegister)
                        Daftar untuk memulai misi Anda.
                    @else
                        Masuk untuk melanjutkan misi Anda.
                    @endif
                </p>

                <p class="mt-5 max-w-[27rem] text-[1.0625rem] leading-[1.65] text-[#DCDFFA]">
                    Tutor Socratic siap membimbing Anda memahami Java, satu pertanyaan pada satu waktu.
                </p>

                <ul role="list" class="mt-8 space-y-3.5 text-[0.9375rem] font-medium text-[#ECEEFF]">
                    <li class="flex items-start gap-3">
                        <svg class="mt-0.5 size-5 shrink-0 text-[#B8C0FF]" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m4.5 10.5 3.5 3.5 7.5-8" />
                        </svg>
                        <span>3 misi latihan dengan 3 kasus uji di setiap misi</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="mt-0.5 size-5 shrink-0 text-[#B8C0FF]" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m4.5 10.5 3.5 3.5 7.5-8" />
                        </svg>
                        <span>Bimbingan 3 tahap tanpa kode jadi</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <svg class="mt-0.5 size-5 shrink-0 text-[#B8C0FF]" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m4.5 10.5 3.5 3.5 7.5-8" />
                        </svg>
                        <span>Skor Kemandirian untuk memantau progres Anda</span>
                    </li>
                </ul>
            </div>

            <footer class="text-[0.8125rem] text-[#B7BEF2]">
                Kelompok Neurobion &middot; Pengajaran Berbantuan Komputer &middot; Universitas YARSI
            </footer>
        </aside>

        <main id="form-autentikasi" tabindex="-1" class="auth-main flex flex-col items-center justify-center px-6 py-10 sm:px-10 lg:px-14 focus:outline-none">
            <div class="w-full max-w-[430px]">
                <div class="mb-6 flex justify-end">
                    <label for="auth-dark-mode-toggle" class="auth-theme-toggle">
                        <span>Mode gelap</span>
                        <input
                            id="auth-dark-mode-toggle"
                            type="checkbox"
                            switch
                            role="switch"
                            class="auth-switch"
                            data-theme-toggle
                        >
                    </label>
                </div>

                <nav aria-label="Pilihan autentikasi" class="auth-switcher">
                    <a
                        href="{{ route('login') }}"
                        @if (! $isRegister) aria-current="page" @endif
                        class="auth-switcher-link"
                    >
                        Masuk
                    </a>
                    <a
                        href="{{ route('register') }}"
                        @if ($isRegister) aria-current="page" @endif
                        class="auth-switcher-link"
                    >
                        Daftar
                    </a>
                </nav>

                @if (session('status'))
                    <div role="status" class="auth-alert-success mt-6">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($isRegister)
                    <div class="mt-8">
                        <h1 id="auth-heading" class="auth-heading text-[1.875rem] font-extrabold leading-[1.15] tracking-[-0.03em]">
                            Buat akun baru
                        </h1>
                        <p class="auth-subtitle mt-2 text-[0.9375rem] leading-[1.55]">
                            Daftar untuk mulai mengerjakan misi latihan Anda.
                        </p>
                    </div>

                    @if ($errors->any())
                        <div role="alert" class="auth-alert-danger mt-6">
                            <p class="font-semibold">Periksa kembali data pendaftaran Anda:</p>
                            <ul class="mt-1 list-disc space-y-0.5 ps-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form
                        method="POST"
                        action="{{ route('register.store') }}"
                        aria-labelledby="auth-heading"
                        data-auth-form
                        class="mt-7 space-y-4"
                    >
                        @csrf

                        <div class="auth-field">
                            <div class="auth-field-header">
                                <div class="auth-label-group">
                                    <label for="register-name" class="auth-label">Nama lengkap</label>
                                    <x-auth-tooltip
                                        id="tooltip-register-name"
                                        label="Informasi nama lengkap"
                                        text="Gunakan nama lengkap sesuai data akademik (3 hingga 100 karakter). Nama ini akan ditampilkan pada halaman misi."
                                    />
                                </div>
                            </div>
                            <input
                                type="text"
                                id="register-name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap"
                                autocomplete="name"
                                minlength="3"
                                maxlength="100"
                                enterkeyhint="next"
                                data-error="register-name-error"
                                @error('name') aria-invalid="true" aria-describedby="register-name-error" @enderror
                                required
                                class="auth-input"
                            >
                            <p id="register-name-error" class="auth-error-msg">
                                @error('name')
                                    {{ $message }}
                                @else
                                    Masukkan nama lengkap minimal 3 karakter.
                                @enderror
                            </p>
                        </div>

                        <div class="auth-field">
                            <div class="auth-field-header">
                                <div class="auth-label-group">
                                    <label for="register-npm" class="auth-label">NPM</label>
                                    <x-auth-tooltip
                                        id="tooltip-register-npm"
                                        label="Informasi NPM"
                                        text="Masukkan Nomor Pokok Mahasiswa berupa 8 hingga 20 digit angka tanpa spasi atau tanda baca. Satu NPM hanya berlaku untuk satu akun."
                                    />
                                </div>
                            </div>
                            <input
                                type="text"
                                id="register-npm"
                                name="npm"
                                value="{{ old('npm') }}"
                                placeholder="Contoh: 1402022001"
                                inputmode="numeric"
                                pattern="[0-9]{8,20}"
                                minlength="8"
                                maxlength="20"
                                autocomplete="off"
                                autocorrect="off"
                                autocapitalize="none"
                                spellcheck="false"
                                enterkeyhint="next"
                                data-error="register-npm-error"
                                @error('npm') aria-invalid="true" aria-describedby="register-npm-error" @enderror
                                required
                                class="auth-input"
                            >
                            <p id="register-npm-error" class="auth-error-msg">
                                @error('npm')
                                    {{ $message }}
                                @else
                                    Masukkan NPM berupa 8 hingga 20 digit angka tanpa spasi.
                                @enderror
                            </p>
                        </div>

                        <div class="auth-field">
                            <div class="auth-field-header">
                                <div class="auth-label-group">
                                    <label for="register-username" class="auth-label">Username</label>
                                    <x-auth-tooltip
                                        id="tooltip-register-username"
                                        label="Informasi username"
                                        text="Gunakan 4 hingga 30 karakter berisi huruf, angka, titik, garis bawah, atau tanda hubung, serta diawali dan diakhiri huruf atau angka. Username ini digunakan untuk masuk ke NeoCode."
                                    />
                                </div>
                            </div>
                            <input
                                type="text"
                                id="register-username"
                                name="username"
                                value="{{ old('username') }}"
                                placeholder="username Anda"
                                autocomplete="username"
                                autocorrect="off"
                                autocapitalize="none"
                                pattern="[A-Za-z0-9](?:[A-Za-z0-9._-]*[A-Za-z0-9])?"
                                minlength="4"
                                maxlength="30"
                                spellcheck="false"
                                enterkeyhint="next"
                                data-error="register-username-error"
                                @error('username') aria-invalid="true" aria-describedby="register-username-error" @enderror
                                required
                                class="auth-input"
                            >
                            <p id="register-username-error" class="auth-error-msg">
                                @error('username')
                                    {{ $message }}
                                @else
                                    Masukkan username 4 hingga 30 karakter (huruf, angka, titik, garis bawah, atau tanda hubung).
                                @enderror
                            </p>
                        </div>

                        <div class="auth-field">
                            <div class="auth-field-header">
                                <div class="auth-label-group">
                                    <label for="register-password" class="auth-label">Kata sandi</label>
                                    <x-auth-tooltip
                                        id="tooltip-register-password"
                                        label="Informasi ketentuan kata sandi"
                                        text="Kata sandi harus terdiri dari 8 hingga 72 karakter serta memuat minimal 1 huruf besar, 1 huruf kecil, 1 angka, dan 1 simbol."
                                    />
                                </div>
                                <span id="register-password-hint" class="auth-hint text-[0.8125rem]">
                                    Minimal 8 karakter
                                </span>
                            </div>

                            <div class="flex items-stretch gap-2.5">
                                <input
                                    type="password"
                                    id="register-password"
                                    name="password"
                                    placeholder="Buat kata sandi yang kuat"
                                    autocomplete="new-password"
                                    minlength="8"
                                    maxlength="72"
                                    enterkeyhint="next"
                                    aria-describedby="register-password-hint register-password-rules @error('password') register-password-error @enderror"
                                    data-error="register-password-error"
                                    data-password-rule="strong"
                                    @error('password') aria-invalid="true" @enderror
                                    required
                                    class="auth-input flex-1"
                                >
                                <button
                                    type="button"
                                    data-password-toggle="register-password"
                                    aria-controls="register-password"
                                    aria-pressed="false"
                                    class="auth-toggle-btn"
                                >
                                    Tampilkan
                                </button>
                            </div>
                            <ul
                                id="register-password-rules"
                                role="list"
                                aria-label="Syarat keamanan kata sandi"
                                data-password-rules="register-password"
                                class="auth-password-rules"
                            >
                                <li class="auth-rule-item" data-rule="length" data-met="false">Minimal 8 karakter</li>
                                <li class="auth-rule-item" data-rule="uppercase" data-met="false">1 huruf besar (A-Z)</li>
                                <li class="auth-rule-item" data-rule="lowercase" data-met="false">1 huruf kecil (a-z)</li>
                                <li class="auth-rule-item" data-rule="number" data-met="false">1 angka (0-9)</li>
                                <li class="auth-rule-item" data-rule="symbol" data-met="false">1 simbol (!@# dll.)</li>
                            </ul>
                            <p id="register-password-error" class="auth-error-msg">
                                @error('password')
                                    {{ $message }}
                                @else
                                    Kata sandi minimal 8 karakter serta memuat huruf besar, huruf kecil, angka, dan simbol.
                                @enderror
                            </p>
                        </div>

                        <div class="auth-field">
                            <div class="auth-field-header">
                                <div class="auth-label-group">
                                    <label for="register-password-confirmation" class="auth-label">Konfirmasi kata sandi</label>
                                    <x-auth-tooltip
                                        id="tooltip-register-password-confirmation"
                                        label="Informasi konfirmasi kata sandi"
                                        text="Masukkan ulang kata sandi yang sama persis untuk memastikan tidak ada kesalahan pengetikan."
                                    />
                                </div>
                            </div>

                            <div class="flex items-stretch gap-2.5">
                                <input
                                    type="password"
                                    id="register-password-confirmation"
                                    name="password_confirmation"
                                    placeholder="Ulangi kata sandi"
                                    autocomplete="new-password"
                                    minlength="8"
                                    maxlength="72"
                                    enterkeyhint="done"
                                    data-error="register-password-confirmation-error"
                                    data-password-match="register-password"
                                    @error('password_confirmation') aria-invalid="true" aria-describedby="register-password-confirmation-error" @enderror
                                    required
                                    class="auth-input flex-1"
                                >
                                <button
                                    type="button"
                                    data-password-toggle="register-password-confirmation"
                                    aria-controls="register-password-confirmation"
                                    aria-pressed="false"
                                    class="auth-toggle-btn"
                                >
                                    Tampilkan
                                </button>
                            </div>
                            <p id="register-password-confirmation-error" class="auth-error-msg">
                                @error('password_confirmation')
                                    {{ $message }}
                                @else
                                    Konfirmasi kata sandi harus sama dengan kata sandi.
                                @enderror
                            </p>
                        </div>

                        <button
                            type="submit"
                            data-submit-label="Memproses..."
                            class="btn-liquid-primary mt-2 inline-flex min-h-[3.25rem] w-full cursor-pointer items-center justify-center rounded-[0.875rem] px-6 py-3.5 text-[1rem] font-semibold"
                        >
                            Daftar
                        </button>
                    </form>
                @else
                    <div class="mt-8">
                        <h1 id="auth-heading" class="auth-heading text-[1.875rem] font-extrabold leading-[1.15] tracking-[-0.03em]">
                            Selamat datang kembali
                        </h1>
                        <p class="auth-subtitle mt-2 text-[0.9375rem] leading-[1.55]">
                            Masuk untuk melanjutkan misi latihan Anda.
                        </p>
                    </div>

                    @if ($errors->any())
                        <div role="alert" class="auth-alert-danger mt-6">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form
                        method="POST"
                        action="{{ route('login.store') }}"
                        aria-labelledby="auth-heading"
                        data-auth-form
                        class="mt-7 space-y-5"
                    >
                        @csrf

                        <div class="auth-field">
                            <div class="auth-field-header">
                                <div class="auth-label-group">
                                    <label for="login-username" class="auth-label">Username</label>
                                    <x-auth-tooltip
                                        id="tooltip-login-username"
                                        label="Informasi username masuk"
                                        text="Masukkan username yang telah Anda daftarkan pada akun NeoCode."
                                    />
                                </div>
                            </div>
                            <input
                                type="text"
                                id="login-username"
                                name="username"
                                value="{{ old('username') }}"
                                placeholder="Masukkan username Anda"
                                autocomplete="username"
                                autocorrect="off"
                                autocapitalize="none"
                                pattern="[A-Za-z0-9._-]{4,30}"
                                minlength="4"
                                maxlength="30"
                                spellcheck="false"
                                enterkeyhint="next"
                                data-error="login-username-error"
                                @error('username') aria-invalid="true" aria-describedby="login-username-error" @enderror
                                required
                                class="auth-input"
                            >
                            <p id="login-username-error" class="auth-error-msg">
                                @error('username')
                                    {{ $message }}
                                @else
                                    Masukkan username minimal 4 karakter.
                                @enderror
                            </p>
                        </div>

                        <div class="auth-field">
                            <div class="auth-field-header">
                                <div class="auth-label-group">
                                    <label for="login-password" class="auth-label">Kata sandi</label>
                                    <x-auth-tooltip
                                        id="tooltip-login-password"
                                        label="Informasi kata sandi masuk"
                                        text="Masukkan kata sandi akun Anda. Demi keamanan, akses masuk dibatasi sementara setelah 5 kali percobaan gagal dalam 1 menit."
                                    />
                                </div>
                                <button
                                    type="button"
                                    popovertarget="forgot-password-help"
                                    class="auth-link cursor-pointer text-[0.875rem] font-semibold"
                                >
                                    Lupa kata sandi?
                                </button>
                                <div
                                    id="forgot-password-help"
                                    popover="auto"
                                    class="forgot-popover"
                                >
                                    <p class="auth-heading font-semibold">Perlu mengatur ulang kata sandi?</p>
                                    <p class="mt-1">Hubungi dosen pengampu atau administrator NeoCode untuk mengatur ulang akses akun Anda.</p>
                                </div>
                            </div>

                            <div class="flex items-stretch gap-2.5">
                                <input
                                    type="password"
                                    id="login-password"
                                    name="password"
                                    placeholder="Minimal 8 karakter"
                                    autocomplete="current-password"
                                    minlength="8"
                                    maxlength="72"
                                    enterkeyhint="done"
                                    data-error="login-password-error"
                                    @error('password') aria-invalid="true" aria-describedby="login-password-error" @enderror
                                    required
                                    class="auth-input flex-1"
                                >
                                <button
                                    type="button"
                                    data-password-toggle="login-password"
                                    aria-controls="login-password"
                                    aria-pressed="false"
                                    class="auth-toggle-btn"
                                >
                                    Tampilkan
                                </button>
                            </div>
                            <p id="login-password-error" class="auth-error-msg">
                                @error('password')
                                    {{ $message }}
                                @else
                                    Kata sandi minimal terdiri dari 8 karakter.
                                @enderror
                            </p>
                        </div>

                        <div class="auth-checkbox-row">
                            <label for="login-remember" class="auth-checkbox-label">
                                <input
                                    type="checkbox"
                                    id="login-remember"
                                    name="remember"
                                    value="1"
                                    @checked(old('remember'))
                                    class="auth-checkbox"
                                >
                                <span>Ingat saya</span>
                            </label>
                            <x-auth-tooltip
                                id="tooltip-login-remember"
                                label="Informasi ingat saya"
                                text="Menjaga sesi masuk tetap aktif pada peramban ini. Hindari mengaktifkan opsi ini pada perangkat bersama."
                            />
                        </div>

                        <button
                            type="submit"
                            data-submit-label="Memproses..."
                            class="btn-liquid-primary mt-2 inline-flex min-h-[3.25rem] w-full cursor-pointer items-center justify-center rounded-[0.875rem] px-6 py-3.5 text-[1rem] font-semibold"
                        >
                            Masuk
                        </button>
                    </form>
                @endif

                <div class="mt-6 text-center">
                    <a
                        href="{{ route('home') }}"
                        class="auth-link inline-flex min-h-10 items-center justify-center gap-1.5 rounded-lg px-3 py-2 text-[0.9375rem] font-semibold"
                    >
                        <span aria-hidden="true">&larr;</span>
                        <span>Kembali ke beranda</span>
                    </a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

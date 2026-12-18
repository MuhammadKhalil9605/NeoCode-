@php
    $isRegister = ($mode ?? 'login') === 'register';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $isRegister ? 'Daftar' : 'Masuk' }} | NeoCode</title>
    <meta
        name="description"
        content="{{ $isRegister ? 'Buat akun NeoCode untuk mulai berlatih pemrograman Java dengan bimbingan AI tutor Socratic.' : 'Masuk ke NeoCode untuk melanjutkan misi latihan pemrograman Java.' }}"
    >

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-[#F8F9FC] text-[#0F172A]">
    <a href="#form-autentikasi" class="skip-link visually-hidden">
        Langsung ke formulir {{ $isRegister ? 'pendaftaran' : 'masuk' }}
    </a>

    <div class="grid min-h-dvh grid-cols-1 lg:grid-cols-2">
        {{-- Panel Kiri: Brand & Nilai Utama --}}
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
                        Daftar untuk memulai misimu.
                    @else
                        Masuk untuk melanjutkan misimu.
                    @endif
                </p>

                <p class="mt-5 max-w-[27rem] text-[1.0625rem] leading-[1.65] text-[#DCDFFA]">
                    Tutor Socratic siap membimbing kamu memahami Java, satu pertanyaan pada satu waktu.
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
                        <span>Skor Kemandirian untuk memantau progresmu</span>
                    </li>
                </ul>
            </div>

            <footer class="text-[0.8125rem] text-[#B7BEF2]">
                Kelompok Neurobion &middot; Pengajaran Berbantuan Komputer &middot; Universitas YARSI
            </footer>
        </aside>

        {{-- Panel Kanan: Formulir Masuk & Daftar --}}
        <main id="form-autentikasi" tabindex="-1" class="flex items-center justify-center bg-[#F8F9FC] px-6 py-12 sm:px-10 lg:px-14 focus:outline-none">
            <div class="w-full max-w-[430px]">
                {{-- Switcher Masuk / Daftar --}}
                <nav
                    aria-label="Pilihan autentikasi"
                    class="grid grid-cols-2 gap-1 rounded-[0.875rem] border border-[#E3E6F0] bg-[#ECEFF6] p-1"
                >
                    <a
                        href="{{ route('login') }}"
                        @if (! $isRegister) aria-current="page" @endif
                        class="inline-flex min-h-11 items-center justify-center rounded-[0.625rem] px-4 py-2 text-[0.9375rem] transition {{ ! $isRegister ? 'bg-white font-semibold text-[#4F46E5] shadow-xs' : 'font-medium text-[#334155] hover:text-[#0F172A]' }}"
                    >
                        Masuk
                    </a>
                    <a
                        href="{{ route('register') }}"
                        @if ($isRegister) aria-current="page" @endif
                        class="inline-flex min-h-11 items-center justify-center rounded-[0.625rem] px-4 py-2 text-[0.9375rem] transition {{ $isRegister ? 'bg-white font-semibold text-[#4F46E5] shadow-xs' : 'font-medium text-[#334155] hover:text-[#0F172A]' }}"
                    >
                        Daftar
                    </a>
                </nav>

                @if ($isRegister)
                    {{-- Form Daftar --}}
                    <div class="mt-8">
                        <h1 id="auth-heading" class="text-[1.875rem] font-extrabold leading-[1.15] tracking-[-0.03em] text-[#0F172A]">
                            Buat akun baru
                        </h1>
                        <p class="mt-2 text-[0.9375rem] leading-[1.55] text-[#525C70]">
                            Daftar untuk mulai mengerjakan misi latihanmu.
                        </p>
                    </div>

                    @if ($errors->any())
                        <div role="alert" class="mt-6 rounded-xl border border-[#FECACA] bg-[#FEF2F2] px-4 py-3 text-[0.875rem] text-[#991B1B]">
                            <p class="font-semibold">Periksa kembali data pendaftaranmu:</p>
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
                            <label for="register-name" class="auth-label">Nama lengkap</label>
                            <input
                                type="text"
                                id="register-name"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap"
                                autocomplete="name"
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
                                    Masukkan nama lengkapmu terlebih dahulu.
                                @enderror
                            </p>
                        </div>

                        <div class="auth-field">
                            <label for="register-npm" class="auth-label">NPM</label>
                            <input
                                type="text"
                                id="register-npm"
                                name="npm"
                                value="{{ old('npm') }}"
                                placeholder="Contoh: 1402022001"
                                inputmode="numeric"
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
                                    Masukkan Nomor Pokok Mahasiswa (NPM) yang valid.
                                @enderror
                            </p>
                        </div>

                        <div class="auth-field">
                            <label for="register-email" class="auth-label">Email</label>
                            <input
                                type="email"
                                id="register-email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="nama@email.com"
                                autocomplete="username"
                                spellcheck="false"
                                enterkeyhint="next"
                                data-error="register-email-error"
                                @error('email') aria-invalid="true" aria-describedby="register-email-error" @enderror
                                required
                                class="auth-input"
                            >
                            <p id="register-email-error" class="auth-error-msg">
                                @error('email')
                                    {{ $message }}
                                @else
                                    Masukkan alamat email dengan format nama@email.com.
                                @enderror
                            </p>
                        </div>

                        <div class="auth-field">
                            <div class="flex items-center justify-between gap-2">
                                <label for="register-password" class="auth-label">Kata sandi</label>
                                <span id="register-password-hint" class="text-[0.8125rem] text-[#5A6478]">
                                    Minimal 8 karakter
                                </span>
                            </div>

                            <div class="flex items-stretch gap-2.5">
                                <input
                                    type="password"
                                    id="register-password"
                                    name="password"
                                    placeholder="Minimal 8 karakter"
                                    autocomplete="new-password"
                                    minlength="8"
                                    enterkeyhint="done"
                                    aria-describedby="register-password-hint @error('password') register-password-error @enderror"
                                    data-error="register-password-error"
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
                            <p id="register-password-error" class="auth-error-msg">
                                @error('password')
                                    {{ $message }}
                                @else
                                    Kata sandi harus terdiri dari minimal 8 karakter.
                                @enderror
                            </p>
                        </div>

                        <button
                            type="submit"
                            class="btn-liquid-primary mt-2 inline-flex min-h-[3.25rem] w-full cursor-pointer items-center justify-center rounded-[0.875rem] px-6 py-3.5 text-[1rem] font-semibold"
                        >
                            Daftar
                        </button>
                    </form>
                @else
                    {{-- Form Masuk --}}
                    <div class="mt-8">
                        <h1 id="auth-heading" class="text-[1.875rem] font-extrabold leading-[1.15] tracking-[-0.03em] text-[#0F172A]">
                            Selamat datang kembali
                        </h1>
                        <p class="mt-2 text-[0.9375rem] leading-[1.55] text-[#525C70]">
                            Masuk untuk melanjutkan misi latihanmu.
                        </p>
                    </div>

                    @if ($errors->any())
                        <div role="alert" class="mt-6 rounded-xl border border-[#FECACA] bg-[#FEF2F2] px-4 py-3 text-[0.875rem] text-[#991B1B]">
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
                            <label for="login-email" class="auth-label">Email</label>
                            <input
                                type="email"
                                id="login-email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="nama@email.com"
                                autocomplete="username"
                                spellcheck="false"
                                enterkeyhint="next"
                                data-error="login-email-error"
                                @error('email') aria-invalid="true" aria-describedby="login-email-error" @enderror
                                required
                                class="auth-input"
                            >
                            <p id="login-email-error" class="auth-error-msg">
                                @error('email')
                                    {{ $message }}
                                @else
                                    Masukkan alamat email dengan format nama@email.com.
                                @enderror
                            </p>
                        </div>

                        <div class="auth-field">
                            <div class="flex items-center justify-between gap-2">
                                <label for="login-password" class="auth-label">Kata sandi</label>
                                <button
                                    type="button"
                                    popovertarget="forgot-password-help"
                                    class="cursor-pointer text-[0.875rem] font-semibold text-[#4F46E5] hover:text-[#4338CA] hover:underline"
                                >
                                    Lupa kata sandi?
                                </button>
                                <div
                                    id="forgot-password-help"
                                    popover="auto"
                                    class="forgot-popover max-w-xs rounded-xl border border-[#DCE0F0] bg-white p-4 text-[0.875rem] leading-[1.55] text-[#334155] shadow-xl"
                                >
                                    <p class="font-semibold text-[#0F172A]">Butuh reset kata sandi?</p>
                                    <p class="mt-1">Hubungi dosen pengampu atau administrator NeoCode untuk mengatur ulang akses akunmu.</p>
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
                                    Kata sandi harus terdiri dari minimal 8 karakter.
                                @enderror
                            </p>
                        </div>

                        <button
                            type="submit"
                            class="btn-liquid-primary mt-2 inline-flex min-h-[3.25rem] w-full cursor-pointer items-center justify-center rounded-[0.875rem] px-6 py-3.5 text-[1rem] font-semibold"
                        >
                            Masuk
                        </button>
                    </form>
                @endif

                <div class="mt-6 text-center">
                    <a
                        href="{{ route('home') }}"
                        class="inline-flex min-h-10 items-center justify-center gap-1.5 rounded-lg px-3 py-2 text-[0.9375rem] font-semibold text-[#4F46E5] hover:text-[#4338CA] hover:underline"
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

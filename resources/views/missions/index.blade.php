@php
    $studentName = trim((string) ($studentName ?? 'Mahasiswa')) ?: 'Mahasiswa';
    $initial = mb_strtoupper(mb_substr($studentName, 0, 1));
    $score = (int) ($independenceScore ?? 70);
    $completedMissions = $completedMissions ?? [];
    $unlockedMissions = $unlockedMissions ?? ['misi-1'];

    $missions = [
        [
            'id' => 'misi-1',
            'badge' => 'Misi 1 · Array',
            'filename' => 'HitungGenap.java',
            'title' => 'Hitung Total Bilangan Genap',
            'description' => 'Lengkapi perulangan dan kondisi if untuk menjumlahkan hanya bilangan genap dari sebuah array.',
            'meta' => ['3 tahap', '3 kasus uji', 'Target: 22'],
            'requires' => null,
        ],
        [
            'id' => 'misi-2',
            'badge' => 'Misi 2 · Percabangan',
            'filename' => 'NilaiTertinggi.java',
            'title' => 'Cari Nilai Tertinggi',
            'description' => 'Perbaiki inisialisasi variabel maks dan kondisi perbandingan untuk menemukan nilai maksimum.',
            'meta' => ['3 tahap', '3 kasus uji', 'Target: 90'],
            'requires' => 'Misi 1',
        ],
        [
            'id' => 'misi-3',
            'badge' => 'Misi 3 · Nested Loop',
            'filename' => 'SegitigaAngka.java',
            'title' => 'Pola Segitiga Angka',
            'description' => 'Lengkapi nested for loop untuk mencetak pola segitiga angka dari baris 1 sampai 4.',
            'meta' => ['3 tahap', '3 kasus uji', 'Pola 4 baris'],
            'requires' => 'Misi 2',
        ],
    ];

    // Default active selection: first unlocked mission that isn't completed yet (or last unlocked)
    $defaultSelectedId = 'misi-1';
    foreach ($missions as $m) {
        if (in_array($m['id'], $unlockedMissions, true) && ! in_array($m['id'], $completedMissions, true)) {
            $defaultSelectedId = $m['id'];
            break;
        }
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Misi | NeoCode</title>
    <meta
        name="description"
        content="Pilih misi latihan pemrograman Java secara bertahap bersama AI tutor Socratic NeoCode."
    >

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh flex flex-col bg-[#F4F5FA] text-[#0F172A]">
    <a href="#daftar-misi" class="skip-link visually-hidden">
        Langsung ke daftar misi
    </a>

    <header class="site-header">
        <div class="mx-auto flex min-h-[4.75rem] max-w-[96rem] items-center justify-between gap-4 px-6 sm:px-10 lg:px-14">
            <a
                href="{{ route('home') }}"
                class="inline-flex items-center gap-2.5 text-[1.25rem] font-bold tracking-[-0.02em] text-[#0F172A] hover:opacity-90 transition-opacity"
            >
                <x-neocode-logo-mark class="size-9 shrink-0" />
                <span>NeoCode</span>
            </a>

            <div class="flex items-center gap-3 sm:gap-5">
                <div
                    class="inline-flex items-center gap-2 rounded-full border border-[#E2E5F0] bg-[#F6F7FB] px-3.5 py-1.5 text-[0.8125rem] sm:px-4 sm:text-[0.875rem]"
                    aria-label="Skor Kemandirian {{ $score }} dari 100"
                >
                    <span class="hidden text-[#525C70] sm:inline">Skor Kemandirian</span>
                    <span class="text-[#525C70] sm:hidden">Skor</span>
                    <span class="font-mono font-bold text-[#4F46E5]">{{ $score }}</span>
                    <span class="font-mono text-[#64748B]">/100</span>
                </div>

                <div class="inline-flex items-center gap-2.5">
                    <span
                        aria-hidden="true"
                        class="inline-flex size-9 shrink-0 items-center justify-center rounded-full bg-[#E8EAFF] text-[0.875rem] font-bold text-[#4338CA]"
                    >
                        {{ $initial }}
                    </span>
                    <span class="max-w-[10rem] truncate text-[0.9375rem] font-semibold text-[#0F172A] sm:max-w-[14rem]">
                        {{ $studentName }}
                    </span>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-logout-btn">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main id="daftar-misi" tabindex="-1" class="flex-1 focus:outline-none">
        <div class="mx-auto max-w-[96rem] px-6 py-12 sm:px-10 sm:py-16 lg:px-14">
            <div>
                <h1 class="text-[2rem] font-extrabold leading-[1.15] tracking-[-0.03em] text-[#0F172A] sm:text-[2.625rem]">
                    Halo, {{ $studentName }}. Pilih misi untuk dikerjakan.
                </h1>
                <p class="mt-2.5 text-[1.0625rem] text-[#525C70]">
                    Dasar Pemrograman Java &middot; 3 misi latihan berurutan
                </p>
            </div>

            {{-- Sebelum Mulai Guide Bar --}}
            <section
                aria-label="Panduan sebelum mulai"
                class="mt-8 flex flex-wrap items-center gap-x-8 gap-y-3 rounded-[1rem] border border-[#D5D9FC] bg-[#EEF0FF] px-6 py-4"
            >
                <p class="text-[0.8125rem] font-extrabold uppercase tracking-[0.06em] text-[#4F46E5]">
                    Sebelum mulai
                </p>

                <ol role="list" class="flex flex-wrap items-center gap-x-7 gap-y-2.5 text-[0.9375rem] font-medium text-[#1E293B]">
                    <li class="inline-flex items-center gap-2.5">
                        <span aria-hidden="true" class="inline-flex size-6 shrink-0 items-center justify-center rounded-full bg-[#4F46E5] text-[0.75rem] font-bold text-white">1</span>
                        <span>Jawab gerbang cek konsep</span>
                    </li>
                    <li class="inline-flex items-center gap-2.5">
                        <span aria-hidden="true" class="inline-flex size-6 shrink-0 items-center justify-center rounded-full bg-[#4F46E5] text-[0.75rem] font-bold text-white">2</span>
                        <span>Tulis kode di editor</span>
                    </li>
                    <li class="inline-flex items-center gap-2.5">
                        <span aria-hidden="true" class="inline-flex size-6 shrink-0 items-center justify-center rounded-full bg-[#4F46E5] text-[0.75rem] font-bold text-white">3</span>
                        <span>Jalankan &amp; uji 3 kasus</span>
                    </li>
                </ol>
            </section>

            {{-- Live status untuk notifikasi misi terkunci --}}
            <p
                role="status"
                aria-live="polite"
                data-mission-lock-notice
                class="mt-5 hidden rounded-xl border border-[#F5DA95] bg-[#FFFBEB] px-4 py-3 text-[0.875rem] font-medium text-[#925800]"
            ></p>

            {{-- Mission Cards --}}
            <ul role="list" class="mt-8 grid grid-cols-1 items-start gap-6 md:grid-cols-2 lg:grid-cols-3" data-mission-list>
                @foreach ($missions as $mission)
                    @php
                        $isUnlocked = in_array($mission['id'], $unlockedMissions, true);
                        $isCompleted = in_array($mission['id'], $completedMissions, true);
                        $isSelected = $isUnlocked && $mission['id'] === $defaultSelectedId;
                    @endphp
                    <li>
                        <article
                            class="mission-card"
                            data-mission-card="{{ $mission['id'] }}"
                            data-selected="{{ $isSelected ? 'true' : 'false' }}"
                            data-locked="{{ $isUnlocked ? 'false' : 'true' }}"
                            data-requires="{{ $mission['requires'] ?? '' }}"
                        >
                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2">
                                    <span class="mission-badge">
                                        {{ $mission['badge'] }}
                                    </span>

                                    @if ($isCompleted)
                                        <span class="inline-flex items-center gap-1 rounded-full border border-[#A7F3D0] bg-[#ECFDF5] px-2.5 py-0.5 text-[0.75rem] font-semibold text-[#047857]">
                                            <span aria-hidden="true">&#10003;</span>
                                            Selesai
                                        </span>
                                    @endif
                                </div>

                                <span class="font-mono text-[0.8125rem] text-[#64748B]">
                                    {{ $mission['filename'] }}
                                </span>
                            </div>

                            <h2 class="mt-4 text-[1.375rem] font-extrabold leading-[1.22] tracking-[-0.02em] text-[#0F172A]">
                                <button
                                    type="button"
                                    class="mission-select-trigger text-start"
                                    aria-pressed="{{ $isSelected ? 'true' : 'false' }}"
                                    aria-disabled="{{ $isUnlocked ? 'false' : 'true' }}"
                                    @if (! $isUnlocked) aria-describedby="lock-{{ $mission['id'] }}" @endif
                                >
                                    {{ $mission['title'] }}
                                </button>
                            </h2>

                            <p class="mt-3 text-[0.9375rem] leading-[1.65] text-[#525C70]">
                                {{ $mission['description'] }}
                            </p>

                            <div class="mt-5 flex flex-wrap items-center gap-x-4 gap-y-1 text-[0.8125rem] font-medium text-[#5A6478]">
                                @foreach ($mission['meta'] as $metaItem)
                                    <span>{{ $metaItem }}</span>
                                @endforeach
                            </div>

                            @if ($isUnlocked)
                                <div class="mission-cta-wrap mt-6" @if (! $isSelected) hidden @endif>
                                    <a
                                        href="{{ route('missions.show', ['slug' => $mission['id']]) }}"
                                        class="btn-liquid-primary relative z-10 inline-flex min-h-[3.125rem] w-full cursor-pointer items-center justify-center rounded-[0.875rem] px-6 py-3 text-[0.9375rem] font-semibold"
                                    >
                                        {{ $isCompleted ? 'Buka kembali misi' : 'Mulai misi' }}
                                    </a>
                                </div>
                            @else
                                <p
                                    id="lock-{{ $mission['id'] }}"
                                    class="mt-5 inline-flex w-full items-center justify-center gap-2 rounded-xl border border-[#E2E5F0] bg-[#F6F7FB] px-4 py-2.5 text-[0.8125rem] font-semibold text-[#64748B]"
                                >
                                    <svg class="size-4 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <rect x="4" y="9" width="12" height="8" rx="2" />
                                        <path d="M7 9V6.5a3 3 0 0 1 6 0V9" />
                                    </svg>
                                    <span>Selesaikan {{ $mission['requires'] }} terlebih dahulu</span>
                                </p>
                            @endif
                        </article>
                    </li>
                @endforeach
            </ul>
        </div>
    </main>
</body>
</html>

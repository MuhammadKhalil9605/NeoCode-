@php
    $activeSlug = $activeSlug ?? 'misi-1';
    $completedMissions = $completedMissions ?? [];
    $unlockedMissions = $unlockedMissions ?? ['misi-1'];
    $initialScore = (int) ($independenceScore ?? 65);
    $missionsList = [
        ['slug' => 'misi-1', 'number' => 1, 'title' => 'Hitung Total Bilangan Genap', 'requires' => null],
        ['slug' => 'misi-2', 'number' => 2, 'title' => 'Cari Nilai Tertinggi', 'requires' => 'Misi 1'],
        ['slug' => 'misi-3', 'number' => 3, 'title' => 'Pola Segitiga Angka', 'requires' => 'Misi 2'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id" class="workspace-html">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">
    <script>
        try {
            const savedScheme = localStorage.getItem('neocode-color-scheme');
            if (savedScheme === 'light' || savedScheme === 'dark') {
                document.querySelector('meta[name="color-scheme"]').content = savedScheme;
            }
        } catch (e) {}
    </script>
    <title>Workspace Misi | NeoCode</title>
    <meta
        name="description"
        content="Kerjakan misi pemrograman Java bertahap dengan editor kode, kasus uji otomatis, dan bimbingan Tutor AI Socratic NeoCode."
    >

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="workspace-body min-h-dvh antialiased">
    <a href="#editor-utama" class="skip-link visually-hidden">
        Langsung ke editor kode
    </a>

    <div
        class="workspace-shell grid min-h-dvh grid-cols-1 lg:grid-cols-[248px_minmax(0,1fr)_376px] xl:grid-cols-[260px_minmax(0,1fr)_396px]"
        data-workspace
        data-initial-mission="{{ $activeSlug }}"
        data-initial-score="{{ $initialScore }}"
        data-completed-missions="{{ implode(',', $completedMissions) }}"
        data-unlocked-missions="{{ implode(',', $unlockedMissions) }}"
    >
        {{-- Kolom Kiri: Navigasi Misi, Skor Kemandirian, Mode Gelap --}}
        <aside class="workspace-sidebar flex flex-col justify-between gap-6 p-5 lg:sticky lg:top-0 lg:h-dvh lg:overflow-y-auto">
            <div class="space-y-6">
                <a
                    href="{{ route('missions.index') }}"
                    class="inline-flex items-center gap-2.5 text-[1.1875rem] font-bold tracking-[-0.02em] text-[var(--ws-ink)] hover:opacity-90 transition-opacity"
                >
                    <x-neocode-logo-mark class="size-8 shrink-0" />
                    <span>NeoCode</span>
                </a>

                <nav aria-label="Daftar misi">
                    <p class="px-1 text-[0.75rem] font-bold uppercase tracking-[0.08em] text-[var(--ws-muted)]">
                        Misi
                    </p>

                    <ol role="list" class="mt-2.5 space-y-1.5" data-sidebar-missions>
                        @foreach ($missionsList as $item)
                            @php
                                $isUnlocked = in_array($item['slug'], $unlockedMissions, true);
                                $isCompleted = in_array($item['slug'], $completedMissions, true);
                            @endphp
                            <li>
                                <button
                                    type="button"
                                    data-switch-mission="{{ $item['slug'] }}"
                                    data-locked="{{ $isUnlocked ? 'false' : 'true' }}"
                                    data-completed="{{ $isCompleted ? 'true' : 'false' }}"
                                    data-requires="{{ $item['requires'] ?? '' }}"
                                    aria-current="{{ $activeSlug === $item['slug'] ? 'page' : 'false' }}"
                                    aria-disabled="{{ $isUnlocked ? 'false' : 'true' }}"
                                    class="ws-mission-nav-item w-full text-start"
                                >
                                    <span class="ws-mission-nav-num" data-nav-num aria-hidden="true">{{ $isCompleted ? '✓' : $item['number'] }}</span>
                                    <span class="ws-mission-nav-title flex-1">{{ $item['title'] }}</span>
                                    <svg
                                        data-nav-lock
                                        @if ($isUnlocked) hidden @endif
                                        class="size-4 shrink-0 text-[var(--ws-muted)]"
                                        viewBox="0 0 20 20"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.9"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >
                                        <rect x="4" y="9" width="12" height="8" rx="2" />
                                        <path d="M7 9V6.5a3 3 0 0 1 6 0V9" />
                                    </svg>
                                </button>
                            </li>
                        @endforeach
                    </ol>
                </nav>

                {{-- Kartu Skor Kemandirian --}}
                <section aria-label="Skor Kemandirian" class="ws-score-card rounded-2xl p-5 text-center">
                    <h2 class="text-[0.875rem] font-bold text-[var(--ws-ink)]">Skor Kemandirian</h2>

                    <div class="relative mx-auto my-4 size-[108px]">
                        <svg class="size-full -rotate-90" viewBox="0 0 100 100" aria-hidden="true">
                            <circle
                                cx="50"
                                cy="50"
                                r="40"
                                fill="none"
                                stroke="var(--ws-ring-track)"
                                stroke-width="8"
                            />
                            <circle
                                cx="50"
                                cy="50"
                                r="40"
                                fill="none"
                                stroke="var(--ws-accent)"
                                stroke-width="8"
                                stroke-linecap="round"
                                stroke-dasharray="251.33"
                                stroke-dashoffset="87.96"
                                data-score-ring
                                class="transition-[stroke-dashoffset] duration-500 ease-out"
                            />
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span
                                data-score-value
                                class="text-[1.75rem] font-extrabold tracking-[-0.03em] text-[var(--ws-accent)]"
                            >{{ $initialScore }}</span>
                        </div>
                    </div>

                    <p class="text-[0.75rem] leading-[1.55] text-[var(--ws-muted)]">
                        +15 cek konsep &middot; +10 misi selesai &middot; &minus;5 minta kode jadi
                    </p>
                </section>
            </div>

            <div class="space-y-2.5">
                <label for="dark-mode-toggle" class="ws-theme-card flex cursor-pointer items-center justify-between gap-3 rounded-xl px-4 py-3">
                    <span class="text-[0.875rem] font-semibold text-[var(--ws-ink)]">Mode gelap</span>
                    <input
                        id="dark-mode-toggle"
                        type="checkbox"
                        switch
                        role="switch"
                        class="ws-switch"
                        data-theme-toggle
                    >
                </label>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="ws-logout-btn w-full">
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        {{-- Kolom Tengah: Deskripsi Misi, Editor Java, Kasus Uji, Konsol --}}
        <main id="editor-utama" tabindex="-1" class="workspace-main min-w-0 p-4 sm:p-6 focus:outline-none">
            <div class="mx-auto max-w-4xl space-y-4">
                {{-- Header Misi --}}
                <section class="ws-card rounded-2xl px-6 py-5">
                    <p data-mission-kicker class="text-[0.75rem] font-bold uppercase tracking-[0.06em] text-[var(--ws-accent)]">
                        MISI 1 &middot; ARRAY
                    </p>
                    <h1 data-mission-title class="mt-1 text-[1.5rem] font-extrabold leading-[1.2] tracking-[-0.025em] text-[var(--ws-ink)]">
                        Hitung Total Bilangan Genap
                    </h1>
                    <p data-mission-desc class="mt-1.5 text-[0.9375rem] leading-[1.55] text-[var(--ws-sub)]">
                        Jumlahkan hanya bilangan genap dari array angka. Hasil akhir yang benar adalah 22.
                    </p>
                </section>

                {{-- Editor Kode Java (CodeMirror 6) --}}
                <section aria-label="Editor kode Java" class="ws-card overflow-hidden rounded-2xl">
                    <div class="ws-editor-bar flex items-center justify-between px-4 py-2.5">
                        <span data-mission-file class="font-mono text-[0.8125rem] font-medium text-[var(--ws-sub)]">
                            HitungGenap.java
                        </span>
                        <span class="text-[0.8125rem] font-medium text-[var(--ws-muted)]">Java</span>
                    </div>

                    <div data-code-editor class="ws-editor-mount"></div>
                </section>

                {{-- Tombol Aksi --}}
                <div class="flex flex-wrap items-center gap-3">
                    <button
                        type="button"
                        data-run-code
                        class="btn-liquid-primary inline-flex min-h-[2.875rem] cursor-pointer items-center justify-center rounded-xl px-6 py-2.5 text-[0.9375rem] font-semibold"
                    >
                        Jalankan &amp; uji kode
                    </button>

                    <button
                        type="button"
                        data-reset-code
                        class="ws-btn-secondary inline-flex min-h-[2.875rem] cursor-pointer items-center justify-center rounded-xl px-5 py-2.5 text-[0.9375rem] font-semibold"
                    >
                        Reset
                    </button>

                    <button
                        type="button"
                        data-next-mission
                        hidden
                        class="ws-btn-next inline-flex min-h-[2.875rem] cursor-pointer items-center justify-center gap-1.5 rounded-xl px-5 py-2.5 text-[0.9375rem] font-semibold"
                    >
                        <span>Lanjut ke misi berikutnya</span>
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                </div>

                {{-- Daftar Kasus Uji --}}
                <section aria-label="Kasus uji" class="space-y-2.5 pt-1">
                    <h2 class="text-[0.75rem] font-bold uppercase tracking-[0.08em] text-[var(--ws-muted)]">
                        Kasus uji
                    </h2>

                    <ul role="list" class="space-y-2" data-test-cases></ul>
                </section>

                {{-- Konsol Output --}}
                <section aria-label="Konsol output" class="ws-console rounded-2xl px-5 py-4">
                    <p class="text-[0.6875rem] font-bold uppercase tracking-[0.1em] text-[#94A3B8]">
                        Konsol
                    </p>
                    <pre
                        data-console-output
                        role="status"
                        aria-live="polite"
                        class="mt-1.5 overflow-x-auto whitespace-pre-wrap font-mono text-[0.875rem] leading-[1.6] text-[#E2E8F0]"
                    >&gt; Tekan &ldquo;Jalankan &amp; uji kode&rdquo; untuk melihat hasil.</pre>
                </section>
            </div>
        </main>

        {{-- Kolom Kanan: Tutor AI Socratic --}}
        <aside aria-label="Tutor AI Socratic" class="workspace-tutor flex flex-col lg:sticky lg:top-0 lg:h-dvh">
            <div class="ws-tutor-header p-5">
                <div class="flex items-center gap-2.5">
                    <x-neocode-logo-mark class="size-7 shrink-0" />
                    <h2 class="text-[1rem] font-bold tracking-[-0.015em] text-[var(--ws-ink)]">
                        Tutor AI Socratic
                    </h2>
                </div>

                <ol role="list" class="mt-3.5 grid grid-cols-3 gap-1.5" data-stage-pills>
                    <li data-stage-pill="1" class="ws-stage-pill" data-active="true">1 Paham Konsep</li>
                    <li data-stage-pill="2" class="ws-stage-pill" data-active="false">2 Susun Logika</li>
                    <li data-stage-pill="3" class="ws-stage-pill" data-active="false">3 Verifikasi</li>
                </ol>
            </div>

            {{-- Stream Percakapan & Gerbang Cek Konsep --}}
            <div class="flex-1 space-y-3.5 overflow-y-auto p-5" data-tutor-stream></div>

            {{-- Quick Prompts & Input Chat --}}
            <div class="ws-tutor-footer space-y-3 p-4">
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" data-quick-prompt="hint" class="ws-chip">
                        Beri petunjuk
                    </button>
                    <button type="button" data-quick-prompt="explain" class="ws-chip">
                        Jelaskan
                    </button>
                    <button type="button" data-quick-prompt="solution" class="ws-chip ws-chip-danger">
                        Minta kode jadi
                    </button>
                </div>

                <form data-tutor-form class="flex items-center gap-2">
                    <label for="tutor-input" class="visually-hidden">Tanyakan sesuatu ke tutor</label>
                    <input
                        id="tutor-input"
                        type="text"
                        placeholder="Tanyakan sesuatu ke tutor..."
                        autocomplete="off"
                        class="ws-chat-input flex-1"
                        data-tutor-input
                    >
                    <button
                        type="submit"
                        class="btn-liquid-primary inline-flex min-h-[2.75rem] shrink-0 cursor-pointer items-center justify-center rounded-xl px-4 py-2 text-[0.875rem] font-semibold"
                    >
                        Kirim
                    </button>
                </form>
            </div>
        </aside>
    </div>
</body>
</html>

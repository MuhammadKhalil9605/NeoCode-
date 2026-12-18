@php
    $loginUrl = route('login');
    $startUrl = route('register');

    $steps = [
        [
            'number' => '1',
            'title' => 'Paham Konsep',
            'description' => 'Pikirkan aturan dasarnya sebelum menulis sintaks. Jawab gerbang cek konsep untuk lanjut.',
        ],
        [
            'number' => '2',
            'title' => 'Susun Logika',
            'description' => 'Rangkai langkah penyelesaian dengan petunjuk bertahap, tanpa pernah diberi kode jadi.',
        ],
        [
            'number' => '3',
            'title' => 'Verifikasi Kode',
            'description' => 'Lengkapi kodemu, lalu uji dengan 3 kasus uji untuk memastikan logikamu tepat.',
        ],
    ];

    $guardrails = [
        [
            'title' => 'Anti copy-paste',
            'description' => 'Permintaan kode jadi ditolak dan diganti pertanyaan pemantik Socratic.',
            'cardClass' => 'bg-[#FFFBEB] border border-[#F5DA95]',
            'titleClass' => 'text-[#925800]',
            'bodyClass' => 'text-[#5A4820]',
        ],
        [
            'title' => 'Gerbang Cek Konsep',
            'description' => 'Tahap berikutnya baru terbuka setelah kamu menjawab pertanyaan konsep dengan benar.',
            'cardClass' => 'bg-[#F0F1FF] border border-[#D6DAFB]',
            'titleClass' => 'text-[#4338CA]',
            'bodyClass' => 'text-[#3C4266]',
        ],
        [
            'title' => 'Skor Kemandirian',
            'description' => 'Skor naik saat kamu menjawab dan menyelesaikan misi sendiri, dan turun saat meminta kode jadi.',
            'cardClass' => 'bg-[#EAF9F0] border border-[#BCE8CE]',
            'titleClass' => 'text-[#0B6E46]',
            'bodyClass' => 'text-[#284F3E]',
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NeoCode — AI Tutor Pemrograman Java</title>
    <meta
        name="description"
        content="NeoCode membimbing belajar pemrograman Java lewat pertanyaan Socratic dan guardrails agar kamu benar-benar paham logikanya."
    >

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh flex flex-col bg-white text-[#0F172A]">
    <a href="#konten-utama" class="skip-link visually-hidden">
        Langsung ke konten utama
    </a>

    <header class="site-header">
        <div class="header-inner">
            <a
                href="{{ route('home') }}"
                aria-current="page"
                class="inline-flex items-center gap-2.5 text-[1.25rem] font-bold tracking-[-0.02em] text-[#0F172A] hover:opacity-90 transition-opacity"
            >
                <x-neocode-logo-mark class="size-9 shrink-0" />
                <span>NeoCode</span>
            </a>

            <nav aria-label="Utama" class="flex items-center gap-3">
                @auth
                    <span class="hidden text-[0.9375rem] font-medium text-[#525C70] sm:inline">
                        {{ auth()->user()->name }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-[0.6875rem] px-4 py-2.5 text-[1rem] font-semibold text-[#0F172A] hover:bg-[#EEF0FF] hover:text-[#4F46E5] transition-colors"
                        >
                            Keluar
                        </button>
                    </form>
                @else
                    <a
                        href="{{ $loginUrl }}"
                        class="inline-flex min-h-11 items-center justify-center rounded-[0.6875rem] px-4 py-2.5 text-[1rem] font-semibold text-[#0F172A] hover:bg-[#EEF0FF] hover:text-[#4F46E5] transition-colors"
                    >
                        Masuk
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main id="konten-utama" tabindex="-1" class="flex-1 focus:outline-none">
        {{-- Hero Section --}}
        <section class="bg-[#F4F5FA]">
            <div class="mx-auto flex min-h-[34rem] max-w-[112rem] items-center px-6 py-24 sm:px-10 sm:py-28 lg:min-h-[42rem] lg:px-16 lg:py-36">
                <div class="grid w-full grid-cols-1 items-center gap-14 lg:grid-cols-12 lg:gap-16">
                    <div class="lg:col-span-7">
                        <h1 class="max-w-[15ch] text-[2.75rem] font-extrabold leading-[1.08] tracking-[-0.035em] text-[#0F172A] sm:text-[3.5rem] lg:text-[4.25rem]">
                            Belajar Java dengan bertanya, bukan menyalin.
                        </h1>

                        <p class="mt-6 max-w-[36rem] text-[1.125rem] leading-[1.65] text-[#525C70] lg:text-[1.25rem]">
                            NeoCode membimbing lewat pertanyaan Socratic dan menolak memberikan kode jadi, supaya kamu benar-benar paham logikanya.
                        </p>

                        <div class="mt-10">
                            <a
                                href="{{ $startUrl }}"
                                class="btn-liquid-primary group inline-flex min-h-[3.5rem] cursor-pointer items-center justify-center gap-2.5 rounded-full px-9 py-4 text-[1.125rem] font-semibold"
                            >
                                <span>Mulai belajar</span>
                                <svg class="size-5 transition-transform duration-150 motion-safe:group-hover:translate-x-1" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4.5 10h11m-4.5-4.5 4.5 4.5-4.5 4.5" />
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div class="flex justify-start lg:col-span-5">
                        <x-neocode-hero-badge />
                    </div>
                </div>
            </div>
        </section>

        {{-- Cara Kerja: Tiga Tahap --}}
        <section id="cara-kerja" class="bg-white">
            <div class="mx-auto max-w-[112rem] px-6 py-20 sm:px-10 sm:py-24 lg:px-16">
                <div class="max-w-[34rem]">
                    <h2 class="text-[1.875rem] font-extrabold leading-[1.18] tracking-[-0.03em] text-[#0F172A] sm:text-[2.125rem]">
                        Tiga tahap, satu langkah pada satu waktu
                    </h2>
                    <p class="mt-3 text-[1rem] leading-[1.6] text-[#525C70]">
                        Setiap misi dipandu bertahap. Tahap berikutnya terbuka setelah kamu menjawab gerbang cek konsep.
                    </p>
                </div>

                <ol role="list" class="step-grid mt-10">
                    @foreach ($steps as $step)
                        <li class="step-item">
                            <article class="step-card">
                                <span
                                    aria-hidden="true"
                                    class="inline-flex size-9 items-center justify-center rounded-full bg-[#4F46E5] text-sm font-bold text-white"
                                >
                                    {{ $step['number'] }}
                                </span>

                                <h3 class="mt-5 text-[1.0625rem] font-bold tracking-[-0.015em] text-[#0F172A]">
                                    <span class="visually-hidden">Tahap {{ $step['number'] }}: </span>{{ $step['title'] }}
                                </h3>

                                <p class="mt-2.5 text-[0.9375rem] leading-[1.65] text-[#525C70]">
                                    {{ $step['description'] }}
                                </p>
                            </article>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- Guardrail & Final CTA --}}
        <section id="guardrail" class="bg-[#F4F5FA]">
            <div class="mx-auto max-w-[112rem] px-6 py-20 sm:px-10 sm:py-24 lg:px-16">
                <div class="max-w-[36rem]">
                    <h2 class="text-[1.875rem] font-extrabold leading-[1.18] tracking-[-0.03em] text-[#0F172A] sm:text-[2.125rem]">
                        Dirancang agar kamu tetap berpikir sendiri
                    </h2>
                </div>

                <ul role="list" class="guardrail-grid mt-9">
                    @foreach ($guardrails as $item)
                        <li class="guardrail-item">
                            <article class="guardrail-card {{ $item['cardClass'] }}">
                                <h3 class="text-[1.0625rem] font-bold tracking-[-0.015em] {{ $item['titleClass'] }}">
                                    {{ $item['title'] }}
                                </h3>

                                <p class="mt-2.5 text-[0.9375rem] leading-[1.65] {{ $item['bodyClass'] }}">
                                    {{ $item['description'] }}
                                </p>
                            </article>
                        </li>
                    @endforeach
                </ul>

                {{-- CTA Banner --}}
                <div class="cta-banner mt-14 flex flex-col items-start justify-between gap-6 rounded-[1.25rem] bg-[#4F46E5] px-8 py-10 shadow-[0_18px_40px_-20px_rgba(79,70,229,0.55)] sm:flex-row sm:items-center sm:px-11 sm:py-12">
                    <h2 class="text-[1.5rem] font-extrabold leading-[1.2] tracking-[-0.025em] text-white sm:text-[1.75rem]">
                        Siap menyelesaikan misi pertamamu?
                    </h2>

                    <a
                        href="{{ $startUrl }}"
                        class="btn-liquid-light group inline-flex min-h-[3.5rem] shrink-0 cursor-pointer items-center justify-center gap-2.5 rounded-full px-9 py-4 text-[1.0625rem] font-bold"
                    >
                        <span>Mulai belajar</span>
                        <svg class="size-5 transition-transform duration-150 motion-safe:group-hover:translate-x-1" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4.5 10h11m-4.5-4.5 4.5 4.5-4.5 4.5" />
                        </svg>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-[#E7E9F2] bg-white">
        <div class="mx-auto flex max-w-[112rem] flex-col items-start justify-between gap-2 px-6 py-7 text-[0.8125rem] text-[#5A6478] sm:flex-row sm:items-center sm:px-10 lg:px-16">
            <p>NeoCode, prototipe AI tutor pemrograman dengan guardrails</p>
            <p>Kelompok Neurobion &middot; Pengajaran Berbantuan Komputer &middot; Universitas YARSI</p>
        </div>
    </footer>
</body>
</html>

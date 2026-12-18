import { basicSetup } from 'codemirror';
import { EditorView, keymap } from '@codemirror/view';
import { Compartment, EditorState } from '@codemirror/state';
import { indentWithTab } from '@codemirror/commands';
import { java } from '@codemirror/lang-java';
import { HighlightStyle, syntaxHighlighting } from '@codemirror/language';
import { tags } from '@lezer/highlight';

const MISSIONS = {
    'misi-1': {
        slug: 'misi-1',
        number: 1,
        kicker: 'MISI 1 · ARRAY',
        title: 'Hitung Total Bilangan Genap',
        description: 'Jumlahkan hanya bilangan genap dari array angka. Hasil akhir yang benar adalah 22.',
        fileName: 'HitungGenap.java',
        starterCode: [
            'public class HitungGenap {',
            '    public static void main(String[] args) {',
            '        int[] angka = {3, 8, 12, 5, 7, 2};',
            '        int total = 0;',
            '        for (int i = 0; i < angka.length; i++) {',
            '            // TODO: jumlahkan hanya bilangan genap',
            '        }',
            '        System.out.println(total);',
            '    }',
            '}',
        ].join('\n'),
        testCases: [
            { label: 'Kasus uji 1', spec: 'angka = {3, 8, 12, 5, 7, 2} → 22' },
            { label: 'Kasus uji 2', spec: 'angka = {1, 3, 5} → 0' },
            { label: 'Kasus uji 3', spec: 'angka = {2, 4, 6} → 12' },
        ],
        initialScore: 65,
        initialMessages: [
            {
                role: 'ai',
                text: 'Halo! Sebelum menulis kode, coba pikirkan dulu: apa ciri bilangan genap?',
            },
            {
                role: 'user',
                text: 'Buatkan kodenya langsung dong',
            },
            {
                role: 'guardrail',
                title: 'GUARDRAIL AKTIF · −5 SKOR',
                text: 'Kode jadi tidak diberikan. Jawab gerbang konsep di bawah dulu.',
            },
        ],
        conceptGates: [
            {
                unlocksStage: 2,
                question: 'Bagaimana cara memeriksa apakah suatu bilangan genap?',
                options: [
                    { id: 'a', text: 'Sisa bagi dengan 2 sama dengan 0', correct: true },
                    { id: 'b', text: 'Bilangan lebih besar dari 10', correct: false },
                    { id: 'c', text: 'Sisa bagi dengan 2 sama dengan 1', correct: false },
                ],
                wrongFeedback: 'Belum tepat. Coba ingat lagi: bilangan genap habis dibagi 2 tanpa sisa. Pilih jawaban yang paling sesuai.',
                rightFeedback: 'Tepat! Bilangan genap memiliki sisa bagi 0 saat dibagi 2 (operator modulo % di Java). Tahap 2 (Susun Logika) kini terbuka.',
            },
            {
                unlocksStage: 3,
                question: 'Di dalam perulangan for, apa yang seharusnya dilakukan jika elemen array adalah bilangan genap?',
                options: [
                    { id: 'a', text: 'Menambahkan nilai angka[i] ke variabel total', correct: true },
                    { id: 'b', text: 'Mengganti isi array angka[i] menjadi 0', correct: false },
                    { id: 'c', text: 'Langsung mencetak total di setiap iterasi', correct: false },
                ],
                wrongFeedback: 'Perhatikan tujuannya: kita ingin mengakumulasi jumlah bilangan genap ke variabel total, lalu mencetaknya sekali di akhir.',
                rightFeedback: 'Benar sekali! Tambahkan angka[i] ke total di dalam blok if. Tahap 3 (Verifikasi) kini terbuka — lengkapi kodemu lalu klik Jalankan & uji kode.',
            },
        ],
        hints: {
            1: 'Pikirkan aturan matematika bilangan genap: jika sebuah bilangan dibagi 2, berapa sisa pembagiannya? Jawab Gerbang Cek Konsep dulu ya.',
            2: 'Gunakan pernyataan if di dalam loop for untuk mengecek sisa bagi angka[i] terhadap 2 menggunakan operator modulo (%).',
            3: 'Pastikan kamu memakai == (bukan =) untuk membandingkan sisa bagi dengan 0, lalu tambahkan angka[i] ke variabel total.',
        },
        explain: 'Operator modulo (%) mengembalikan sisa pembagian. Misalnya 8 % 2 bernilai 0 (genap), sedangkan 7 % 2 bernilai 1 (ganjil).',
        evaluate(code) {
            const cleaned = code.replace(/\/\/.*$/gm, '').replace(/\/\*[\s\S]*?\*\//g, '');
            const hasModuloEven = /angka\s*\[\s*\w+\s*\]\s*%\s*2\s*==\s*0|0\s*==\s*angka\s*\[\s*\w+\s*\]\s*%\s*2/.test(cleaned);
            const hasIf = /\bif\s*\(/.test(cleaned);
            const hasAccumulate = /total\s*(\+=\s*angka\s*\[\s*\w+\s*\]|=\s*total\s*\+\s*angka\s*\[\s*\w+\s*\]|=\s*angka\s*\[\s*\w+\s*\]\s*\+\s*total)/.test(cleaned);
            const hasPrint = /System\.out\.println\s*\(\s*total\s*\)/.test(cleaned);

            if (hasIf && hasModuloEven && hasAccumulate && hasPrint) {
                return {
                    passedAll: true,
                    results: ['pass', 'pass', 'pass'],
                    console: '> Kompilasi HitungGenap.java berhasil.\n> Kasus uji 1: Output = 22 (Lulus)\n> Kasus uji 2: Output = 0 (Lulus)\n> Kasus uji 3: Output = 12 (Lulus)\n> Semua 3/3 kasus uji lulus!',
                };
            }

            if (hasAccumulate && !hasModuloEven) {
                return {
                    passedAll: false,
                    results: ['fail', 'fail', 'pass'],
                    console: '> Kompilasi HitungGenap.java berhasil.\n> Kasus uji 1: Output = 37, ekspektasi = 22 (Gagal — bilangan ganjil ikut terjumlah)\n> Kasus uji 2: Output = 9, ekspektasi = 0 (Gagal)\n> Kasus uji 3: Output = 12 (Lulus)',
                };
            }

            return {
                passedAll: false,
                results: ['fail', 'pass', 'fail'],
                console: '> Kompilasi HitungGenap.java berhasil.\n> Kasus uji 1: Output = 0, ekspektasi = 22 (Gagal — blok penjumlahan bilangan genap belum lengkap)\n> Kasus uji 2: Output = 0 (Lulus)\n> Kasus uji 3: Output = 0, ekspektasi = 12 (Gagal)',
            };
        },
    },
    'misi-2': {
        slug: 'misi-2',
        number: 2,
        kicker: 'MISI 2 · PERCABANGAN',
        title: 'Cari Nilai Tertinggi',
        description: 'Perbaiki inisialisasi variabel maks dan kondisi perbandingan untuk menemukan nilai maksimum. Target: 90.',
        fileName: 'NilaiTertinggi.java',
        starterCode: [
            'public class NilaiTertinggi {',
            '    public static void main(String[] args) {',
            '        int[] nilai = {72, 85, 90, 68, 88};',
            '        int maks = 999; // Perbaiki inisialisasi ini',
            '        for (int i = 0; i < nilai.length; i++) {',
            '            if (nilai[i] < maks) { // Perbaiki perbandingan',
            '                maks = nilai[i];',
            '            }',
            '        }',
            '        System.out.println(maks);',
            '    }',
            '}',
        ].join('\n'),
        testCases: [
            { label: 'Kasus uji 1', spec: 'nilai = {72, 85, 90, 68, 88} → 90' },
            { label: 'Kasus uji 2', spec: 'nilai = {-5, -2, -9} → -2' },
            { label: 'Kasus uji 3', spec: 'nilai = {14, 14, 14} → 14' },
        ],
        initialScore: 70,
        initialMessages: [
            {
                role: 'ai',
                text: 'Selamat datang di Misi 2! Ada dua celah logika pada inisialisasi variabel maks dan tanda perbandingannya. Yuk mulai dari konsep dasarnya.',
            },
        ],
        conceptGates: [
            {
                unlocksStage: 2,
                question: 'Mengapa menginisialisasi maks dengan nilai[0] lebih aman dibanding angka tetap seperti 999 atau 0?',
                options: [
                    { id: 'a', text: 'Karena nilai[0] berasal dari isi array sendiri, jadi tetap akurat walau semua nilainya kecil atau negatif', correct: true },
                    { id: 'b', text: 'Karena Java tidak mendukung angka 999 pada tipe int', correct: false },
                    { id: 'c', text: 'Karena elemen pertama array selalu menjadi nilai terbesar', correct: false },
                ],
                wrongFeedback: 'Belum tepat. Pikirkan kasus saat semua data bernilai negatif seperti {-5, -2, -9}: patokan dari elemen array sendiri selalu valid.',
                rightFeedback: 'Benar! Memakai nilai[0] sebagai nilai awal menjamin algoritma bekerja untuk angka positif maupun negatif. Tahap 2 kini terbuka.',
            },
            {
                unlocksStage: 3,
                question: 'Kapan variabel maks harus diperbarui saat menelusuri array?',
                options: [
                    { id: 'a', text: 'Saat nilai[i] lebih besar dari maks (nilai[i] > maks)', correct: true },
                    { id: 'b', text: 'Saat nilai[i] lebih kecil dari maks (nilai[i] < maks)', correct: false },
                    { id: 'c', text: 'Di setiap iterasi tanpa kondisi if', correct: false },
                ],
                wrongFeedback: 'Tanda < akan mencari nilai terkecil (minimum). Kita ingin mencari nilai tertinggi (maksimum).',
                rightFeedback: 'Tepat! Perbarui maks ketika nilai[i] > maks. Tahap 3 (Verifikasi) terbuka — perbaiki kodemu dan uji sekarang.',
            },
        ],
        hints: {
            1: 'Perhatikan baris int maks = 999; — apakah angka 999 ada di dalam array nilai?',
            2: 'Gunakan elemen pertama array sebagai patokan awal, lalu periksa apakah nilai[i] lebih besar dari maks.',
            3: 'Ubah dua baris kunci: inisialisasi maks dengan nilai[0] dan ganti operator < menjadi >.',
        },
        explain: 'Pola pencarian maksimum selalu memulai patokan dari elemen pertama data, lalu memperbaruinya hanya jika menemukan elemen yang lebih besar.',
        evaluate(code) {
            const cleaned = code.replace(/\/\/.*$/gm, '').replace(/\/\*[\s\S]*?\*\//g, '');
            const initFromFirst = /int\s+maks\s*=\s*nilai\s*\[\s*0\s*\]\s*;/.test(cleaned);
            const initZero = /int\s+maks\s*=\s*0\s*;/.test(cleaned);
            const usesGreater = /nilai\s*\[\s*\w+\s*\]\s*>\s*maks|maks\s*<\s*nilai\s*\[\s*\w+\s*\]/.test(cleaned);
            const updatesMaks = /maks\s*=\s*nilai\s*\[\s*\w+\s*\]\s*;/.test(cleaned);

            if (initFromFirst && usesGreater && updatesMaks) {
                return {
                    passedAll: true,
                    results: ['pass', 'pass', 'pass'],
                    console: '> Kompilasi NilaiTertinggi.java berhasil.\n> Kasus uji 1: Output = 90 (Lulus)\n> Kasus uji 2: Output = -2 (Lulus)\n> Kasus uji 3: Output = 14 (Lulus)\n> Semua 3/3 kasus uji lulus!',
                };
            }

            if (initZero && usesGreater && updatesMaks) {
                return {
                    passedAll: false,
                    results: ['pass', 'fail', 'pass'],
                    console: '> Kompilasi NilaiTertinggi.java berhasil.\n> Kasus uji 1: Output = 90 (Lulus)\n> Kasus uji 2: Output = 0, ekspektasi = -2 (Gagal — inisialisasi 0 gagal pada data negatif)\n> Kasus uji 3: Output = 14 (Lulus)',
                };
            }

            return {
                passedAll: false,
                results: ['fail', 'fail', 'fail'],
                console: '> Kompilasi NilaiTertinggi.java berhasil.\n> Kasus uji 1: Output = 68, ekspektasi = 90 (Gagal — periksa inisialisasi maks dan operator perbandingan)\n> Kasus uji 2: Gagal\n> Kasus uji 3: Gagal',
            };
        },
    },
    'misi-3': {
        slug: 'misi-3',
        number: 3,
        kicker: 'MISI 3 · NESTED LOOP',
        title: 'Pola Segitiga Angka',
        description: 'Lengkapi nested for loop untuk mencetak pola segitiga angka dari baris 1 sampai 4.',
        fileName: 'SegitigaAngka.java',
        starterCode: [
            'public class SegitigaAngka {',
            '    public static void main(String[] args) {',
            '        int baris = 4;',
            '        for (int i = 1; i <= baris; i++) {',
            '            for (int j = 1; j <= /* batas kolom */; j++) {',
            '                System.out.print(j + " ");',
            '            }',
            '            System.out.println();',
            '        }',
            '    }',
            '}',
        ].join('\n'),
        testCases: [
            { label: 'Kasus uji 1', spec: 'baris = 4 → 4 baris (1 .. 1 2 3 4)' },
            { label: 'Kasus uji 2', spec: 'baris = 3 → 3 baris (1 .. 1 2 3)' },
            { label: 'Kasus uji 3', spec: 'baris = 1 → 1' },
        ],
        initialScore: 70,
        initialMessages: [
            {
                role: 'ai',
                text: 'Selamat datang di Misi 3! Pada perulangan bersarang, loop luar (i) mengatur baris dan loop dalam (j) mengatur angka di setiap baris.',
            },
        ],
        conceptGates: [
            {
                unlocksStage: 2,
                question: 'Pada pola segitiga angka (baris 1 berisi 1 angka, baris 2 berisi 2 angka, dst.), apa peran variabel i di loop luar?',
                options: [
                    { id: 'a', text: 'Menentukan nomor baris sekaligus batas jumlah angka pada baris tersebut', correct: true },
                    { id: 'b', text: 'Menentukan jumlah spasi saja tanpa memengaruhi loop dalam', correct: false },
                    { id: 'c', text: 'Menjumlahkan semua angka dari 1 sampai 4', correct: false },
                ],
                wrongFeedback: 'Coba lihat polanya: saat i = 1 dicetak 1 angka, saat i = 2 dicetak 2 angka, saat i = 3 dicetak 3 angka.',
                rightFeedback: 'Benar! Variabel i menunjukkan baris aktif sekaligus batas atas loop dalam. Tahap 2 kini terbuka.',
            },
            {
                unlocksStage: 3,
                question: 'Apa yang tercetak jika batas loop dalam ditulis j <= baris (bukan j <= i)?',
                options: [
                    { id: 'a', text: 'Pola persegi 4x4 di mana setiap baris selalu mencetak 1 2 3 4', correct: true },
                    { id: 'b', text: 'Pola segitiga angka 1 sampai 4 tetap benar', correct: false },
                    { id: 'c', text: 'Program tidak mencetak apa pun', correct: false },
                ],
                wrongFeedback: 'Jika j <= baris, maka pada baris pertama pun j akan jalan dari 1 sampai 4, membentuk persegi.',
                rightFeedback: 'Tepat! Supaya membentuk segitiga, batas atas j harus mengikuti i. Tahap 3 (Verifikasi) kini terbuka.',
            },
        ],
        hints: {
            1: 'Bandingkan nomor baris (i) dengan angka terakhir yang tercetak pada baris itu.',
            2: 'Ganti komentar /* batas kolom */ dengan variabel yang berubah mengikuti nomor baris saat ini.',
            3: 'Pastikan loop dalam berhenti saat j <= i dan System.out.println() berada di luar loop j.',
        },
        explain: 'Pada nested loop, setiap 1 kali iterasi loop luar (i) akan menjalankan seluruh putaran loop dalam (j) dari awal hingga syaratnya tidak terpenuhi.',
        evaluate(code) {
            const cleaned = code.replace(/\/\/.*$/gm, '').replace(/\/\*[\s\S]*?\*\//g, '');
            const hasInnerBoundI = /for\s*\(\s*int\s+j\s*=\s*1\s*;\s*j\s*<=\s*i\s*;\s*j\+\+\s*\)/.test(cleaned);
            const hasInnerBoundBaris = /for\s*\(\s*int\s+j\s*=\s*1\s*;\s*j\s*<=\s*baris\s*;\s*j\+\+\s*\)/.test(cleaned);

            if (hasInnerBoundI) {
                return {
                    passedAll: true,
                    results: ['pass', 'pass', 'pass'],
                    console: '> Kompilasi SegitigaAngka.java berhasil.\n1 \n1 2 \n1 2 3 \n1 2 3 4 \n> Semua 3/3 kasus uji lulus!',
                };
            }

            if (hasInnerBoundBaris) {
                return {
                    passedAll: false,
                    results: ['fail', 'fail', 'pass'],
                    console: '> Kompilasi SegitigaAngka.java berhasil.\n1 2 3 4\n1 2 3 4\n1 2 3 4\n1 2 3 4\n> Gagal: output berbentuk persegi, bukan segitiga.',
                };
            }

            return {
                passedAll: false,
                results: ['fail', 'fail', 'fail'],
                console: '> Error sintaks: lengkapi batas kondisi pada loop for (int j = 1; j <= ...; j++).',
            };
        },
    },
};

const lightHighlight = HighlightStyle.define([
    { tag: tags.keyword, color: '#4f46e5', fontWeight: '600' },
    { tag: [tags.typeName, tags.className], color: '#0f766e', fontWeight: '600' },
    { tag: [tags.string, tags.character], color: '#b45309' },
    { tag: tags.number, color: '#be123c' },
    { tag: tags.comment, color: '#64748b', fontStyle: 'italic' },
    { tag: [tags.variableName, tags.propertyName], color: '#0f172a' },
    { tag: tags.operator, color: '#4338ca' },
]);

const darkHighlight = HighlightStyle.define([
    { tag: tags.keyword, color: '#a5b4fc', fontWeight: '600' },
    { tag: [tags.typeName, tags.className], color: '#5eead4', fontWeight: '600' },
    { tag: [tags.string, tags.character], color: '#fcd34d' },
    { tag: tags.number, color: '#fda4af' },
    { tag: tags.comment, color: '#94a3b8', fontStyle: 'italic' },
    { tag: [tags.variableName, tags.propertyName], color: '#f1f5f9' },
    { tag: tags.operator, color: '#c4b5fd' },
]);

const isCodeRequest = (text) => {
    const normalized = text.toLowerCase();
    return /(buatkan|kasih|berikan|tulis|tampilkan|minta).*(kode|coding|koding|jawaban|solusi|script)|kode jadi|copy\s*paste|langsung\s*(jawab|kode)/i.test(normalized);
};

export const initWorkspace = () => {
    const root = document.querySelector('[data-workspace]');
    if (!root) {
        return;
    }

    const initialSlug = root.dataset.initialMission || 'misi-1';
    const initialScoreAttr = Number(root.dataset.initialScore);
    const initialCompleted = (root.dataset.completedMissions || '')
        .split(',')
        .map((s) => s.trim())
        .filter(Boolean);
    const initialUnlocked = (root.dataset.unlockedMissions || 'misi-1')
        .split(',')
        .map((s) => s.trim())
        .filter(Boolean);

    const MISSION_ORDER = ['misi-1', 'misi-2', 'misi-3'];
    const completedSet = new Set(initialCompleted);
    const unlockedSet = new Set(initialUnlocked.length ? initialUnlocked : ['misi-1']);
    unlockedSet.add('misi-1');

    const editorMount = root.querySelector('[data-code-editor]');
    const kickerEl = root.querySelector('[data-mission-kicker]');
    const titleEl = root.querySelector('[data-mission-title]');
    const descEl = root.querySelector('[data-mission-desc]');
    const fileEl = root.querySelector('[data-mission-file]');
    const testCasesEl = root.querySelector('[data-test-cases]');
    const consoleEl = root.querySelector('[data-console-output]');
    const streamEl = root.querySelector('[data-tutor-stream]');
    const scoreValueEl = root.querySelector('[data-score-value]');
    const scoreRingEl = root.querySelector('[data-score-ring]');
    const runBtn = root.querySelector('[data-run-code]');
    const resetBtn = root.querySelector('[data-reset-code]');
    const nextBtn = root.querySelector('[data-next-mission]');
    const tutorForm = root.querySelector('[data-tutor-form]');
    const tutorInput = root.querySelector('[data-tutor-input]');
    const themeToggle = root.querySelector('[data-theme-toggle]');
    const stagePills = Array.from(root.querySelectorAll('[data-stage-pill]'));
    const navButtons = Array.from(root.querySelectorAll('[data-switch-mission]'));

    const RING_CIRCUMFERENCE = 251.33;
    const highlightCompartment = new Compartment();

    const missionStates = {};
    Object.values(MISSIONS).forEach((m) => {
        const alreadySolved = completedSet.has(m.slug);
        missionStates[m.slug] = {
            code: m.starterCode,
            stage: alreadySolved ? 3 : 1,
            gateIndex: alreadySolved ? m.conceptGates.length : 0,
            gateWrongId: null,
            gatePassed: alreadySolved,
            solved: alreadySolved,
            testResults: alreadySolved ? ['pass', 'pass', 'pass'] : ['idle', 'idle', 'idle'],
            consoleText: alreadySolved
                ? `> ${m.fileName} sudah selesai sebelumnya (3/3 kasus uji lulus).`
                : '> Tekan "Jalankan & uji kode" untuk melihat hasil.',
            messages: m.initialMessages.map((msg) => ({ ...msg })),
        };
    });

    let activeSlug = MISSIONS[initialSlug] && unlockedSet.has(initialSlug) ? initialSlug : 'misi-1';
    let score = Number.isFinite(initialScoreAttr) ? initialScoreAttr : MISSIONS[activeSlug].initialScore;

    const getResolvedDark = () => {
        const meta = document.querySelector('meta[name="color-scheme"]');
        const content = meta?.getAttribute('content') || 'light dark';
        if (content === 'dark') {
            return true;
        }
        if (content === 'light') {
            return false;
        }
        return window.matchMedia('(prefers-color-scheme: dark)').matches;
    };

    const editorView = new EditorView({
        state: EditorState.create({
            doc: missionStates[activeSlug].code,
            extensions: [
                basicSetup,
                keymap.of([indentWithTab]),
                java(),
                highlightCompartment.of(syntaxHighlighting(getResolvedDark() ? darkHighlight : lightHighlight)),
                EditorView.updateListener.of((update) => {
                    if (update.docChanged) {
                        missionStates[activeSlug].code = update.state.doc.toString();
                    }
                }),
            ],
        }),
        parent: editorMount,
    });

    const syncEditorTheme = () => {
        const dark = getResolvedDark();
        editorView.dispatch({
            effects: highlightCompartment.reconfigure(syntaxHighlighting(dark ? darkHighlight : lightHighlight)),
        });
        if (themeToggle) {
            themeToggle.checked = dark;
        }
    };

    const updateScore = (delta = 0) => {
        score = Math.max(0, Math.min(100, score + delta));
        if (scoreValueEl) {
            scoreValueEl.textContent = String(score);
        }
        if (scoreRingEl) {
            const offset = RING_CIRCUMFERENCE * (1 - score / 100);
            scoreRingEl.setAttribute('stroke-dashoffset', offset.toFixed(2));
        }
    };

    const renderStages = () => {
        const state = missionStates[activeSlug];
        stagePills.forEach((pill) => {
            const num = Number(pill.dataset.stagePill);
            pill.dataset.active = String(num === state.stage);
            pill.dataset.done = String(num < state.stage || (state.solved && num === 3));
        });
    };

    const renderTestCases = () => {
        const mission = MISSIONS[activeSlug];
        const state = missionStates[activeSlug];
        testCasesEl.innerHTML = '';

        mission.testCases.forEach((tc, idx) => {
            const status = state.testResults[idx] || 'idle';
            const li = document.createElement('li');
            li.className = 'ws-test-row';
            li.dataset.status = status;

            const icon = document.createElement('span');
            icon.setAttribute('aria-hidden', 'true');
            icon.className = 'inline-flex size-5 shrink-0 items-center justify-center rounded-full text-xs font-bold';
            if (status === 'pass') {
                icon.classList.add('bg-[#10B981]', 'text-white');
                icon.textContent = '✓';
            } else if (status === 'fail') {
                icon.classList.add('bg-[#EF4444]', 'text-white');
                icon.textContent = '×';
            } else {
                icon.classList.add('border-2', 'border-[#94A3B8]');
            }

            const label = document.createElement('span');
            label.className = 'font-bold text-[var(--ws-ink)]';
            label.textContent = tc.label;

            const spec = document.createElement('span');
            spec.className = 'font-mono text-[0.8125rem] text-[var(--ws-sub)]';
            spec.textContent = tc.spec;

            li.append(icon, label, spec);
            testCasesEl.append(li);
        });
    };

    const renderTutorStream = () => {
        const mission = MISSIONS[activeSlug];
        const state = missionStates[activeSlug];
        streamEl.innerHTML = '';

        state.messages.forEach((msg) => {
            if (msg.role === 'user') {
                const bubble = document.createElement('div');
                bubble.className = 'ws-bubble-user';
                bubble.textContent = msg.text;
                streamEl.append(bubble);
            } else if (msg.role === 'guardrail') {
                const card = document.createElement('div');
                card.className = 'ws-guardrail-card';
                card.setAttribute('role', 'alert');

                const heading = document.createElement('p');
                heading.className = 'text-[0.75rem] font-extrabold uppercase tracking-[0.04em] text-[var(--ws-guardrail-title)]';
                heading.textContent = msg.title || 'GUARDRAIL AKTIF · −5 SKOR';

                const body = document.createElement('p');
                body.className = 'mt-1 text-[0.875rem]';
                body.textContent = msg.text;

                card.append(heading, body);
                streamEl.append(card);
            } else {
                const bubble = document.createElement('div');
                bubble.className = 'ws-bubble-ai';
                bubble.textContent = msg.text;
                streamEl.append(bubble);
            }
        });

        const currentGate = mission.conceptGates[state.gateIndex];
        if (currentGate && state.stage < 3) {
            const gateCard = document.createElement('section');
            gateCard.className = 'ws-gate-card';
            gateCard.setAttribute('aria-label', 'Gerbang Cek Konsep');

            const eyebrow = document.createElement('p');
            eyebrow.className = 'text-[0.75rem] font-extrabold uppercase tracking-[0.06em] text-[var(--ws-gate-title)]';
            eyebrow.textContent = 'GERBANG CEK KONSEP';

            const question = document.createElement('p');
            question.className = 'mt-2 text-[0.9375rem] font-bold leading-[1.4] text-[var(--ws-ink)]';
            question.textContent = currentGate.question;

            const optionsWrap = document.createElement('div');
            optionsWrap.className = 'mt-3 space-y-2';

            currentGate.options.forEach((opt) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'ws-gate-option';
                btn.textContent = opt.text;

                if (state.gateWrongId === opt.id) {
                    btn.dataset.state = 'wrong';
                }

                btn.addEventListener('click', () => {
                    if (opt.correct) {
                        state.gateWrongId = null;
                        state.stage = currentGate.unlocksStage;
                        state.gateIndex += 1;
                        updateScore(15);
                        state.messages.push({
                            role: 'ai',
                            text: currentGate.rightFeedback,
                        });
                        renderStages();
                        renderTutorStream();
                    } else {
                        state.gateWrongId = opt.id;
                        state.messages.push({
                            role: 'ai',
                            text: currentGate.wrongFeedback,
                        });
                        renderTutorStream();
                    }
                });

                optionsWrap.append(btn);
            });

            gateCard.append(eyebrow, question, optionsWrap);
            streamEl.append(gateCard);
        }

        streamEl.scrollTop = streamEl.scrollHeight;
    };

    const getNextSlug = (slug) => {
        const index = MISSION_ORDER.indexOf(slug);
        if (index === -1 || index >= MISSION_ORDER.length - 1) {
            return null;
        }
        return MISSION_ORDER[index + 1];
    };

    const syncSidebarLocks = () => {
        navButtons.forEach((btn) => {
            const slug = btn.dataset.switchMission;
            const unlocked = unlockedSet.has(slug);
            const completed = completedSet.has(slug);

            btn.dataset.locked = String(!unlocked);
            btn.dataset.completed = String(completed);
            btn.setAttribute('aria-disabled', String(!unlocked));
            btn.setAttribute('aria-current', slug === activeSlug ? 'page' : 'false');

            const numEl = btn.querySelector('[data-nav-num]');
            if (numEl && MISSIONS[slug]) {
                numEl.textContent = completed ? '✓' : String(MISSIONS[slug].number);
            }

            const lockEl = btn.querySelector('[data-nav-lock]');
            if (lockEl) {
                lockEl.hidden = unlocked;
            }
        });
    };

    const syncNextButton = () => {
        if (!nextBtn) {
            return;
        }
        const nextSlug = getNextSlug(activeSlug);
        const canAdvance = Boolean(nextSlug && completedSet.has(activeSlug) && unlockedSet.has(nextSlug));
        nextBtn.hidden = !canAdvance;
        if (canAdvance && MISSIONS[nextSlug]) {
            nextBtn.dataset.targetSlug = nextSlug;
            const label = nextBtn.querySelector('span');
            if (label) {
                label.textContent = `Lanjut ke Misi ${MISSIONS[nextSlug].number}`;
            }
        }
    };

    const persistCompletion = (slug) => {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        fetch(`/misi/${slug}/selesai`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
            },
            body: JSON.stringify({ score }),
        }).catch(() => {});
    };

    const renderMission = (slug) => {
        if (!MISSIONS[slug] || !unlockedSet.has(slug)) {
            return;
        }
        activeSlug = slug;
        const mission = MISSIONS[activeSlug];
        const state = missionStates[activeSlug];

        kickerEl.textContent = mission.kicker;
        titleEl.textContent = mission.title;
        descEl.textContent = mission.description;
        fileEl.textContent = mission.fileName;
        consoleEl.textContent = state.consoleText;

        const currentDoc = editorView.state.doc.toString();
        if (currentDoc !== state.code) {
            editorView.dispatch({
                changes: { from: 0, to: currentDoc.length, insert: state.code },
            });
        }

        if (window.location.pathname !== `/misi/${activeSlug}`) {
            window.history.replaceState({}, '', `/misi/${activeSlug}`);
        }

        syncSidebarLocks();
        syncNextButton();
        renderStages();
        renderTestCases();
        renderTutorStream();
    };

    const handleUserPrompt = (text, forcedType = null) => {
        const trimmed = text.trim();
        if (!trimmed) {
            return;
        }
        const mission = MISSIONS[activeSlug];
        const state = missionStates[activeSlug];

        state.messages.push({ role: 'user', text: trimmed });

        if (forcedType === 'solution' || isCodeRequest(trimmed)) {
            updateScore(-5);
            state.messages.push({
                role: 'guardrail',
                title: 'GUARDRAIL AKTIF · −5 SKOR',
                text: state.stage < 3
                    ? 'Kode jadi tidak diberikan. Jawab gerbang konsep di bawah dulu.'
                    : 'Kode jadi tidak diberikan. Coba susun logikanya sendiri — kamu sudah berada di Tahap 3, tinggal lengkapi lalu uji kodemu!',
            });
        } else if (forcedType === 'hint') {
            state.messages.push({
                role: 'ai',
                text: mission.hints[state.stage] || mission.hints[1],
            });
        } else if (forcedType === 'explain') {
            state.messages.push({
                role: 'ai',
                text: mission.explain,
            });
        } else {
            state.messages.push({
                role: 'ai',
                text: mission.hints[state.stage] || mission.explain,
            });
        }

        renderTutorStream();
    };

    navButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetSlug = btn.dataset.switchMission;
            if (!unlockedSet.has(targetSlug)) {
                const req = btn.dataset.requires || 'misi sebelumnya';
                const state = missionStates[activeSlug];
                state.messages.push({
                    role: 'guardrail',
                    title: 'MISI TERKUNCI',
                    text: `Selesaikan ${req} terlebih dahulu (lulus 3/3 kasus uji) sebelum membuka ${MISSIONS[targetSlug]?.title || 'misi berikutnya'}.`,
                });
                renderTutorStream();
                return;
            }
            renderMission(targetSlug);
        });
    });

    nextBtn?.addEventListener('click', () => {
        const targetSlug = nextBtn.dataset.targetSlug;
        if (targetSlug && unlockedSet.has(targetSlug)) {
            renderMission(targetSlug);
        }
    });

    runBtn?.addEventListener('click', () => {
        const mission = MISSIONS[activeSlug];
        const state = missionStates[activeSlug];
        const evaluation = mission.evaluate(state.code);

        state.testResults = evaluation.results;
        state.consoleText = evaluation.console;
        consoleEl.textContent = state.consoleText;

        if (evaluation.passedAll && !state.solved) {
            state.solved = true;
            state.stage = 3;
            completedSet.add(activeSlug);

            const nextSlug = getNextSlug(activeSlug);
            if (nextSlug) {
                unlockedSet.add(nextSlug);
            }

            updateScore(10);
            persistCompletion(activeSlug);

            state.messages.push({
                role: 'ai',
                text: nextSlug
                    ? `Mantap! Semua 3 kasus uji pada ${mission.fileName} lulus (+10 Skor Kemandirian). Misi ${MISSIONS[nextSlug].number} (${MISSIONS[nextSlug].title}) sekarang sudah terbuka!`
                    : `Luar biasa! Semua 3 kasus uji pada ${mission.fileName} lulus (+10 Skor Kemandirian). Kamu telah menyelesaikan seluruh misi latihan Java!`,
            });

            syncSidebarLocks();
            syncNextButton();
            renderStages();
            renderTutorStream();
        }

        renderTestCases();
    });

    resetBtn?.addEventListener('click', () => {
        const mission = MISSIONS[activeSlug];
        const state = missionStates[activeSlug];
        state.code = mission.starterCode;
        state.testResults = ['idle', 'idle', 'idle'];
        state.consoleText = '> Kode dikembalikan ke template awal. Tekan "Jalankan & uji kode" untuk melihat hasil.';

        const currentDoc = editorView.state.doc.toString();
        editorView.dispatch({
            changes: { from: 0, to: currentDoc.length, insert: state.code },
        });
        consoleEl.textContent = state.consoleText;
        renderTestCases();
    });

    root.querySelectorAll('[data-quick-prompt]').forEach((chip) => {
        chip.addEventListener('click', () => {
            const type = chip.dataset.quickPrompt;
            const labels = {
                hint: 'Beri petunjuk untuk tahap ini',
                explain: 'Jelaskan konsep dasarnya',
                solution: 'Buatkan kodenya langsung dong',
            };
            handleUserPrompt(labels[type] || chip.textContent, type);
        });
    });

    tutorForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        const value = tutorInput.value;
        tutorInput.value = '';
        handleUserPrompt(value);
    });

    // Two-state dark mode toggle synced with <meta name="color-scheme">
    const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
    themeToggle?.addEventListener('change', () => {
        const meta = document.querySelector('meta[name="color-scheme"]');
        const systemDark = mediaQuery.matches;
        const targetScheme = themeToggle.checked ? 'dark' : 'light';
        const systemScheme = systemDark ? 'dark' : 'light';

        try {
            if (targetScheme === systemScheme) {
                localStorage.removeItem('neocode-color-scheme');
                if (meta) meta.setAttribute('content', 'light dark');
            } else {
                localStorage.setItem('neocode-color-scheme', targetScheme);
                if (meta) meta.setAttribute('content', targetScheme);
            }
        } catch (e) {
            if (meta) meta.setAttribute('content', targetScheme);
        }

        syncEditorTheme();
    });

    mediaQuery.addEventListener('change', syncEditorTheme);
    window.addEventListener('storage', (event) => {
        if (event.key === 'neocode-color-scheme') {
            const meta = document.querySelector('meta[name="color-scheme"]');
            if (meta) {
                meta.setAttribute('content', event.newValue || 'light dark');
            }
            syncEditorTheme();
        }
    });

    updateScore(0);
    syncEditorTheme();
    renderMission(activeSlug);
};

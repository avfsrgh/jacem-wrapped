<?php
$eras = [
    [
        'id' => 'era-1',
        'code' => 'ERA 01',
        'range' => 'Latihan 1.1 — 4.4',
        'title' => 'Fondasi Web & Logika Server',
        'subtitle' => 'Membangun struktur dasar pemrograman PHP, pengolahan form, dan alur data dinamis.',
        'highlight' => false,
        'stats' => '4 Modul Tuntas',
        'points' => [
            'Inisialisasi server lokal & struktur PHP dasar (1.1)',
            'Penyusunan halaman multi-dokumen HTML5 (2.2)',
            'Pengolahan logika & kontrol alur program (3.3)',
            'Integrasi komponen antarmuka web dinamis (4.4)'
        ],
        'cta_label' => 'Filter Era 01',
        'filter_key' => 'babak-1'
    ],
    [
        'id' => 'era-2',
        'code' => 'ERA 02',
        'range' => 'Latihan 5.1 — 8.1',
        'title' => 'AI Vision & Multimedia Lab',
        'subtitle' => 'Eksplorasi kecerdasan buatan di browser, pemutar audio klasik, dan kanvas interaktif.',
        'highlight' => false,
        'stats' => '4 Modul Tuntas',
        'points' => [
            'Deteksi objek real-time via TensorFlow.js MobileNet (5.1)',
            'Simulasi papan catur interaktif berbasis web (6.1)',
            'Pemutar audio Webamp dengan playlist LANY (7.1)',
            'Penyajian tata letak multimedia modern (8.1)'
        ],
        'cta_label' => 'Filter Era 02',
        'filter_key' => 'babak-2'
    ],
    [
        'id' => 'era-3',
        'code' => 'ERA 03 • CROWN',
        'range' => 'Latihan 9.1 — 11.1',
        'title' => 'Arcade Games & Cloud CRUD',
        'subtitle' => 'Puncak perjalanan semester: gim klasik berbasis logika hingga pustaka aset berbasis cloud.',
        'highlight' => true,
        'stats' => '3 Modul + Cloud DB',
        'points' => [
            'Teka-Teki Silang (TTS) interaktif dengan validasi (9.1)',
            'Gim arcade Tetris klasik dengan sistem skor (10.1)',
            'Pustaka Multimedia CRUD PHP + PostgreSQL (11.1)',
            'Integrasi penyimpanan berkas Supabase Storage'
        ],
        'cta_label' => 'Buka Final App (11.1)',
        'direct_url' => 'latihan11.1/list.php'
    ]
];

$modules = [
    [
        'num' => '01',
        'chapter' => 'babak-1',
        'era' => 'Era 01 • Fondasi',
        'title' => 'Latihan 1.1 — Dasar PHP & Koneksi',
        'desc' => 'Pengenalan struktur skrip PHP sisi server, konfigurasi koneksi, dan penanganan unggahan awal.',
        'url' => 'latihan1.1/index.php',
        'tag' => 'PHP 8',
        'featured' => false
    ],
    [
        'num' => '02',
        'chapter' => 'babak-1',
        'era' => 'Era 01 • Fondasi',
        'title' => 'Latihan 2.2 — Struktur Halaman & HTML5',
        'desc' => 'Pengembangan halaman web terstruktur yang dilengkapi dokumen pendamping lattwo.html.',
        'url' => 'latihan2.2/index.php',
        'extra_url' => 'latihan2.2/lattwo.html',
        'extra_label' => 'lattwo.html',
        'tag' => 'PHP / HTML5',
        'featured' => false
    ],
    [
        'num' => '03',
        'chapter' => 'babak-1',
        'era' => 'Era 01 • Fondasi',
        'title' => 'Latihan 3.3 — Logika Pemrosesan Data',
        'desc' => 'Implementasi percabangan, perulangan, dan penyajian output terformat pada browser.',
        'url' => 'latihan3.3/index.php',
        'tag' => 'PHP Logic',
        'featured' => false
    ],
    [
        'num' => '04',
        'chapter' => 'babak-1',
        'era' => 'Era 01 • Fondasi',
        'title' => 'Latihan 4.4 — Integrasi Komponen Web',
        'desc' => 'Penyatuan logika backend dan tampilan antarmuka sebagai penutup tahap fondasi praktikum.',
        'url' => 'latihan4.4/index.php',
        'tag' => 'Web UI',
        'featured' => false
    ],
    [
        'num' => '05',
        'chapter' => 'babak-2',
        'era' => 'Era 02 • AI & Media',
        'title' => 'Latihan 5.1 — Vision AI Object Hunt',
        'desc' => 'Gim tebak objek real-time menggunakan TensorFlow.js dan model MobileNet untuk mencocokkan target.',
        'url' => 'latihan5.1/index.php',
        'tag' => 'TensorFlow.js',
        'featured' => true
    ],
    [
        'num' => '06',
        'chapter' => 'babak-2',
        'era' => 'Era 02 • AI & Media',
        'title' => 'Latihan 6.1 — Permainan Catur Interaktif',
        'desc' => 'Papan permainan catur digital lengkap dengan tata letak bidak dan interaksi langsung di browser.',
        'url' => 'latihan6.1/catur.html',
        'tag' => 'HTML5 Game',
        'featured' => false
    ],
    [
        'num' => '07',
        'chapter' => 'babak-2',
        'era' => 'Era 02 • AI & Media',
        'title' => 'Latihan 7.1 — Webamp Audio Player',
        'desc' => 'Pemutar musik bergaya Winamp klasik dengan daftar putar lagu LANY (XXL & you).',
        'url' => 'latihan7.1/webamp.html',
        'tag' => 'Web Audio',
        'featured' => true
    ],
    [
        'num' => '08',
        'chapter' => 'babak-2',
        'era' => 'Era 02 • AI & Media',
        'title' => 'Latihan 8.1 — Kanvas Multimedia Web',
        'desc' => 'Eksperimen komposisi elemen visual dan penyajian konten multimedia interaktif.',
        'url' => 'latihan8.1/index.html',
        'tag' => 'Multimedia',
        'featured' => false
    ],
    [
        'num' => '09',
        'chapter' => 'babak-3',
        'era' => 'Era 03 • Capstone',
        'title' => 'Latihan 9.1 — Teka-Teki Silang (TTS)',
        'desc' => 'Permainan puzzle kata interaktif berbasis JavaScript dengan grid pertanyaan dan pengecekan jawaban.',
        'url' => 'latihan9.1/tts_game.html',
        'tag' => 'JS Puzzle',
        'featured' => false
    ],
    [
        'num' => '10',
        'chapter' => 'babak-3',
        'era' => 'Era 03 • Capstone',
        'title' => 'Latihan 10.1 — Tetris Klasik',
        'desc' => 'Gim susun balok Tetris retro dengan kontrol keyboard, sistem skor, dan animasi grid.',
        'url' => 'latihan10.1/tetris_klasik.html',
        'tag' => 'Canvas Arcade',
        'featured' => false
    ],
    [
        'num' => '11',
        'chapter' => 'babak-3',
        'era' => 'Era 03 • Capstone',
        'title' => 'Latihan 11.1 — Lexicon Pustaka Multimedia',
        'desc' => 'Proyek puncak: sistem CRUD lengkap untuk mengunggah, mempratinjau, mengedit, dan menghapus aset cloud.',
        'url' => 'latihan11.1/list.php',
        'tag' => 'PHP + PostgreSQL',
        'featured' => true
    ]
];
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JCM Wrapped 2026 — Apep | Lexicon Edition</title>
    <link rel="icon" type="image/png" href="/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&family=Playfair+Display:ital,wght@0,400;0,500;1,400&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --primary: #F97316;
            --secondary: #000000;
            --accent: #EA580C;
            --background: #000000;
            --surface: #191C21;
            --surface-soft: #13161A;
            --text-primary: #F4F4F5;
            --text-secondary: #A1A1AA;
            --border: #27272A;
        }

        body {
            background-color: var(--background);
            color: var(--text-primary);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 16px;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        .font-display {
            font-family: 'Inter', sans-serif;
            letter-spacing: -0.025em;
        }

        .font-editorial {
            font-family: 'Playfair Display', Georgia, serif;
        }

        .font-mono-label {
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.2;
        }

        /* Signature Lexicon 24px Ruler Strip */
        .lexicon-ruler {
            height: 12px;
            background-image: repeating-linear-gradient(
                90deg,
                #27272A 0px,
                #27272A 1px,
                transparent 1px,
                transparent 24px
            );
            background-size: 24px 100%;
            border-top: 1px solid #27272A;
            border-bottom: 1px solid #27272A;
        }

        /* Calm, Eye-Friendly Surface Cards */
        .lexicon-card {
            background-color: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 24px;
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s ease, background-color 0.25s ease;
        }

        .lexicon-card:hover {
            transform: translateY(-2px);
            border-color: rgba(249, 115, 22, 0.55);
            background-color: #1D2127;
        }

        /* Subtle Ambient Story Backgrounds (Low Glare) */
        .story-bg-1 {
            background: radial-gradient(circle at 85% 15%, rgba(249, 115, 22, 0.16), transparent 55%), #191C21;
        }
        .story-bg-2 {
            background: radial-gradient(circle at 15% 20%, rgba(234, 88, 12, 0.18), transparent 60%), #16191E;
        }
        .story-bg-3 {
            background: radial-gradient(circle at 80% 80%, rgba(249, 115, 22, 0.15), transparent 55%), #191C21;
        }
        .story-bg-4 {
            background: radial-gradient(circle at 50% 15%, rgba(255, 255, 255, 0.06), transparent 60%), #15181D;
        }
        .story-bg-5 {
            background: linear-gradient(160deg, rgba(249, 115, 22, 0.14) 0%, #191C21 65%);
        }
        .story-bg-6 {
            background: radial-gradient(circle at 20% 85%, rgba(249, 115, 22, 0.16), transparent 55%), #191C21;
        }

        .filter-pill.active {
            background-color: var(--primary);
            color: #FFFFFF;
            border-color: var(--primary);
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up {
            animation: fadeUp 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
    </style>
</head>
<body class="min-h-screen selection:bg-[#F97316] selection:text-white">

    <!-- Minimalist Sticky Navigation -->
    <header class="sticky top-0 z-40 bg-[#000000]/90 backdrop-blur-md border-b border-[#27272A]">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between gap-4">
            <a href="#top" class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-[8px] bg-[#F97316] text-white font-mono-label flex items-center justify-center">
                    L×W
                </span>
                <span class="font-display font-medium text-base text-white">Lexicon</span>
                <span class="font-mono-label text-[#A1A1AA] hidden sm:inline">/ WRAPPED 2026</span>
            </a>

            <nav class="hidden md:flex items-center gap-7 font-mono-label text-[#A1A1AA]">
                <a href="#era-comparison" class="hover:text-white transition">01. PERJALANAN</a>
                <a href="#modul-list" class="hover:text-white transition">02. 11 MODUL</a>
                <a href="#wrapped-card" class="hover:text-white transition">03. REKAP KARTU</a>
            </nav>

            <div class="flex items-center gap-2.5">
                <button type="button" onclick="openStoryTheater(0)"
                        class="px-3.5 py-2 rounded-[8px] bg-[#191C21] hover:bg-[#22262D] border border-[#27272A] text-white font-mono-label transition cursor-pointer">
                    ▶ Story Recap
                </button>
                <a href="latihan11.1/list.php"
                   class="px-4 py-2 rounded-[8px] bg-[#F97316] hover:bg-[#EA580C] text-white font-mono-label transition">
                    Final App →
                </a>
            </div>
        </div>
    </header>

    <!-- HERO LANDING SECTION: Editorial Intro + Embedded Wrapped Story Player -->
    <section id="top" class="max-w-6xl mx-auto px-6 py-[72px] lg:py-[80px]">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Column: Calm Editorial Landing Copy -->
            <div class="lg:col-span-7 space-y-6 animate-fade-up">
                <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-[#191C21] border border-[#27272A]">
                    <span class="w-2 h-2 rounded-full bg-[#F97316]"></span>
                    <span class="font-mono-label text-[#A1A1AA]">SEMESTER 7 • JARINGAN CERDAS MULTIMEDIA</span>
                </div>

                <h1 class="font-display text-4xl sm:text-6xl lg:text-[64px] font-medium leading-[1.04] text-white">
                    Praktikum <span class="text-[#F97316]">Wrapped</span><br>
                    Edisi Apep.
                </h1>

                <p class="font-editorial text-lg sm:text-xl text-[#D4D4D8] max-w-xl leading-[1.65]">
                    Rangkuman satu semester eksplorasi pemrograman web—mulai dari skrip PHP pertama, deteksi objek <em class="text-white">Vision AI</em>, pemutar musik <em class="text-white">Webamp</em>, hingga pustaka multimedia berbasis cloud.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <button type="button" onclick="openStoryTheater(0)"
                            class="px-6 py-3.5 rounded-[8px] bg-[#F97316] hover:bg-[#EA580C] text-white font-mono-label transition cursor-pointer">
                        PUTAR WRAPPED STORY (6 SLIDE)
                    </button>
                    <a href="#modul-list"
                       class="px-6 py-3.5 rounded-[8px] bg-[#191C21] hover:border-[#F97316] border border-[#27272A] text-white font-mono-label transition">
                        JELAJAHI 11 MODUL ↓
                    </a>
                </div>

                <!-- Calm Metrics Row -->
                <div class="grid grid-cols-3 gap-4 pt-6 border-t border-[#27272A] max-w-md">
                    <div>
                        <span class="font-display text-2xl sm:text-3xl font-medium text-white block">11</span>
                        <span class="font-mono-label text-[#A1A1AA] mt-1 block">MODUL SELESAI</span>
                    </div>
                    <div>
                        <span class="font-display text-2xl sm:text-3xl font-medium text-[#F97316] block">05</span>
                        <span class="font-mono-label text-[#A1A1AA] mt-1 block">AI & GIM WEB</span>
                    </div>
                    <div>
                        <span class="font-display text-2xl sm:text-3xl font-medium text-white block">2026</span>
                        <span class="font-mono-label text-[#A1A1AA] mt-1 block">CLOUD READY</span>
                    </div>
                </div>
            </div>

            <!-- Right Column: Interactive Lexicon Story Card (Comfortable Dark Matte) -->
            <div class="lg:col-span-5 flex justify-center animate-fade-up" style="animation-delay: 100ms;">
                <div class="relative w-full max-w-[390px] bg-[#000000] border border-[#27272A] rounded-[8px] p-3">
                    <!-- Subtle Lexicon '+' Corner Marks -->
                    <span class="absolute -top-2.5 -left-2 text-[#F97316] font-mono-label select-none">+</span>
                    <span class="absolute -top-2.5 -right-2 text-[#F97316] font-mono-label select-none">+</span>
                    <span class="absolute -bottom-2.5 -left-2 text-[#F97316] font-mono-label select-none">+</span>
                    <span class="absolute -bottom-2.5 -right-2 text-[#F97316] font-mono-label select-none">+</span>

                    <div id="inline-story-frame"
                         class="h-[470px] rounded-[8px] border border-[#27272A] p-6 flex flex-col justify-between story-bg-1 transition-all duration-300">
                        <!-- Top Segmented Progress Bars -->
                        <div>
                            <div class="grid grid-cols-6 gap-1.5 mb-4" id="inline-bars">
                                <div class="h-1 rounded-full bg-[#27272A] overflow-hidden"><div class="h-full bg-[#F97316] w-full"></div></div>
                                <div class="h-1 rounded-full bg-[#27272A] overflow-hidden"><div class="h-full bg-[#F97316] w-0"></div></div>
                                <div class="h-1 rounded-full bg-[#27272A] overflow-hidden"><div class="h-full bg-[#F97316] w-0"></div></div>
                                <div class="h-1 rounded-full bg-[#27272A] overflow-hidden"><div class="h-full bg-[#F97316] w-0"></div></div>
                                <div class="h-1 rounded-full bg-[#27272A] overflow-hidden"><div class="h-full bg-[#F97316] w-0"></div></div>
                                <div class="h-1 rounded-full bg-[#27272A] overflow-hidden"><div class="h-full bg-[#F97316] w-0"></div></div>
                            </div>

                            <div class="flex items-center justify-between">
                                <span class="font-mono-label text-[#A1A1AA]">APEP // RECAP DECK</span>
                                <button type="button" onclick="openStoryTheater(inlineIdx)"
                                        class="px-2.5 py-1 rounded-[8px] bg-[#000000]/70 border border-[#27272A] hover:border-[#F97316] text-[#A1A1AA] hover:text-white font-mono-label transition cursor-pointer">
                                    Perbesar ⤢
                                </button>
                            </div>
                        </div>

                        <!-- Dynamic Story Slide Content -->
                        <div id="inline-story-content" class="my-auto py-4"></div>

                        <!-- Story Controls -->
                        <div class="pt-4 border-t border-[#27272A] flex items-center justify-between">
                            <button type="button" onclick="stepInline(-1)"
                                    class="px-3.5 py-2 rounded-[8px] bg-[#000000] border border-[#27272A] hover:border-[#F97316] text-white font-mono-label transition cursor-pointer">
                                ← Prev
                            </button>
                            <span id="inline-counter" class="font-mono-label text-[#A1A1AA]">01 / 06</span>
                            <button type="button" onclick="stepInline(1)"
                                    class="px-4 py-2 rounded-[8px] bg-[#F97316] hover:bg-[#EA580C] text-white font-mono-label transition cursor-pointer">
                                Next →
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Lexicon 24px Ruler Divider -->
    <div class="lexicon-ruler w-full"></div>

    <!-- SECTION 01: 3-ERA COMPARISON BLOCKS (Inspired by Lexicon Plan Comparison Architecture) -->
    <section id="era-comparison" class="max-w-6xl mx-auto px-6 py-[80px]">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div>
                <span class="font-mono-label text-[#F97316] block mb-2">01 // EVOLUSI SEMESTER</span>
                <h2 class="font-display text-3xl sm:text-4xl font-medium text-white">
                    Tiga Babak Perjalanan Praktikum
                </h2>
            </div>
            <p class="font-editorial text-base text-[#A1A1AA] max-w-md">
                Perbandingan perkembangan kemampuan teknis dari latihan dasar hingga aplikasi siap produksi.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-[16px]">
            <?php foreach ($eras as $era): ?>
                <div class="lexicon-card flex flex-col justify-between <?php echo $era['highlight'] ? 'border-t-2 border-t-[#F97316]' : ''; ?>">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <span class="font-mono-label px-3 py-1 rounded-full <?php echo $era['highlight'] ? 'bg-[#F97316]/15 text-[#F97316]' : 'bg-[#000000] border border-[#27272A] text-[#A1A1AA]'; ?>">
                                <?php echo $era['code']; ?>
                            </span>
                            <span class="font-mono-label text-[#A1A1AA]">
                                <?php echo $era['range']; ?>
                            </span>
                        </div>

                        <h3 class="font-display text-2xl font-medium text-white mb-2">
                            <?php echo $era['title']; ?>
                        </h3>

                        <p class="font-editorial text-sm text-[#A1A1AA] mb-6">
                            <?php echo $era['subtitle']; ?>
                        </p>

                        <div class="py-3 px-4 rounded-[8px] bg-[#000000] border border-[#27272A] mb-6 flex items-center justify-between">
                            <span class="font-mono-label text-[#A1A1AA]">PENCAPAIAN</span>
                            <span class="font-mono-label text-white"><?php echo $era['stats']; ?></span>
                        </div>

                        <ul class="space-y-3 mb-8">
                            <?php foreach ($era['points'] as $pt): ?>
                                <li class="flex items-start gap-2.5 text-sm text-[#D4D4D8]">
                                    <span class="text-[#F97316] font-mono-label mt-0.5">✓</span>
                                    <span><?php echo $pt; ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <?php if (!empty($era['direct_url'])): ?>
                        <a href="<?php echo $era['direct_url']; ?>"
                           class="w-full text-center py-3 px-4 rounded-[8px] bg-[#F97316] hover:bg-[#EA580C] text-white font-mono-label transition">
                            <?php echo $era['cta_label']; ?> →
                        </a>
                    <?php else: ?>
                        <button type="button" onclick="jumpToFilter('<?php echo $era['filter_key']; ?>')"
                                class="w-full text-center py-3 px-4 rounded-[8px] bg-[#000000] hover:border-[#F97316] border border-[#27272A] text-white font-mono-label transition cursor-pointer">
                            <?php echo $era['cta_label']; ?> ↓
                        </button>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Lexicon 24px Ruler Divider -->
    <div class="lexicon-ruler w-full"></div>

    <!-- SECTION 02: ALL 11 MODULES SHOWCASE (COMFORTABLE READING GRID) -->
    <section id="modul-list" class="max-w-6xl mx-auto px-6 py-[80px]">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-8">
            <div>
                <span class="font-mono-label text-[#F97316] block mb-2">02 // ARSIP LENGKAP</span>
                <h2 class="font-display text-3xl sm:text-4xl font-medium text-white">
                    Seluruh Modul Praktikum (11)
                </h2>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <!-- Filter Pills -->
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" data-filter="all"
                            class="filter-pill active px-3.5 py-2 rounded-full border border-[#27272A] bg-[#191C21] font-mono-label text-white transition cursor-pointer">
                        Semua (11)
                    </button>
                    <button type="button" data-filter="babak-1"
                            class="filter-pill px-3.5 py-2 rounded-full border border-[#27272A] bg-[#191C21] font-mono-label text-[#A1A1AA] hover:text-white transition cursor-pointer">
                        Era 01
                    </button>
                    <button type="button" data-filter="babak-2"
                            class="filter-pill px-3.5 py-2 rounded-full border border-[#27272A] bg-[#191C21] font-mono-label text-[#A1A1AA] hover:text-white transition cursor-pointer">
                        Era 02
                    </button>
                    <button type="button" data-filter="babak-3"
                            class="filter-pill px-3.5 py-2 rounded-full border border-[#27272A] bg-[#191C21] font-mono-label text-[#A1A1AA] hover:text-white transition cursor-pointer">
                        Era 03
                    </button>
                </div>

                <!-- Calm Search Box -->
                <input type="text" id="module-search" placeholder="Cari modul..."
                       class="px-4 py-2 rounded-[8px] bg-[#191C21] border border-[#27272A] text-sm text-white placeholder-[#A1A1AA] focus:outline-none focus:border-[#F97316]">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-[16px]" id="modules-grid">
            <?php foreach ($modules as $mod): ?>
                <article class="module-item lexicon-card flex flex-col justify-between <?php echo $mod['featured'] ? 'border-l-2 border-l-[#F97316]' : ''; ?>"
                         data-chapter="<?php echo $mod['chapter']; ?>"
                         data-search="<?php echo strtolower($mod['title'] . ' ' . $mod['desc'] . ' ' . $mod['tag']); ?>">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-4">
                            <span class="font-mono-label px-2.5 py-1 rounded-full bg-[#000000] border border-[#27272A] text-[#F97316]">
                                #<?php echo $mod['num']; ?>
                            </span>
                            <span class="font-mono-label text-[#A1A1AA]">
                                <?php echo $mod['tag']; ?>
                            </span>
                        </div>

                        <span class="font-mono-label text-[#A1A1AA] block mb-1.5">
                            <?php echo $mod['era']; ?>
                        </span>

                        <h3 class="font-display text-lg font-medium text-white leading-snug mb-2">
                            <?php echo $mod['title']; ?>
                        </h3>

                        <p class="text-sm text-[#A1A1AA] leading-relaxed mb-6">
                            <?php echo $mod['desc']; ?>
                        </p>
                    </div>

                    <div class="pt-4 border-t border-[#27272A] flex items-center gap-2">
                        <a href="<?php echo $mod['url']; ?>"
                           class="flex-1 text-center py-2.5 px-4 rounded-[8px] <?php echo $mod['featured'] ? 'bg-[#F97316] hover:bg-[#EA580C] text-white' : 'bg-[#000000] hover:border-[#F97316] border border-[#27272A] text-white'; ?> font-mono-label transition">
                            Buka Modul →
                        </a>

                        <?php if (!empty($mod['extra_url'])): ?>
                            <a href="<?php echo $mod['extra_url']; ?>"
                               title="<?php echo $mod['extra_label']; ?>"
                               class="py-2.5 px-3 rounded-[8px] bg-[#000000] border border-[#27272A] hover:border-[#F97316] text-[#A1A1AA] hover:text-white font-mono-label transition">
                                +1
                            </a>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Lexicon 24px Ruler Divider -->
    <div class="lexicon-ruler w-full"></div>

    <!-- SECTION 03: COLLECTIBLE LEXICON WRAPPED SUMMARY CARD -->
    <section id="wrapped-card" class="max-w-4xl mx-auto px-6 py-[80px]">
        <div class="relative bg-[#191C21] border border-[#27272A] border-t-2 border-t-[#F97316] rounded-[8px] p-8 sm:p-10">
            <span class="absolute -top-2.5 -left-2 text-[#F97316] font-mono-label select-none">+</span>
            <span class="absolute -bottom-2.5 -right-2 text-[#F97316] font-mono-label select-none">+</span>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-[#27272A]">
                <div>
                    <span class="font-mono-label text-[#F97316] block mb-1">OFFICIAL SEMESTER RECAP</span>
                    <h2 class="font-display text-2xl sm:text-3xl font-medium text-white">
                        Apep — JCM Wrapped 2026
                    </h2>
                </div>
                <span class="font-mono-label px-3.5 py-1.5 rounded-full bg-[#000000] border border-[#27272A] text-[#A1A1AA] self-start">
                    11 / 11 MODUL TUNTAS
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 py-6 border-b border-[#27272A]">
                <div>
                    <span class="font-mono-label text-[#A1A1AA] block mb-1.5">TOP SOUNDTRACK</span>
                    <p class="font-display text-base font-medium text-white">LANY — XXL & you</p>
                    <p class="font-editorial text-sm text-[#A1A1AA] mt-0.5">Diputar di Webamp (Latihan 7.1)</p>
                </div>
                <div>
                    <span class="font-mono-label text-[#A1A1AA] block mb-1.5">HIGHLIGHT APPS</span>
                    <p class="font-display text-base font-medium text-white">Vision AI, Catur, TTS & Tetris</p>
                    <p class="font-editorial text-sm text-[#A1A1AA] mt-0.5">Latihan 5.1, 6.1, 9.1, dan 10.1</p>
                </div>
                <div>
                    <span class="font-mono-label text-[#A1A1AA] block mb-1.5">CROWN PROJECT</span>
                    <p class="font-display text-base font-medium text-[#F97316]">Lexicon Multimedia Cloud</p>
                    <p class="font-editorial text-sm text-[#A1A1AA] mt-0.5">PHP 8 + PostgreSQL + Storage</p>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <p class="font-editorial italic text-base text-[#A1A1AA]">
                    “Dari baris PHP pertama hingga pustaka multimedia berbasis cloud.”
                </p>
                <div class="flex items-center gap-3">
                    <button type="button" id="copy-link-btn"
                            class="px-5 py-2.5 rounded-[8px] bg-[#F97316] hover:bg-[#EA580C] text-white font-mono-label transition cursor-pointer">
                        Salin Link Wrapped
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-[#27272A] py-8">
        <div class="max-w-6xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-3 font-mono-label text-[#A1A1AA]">
            <span>LEXICON × JCM WRAPPED 2026 — APEP</span>
            <span>JARINGAN CERDAS MULTIMEDIA</span>
        </div>
    </footer>

    <!-- CALM FULLSCREEN STORY THEATER MODAL -->
    <div id="story-theater" class="fixed inset-0 z-50 hidden bg-[#000000]/92 backdrop-blur-md items-center justify-center p-4">
        <div id="theater-surface"
             class="relative w-full max-w-[420px] rounded-[8px] border border-[#27272A] p-6 sm:p-8 flex flex-col justify-between min-h-[540px] story-bg-1">
            <!-- Top Progress & Close -->
            <div>
                <div class="grid grid-cols-6 gap-1.5 mb-5" id="theater-bars"></div>
                <div class="flex items-center justify-between">
                    <span class="font-mono-label text-[#F97316]">JCM WRAPPED // STORY MODE</span>
                    <button type="button" onclick="closeStoryTheater()"
                            class="px-2.5 py-1 rounded-[8px] bg-[#000000] border border-[#27272A] hover:border-[#F97316] text-white font-mono-label cursor-pointer">
                        Tutup ✕
                    </button>
                </div>
            </div>

            <!-- Theater Body -->
            <div id="theater-content" class="my-auto py-6"></div>

            <!-- Theater Footer Controls -->
            <div class="pt-4 border-t border-[#27272A] flex items-center justify-between">
                <button type="button" onclick="stepTheater(-1)"
                        class="px-4 py-2 rounded-[8px] bg-[#000000] border border-[#27272A] hover:border-[#F97316] text-white font-mono-label cursor-pointer">
                    ← Prev
                </button>
                <span id="theater-counter" class="font-mono-label text-[#A1A1AA]">01 / 06</span>
                <button type="button" onclick="stepTheater(1)"
                        class="px-5 py-2 rounded-[8px] bg-[#F97316] hover:bg-[#EA580C] text-white font-mono-label cursor-pointer">
                    Next →
                </button>
            </div>
        </div>
    </div>

    <script>
        const stories = [
            {
                bg: 'story-bg-1',
                label: 'SLIDE 01 // RINGKASAN SEMESTER',
                title: '11 Modul.<br>1 Semester.<br>Tuntas.',
                body: 'Seluruh rangkaian praktikum Jaringan Cerdas Multimedia milik Apep berhasil diselesaikan dari Latihan 1.1 hingga Latihan 11.1.'
            },
            {
                bg: 'story-bg-2',
                label: 'SLIDE 02 // EKSPERIMEN AI',
                title: 'Vision AI<br>Object Hunt.',
                body: 'Pada Latihan 5.1, browser diubah menjadi pemindai objek real-time menggunakan TensorFlow.js dan model MobileNet.'
            },
            {
                bg: 'story-bg-3',
                label: 'SLIDE 03 // SOUNDTRACK NGODING',
                title: 'LANY — XXL<br>& you.',
                body: 'Dua trek audio favorit yang terintegrasi langsung ke dalam pemutar musik klasik Webamp pada modul Latihan 7.1.'
            },
            {
                bg: 'story-bg-4',
                label: 'SLIDE 04 // GIM INTERAKTIF',
                title: 'Catur, TTS,<br>& Tetris.',
                body: 'Tiga gim berbasis web (Latihan 6.1, 9.1, dan 10.1) menguji logika pergerakan, grid papan, dan interaksi keyboard.'
            },
            {
                bg: 'story-bg-5',
                label: 'SLIDE 05 // PROYEK PUNCAK',
                title: 'Lexicon Cloud<br>Multimedia.',
                body: 'Latihan 11.1 menghadirkan sistem manajemen aset lengkap dengan PHP 8, PostgreSQL, dan Supabase Storage.'
            },
            {
                bg: 'story-bg-6',
                label: 'SLIDE 06 // SIAP DIEKSPLORASI',
                title: 'Semua Karya<br>Dalam Satu Portal.',
                body: 'Pilih modul mana pun di halaman ini untuk mencoba langsung setiap aplikasi yang telah dibangun.'
            }
        ];

        // Inline Story Deck
        let inlineIdx = 0;
        function renderInline() {
            const s = stories[inlineIdx];
            const frame = document.getElementById('inline-story-frame');
            const content = document.getElementById('inline-story-content');
            const counter = document.getElementById('inline-counter');
            const bars = document.getElementById('inline-bars').children;

            frame.className = `h-[470px] rounded-[8px] border border-[#27272A] p-6 flex flex-col justify-between transition-all duration-300 ${s.bg}`;
            for (let i = 0; i < bars.length; i++) {
                bars[i].firstElementChild.style.width = i <= inlineIdx ? '100%' : '0%';
            }

            content.innerHTML = `
                <span class="font-mono-label text-[#F97316] block mb-3">${s.label}</span>
                <h2 class="font-display text-3xl sm:text-4xl font-medium text-white leading-[1.08] mb-4">${s.title}</h2>
                <p class="font-editorial text-base text-[#D4D4D8] leading-relaxed">${s.body}</p>
            `;
            counter.textContent = `0${inlineIdx + 1} / 0${stories.length}`;
        }

        function stepInline(dir) {
            inlineIdx = (inlineIdx + dir + stories.length) % stories.length;
            renderInline();
        }

        // Fullscreen Story Theater
        let theaterIdx = 0;
        let theaterTimer = null;

        function openStoryTheater(idx = 0) {
            theaterIdx = idx;
            const modal = document.getElementById('story-theater');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            renderTheater();
            resetTheaterTimer();
        }

        function closeStoryTheater() {
            const modal = document.getElementById('story-theater');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            clearInterval(theaterTimer);
        }

        function resetTheaterTimer() {
            clearInterval(theaterTimer);
            theaterTimer = setInterval(() => {
                if (theaterIdx < stories.length - 1) {
                    theaterIdx++;
                    renderTheater();
                } else {
                    clearInterval(theaterTimer);
                }
            }, 5000);
        }

        function renderTheater() {
            const s = stories[theaterIdx];
            const surface = document.getElementById('theater-surface');
            const content = document.getElementById('theater-content');
            const counter = document.getElementById('theater-counter');
            const bars = document.getElementById('theater-bars');

            surface.className = `relative w-full max-w-[420px] rounded-[8px] border border-[#27272A] p-6 sm:p-8 flex flex-col justify-between min-h-[540px] transition-all duration-300 ${s.bg}`;
            bars.innerHTML = stories.map((_, i) => `
                <div class="h-1 rounded-full bg-[#27272A] overflow-hidden">
                    <div class="h-full bg-[#F97316] transition-all duration-300" style="width: ${i <= theaterIdx ? '100%' : '0%'}"></div>
                </div>
            `).join('');

            content.innerHTML = `
                <span class="font-mono-label text-[#F97316] block mb-3">${s.label}</span>
                <h2 class="font-display text-4xl font-medium text-white leading-[1.06] mb-4">${s.title}</h2>
                <p class="font-editorial text-lg text-[#D4D4D8] leading-relaxed">${s.body}</p>
                ${theaterIdx === stories.length - 1 ? `
                    <div class="mt-6">
                        <a href="latihan11.1/list.php" class="inline-block px-5 py-3 rounded-[8px] bg-[#F97316] hover:bg-[#EA580C] text-white font-mono-label transition">
                            Buka Latihan 11.1 Sekarang →
                        </a>
                    </div>
                ` : ''}
            `;
            counter.textContent = `0${theaterIdx + 1} / 0${stories.length}`;
        }

        function stepTheater(dir) {
            const next = theaterIdx + dir;
            if (next >= 0 && next < stories.length) {
                theaterIdx = next;
                renderTheater();
                resetTheaterTimer();
            } else if (next >= stories.length) {
                closeStoryTheater();
            }
        }

        document.addEventListener('keydown', (e) => {
            const modal = document.getElementById('story-theater');
            if (!modal.classList.contains('hidden')) {
                if (e.key === 'ArrowRight') stepTheater(1);
                if (e.key === 'ArrowLeft') stepTheater(-1);
                if (e.key === 'Escape') closeStoryTheater();
            }
        });

        // Module Filter & Search
        const filterPills = document.querySelectorAll('.filter-pill');
        const moduleItems = document.querySelectorAll('.module-item');
        const searchInput = document.getElementById('module-search');
        let activeChapter = 'all';

        function applyModuleFilter() {
            const q = searchInput ? searchInput.value.toLowerCase().trim() : '';
            moduleItems.forEach(item => {
                const matchChapter = (activeChapter === 'all' || item.dataset.chapter === activeChapter);
                const matchQuery = (!q || item.dataset.search.includes(q));
                item.style.display = (matchChapter && matchQuery) ? 'flex' : 'none';
            });
        }

        function setFilter(chapter) {
            activeChapter = chapter;
            filterPills.forEach(p => {
                if (p.dataset.filter === chapter) {
                    p.classList.add('active', 'text-white');
                    p.classList.remove('text-[#A1A1AA]');
                } else {
                    p.classList.remove('active', 'text-white');
                    p.classList.add('text-[#A1A1AA]');
                }
            });
            applyModuleFilter();
        }

        function jumpToFilter(chapter) {
            setFilter(chapter);
            document.getElementById('modul-list').scrollIntoView({ behavior: 'smooth' });
        }

        filterPills.forEach(pill => {
            pill.addEventListener('click', () => setFilter(pill.dataset.filter));
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyModuleFilter);
        }

        // Copy Link Wrapped
        const copyBtn = document.getElementById('copy-link-btn');
        if (copyBtn) {
            copyBtn.addEventListener('click', () => {
                navigator.clipboard.writeText(window.location.origin).then(() => {
                    const orig = copyBtn.textContent;
                    copyBtn.textContent = 'Link Tersalin ✓';
                    setTimeout(() => { copyBtn.textContent = orig; }, 2000);
                });
            });
        }

        renderInline();
    </script>
</body>
</html>
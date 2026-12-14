<?php
$chapters = [
    [
        'id' => 'babak-1',
        'code' => 'BABAK 01',
        'title' => 'Fondasi Web & Struktur Dinamis',
        'range' => 'Modul 1.1 — 4.4',
        'desc' => 'Membangun kerangka halaman web, pengolahan form, routing dasar, dan logika pemrograman sisi server.',
        'modules' => [
            [
                'num' => '01',
                'folder' => 'latihan1.1',
                'title' => 'Latihan 1.1 — Dasar PHP & Upload Awal',
                'desc' => 'Eksplorasi struktur dasar PHP, koneksi server lokal, dan penanganan unggahan berkas.',
                'url' => 'latihan1.1/index.php',
                'tag' => 'PHP / Dasar',
                'status' => 'ready'
            ],
            [
                'num' => '02',
                'folder' => 'latihan2.2',
                'title' => 'Latihan 2.2 — Struktur Halaman & HTML5',
                'desc' => 'Pengembangan antarmuka web dinamis dilengkapi halaman pendamping lattwo.html.',
                'url' => 'latihan2.2/index.php',
                'extra_url' => 'latihan2.2/lattwo.html',
                'extra_label' => 'lattwo.html',
                'tag' => 'PHP / HTML',
                'status' => 'ready'
            ],
            [
                'num' => '03',
                'folder' => 'latihan3.3',
                'title' => 'Latihan 3.3 — Logika & Pemrosesan Data',
                'desc' => 'Implementasi kontrol alur program dan penyajian output terstruktur di browser.',
                'url' => 'latihan3.3/index.php',
                'tag' => 'PHP / Logic',
                'status' => 'ready'
            ],
            [
                'num' => '04',
                'folder' => 'latihan4.4',
                'title' => 'Latihan 4.4 — Integrasi Komponen Web',
                'desc' => 'Penyusunan modul interaktif sebagai penutup fase fondasi pemrograman web.',
                'url' => 'latihan4.4/index.php',
                'tag' => 'PHP / Web',
                'status' => 'ready'
            ],
            [
                'num' => '05',
                'folder' => 'latihan5.1',
                'title' => 'Latihan 5.1 — Vision AI Object Hunt',
                'desc' => 'Gim deteksi objek berbasis kamera/gambar menggunakan TensorFlow.js dan MobileNet untuk menyelesaikan target misi acak.',
                'url' => 'latihan5.1/index.php',
                'tag' => 'AI / TensorFlow.js',
                'status' => 'ready'
            ],
        ]
    ],
    [
        'id' => 'babak-2',
        'code' => 'BABAK 02',
        'title' => 'Eksplorasi Multimedia & Audio Interaktif',
        'range' => 'Modul 5.1 — 8.1',
        'desc' => 'Peralihan menuju elemen visual, pemutar audio klasik berbasis web, dan eksperimen antarmuka interaktif.',
        'modules' => [
            [
                'num' => '05',
                'folder' => 'latihan5.1',
                'title' => 'Latihan 5.1 — Checkpoint Eksplorasi',
                'desc' => 'Slot transisi modul sebelum masuk ke pengembangan aplikasi permainan dan pemutar audio.',
                'url' => '#',
                'tag' => 'Checkpoint',
                'status' => 'empty'
            ],
            [
                'num' => '06',
                'folder' => 'latihan6.1',
                'title' => 'Latihan 6.1 — Permainan Catur Interaktif',
                'desc' => 'Implementasi papan permainan catur berbasis HTML, CSS, dan logika pergerakan bidak.',
                'url' => 'latihan6.1/catur.html',
                'tag' => 'HTML5 / Game',
                'status' => 'ready'
            ],
            [
                'num' => '07',
                'folder' => 'latihan7.1',
                'title' => 'Latihan 7.1 — Webamp Audio Player',
                'desc' => 'Pemutar musik bergaya Winamp klasik lengkap dengan playlist audio LANY (XXL & you).',
                'url' => 'latihan7.1/webamp.html',
                'tag' => 'Web Audio / MP3',
                'status' => 'ready'
            ],
            [
                'num' => '08',
                'folder' => 'latihan8.1',
                'title' => 'Latihan 8.1 — Kanvas Multimedia Web',
                'desc' => 'Eksperimen tata letak dan penyajian elemen multimedia pada halaman web modern.',
                'url' => 'latihan8.1/index.html',
                'tag' => 'HTML / Media',
                'status' => 'ready'
            ]
        ]
    ],
    [
        'id' => 'babak-3',
        'code' => 'BABAK 03',
        'title' => 'Gim Klasik & Pustaka CRUD Cloud',
        'range' => 'Modul 9.1 — 11.1',
        'desc' => 'Puncak perjalanan praktikum: gim logika, arcade klasik, hingga sistem manajemen aset multimedia penuh.',
        'modules' => [
            [
                'num' => '09',
                'folder' => 'latihan9.1',
                'title' => 'Latihan 9.1 — Teka-Teki Silang (TTS)',
                'desc' => 'Permainan teka-teki silang interaktif di browser lengkap dengan aset visual papan soal.',
                'url' => 'latihan9.1/tts_game.html',
                'tag' => 'Puzzle / JS',
                'status' => 'ready'
            ],
            [
                'num' => '10',
                'folder' => 'latihan10.1',
                'title' => 'Latihan 10.1 — Tetris Klasik',
                'desc' => 'Gim susun balok Tetris dengan kontrol keyboard, sistem skor, dan animasi grid real-time.',
                'url' => 'latihan10.1/tetris_klasik.html',
                'tag' => 'Arcade / Canvas',
                'status' => 'ready'
            ],
            [
                'num' => '11',
                'folder' => 'latihan11.1',
                'title' => 'Latihan 11.1 — Lexicon Pustaka Multimedia',
                'desc' => 'Final milestone: aplikasi CRUD lengkap untuk unggah, pratinjau, edit, dan hapus aset multimedia.',
                'url' => 'latihan11.1/list.php',
                'tag' => 'PHP / PostgreSQL / Cloud',
                'status' => 'featured'
            ]
        ]
    ]
];
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Praktikum Wrapped 2026 — Apep | Jaringan Cerdas Multimedia</title>
    <link rel="icon" type="image/png" href="/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --primary: #F97316;
            --secondary: #000000;
            --accent: #EA580C;
            --background: #000000;
            --surface: #191C21;
            --text-primary: #FFFFFF;
            --text-secondary: #A1A1AA;
            --border: #27272A;
        }
        body {
            background-color: var(--background);
            color: var(--text-primary);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 16px;
            line-height: 1.6;
            overflow-x: hidden;
        }
        .font-display { font-family: 'Inter', sans-serif; }
        .font-editorial { font-family: 'Playfair Display', Georgia, serif; }
        .font-mono-label { font-family: 'JetBrains Mono', monospace; }

        .lexicon-ruler-strip {
            height: 14px;
            background-image: repeating-linear-gradient(
                90deg,
                #27272A 0px,
                #27272A 1px,
                transparent 1px,
                transparent 24px
            );
            border-top: 1px solid #27272A;
            border-bottom: 1px solid #27272A;
        }
        .lexicon-card {
            background-color: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 24px;
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s ease;
        }
        .lexicon-card:hover {
            transform: translateY(-4px);
            border-color: var(--primary);
        }
        .filter-pill.active {
            background-color: var(--primary);
            color: #FFFFFF;
            border-color: var(--primary);
        }
        @keyframes revealUp {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-reveal {
            animation: revealUp 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
    </style>
</head>
<body class="min-h-screen selection:bg-[#F97316] selection:text-white">

    <!-- Sticky Header -->
    <header class="sticky top-0 z-40 bg-[#000000]/90 backdrop-blur-md border-b border-[#27272A]">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between gap-4">
            <a href="#top" class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-[8px] bg-[#F97316] text-white font-mono-label text-xs font-bold flex items-center justify-center">
                    JW
                </span>
                <span class="font-display font-semibold tracking-tight text-white">JCM Wrapped</span>
                <span class="hidden sm:inline-block font-mono-label text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-[#191C21] border border-[#27272A] text-[#F97316]">
                    2026 EDITION
                </span>
            </a>

            <nav class="hidden md:flex items-center gap-6 font-mono-label text-xs text-[#A1A1AA]">
                <a href="#statistik" class="hover:text-white transition">01. STATISTIK</a>
                <a href="#perjalanan" class="hover:text-white transition">02. PERJALANAN</a>
                <a href="#ringkasan" class="hover:text-white transition">03. WRAPPED CARD</a>
            </nav>

            <a href="latihan11.1/list.php"
               class="font-mono-label text-xs font-semibold px-4 py-2 rounded-[8px] bg-[#F97316] hover:bg-[#EA580C] text-white transition inline-flex items-center gap-2">
                <span>Buka Final App</span>
                <span>→</span>
            </a>
        </div>
    </header>

    <!-- Hero Section: Praktikum Wrapped Cover -->
    <section id="top" class="max-w-7xl mx-auto px-6 pt-14 pb-16">
        <div class="relative border border-[#27272A] bg-[#191C21]/45 rounded-[8px] p-7 sm:p-12 animate-reveal">
            <!-- Ornamen Sudut '+' khas Lexicon -->
            <span class="absolute -top-2.5 -left-2 text-[#F97316] font-mono-label text-sm select-none">+</span>
            <span class="absolute -top-2.5 -right-2 text-[#F97316] font-mono-label text-sm select-none">+</span>
            <span class="absolute -bottom-2.5 -left-2 text-[#F97316] font-mono-label text-sm select-none">+</span>
            <span class="absolute -bottom-2.5 -right-2 text-[#F97316] font-mono-label text-sm select-none">+</span>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-8">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#F97316]/15 border border-[#F97316]/30 text-[#F97316] font-mono-label text-xs font-semibold mb-6">
                        <span class="w-2 h-2 rounded-full bg-[#F97316] animate-pulse"></span>
                        SEMESTER 7 • JARINGAN CERDAS MULTIMEDIA
                    </div>

                    <h1 class="font-display text-4xl sm:text-6xl lg:text-[64px] font-medium leading-[1.04] tracking-tight text-white">
                        Praktikum <span class="text-[#F97316]">Wrapped.</span>
                    </h1>

                    <p class="font-editorial italic text-xl sm:text-2xl text-[#FFFFFF]/90 mt-4">
                        Rekam jejak 11 modul eksplorasi kode, gim interaktif, pemutar audio, hingga sistem manajemen aset multimedia milik <span class="text-[#F97316] not-italic font-display font-semibold">Apep</span>.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 mt-8">
                        <a href="#perjalanan"
                           class="px-6 py-3 rounded-[8px] bg-[#F97316] hover:bg-[#EA580C] text-white font-mono-label text-xs font-semibold transition">
                            MULAI REWIND MODUL ↓
                        </a>
                        <a href="#ringkasan"
                           class="px-6 py-3 rounded-[8px] bg-[#000000] border border-[#27272A] hover:border-[#F97316] text-white font-mono-label text-xs font-semibold transition">
                            LIHAT KARTU WRAPPED
                        </a>
                    </div>
                </div>

                <!-- Highlight Spotlight Card -->
                <div class="lg:col-span-4 bg-[#000000] border border-[#27272A] border-l-2 border-l-[#F97316] rounded-[8px] p-6">
                    <span class="font-mono-label text-xs font-semibold text-[#F97316] uppercase block mb-2">
                        TOP MILESTONE 2026
                    </span>
                    <h2 class="font-display text-2xl font-semibold text-white mb-2">
                        Lexicon Multimedia Studio
                    </h2>
                    <p class="font-editorial text-sm text-[#A1A1AA] mb-5">
                        Modul 11.1 menjadi proyek puncak dengan arsitektur CRUD lengkap, filter real-time, dan penyimpanan cloud.
                    </p>
                    <div class="flex items-center justify-between pt-4 border-t border-[#27272A] font-mono-label text-xs">
                        <span class="text-[#A1A1AA]">FOLDER: /latihan11.1</span>
                        <a href="latihan11.1/list.php" class="text-[#F97316] hover:underline font-semibold">
                            LUNCURKAN →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Ruler Strip -->
    <div class="lexicon-ruler-strip w-full"></div>

    <!-- Section 01: By The Numbers (Statistik Praktikum) -->
    <section id="statistik" class="max-w-7xl mx-auto px-6 py-[80px]">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <span class="font-mono-label text-xs font-semibold text-[#F97316] block mb-2">01 // BY THE NUMBERS</span>
                <h2 class="font-display text-3xl sm:text-4xl font-medium text-white tracking-tight">
                    Statistik Perjalanan Kode
                </h2>
            </div>
            <p class="font-editorial text-base text-[#A1A1AA] max-w-md">
                Ringkasan pencapaian teknis sepanjang rangkaian praktikum Jaringan Cerdas Multimedia.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-[16px]">
            <div class="lexicon-card border-l-2 border-l-[#F97316]">
                <span class="font-mono-label text-xs font-semibold text-[#A1A1AA] block">TOTAL MODUL</span>
                <span class="font-display text-5xl font-medium text-white mt-3 block">11</span>
                <span class="font-editorial text-sm text-[#A1A1AA] mt-2 block">Dari Latihan 1.1 hingga Latihan 11.1</span>
            </div>

            <div class="lexicon-card">
                <span class="font-mono-label text-xs font-semibold text-[#A1A1AA] block">INTERACTIVE APPS</span>
                <span class="font-display text-5xl font-medium text-[#F97316] mt-3 block">04</span>
                <span class="font-editorial text-sm text-[#A1A1AA] mt-2 block">Catur, Webamp Audio, TTS, & Tetris</span>
            </div>

            <div class="lexicon-card">
                <span class="font-mono-label text-xs font-semibold text-[#A1A1AA] block">TOP GENRE</span>
                <span class="font-display text-3xl font-medium text-white mt-4 block">Multimedia & Game</span>
                <span class="font-editorial text-sm text-[#A1A1AA] mt-3 block">Audio LANY, Canvas Arcade & CRUD</span>
            </div>

            <div class="lexicon-card">
                <span class="font-mono-label text-xs font-semibold text-[#A1A1AA] block">TECH STACK</span>
                <div class="flex flex-wrap gap-1.5 mt-4">
                    <span class="font-mono-label text-xs px-2.5 py-1 rounded-full bg-[#000000] border border-[#27272A] text-white">PHP 8</span>
                    <span class="font-mono-label text-xs px-2.5 py-1 rounded-full bg-[#000000] border border-[#27272A] text-white">HTML5</span>
                    <span class="font-mono-label text-xs px-2.5 py-1 rounded-full bg-[#000000] border border-[#27272A] text-white">Tailwind</span>
                    <span class="font-mono-label text-xs px-2.5 py-1 rounded-full bg-[#000000] border border-[#27272A] text-[#F97316]">PostgreSQL</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Ruler Strip -->
    <div class="lexicon-ruler-strip w-full"></div>

    <!-- Section 02: Wrapped Chapters & Module Explorer -->
    <section id="perjalanan" class="max-w-7xl mx-auto px-6 py-[80px]">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
            <div>
                <span class="font-mono-label text-xs font-semibold text-[#F97316] block mb-2">02 // WRAPPED CHAPTERS</span>
                <h2 class="font-display text-3xl sm:text-4xl font-medium text-white tracking-tight">
                    Tiga Babak Eksplorasi Praktikum
                </h2>
            </div>

            <!-- Filter Babak -->
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" data-chapter="all"
                        class="filter-pill active font-mono-label text-xs font-semibold px-4 py-2 rounded-full border border-[#27272A] bg-[#191C21] text-white transition cursor-pointer">
                    SEMUA BABAK (11)
                </button>
                <button type="button" data-chapter="babak-1"
                        class="filter-pill font-mono-label text-xs font-semibold px-4 py-2 rounded-full border border-[#27272A] bg-[#191C21] text-[#A1A1AA] hover:text-white transition cursor-pointer">
                    BABAK 01
                </button>
                <button type="button" data-chapter="babak-2"
                        class="filter-pill font-mono-label text-xs font-semibold px-4 py-2 rounded-full border border-[#27272A] bg-[#191C21] text-[#A1A1AA] hover:text-white transition cursor-pointer">
                    BABAK 02
                </button>
                <button type="button" data-chapter="babak-3"
                        class="filter-pill font-mono-label text-xs font-semibold px-4 py-2 rounded-full border border-[#27272A] bg-[#191C21] text-[#A1A1AA] hover:text-white transition cursor-pointer">
                    BABAK 03
                </button>
            </div>
        </div>

        <div class="space-y-14">
            <?php foreach ($chapters as $chapter): ?>
                <div class="chapter-block" data-chapter-id="<?php echo $chapter['id']; ?>">
                    <!-- Header Babak -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 mb-6 border-b border-[#27272A]">
                        <div>
                            <span class="font-mono-label text-xs font-semibold text-[#F97316] mr-2"><?php echo $chapter['code']; ?></span>
                            <h3 class="inline font-display text-xl sm:text-2xl font-semibold text-white">
                                <?php echo $chapter['title']; ?>
                            </h3>
                            <p class="font-editorial text-sm text-[#A1A1AA] mt-1">
                                <?php echo $chapter['desc']; ?>
                            </p>
                        </div>
                        <span class="font-mono-label text-xs px-3 py-1 rounded-full bg-[#191C21] border border-[#27272A] text-[#A1A1AA] self-start sm:self-center">
                            <?php echo $chapter['range']; ?>
                        </span>
                    </div>

                    <!-- Grid Kartu Modul -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-[16px]">
                        <?php foreach ($chapter['modules'] as $mod): ?>
                            <article class="lexicon-card flex flex-col justify-between <?php echo $mod['status'] === 'featured' ? 'border-t-4 border-t-[#F97316]' : ''; ?>">
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-4">
                                        <span class="font-mono-label text-xs font-semibold px-2.5 py-1 rounded-full bg-[#000000] border border-[#27272A] text-[#F97316]">
                                            #<?php echo $mod['num']; ?>
                                        </span>
                                        <span class="font-mono-label text-[11px] text-[#A1A1AA]">
                                            <?php echo $mod['tag']; ?>
                                        </span>
                                    </div>

                                    <h4 class="font-display text-lg font-semibold text-white leading-snug mb-2">
                                        <?php echo $mod['title']; ?>
                                    </h4>

                                    <p class="font-editorial text-sm text-[#A1A1AA] leading-relaxed mb-6">
                                        <?php echo $mod['desc']; ?>
                                    </p>
                                </div>

                                <div class="pt-4 border-t border-[#27272A] flex items-center justify-between gap-2">
                                    <?php if ($mod['status'] === 'empty'): ?>
                                        <span class="font-mono-label text-xs text-[#A1A1AA]/70">
                                            SLOT KOSONG
                                        </span>
                                    <?php else: ?>
                                        <a href="<?php echo $mod['url']; ?>"
                                           class="w-full text-center font-mono-label text-xs font-semibold px-4 py-2.5 rounded-[8px] <?php echo $mod['status'] === 'featured' ? 'bg-[#F97316] hover:bg-[#EA580C] text-white' : 'bg-[#000000] border border-[#27272A] hover:border-[#F97316] text-white hover:text-[#F97316]'; ?> transition">
                                            BUKA MODUL →
                                        </a>
                                    <?php endif; ?>

                                    <?php if (!empty($mod['extra_url'])): ?>
                                        <a href="<?php echo $mod['extra_url']; ?>" title="<?php echo $mod['extra_label']; ?>"
                                           class="font-mono-label text-xs px-3 py-2.5 rounded-[8px] bg-[#000000] border border-[#27272A] hover:border-[#F97316] text-[#A1A1AA] hover:text-white transition">
                                            +1
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Ruler Strip -->
    <div class="lexicon-ruler-strip w-full"></div>

    <!-- Section 03: Shareable Wrapped Summary Card -->
    <section id="ringkasan" class="max-w-4xl mx-auto px-6 py-[80px]">
        <div class="relative bg-[#191C21] border border-[#27272A] border-t-4 border-t-[#F97316] rounded-[8px] p-8 sm:p-10">
            <span class="absolute -bottom-2.5 -left-2 text-[#F97316] font-mono-label text-sm select-none">+</span>
            <span class="absolute -bottom-2.5 -right-2 text-[#F97316] font-mono-label text-sm select-none">+</span>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-[#27272A]">
                <div>
                    <span class="font-mono-label text-xs font-semibold text-[#F97316] block">OFFICIAL SUMMARY CARD</span>
                    <h2 class="font-display text-2xl sm:text-3xl font-semibold text-white mt-1">
                        Apep — JCM 2026 Wrapped
                    </h2>
                </div>
                <span class="font-mono-label text-xs px-3 py-1.5 rounded-full bg-[#000000] border border-[#27272A] text-white self-start">
                    VERIFIED PORTFOLIO
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 py-6 border-b border-[#27272A]">
                <div>
                    <span class="font-mono-label text-xs text-[#A1A1AA] block mb-1">FAVORITE SOUNDTRACK</span>
                    <p class="font-display text-base font-semibold text-white">LANY — XXL & you</p>
                    <span class="font-editorial text-xs text-[#A1A1AA]">Diputar via Webamp (Latihan 7.1)</span>
                </div>
                <div>
                    <span class="font-mono-label text-xs text-[#A1A1AA] block mb-1">SIGNATURE GAMES</span>
                    <p class="font-display text-base font-semibold text-white">Catur, TTS & Tetris</p>
                    <span class="font-editorial text-xs text-[#A1A1AA]">Latihan 6.1, 9.1, dan 10.1</span>
                </div>
                <div>
                    <span class="font-mono-label text-xs text-[#A1A1AA] block mb-1">CROWN PROJECT</span>
                    <p class="font-display text-base font-semibold text-[#F97316]">Lexicon CRUD Cloud</p>
                    <span class="font-editorial text-xs text-[#A1A1AA]">PHP + PostgreSQL + Storage</span>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <p class="font-editorial italic text-sm text-[#A1A1AA]">
                    "Dari sintaks PHP pertama hingga pustaka multimedia berbasis cloud."
                </p>
                <button type="button" id="copy-link-btn"
                        class="font-mono-label text-xs font-semibold px-5 py-2.5 rounded-[8px] bg-[#F97316] hover:bg-[#EA580C] text-white transition cursor-pointer">
                    SALIN LINK WRAPPED
                </button>
            </div>
        </div>
    </section>

    <script>
        const filterPills = document.querySelectorAll('.filter-pill');
        const chapterBlocks = document.querySelectorAll('.chapter-block');

        filterPills.forEach(pill => {
            pill.addEventListener('click', () => {
                filterPills.forEach(p => {
                    p.classList.remove('active', 'text-white');
                    p.classList.add('text-[#A1A1AA]');
                });
                pill.classList.add('active', 'text-white');
                pill.classList.remove('text-[#A1A1AA]');

                const target = pill.dataset.chapter;
                chapterBlocks.forEach(block => {
                    if (target === 'all' || block.dataset.chapterId === target) {
                        block.style.display = 'block';
                    } else {
                        block.style.display = 'none';
                    }
                });
            });
        });

        const copyBtn = document.getElementById('copy-link-btn');
        if (copyBtn) {
            copyBtn.addEventListener('click', () => {
                navigator.clipboard.writeText(window.location.href).then(() => {
                    const original = copyBtn.textContent;
                    copyBtn.textContent = 'LINK TERSALIN ✓';
                    setTimeout(() => { copyBtn.textContent = original; }, 2000);
                });
            });
        }
    </script>
</body>
</html>
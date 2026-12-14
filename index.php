<?php
$modules = [
    [
        'num' => '01',
        'chapter' => 'babak-1',
        'chapter_label' => 'Babak 01 • Fondasi Web',
        'title' => 'Latihan 1.1 — Fondasi PHP & Koneksi',
        'subtitle' => 'Arsitektur dasar server-side PHP, struktur direktori, dan handler unggahan awal.',
        'url' => 'latihan1.1/index.php',
        'stack' => 'PHP 8 • Server',
        'accent' => '#C8F938',
        'featured' => false
    ],
    [
        'num' => '02',
        'chapter' => 'babak-1',
        'chapter_label' => 'Babak 01 • Fondasi Web',
        'title' => 'Latihan 2.2 — Struktur Dinamis & HTML5',
        'subtitle' => 'Penyusunan layout web multi-halaman lengkap dengan dokumen pendamping lattwo.html.',
        'url' => 'latihan2.2/index.php',
        'extra_url' => 'latihan2.2/lattwo.html',
        'extra_label' => 'lattwo.html',
        'stack' => 'PHP • HTML5',
        'accent' => '#C8F938',
        'featured' => false
    ],
    [
        'num' => '03',
        'chapter' => 'babak-1',
        'chapter_label' => 'Babak 01 • Fondasi Web',
        'title' => 'Latihan 3.3 — Logika & Pemrosesan Data',
        'subtitle' => 'Implementasi alur logika backend dan penyajian data dinamis di antarmuka browser.',
        'url' => 'latihan3.3/index.php',
        'stack' => 'PHP • Logic',
        'accent' => '#C8F938',
        'featured' => false
    ],
    [
        'num' => '04',
        'chapter' => 'babak-1',
        'chapter_label' => 'Babak 01 • Fondasi Web',
        'title' => 'Latihan 4.4 — Integrasi Komponen Web',
        'subtitle' => 'Penggabungan struktur antarmuka dan pemrosesan skrip sebagai penutup fase fondasi.',
        'url' => 'latihan4.4/index.php',
        'stack' => 'PHP • UI',
        'accent' => '#C8F938',
        'featured' => false
    ],
    [
        'num' => '05',
        'chapter' => 'babak-2',
        'chapter_label' => 'Babak 02 • Multimedia & AI',
        'title' => 'Latihan 5.1 — Vision AI Object Hunt',
        'subtitle' => 'Gim deteksi objek real-time berbasis TensorFlow.js & MobileNet untuk menyelesaikan target acak.',
        'url' => 'latihan5.1/index.php',
        'stack' => 'TensorFlow.js • AI',
        'accent' => '#A855F7',
        'featured' => true
    ],
    [
        'num' => '06',
        'chapter' => 'babak-2',
        'chapter_label' => 'Babak 02 • Multimedia & AI',
        'title' => 'Latihan 6.1 — Papan Catur Interaktif',
        'subtitle' => 'Simulasi permainan strategi catur berbasis DOM dan logika pergerakan bidak di browser.',
        'url' => 'latihan6.1/catur.html',
        'stack' => 'HTML5 • Game Logic',
        'accent' => '#A855F7',
        'featured' => false
    ],
    [
        'num' => '07',
        'chapter' => 'babak-2',
        'chapter_label' => 'Babak 02 • Multimedia & AI',
        'title' => 'Latihan 7.1 — Webamp Audio Player',
        'subtitle' => 'Pemutar musik klasik bergaya Winamp dengan playlist LANY (XXL & you).',
        'url' => 'latihan7.1/webamp.html',
        'stack' => 'Web Audio • MP3',
        'accent' => '#A855F7',
        'featured' => true
    ],
    [
        'num' => '08',
        'chapter' => 'babak-2',
        'chapter_label' => 'Babak 02 • Multimedia & AI',
        'title' => 'Latihan 8.1 — Kanvas Multimedia Web',
        'subtitle' => 'Eksperimen penyajian aset visual dan tata letak interaktif berbasis web modern.',
        'url' => 'latihan8.1/index.html',
        'stack' => 'HTML5 • Media',
        'accent' => '#A855F7',
        'featured' => false
    ],
    [
        'num' => '09',
        'chapter' => 'babak-3',
        'chapter_label' => 'Babak 03 • Arcade & Cloud',
        'title' => 'Latihan 9.1 — Teka-Teki Silang (TTS)',
        'subtitle' => 'Permainan puzzle kata interaktif lengkap dengan grid soal dan validasi jawaban otomatis.',
        'url' => 'latihan9.1/tts_game.html',
        'stack' => 'JavaScript • Puzzle',
        'accent' => '#FF4D6D',
        'featured' => false
    ],
    [
        'num' => '10',
        'chapter' => 'babak-3',
        'chapter_label' => 'Babak 03 • Arcade & Cloud',
        'title' => 'Latihan 10.1 — Tetris Klasik Arcade',
        'subtitle' => 'Gim susun balok retro dengan kontrol keyboard, akselerasi level, dan sistem skor.',
        'url' => 'latihan10.1/tetris_klasik.html',
        'stack' => 'Canvas • Arcade',
        'accent' => '#FF4D6D',
        'featured' => false
    ],
    [
        'num' => '11',
        'chapter' => 'babak-3',
        'chapter_label' => 'Babak 03 • Arcade & Cloud',
        'title' => 'Latihan 11.1 — Pustaka Multimedia Cloud',
        'subtitle' => 'Final Milestone: Aplikasi CRUD penuh untuk unggah, pratinjau, edit, dan hapus aset di Supabase.',
        'url' => 'latihan11.1/list.php',
        'stack' => 'PHP 8 • PostgreSQL • Cloud',
        'accent' => '#FF4D6D',
        'featured' => true
    ]
];
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JCM Wrapped 2026 — Apep | Praktikum Recap</title>
    <link rel="icon" type="image/png" href="/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Mono:wght@400;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --bg-dark: #09090B;
            --surface-dark: #141418;
            --lime: #C8F938;
            --violet: #7C3AED;
            --coral: #FF4D6D;
            --ivory: #FAF9F5;
        }
        body {
            background-color: var(--bg-dark);
            color: #FFFFFF;
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
        }
        .font-syne { font-family: 'Syne', sans-serif; }
        .font-jakarta { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-mono-retro { font-family: 'Space Mono', monospace; }

        /* Kinetic Marquee */
        @keyframes marquee {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            display: flex;
            width: max-content;
            animation: marquee 24s linear infinite;
        }
        .animate-marquee:hover {
            animation-play-state: paused;
        }

        /* Story Card Visual Grain & Glow */
        .story-mesh-1 {
            background: radial-gradient(circle at 15% 20%, #C8F938 0%, #3F6212 45%, #09090B 95%);
        }
        .story-mesh-2 {
            background: radial-gradient(circle at 80% 15%, #A855F7 0%, #4C1D95 50%, #09090B 95%);
        }
        .story-mesh-3 {
            background: radial-gradient(circle at 20% 80%, #FF4D6D 0%, #881337 50%, #09090B 95%);
        }
        .story-mesh-4 {
            background: linear-gradient(135deg, #C8F938 0%, #A855F7 52%, #FF4D6D 100%);
        }
        .story-mesh-5 {
            background: radial-gradient(circle at 50% 25%, #38BDF8 0%, #1E3A8A 50%, #09090B 95%);
        }
        .story-mesh-6 {
            background: linear-gradient(160deg, #18181B 0%, #09090B 100%);
        }

        /* Audio Equalizer Bars */
        @keyframes eqBounce {
            0%, 100% { height: 8px; }
            50% { height: 28px; }
        }
        .eq-bar {
            width: 4px;
            border-radius: 999px;
            animation: eqBounce 0.9s ease-in-out infinite;
        }
        .eq-bar:nth-child(2) { animation-delay: 0.2s; }
        .eq-bar:nth-child(3) { animation-delay: 0.4s; }
        .eq-bar:nth-child(4) { animation-delay: 0.15s; }
        .eq-bar:nth-child(5) { animation-delay: 0.35s; }

        /* Neo-Brutalist Wrapped Shadow */
        .wrapped-card-shadow {
            box-shadow: 8px 8px 0px rgba(255, 255, 255, 0.12);
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease;
        }
        .wrapped-card-shadow:hover {
            transform: translate(-3px, -3px);
            box-shadow: 11px 11px 0px #C8F938;
        }

        .track-pill.active {
            background-color: #C8F938;
            color: #09090B;
            border-color: #C8F938;
        }
    </style>
</head>
<body class="selection:bg-[#C8F938] selection:text-[#09090B]">

    <!-- Top Kinetic Marquee Strip -->
    <div class="bg-[#C8F938] text-[#09090B] py-2 overflow-hidden border-b-2 border-[#09090B]">
        <div class="animate-marquee font-mono-retro text-xs font-bold tracking-wider uppercase">
            <span class="mx-4">★ JARINGAN CERDAS MULTIMEDIA 2026 WRAPPED</span>
            <span class="mx-4">•</span>
            <span class="mx-4">CREATOR: APEP</span>
            <span class="mx-4">•</span>
            <span class="mx-4">11 MODUL PRAKTIKUM</span>
            <span class="mx-4">•</span>
            <span class="mx-4">VISION AI + WEBAMP + GAMES + CLOUD CRUD</span>
            <span class="mx-4">•</span>
            <span class="mx-4">★ JARINGAN CERDAS MULTIMEDIA 2026 WRAPPED</span>
            <span class="mx-4">•</span>
            <span class="mx-4">CREATOR: APEP</span>
            <span class="mx-4">•</span>
            <span class="mx-4">11 MODUL PRAKTIKUM</span>
            <span class="mx-4">•</span>
            <span class="mx-4">VISION AI + WEBAMP + GAMES + CLOUD CRUD</span>
            <span class="mx-4">•</span>
        </div>
    </div>

    <!-- Landing Page Navbar -->
    <header class="sticky top-0 z-40 bg-[#09090B]/85 backdrop-blur-lg border-b border-white/10">
        <div class="max-w-7xl mx-auto px-6 h-18 py-4 flex items-center justify-between gap-4">
            <a href="#hero" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#C8F938] via-[#A855F7] to-[#FF4D6D] p-[2px]">
                    <div class="w-full h-full bg-[#09090B] rounded-[14px] flex items-center justify-center font-syne font-extrabold text-sm text-white">
                        26
                    </div>
                </div>
                <div>
                    <span class="font-syne font-extrabold text-lg tracking-tight text-white block leading-none">
                        JCM<span class="text-[#C8F938]">WRAPPED</span>
                    </span>
                    <span class="font-mono-retro text-[10px] text-zinc-400 tracking-widest uppercase">APEP EDITION</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-zinc-400">
                <a href="#highlights" class="hover:text-[#C8F938] transition">Highlights</a>
                <a href="#top-tracks" class="hover:text-[#C8F938] transition">11 Top Modules</a>
                <a href="#poster" class="hover:text-[#C8F938] transition">Share Card</a>
            </nav>

            <div class="flex items-center gap-3">
                <button type="button" onclick="openStoryModal(0)"
                        class="px-4 py-2.5 rounded-full bg-white/10 hover:bg-white/20 text-white text-xs font-bold tracking-wide transition inline-flex items-center gap-2 cursor-pointer">
                    <span class="w-2 h-2 rounded-full bg-[#C8F938] animate-ping"></span>
                    <span>Play Stories</span>
                </button>
                <a href="latihan11.1/list.php"
                   class="px-5 py-2.5 rounded-full bg-[#C8F938] hover:bg-[#d8ff66] text-[#09090B] text-xs font-extrabold tracking-wide transition">
                    Final App ↗
                </a>
            </div>
        </div>
    </header>

    <!-- HERO LANDING SECTION + EMBEDDED INTERACTIVE STORY STAGE -->
    <section id="hero" class="relative max-w-7xl mx-auto px-6 pt-12 pb-20 lg:pt-20 lg:pb-28">
        <!-- Ambient Background Blobs -->
        <div class="pointer-events-none absolute -top-10 left-10 w-72 h-72 rounded-full bg-[#7C3AED]/20 blur-[120px]"></div>
        <div class="pointer-events-none absolute bottom-0 right-10 w-80 h-80 rounded-full bg-[#C8F938]/15 blur-[130px]"></div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
            <!-- Left Column: Landing Copy -->
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-white/5 border border-white/15">
                    <span class="text-xs font-bold uppercase tracking-widest text-[#C8F938]">Semester 7 Recap</span>
                    <span class="text-zinc-600">•</span>
                    <span class="font-mono-retro text-xs text-zinc-300">Jaringan Cerdas Multimedia</span>
                </div>

                <h1 class="font-syne font-extrabold text-5xl sm:text-6xl lg:text-[72px] leading-[0.96] tracking-tight text-white">
                    Satu Semester <br>
                    Penuh Kode, <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#C8F938] via-[#A855F7] to-[#FF4D6D]">
                        Di-Wrapped.
                    </span>
                </h1>

                <p class="text-lg sm:text-xl text-zinc-300 max-w-xl leading-relaxed font-normal">
                    Dari baris PHP pertama, deteksi objek <strong class="text-white">Vision AI</strong>, alunan lagu <strong class="text-white">LANY</strong> di Webamp, hingga sistem manajemen aset multimedia cloud milik <span class="underline decoration-[#C8F938] decoration-2 underline-offset-4 text-white font-semibold">Apep</span>.
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <button type="button" onclick="openStoryModal(0)"
                            class="px-7 py-4 rounded-full bg-[#C8F938] hover:bg-[#d8ff66] text-[#09090B] font-extrabold text-sm tracking-wide transition inline-flex items-center gap-3 shadow-[0_0_30px_rgba(200,249,56,0.3)] cursor-pointer">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        <span>Putar Wrapped Stories</span>
                    </button>

                    <a href="#top-tracks"
                       class="px-7 py-4 rounded-full bg-[#141418] hover:bg-white/10 border border-white/15 text-white font-bold text-sm transition">
                        Jelajahi 11 Modul ↓
                    </a>
                </div>

                <!-- Quick Social Proof / Mini Metrics -->
                <div class="grid grid-cols-3 gap-4 pt-6 border-t border-white/10 max-w-lg">
                    <div>
                        <span class="font-syne font-extrabold text-3xl text-[#C8F938] block">11</span>
                        <span class="font-mono-retro text-xs text-zinc-400">Modul Tuntas</span>
                    </div>
                    <div>
                        <span class="font-syne font-extrabold text-3xl text-[#A855F7] block">05</span>
                        <span class="font-mono-retro text-xs text-zinc-400">AI & Web Games</span>
                    </div>
                    <div>
                        <span class="font-syne font-extrabold text-3xl text-[#FF4D6D] block">100%</span>
                        <span class="font-mono-retro text-xs text-zinc-400">Live di Cloud</span>
                    </div>
                </div>
            </div>

            <!-- Right Column: Interactive Spotify-Style Wrapped Story Phone Card -->
            <div class="lg:col-span-5 flex justify-center">
                <div class="relative w-full max-w-[370px] rounded-[32px] p-3 bg-[#141418] border-2 border-white/15 shadow-2xl">
                    <!-- Story Card Screen -->
                    <div id="inline-story-card" class="relative h-[530px] rounded-[24px] overflow-hidden p-6 flex flex-col justify-between story-mesh-1 transition-all duration-500">
                        <!-- Top Story Segmented Progress Bars -->
                        <div>
                            <div class="grid grid-cols-6 gap-1.5 mb-4" id="inline-progress-bars">
                                <div class="h-1 rounded-full bg-white/30 overflow-hidden"><div class="h-full bg-white w-full"></div></div>
                                <div class="h-1 rounded-full bg-white/30 overflow-hidden"><div class="h-full bg-white w-0"></div></div>
                                <div class="h-1 rounded-full bg-white/30 overflow-hidden"><div class="h-full bg-white w-0"></div></div>
                                <div class="h-1 rounded-full bg-white/30 overflow-hidden"><div class="h-full bg-white w-0"></div></div>
                                <div class="h-1 rounded-full bg-white/30 overflow-hidden"><div class="h-full bg-white w-0"></div></div>
                                <div class="h-1 rounded-full bg-white/30 overflow-hidden"><div class="h-full bg-white w-0"></div></div>
                            </div>

                            <div class="flex items-center justify-between">
                                <span class="font-mono-retro text-[11px] font-bold uppercase tracking-widest px-3 py-1 rounded-full bg-black/40 backdrop-blur-md text-white">
                                    JCM WRAPPED • 2026
                                </span>
                                <button type="button" onclick="openStoryModal(currentInlineSlide)"
                                        class="w-8 h-8 rounded-full bg-black/40 hover:bg-black/70 text-white flex items-center justify-center text-xs cursor-pointer" title="Layar Penuh">
                                    ⤢
                                </button>
                            </div>
                        </div>

                        <!-- Dynamic Inline Story Content -->
                        <div id="inline-story-body" class="my-auto py-4">
                            <span class="font-mono-retro text-xs uppercase tracking-widest text-[#C8F938] block mb-2">SLIDE 01 / 06</span>
                            <h2 class="font-syne font-extrabold text-4xl leading-tight text-white mb-4">
                                11 Modul.<br>1 Semester.<br>Zero Skip.
                            </h2>
                            <p class="text-sm text-zinc-200 leading-relaxed">
                                Perjalanan praktikum Jaringan Cerdas Multimedia Apep dari dasar PHP hingga aplikasi cloud penuh.
                            </p>
                        </div>

                        <!-- Bottom Navigation Tap Controls -->
                        <div class="flex items-center justify-between pt-4 border-t border-white/15">
                            <button type="button" onclick="prevInlineSlide()"
                                    class="px-4 py-2 rounded-full bg-black/45 hover:bg-black/75 text-white font-mono-retro text-xs font-bold cursor-pointer">
                                ← Prev
                            </button>
                            <span id="inline-slide-indicator" class="font-mono-retro text-xs text-white/80">1 / 6</span>
                            <button type="button" onclick="nextInlineSlide()"
                                    class="px-4 py-2 rounded-full bg-white text-black hover:bg-[#C8F938] font-mono-retro text-xs font-bold cursor-pointer">
                                Next →
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 01: BENTO HIGHLIGHTS (SPOTIFY / YOUTUBE RECAP STYLE) -->
    <section id="highlights" class="max-w-7xl mx-auto px-6 py-20 border-t border-white/10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
            <div>
                <span class="font-mono-retro text-xs font-bold uppercase tracking-widest text-[#C8F938] block mb-2">
                    01 // YOUR SEMESTER IN BENTO
                </span>
                <h2 class="font-syne font-extrabold text-3xl sm:text-5xl text-white tracking-tight">
                    Momen Paling Ikonik.
                </h2>
            </div>
            <p class="text-zinc-400 text-sm sm:text-base max-w-md">
                Sorotan angka, genre eksperimen, dan lagu pengiring selama mengerjakan seluruh rangkaian tugas praktikum.
            </p>
        </div>

        <!-- Asymmetric Color-Blocked Bento Grid -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
            <!-- Card 1: Acid Lime Big Stat (5 cols) -->
            <div class="md:col-span-5 rounded-[28px] bg-[#C8F938] text-[#09090B] p-8 flex flex-col justify-between min-h-[280px]">
                <div class="flex items-center justify-between">
                    <span class="font-mono-retro text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-[#09090B] text-[#C8F938]">
                        TOP ARCHETYPE
                    </span>
                    <span class="font-syne font-extrabold text-2xl">#01</span>
                </div>
                <div class="my-6">
                    <h3 class="font-syne font-extrabold text-4xl sm:text-5xl leading-none tracking-tight mb-3">
                        Creative AI &<br>Game Builder
                    </h3>
                    <p class="text-sm font-semibold text-[#09090B]/80">
                        Kamu paling bersinar saat menggabungkan logika interaktif—mulai dari Vision AI TensorFlow, Catur, TTS, sampai Tetris klasik.
                    </p>
                </div>
                <a href="latihan5.1/index.php" class="inline-flex items-center gap-2 font-mono-retro text-xs font-bold uppercase underline underline-offset-4">
                    Coba Vision AI (Latihan 5.1) →
                </a>
            </div>

            <!-- Card 2: Hyper Violet Soundtrack Card (7 cols) -->
            <div class="md:col-span-7 rounded-[28px] bg-gradient-to-br from-[#7C3AED] to-[#3B0764] text-white p-8 flex flex-col justify-between min-h-[280px] border border-white/15">
                <div class="flex items-center justify-between gap-4">
                    <span class="font-mono-retro text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-black/30 text-[#C8F938]">
                        ON REPEAT • LATIHAN 7.1
                    </span>
                    <!-- Animated Equalizer -->
                    <div class="flex items-end gap-1 h-7">
                        <span class="eq-bar bg-[#C8F938]"></span>
                        <span class="eq-bar bg-white"></span>
                        <span class="eq-bar bg-[#C8F938]"></span>
                        <span class="eq-bar bg-white"></span>
                        <span class="eq-bar bg-[#C8F938]"></span>
                    </div>
                </div>

                <div class="my-6">
                    <span class="font-mono-retro text-xs text-purple-200 block mb-1">SOUNDTRACK PRAKTIKUM</span>
                    <h3 class="font-syne font-extrabold text-3xl sm:text-5xl tracking-tight mb-2">
                        LANY — XXL & you
                    </h3>
                    <p class="text-sm sm:text-base text-purple-100/90 max-w-lg">
                        Diputar langsung lewat pemutar musik klasik <strong class="text-white">Webamp</strong> buatanmu di modul Latihan 7.1.
                    </p>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-white/15">
                    <span class="font-mono-retro text-xs text-purple-200">FORMAT: MP3 • WEBAMP SKIN</span>
                    <a href="latihan7.1/webamp.html"
                       class="px-5 py-2.5 rounded-full bg-white text-[#09090B] hover:bg-[#C8F938] font-extrabold text-xs transition">
                        Putar di Webamp ▶
                    </a>
                </div>
            </div>

            <!-- Card 3: Coral Punch Cloud Milestone (7 cols) -->
            <div class="md:col-span-7 rounded-[28px] bg-[#FF4D6D] text-[#09090B] p-8 flex flex-col justify-between min-h-[260px]">
                <div class="flex items-center justify-between">
                    <span class="font-mono-retro text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-[#09090B] text-white">
                        FINAL BOSS • LATIHAN 11.1
                    </span>
                    <span class="font-mono-retro text-xs font-bold">CLOUD READY</span>
                </div>

                <div class="my-5">
                    <h3 class="font-syne font-extrabold text-3xl sm:text-4xl leading-tight tracking-tight mb-2">
                        Pustaka Multimedia Cloud
                    </h3>
                    <p class="text-sm sm:text-base font-semibold text-[#09090B]/85 max-w-xl">
                        Evolusi terbesar semester ini: dari file lokal XAMPP menjadi sistem CRUD lengkap yang terhubung ke PostgreSQL dan Supabase Storage.
                    </p>
                </div>

                <div>
                    <a href="latihan11.1/list.php"
                       class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#09090B] text-white hover:bg-zinc-800 font-bold text-xs transition">
                        Buka Pustaka Multimedia →
                    </a>
                </div>
            </div>

            <!-- Card 4: Dark Obsidian Tech Stack (5 cols) -->
            <div class="md:col-span-5 rounded-[28px] bg-[#141418] border border-white/15 p-8 flex flex-col justify-between min-h-[260px]">
                <div>
                    <span class="font-mono-retro text-xs font-bold uppercase tracking-wider text-zinc-400 block mb-3">
                        ARSENAL TEKNOLOGI
                    </span>
                    <h3 class="font-syne font-extrabold text-2xl sm:text-3xl text-white mb-4">
                        6 Bahasa & Pustaka
                    </h3>
                </div>

                <div class="flex flex-wrap gap-2">
                    <span class="px-3.5 py-2 rounded-full bg-[#C8F938]/15 border border-[#C8F938]/40 text-[#C8F938] font-mono-retro text-xs font-bold">PHP 8.2</span>
                    <span class="px-3.5 py-2 rounded-full bg-purple-500/15 border border-purple-500/40 text-purple-300 font-mono-retro text-xs font-bold">TensorFlow.js</span>
                    <span class="px-3.5 py-2 rounded-full bg-rose-500/15 border border-rose-500/40 text-rose-300 font-mono-retro text-xs font-bold">PostgreSQL</span>
                    <span class="px-3.5 py-2 rounded-full bg-white/10 text-white font-mono-retro text-xs font-bold">HTML5 Canvas</span>
                    <span class="px-3.5 py-2 rounded-full bg-white/10 text-white font-mono-retro text-xs font-bold">Tailwind CSS</span>
                    <span class="px-3.5 py-2 rounded-full bg-white/10 text-white font-mono-retro text-xs font-bold">Supabase</span>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 02: WRAPPED TOP TRACKS (ALL 11 MODULES EXPLORER) -->
    <section id="top-tracks" class="max-w-7xl mx-auto px-6 py-20 border-t border-white/10">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
            <div>
                <span class="font-mono-retro text-xs font-bold uppercase tracking-widest text-[#C8F938] block mb-2">
                    02 // YOUR TOP 11 TRACKS
                </span>
                <h2 class="font-syne font-extrabold text-3xl sm:text-5xl text-white tracking-tight">
                    Playlist Seluruh Modul.
                </h2>
            </div>

            <!-- Filter Pills -->
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" data-filter="all"
                        class="track-pill active px-4 py-2 rounded-full border border-white/15 bg-[#141418] text-xs font-bold transition cursor-pointer">
                    Semua (11)
                </button>
                <button type="button" data-filter="babak-1"
                        class="track-pill px-4 py-2 rounded-full border border-white/15 bg-[#141418] text-zinc-300 hover:text-white text-xs font-bold transition cursor-pointer">
                    01. Fondasi Web
                </button>
                <button type="button" data-filter="babak-2"
                        class="track-pill px-4 py-2 rounded-full border border-white/15 bg-[#141418] text-zinc-300 hover:text-white text-xs font-bold transition cursor-pointer">
                    02. Multimedia & AI
                </button>
                <button type="button" data-filter="babak-3"
                        class="track-pill px-4 py-2 rounded-full border border-white/15 bg-[#141418] text-zinc-300 hover:text-white text-xs font-bold transition cursor-pointer">
                    03. Arcade & Cloud
                </button>
            </div>
        </div>

        <!-- Tracklist Style Rows -->
        <div class="space-y-3" id="tracklist-container">
            <?php foreach ($modules as $mod): ?>
                <div class="track-row group rounded-2xl bg-[#141418] hover:bg-[#1C1C22] border border-white/10 hover:border-[#C8F938]/60 p-4 sm:p-5 transition flex flex-col md:flex-row md:items-center justify-between gap-4"
                     data-chapter="<?php echo $mod['chapter']; ?>">
                    <div class="flex items-start sm:items-center gap-4 sm:gap-6">
                        <!-- Track Number Badge -->
                        <div class="w-12 h-12 shrink-0 rounded-xl flex items-center justify-center font-syne font-extrabold text-lg text-[#09090B]"
                             style="background-color: <?php echo $mod['accent']; ?>;">
                            <?php echo $mod['num']; ?>
                        </div>

                        <div>
                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                <span class="font-mono-retro text-[11px] text-zinc-400 uppercase">
                                    <?php echo $mod['chapter_label']; ?>
                                </span>
                                <?php if ($mod['featured']): ?>
                                    <span class="font-mono-retro text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#C8F938]/15 text-[#C8F938]">
                                        ★ HIGHLIGHT
                                    </span>
                                <?php endif; ?>
                            </div>

                            <h3 class="font-syne font-bold text-lg sm:text-xl text-white group-hover:text-[#C8F938] transition">
                                <?php echo $mod['title']; ?>
                            </h3>

                            <p class="text-sm text-zinc-400 mt-0.5 max-w-2xl">
                                <?php echo $mod['subtitle']; ?>
                            </p>
                        </div>
                    </div>

                    <!-- Right Controls -->
                    <div class="flex items-center justify-between md:justify-end gap-3 pl-16 md:pl-0">
                        <span class="font-mono-retro text-xs px-3 py-1.5 rounded-full bg-black/50 border border-white/10 text-zinc-300">
                            <?php echo $mod['stack']; ?>
                        </span>

                        <?php if (!empty($mod['extra_url'])): ?>
                            <a href="<?php echo $mod['extra_url']; ?>"
                               class="px-3.5 py-2.5 rounded-full bg-white/10 hover:bg-white/20 text-white font-mono-retro text-xs font-bold transition"
                               title="<?php echo $mod['extra_label']; ?>">
                                <?php echo $mod['extra_label']; ?>
                            </a>
                        <?php endif; ?>

                        <a href="<?php echo $mod['url']; ?>"
                           class="px-5 py-2.5 rounded-full bg-white group-hover:bg-[#C8F938] text-[#09090B] font-extrabold text-xs tracking-wide transition inline-flex items-center gap-1.5">
                            <span>Buka</span>
                            <span>↗</span>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- SECTION 03: COLLECTIBLE WRAPPED POSTER CARD -->
    <section id="poster" class="max-w-7xl mx-auto px-6 py-24 border-t border-white/10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-6 space-y-6">
                <span class="font-mono-retro text-xs font-bold uppercase tracking-widest text-[#C8F938] block">
                    03 // OFFICIAL RECAP POSTER
                </span>
                <h2 class="font-syne font-extrabold text-4xl sm:text-5xl text-white leading-tight">
                    Kartu Wrapped Siap Dibagikan.
                </h2>
                <p class="text-zinc-300 text-base sm:text-lg leading-relaxed">
                    Pilih palet warna kartu rekap khas Spotify Wrapped untuk menyimpan rangkuman perjalanan praktikum Jaringan Cerdas Multimedia semester ini.
                </p>

                <!-- Theme Switcher Buttons -->
                <div class="space-y-3">
                    <span class="font-mono-retro text-xs text-zinc-400 uppercase block">Pilih Tema Kartu:</span>
                    <div class="flex flex-wrap gap-3">
                        <button type="button" onclick="setPosterTheme('lime')"
                                class="px-4 py-2.5 rounded-full bg-[#C8F938] text-[#09090B] font-extrabold text-xs cursor-pointer">
                            Acid Lime
                        </button>
                        <button type="button" onclick="setPosterTheme('violet')"
                                class="px-4 py-2.5 rounded-full bg-[#7C3AED] text-white font-extrabold text-xs cursor-pointer">
                            Hyper Violet
                        </button>
                        <button type="button" onclick="setPosterTheme('coral')"
                                class="px-4 py-2.5 rounded-full bg-[#FF4D6D] text-[#09090B] font-extrabold text-xs cursor-pointer">
                            Coral Punch
                        </button>
                    </div>
                </div>

                <div class="pt-2 flex flex-wrap gap-3">
                    <button type="button" id="copy-wrapped-btn"
                            class="px-6 py-3.5 rounded-full bg-white text-[#09090B] hover:bg-[#C8F938] font-extrabold text-xs uppercase tracking-wider transition cursor-pointer">
                        Salin Link Wrapped
                    </button>
                    <button type="button" onclick="openStoryModal(5)"
                            class="px-6 py-3.5 rounded-full bg-[#141418] border border-white/15 text-white hover:border-[#C8F938] font-bold text-xs uppercase tracking-wider transition cursor-pointer">
                        Lihat di Story Mode
                    </button>
                </div>
            </div>

            <!-- Collectible Wrapped Poster Card -->
            <div class="lg:col-span-6 flex justify-center">
                <div id="wrapped-poster"
                     class="w-full max-w-[420px] rounded-[32px] p-8 bg-[#C8F938] text-[#09090B] wrapped-card-shadow transition-colors duration-300">
                    <div class="flex items-center justify-between pb-6 border-b-2 border-current/20">
                        <span class="font-syne font-extrabold text-xl tracking-tight">JCM WRAPPED</span>
                        <span class="font-mono-retro text-xs font-bold px-3 py-1 rounded-full bg-[#09090B] text-white">
                            2026
                        </span>
                    </div>

                    <div class="py-6 border-b-2 border-current/20">
                        <span class="font-mono-retro text-xs font-bold uppercase opacity-75 block mb-1">CREATOR</span>
                        <h3 class="font-syne font-extrabold text-4xl tracking-tight">APEP</h3>
                        <p class="font-mono-retro text-xs font-bold mt-1 opacity-80">JARINGAN CERDAS MULTIMEDIA</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4 py-6 border-b-2 border-current/20">
                        <div>
                            <span class="font-mono-retro text-[11px] font-bold uppercase opacity-75 block">TOP MODULES</span>
                            <ol class="font-bold text-sm mt-2 space-y-1">
                                <li>1. Pustaka Cloud (11.1)</li>
                                <li>2. Vision AI Hunt (5.1)</li>
                                <li>3. Webamp LANY (7.1)</li>
                                <li>4. Tetris Klasik (10.1)</li>
                                <li>5. Catur & TTS (6.1/9.1)</li>
                            </ol>
                        </div>
                        <div class="flex flex-col justify-between">
                            <div>
                                <span class="font-mono-retro text-[11px] font-bold uppercase opacity-75 block">TOTAL MODUL</span>
                                <span class="font-syne font-extrabold text-4xl block mt-1">11</span>
                            </div>
                            <div>
                                <span class="font-mono-retro text-[11px] font-bold uppercase opacity-75 block">TOP VIBE</span>
                                <span class="font-extrabold text-base block mt-0.5">AI & Arcade</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-5 flex items-center justify-between font-mono-retro text-xs font-bold">
                        <span>jacem-wrapped.vercel.app</span>
                        <span>★ VERIFIED</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-white/10 py-10">
        <div class="max-w-7xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-zinc-400 font-mono-retro">
            <span>JCM WRAPPED 2026 — APEP</span>
            <span>BUILT WITH PHP 8, TAILWIND & SUPABASE</span>
        </div>
    </footer>

    <!-- FULLSCREEN SPOTIFY-STYLE WRAPPED STORY MODAL -->
    <div id="story-modal" class="fixed inset-0 z-50 hidden bg-black/90 backdrop-blur-xl items-center justify-center p-4">
        <div class="relative w-full max-w-[420px] h-[86vh] max-h-[720px] rounded-[32px] overflow-hidden border-2 border-white/20 shadow-2xl flex flex-col justify-between p-6 story-mesh-1"
             id="modal-story-surface">
            <!-- Top Progress Bars & Close -->
            <div class="relative z-20">
                <div class="grid grid-cols-6 gap-1.5 mb-4" id="modal-progress-bars"></div>
                <div class="flex items-center justify-between">
                    <span class="font-mono-retro text-xs font-bold uppercase tracking-widest px-3 py-1 rounded-full bg-black/40 text-white">
                        APEP • JCM WRAPPED
                    </span>
                    <button type="button" onclick="closeStoryModal()"
                            class="w-9 h-9 rounded-full bg-black/50 hover:bg-black text-white font-bold text-sm flex items-center justify-center cursor-pointer">
                        ✕
                    </button>
                </div>
            </div>

            <!-- Tap Zones (Left / Right) -->
            <div onclick="prevModalSlide()" class="absolute inset-y-20 left-0 w-1/3 z-10 cursor-pointer" title="Sebelumnya"></div>
            <div onclick="nextModalSlide()" class="absolute inset-y-20 right-0 w-2/3 z-10 cursor-pointer" title="Berikutnya"></div>

            <!-- Modal Story Slide Content -->
            <div id="modal-story-content" class="relative z-0 my-auto py-6"></div>

            <!-- Bottom Modal Controls -->
            <div class="relative z-20 flex items-center justify-between pt-4 border-t border-white/20">
                <button type="button" onclick="prevModalSlide()"
                        class="px-4 py-2 rounded-full bg-black/50 hover:bg-black text-white font-mono-retro text-xs font-bold cursor-pointer">
                    ← Back
                </button>
                <span id="modal-slide-counter" class="font-mono-retro text-xs font-bold text-white">1 / 6</span>
                <button type="button" onclick="nextModalSlide()"
                        class="px-5 py-2 rounded-full bg-white text-black hover:bg-[#C8F938] font-mono-retro text-xs font-bold cursor-pointer">
                    Next →
                </button>
            </div>
        </div>
    </div>

    <script>
        // Data 6 Slide ala Spotify / YouTube Wrapped
        const wrappedSlides = [
            {
                mesh: 'story-mesh-1',
                kicker: 'SLIDE 01 / 06 • THE OPENER',
                title: '11 Modul.<br>1 Semester.<br>Zero Skip.',
                desc: 'Dari skrip PHP pertama di Latihan 1.1 hingga deployment cloud di Latihan 11.1, semua tuntas dikerjakan oleh Apep.',
                badge: 'JCM 2026 RECAP'
            },
            {
                mesh: 'story-mesh-2',
                kicker: 'SLIDE 02 / 06 • TOP GENRE',
                title: 'Creative AI &<br>Web Games.',
                desc: 'Kamu mengubah browser menjadi arena interaktif: deteksi objek real-time dengan TensorFlow.js MobileNet di Vision AI (Latihan 5.1).',
                badge: 'AI + INTERACTIVE'
            },
            {
                mesh: 'story-mesh-3',
                kicker: 'SLIDE 03 / 06 • SOUNDTRACK',
                title: 'LANY — XXL<br>& you.',
                desc: 'Dua lagu andalan yang menemani sesi ngoding, terpasang langsung di pemutar Webamp klasik pada Latihan 7.1.',
                badge: 'ON REPEAT'
            },
            {
                mesh: 'story-mesh-5',
                kicker: 'SLIDE 04 / 06 • ARCADE ERA',
                title: 'Catur, TTS,<br>& Tetris.',
                desc: 'Tiga permainan klasik (Latihan 6.1, 9.1, dan 10.1) membuktikan eksplorasi logika JavaScript dan HTML5 Canvas yang solid.',
                badge: '3 PLAYABLE GAMES'
            },
            {
                mesh: 'story-mesh-4',
                kicker: 'SLIDE 05 / 06 • CROWN PROJECT',
                title: 'Pustaka<br>Multimedia<br>Cloud.',
                desc: 'Latihan 11.1 menjadi proyek puncak dengan arsitektur CRUD PHP 8, PostgreSQL, dan Supabase Storage.',
                badge: 'FINAL MILESTONE'
            },
            {
                mesh: 'story-mesh-6',
                kicker: 'SLIDE 06 / 06 • WRAPPED COMPLETE',
                title: 'Siap Eksplor<br>Semua Karya?',
                desc: 'Pilih modul mana pun di halaman landing page atau langsung uji aplikasi CRUD utama di Latihan 11.1.',
                badge: 'APEP • 2026'
            }
        ];

        // 1. Inline Story Card Logic
        let currentInlineSlide = 0;

        function renderInlineSlide() {
            const slide = wrappedSlides[currentInlineSlide];
            const card = document.getElementById('inline-story-card');
            const body = document.getElementById('inline-story-body');
            const indicator = document.getElementById('inline-slide-indicator');
            const bars = document.getElementById('inline-progress-bars').children;

            card.className = `relative h-[530px] rounded-[24px] overflow-hidden p-6 flex flex-col justify-between transition-all duration-500 ${slide.mesh}`;

            for (let i = 0; i < bars.length; i++) {
                const fill = bars[i].firstElementChild;
                fill.style.width = i <= currentInlineSlide ? '100%' : '0%';
            }

            const textColor = slide.mesh === 'story-mesh-4' ? 'text-[#09090B]' : 'text-white';
            const descColor = slide.mesh === 'story-mesh-4' ? 'text-[#09090B]/85' : 'text-zinc-200';

            body.innerHTML = `
                <span class="font-mono-retro text-[11px] font-bold uppercase tracking-widest px-2.5 py-1 rounded-md bg-black/35 text-[#C8F938] inline-block mb-3">
                    ${slide.badge}
                </span>
                <h2 class="font-syne font-extrabold text-4xl leading-tight ${textColor} mb-3">
                    ${slide.title}
                </h2>
                <p class="text-sm ${descColor} leading-relaxed">
                    ${slide.desc}
                </p>
            `;
            indicator.textContent = `${currentInlineSlide + 1} / ${wrappedSlides.length}`;
        }

        function nextInlineSlide() {
            currentInlineSlide = (currentInlineSlide + 1) % wrappedSlides.length;
            renderInlineSlide();
        }

        function prevInlineSlide() {
            currentInlineSlide = (currentInlineSlide - 1 + wrappedSlides.length) % wrappedSlides.length;
            renderInlineSlide();
        }

        // 2. Fullscreen Story Modal Logic
        let currentModalSlide = 0;
        let modalTimer = null;

        function openStoryModal(startIndex = 0) {
            currentModalSlide = startIndex;
            const modal = document.getElementById('story-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            renderModalSlide();
            startModalAutoPlay();
        }

        function closeStoryModal() {
            const modal = document.getElementById('story-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            clearInterval(modalTimer);
        }

        function startModalAutoPlay() {
            clearInterval(modalTimer);
            modalTimer = setInterval(() => {
                if (currentModalSlide < wrappedSlides.length - 1) {
                    currentModalSlide++;
                    renderModalSlide();
                } else {
                    clearInterval(modalTimer);
                }
            }, 4500);
        }

        function renderModalSlide() {
            const slide = wrappedSlides[currentModalSlide];
            const surface = document.getElementById('modal-story-surface');
            const content = document.getElementById('modal-story-content');
            const counter = document.getElementById('modal-slide-counter');
            const progressWrap = document.getElementById('modal-progress-bars');

            surface.className = `relative w-full max-w-[420px] h-[86vh] max-h-[720px] rounded-[32px] overflow-hidden border-2 border-white/20 shadow-2xl flex flex-col justify-between p-6 transition-all duration-500 ${slide.mesh}`;

            progressWrap.innerHTML = wrappedSlides.map((_, idx) => `
                <div class="h-1.5 rounded-full bg-white/30 overflow-hidden">
                    <div class="h-full bg-white transition-all duration-300" style="width: ${idx <= currentModalSlide ? '100%' : '0%'}"></div>
                </div>
            `).join('');

            const textColor = slide.mesh === 'story-mesh-4' ? 'text-[#09090B]' : 'text-white';
            const descColor = slide.mesh === 'story-mesh-4' ? 'text-[#09090B]/90' : 'text-zinc-100';

            content.innerHTML = `
                <span class="font-mono-retro text-xs font-bold uppercase tracking-widest px-3 py-1 rounded-full bg-black/45 text-[#C8F938] inline-block mb-4">
                    ${slide.kicker}
                </span>
                <h2 class="font-syne font-extrabold text-5xl leading-[1.02] ${textColor} mb-5">
                    ${slide.title}
                </h2>
                <p class="text-base ${descColor} leading-relaxed">
                    ${slide.desc}
                </p>
                ${currentModalSlide === wrappedSlides.length - 1 ? `
                    <div class="mt-6">
                        <a href="latihan11.1/list.php" class="inline-block px-6 py-3.5 rounded-full bg-[#C8F938] text-[#09090B] font-extrabold text-xs uppercase tracking-wider">
                            Buka Latihan 11.1 Sekarang ↗
                        </a>
                    </div>
                ` : ''}
            `;
            counter.textContent = `${currentModalSlide + 1} / ${wrappedSlides.length}`;
        }

        function nextModalSlide() {
            if (currentModalSlide < wrappedSlides.length - 1) {
                currentModalSlide++;
                renderModalSlide();
                startModalAutoPlay();
            } else {
                closeStoryModal();
            }
        }

        function prevModalSlide() {
            if (currentModalSlide > 0) {
                currentModalSlide--;
                renderModalSlide();
                startModalAutoPlay();
            }
        }

        document.addEventListener('keydown', (e) => {
            const modal = document.getElementById('story-modal');
            if (!modal.classList.contains('hidden')) {
                if (e.key === 'ArrowRight') nextModalSlide();
                if (e.key === 'ArrowLeft') prevModalSlide();
                if (e.key === 'Escape') closeStoryModal();
            }
        });

        // 3. Tracklist Filter Pills
        const trackPills = document.querySelectorAll('.track-pill');
        const trackRows = document.querySelectorAll('.track-row');

        trackPills.forEach(pill => {
            pill.addEventListener('click', () => {
                trackPills.forEach(p => {
                    p.classList.remove('active');
                    p.classList.add('text-zinc-300');
                });
                pill.classList.add('active');
                pill.classList.remove('text-zinc-300');

                const filter = pill.dataset.filter;
                trackRows.forEach(row => {
                    row.style.display = (filter === 'all' || row.dataset.chapter === filter) ? 'flex' : 'none';
                });
            });
        });

        // 4. Collectible Poster Theme Switcher
        function setPosterTheme(theme) {
            const poster = document.getElementById('wrapped-poster');
            poster.classList.remove('bg-[#C8F938]', 'bg-[#7C3AED]', 'bg-[#FF4D6D]', 'text-[#09090B]', 'text-white');

            if (theme === 'lime') {
                poster.classList.add('bg-[#C8F938]', 'text-[#09090B]');
            } else if (theme === 'violet') {
                poster.classList.add('bg-[#7C3AED]', 'text-white');
            } else if (theme === 'coral') {
                poster.classList.add('bg-[#FF4D6D]', 'text-[#09090B]');
            }
        }

        // 5. Copy Link Wrapped
        const copyWrappedBtn = document.getElementById('copy-wrapped-btn');
        if (copyWrappedBtn) {
            copyWrappedBtn.addEventListener('click', () => {
                navigator.clipboard.writeText(window.location.origin).then(() => {
                    const orig = copyWrappedBtn.textContent;
                    copyWrappedBtn.textContent = 'LINK TERSALIN ✓';
                    setTimeout(() => { copyWrappedBtn.textContent = orig; }, 2000);
                });
            });
        }

        // Init first inline slide
        renderInlineSlide();
    </script>
</body>
</html>
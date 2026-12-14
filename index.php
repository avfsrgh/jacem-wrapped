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
        'accent' => '#A3C9A8',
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
        'accent' => '#A3C9A8',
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
        'accent' => '#A3C9A8',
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
        'accent' => '#A3C9A8',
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
        'accent' => '#B8B0E8',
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
        'accent' => '#B8B0E8',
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
        'accent' => '#B8B0E8',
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
        'accent' => '#B8B0E8',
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
        'accent' => '#E2A387',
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
        'accent' => '#E2A387',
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
        'accent' => '#E2A387',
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
            --bg-canvas: #111215;
            --surface-card: #1A1C22;
            --surface-hover: #22252E;
            --sage: #A3C9A8;
            --lavender: #B8B0E8;
            --terracotta: #E2A387;
            --ink-dark: #131514;
            --text-main: #F3F4F6;
            --text-muted: #A1A6B3;
        }
        body {
            background-color: var(--bg-canvas);
            color: var(--text-main);
            font-family: 'Plus Jakarta Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }
        .font-syne { font-family: 'Syne', sans-serif; }
        .font-jakarta { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-mono-retro { font-family: 'Space Mono', monospace; }

        /* Soft Kinetic Marquee */
        @keyframes marquee {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            display: flex;
            width: max-content;
            animation: marquee 28s linear infinite;
        }
        .animate-marquee:hover {
            animation-play-state: paused;
        }

        /* Low-Glare Atmospheric Story Gradients */
        .story-mesh-1 {
            background: radial-gradient(circle at 18% 18%, rgba(163, 201, 168, 0.24) 0%, rgba(35, 52, 42, 0.7) 48%, #16181D 96%);
        }
        .story-mesh-2 {
            background: radial-gradient(circle at 82% 18%, rgba(184, 176, 232, 0.26) 0%, rgba(44, 38, 68, 0.72) 50%, #16181D 96%);
        }
        .story-mesh-3 {
            background: radial-gradient(circle at 22% 80%, rgba(226, 163, 135, 0.25) 0%, rgba(58, 39, 34, 0.72) 50%, #16181D 96%);
        }
        .story-mesh-4 {
            background: linear-gradient(145deg, #24332B 0%, #27233A 50%, #342521 100%);
        }
        .story-mesh-5 {
            background: radial-gradient(circle at 50% 22%, rgba(147, 197, 253, 0.2) 0%, rgba(30, 44, 62, 0.72) 50%, #16181D 96%);
        }
        .story-mesh-6 {
            background: linear-gradient(160deg, #1E2128 0%, #14161B 100%);
        }

        /* Soft Audio Equalizer Bars */
        @keyframes eqBounce {
            0%, 100% { height: 8px; }
            50% { height: 26px; }
        }
        .eq-bar {
            width: 4px;
            border-radius: 999px;
            animation: eqBounce 1s ease-in-out infinite;
        }
        .eq-bar:nth-child(2) { animation-delay: 0.2s; }
        .eq-bar:nth-child(3) { animation-delay: 0.4s; }
        .eq-bar:nth-child(4) { animation-delay: 0.15s; }
        .eq-bar:nth-child(5) { animation-delay: 0.35s; }

        /* Gentle Offset Shadow for Poster Card */
        .wrapped-card-shadow {
            box-shadow: 8px 8px 0px rgba(255, 255, 255, 0.08);
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease, background-color 0.3s ease;
        }
        .wrapped-card-shadow:hover {
            transform: translate(-3px, -3px);
            box-shadow: 11px 11px 0px rgba(163, 201, 168, 0.45);
        }

        .track-pill.active {
            background-color: var(--sage);
            color: var(--ink-dark);
            border-color: var(--sage);
        }
    </style>
</head>
<body class="selection:bg-[#A3C9A8] selection:text-[#131514]">

    <!-- Top Kinetic Marquee Strip (Muted Sage) -->
    <div class="bg-[#A3C9A8] text-[#131514] py-2 overflow-hidden border-b border-black/15">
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
    <header class="sticky top-0 z-40 bg-[#111215]/90 backdrop-blur-lg border-b border-white/10">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between gap-4">
            <a href="#hero" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-[#A3C9A8] via-[#B8B0E8] to-[#E2A387] p-[2px]">
                    <div class="w-full h-full bg-[#111215] rounded-[14px] flex items-center justify-center font-syne font-extrabold text-sm text-[#F3F4F6]">
                        26
                    </div>
                </div>
                <div>
                    <span class="font-syne font-extrabold text-lg tracking-tight text-[#F3F4F6] block leading-none">
                        JCM<span class="text-[#A3C9A8]">WRAPPED</span>
                    </span>
                    <span class="font-mono-retro text-[10px] text-[#A1A6B3] tracking-widest uppercase">APEP EDITION</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-[#A1A6B3]">
                <a href="#highlights" class="hover:text-[#A3C9A8] transition">Highlights</a>
                <a href="#top-tracks" class="hover:text-[#A3C9A8] transition">11 Top Modules</a>
                <a href="#poster" class="hover:text-[#A3C9A8] transition">Share Card</a>
            </nav>

            <div class="flex items-center gap-3">
                <button type="button" onclick="openStoryModal(0)"
                        class="px-4 py-2.5 rounded-full bg-white/8 hover:bg-white/15 border border-white/10 text-[#F3F4F6] text-xs font-bold tracking-wide transition inline-flex items-center gap-2 cursor-pointer">
                    <span class="w-2 h-2 rounded-full bg-[#A3C9A8]"></span>
                    <span>Play Stories</span>
                </button>
                <a href="latihan11.1/list.php"
                   class="px-5 py-2.5 rounded-full bg-[#A3C9A8] hover:bg-[#b5d6b9] text-[#131514] text-xs font-extrabold tracking-wide transition">
                    Final App ↗
                </a>
            </div>
        </div>
    </header>

    <!-- HERO LANDING SECTION + EMBEDDED INTERACTIVE STORY STAGE -->
    <section id="hero" class="relative max-w-7xl mx-auto px-6 pt-12 pb-20 lg:pt-20 lg:pb-28">
        <!-- Soft Low-Opacity Ambient Glows -->
        <div class="pointer-events-none absolute -top-10 left-10 w-80 h-80 rounded-full bg-[#B8B0E8]/10 blur-[140px]"></div>
        <div class="pointer-events-none absolute bottom-0 right-10 w-80 h-80 rounded-full bg-[#A3C9A8]/10 blur-[140px]"></div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
            <!-- Left Column: Landing Copy -->
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-[#1A1C22] border border-white/10">
                    <span class="text-xs font-bold uppercase tracking-widest text-[#A3C9A8]">Semester 7 Recap</span>
                    <span class="text-zinc-600">•</span>
                    <span class="font-mono-retro text-xs text-[#A1A6B3]">Jaringan Cerdas Multimedia</span>
                </div>

                <h1 class="font-syne font-extrabold text-5xl sm:text-6xl lg:text-[70px] leading-[0.98] tracking-tight text-[#F3F4F6]">
                    Satu Semester <br>
                    Penuh Kode, <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#A3C9A8] via-[#B8B0E8] to-[#E2A387]">
                        Di-Wrapped.
                    </span>
                </h1>

                <p class="text-lg sm:text-xl text-[#B4B8C4] max-w-xl leading-relaxed font-normal">
                    Dari baris PHP pertama, deteksi objek <strong class="text-[#F3F4F6]">Vision AI</strong>, alunan lagu <strong class="text-[#F3F4F6]">LANY</strong> di Webamp, hingga sistem manajemen aset multimedia cloud milik <span class="underline decoration-[#A3C9A8] decoration-2 underline-offset-4 text-[#F3F4F6] font-semibold">Apep</span>.
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <button type="button" onclick="openStoryModal(0)"
                            class="px-7 py-4 rounded-full bg-[#A3C9A8] hover:bg-[#b5d6b9] text-[#131514] font-extrabold text-sm tracking-wide transition inline-flex items-center gap-3 cursor-pointer">
                        <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        <span>Putar Wrapped Stories</span>
                    </button>

                    <a href="#top-tracks"
                       class="px-7 py-4 rounded-full bg-[#1A1C22] hover:bg-[#22252E] border border-white/10 text-[#F3F4F6] font-bold text-sm transition">
                        Jelajahi 11 Modul ↓
                    </a>
                </div>

                <!-- Calm Metrics Row -->
                <div class="grid grid-cols-3 gap-4 pt-6 border-t border-white/10 max-w-lg">
                    <div>
                        <span class="font-syne font-extrabold text-3xl text-[#A3C9A8] block">11</span>
                        <span class="font-mono-retro text-xs text-[#A1A6B3]">Modul Tuntas</span>
                    </div>
                    <div>
                        <span class="font-syne font-extrabold text-3xl text-[#B8B0E8] block">05</span>
                        <span class="font-mono-retro text-xs text-[#A1A6B3]">AI & Web Games</span>
                    </div>
                    <div>
                        <span class="font-syne font-extrabold text-3xl text-[#E2A387] block">100%</span>
                        <span class="font-mono-retro text-xs text-[#A1A6B3]">Live di Cloud</span>
                    </div>
                </div>
            </div>

            <!-- Right Column: Interactive Spotify-Style Wrapped Story Phone Card -->
            <div class="lg:col-span-5 flex justify-center">
                <div class="relative w-full max-w-[370px] rounded-[32px] p-3 bg-[#1A1C22] border border-white/10 shadow-2xl">
                    <!-- Story Card Screen -->
                    <div id="inline-story-card" class="relative h-[530px] rounded-[24px] overflow-hidden p-6 flex flex-col justify-between story-mesh-1 transition-all duration-500 border border-white/10">
                        <!-- Top Story Segmented Progress Bars -->
                        <div>
                            <div class="grid grid-cols-6 gap-1.5 mb-4" id="inline-progress-bars">
                                <div class="h-1 rounded-full bg-white/20 overflow-hidden"><div class="h-full bg-[#A3C9A8] w-full"></div></div>
                                <div class="h-1 rounded-full bg-white/20 overflow-hidden"><div class="h-full bg-[#A3C9A8] w-0"></div></div>
                                <div class="h-1 rounded-full bg-white/20 overflow-hidden"><div class="h-full bg-[#A3C9A8] w-0"></div></div>
                                <div class="h-1 rounded-full bg-white/20 overflow-hidden"><div class="h-full bg-[#A3C9A8] w-0"></div></div>
                                <div class="h-1 rounded-full bg-white/20 overflow-hidden"><div class="h-full bg-[#A3C9A8] w-0"></div></div>
                                <div class="h-1 rounded-full bg-white/20 overflow-hidden"><div class="h-full bg-[#A3C9A8] w-0"></div></div>
                            </div>

                            <div class="flex items-center justify-between">
                                <span class="font-mono-retro text-[11px] font-bold uppercase tracking-widest px-3 py-1 rounded-full bg-black/35 backdrop-blur-md text-[#F3F4F6]">
                                    JCM WRAPPED • 2026
                                </span>
                                <button type="button" onclick="openStoryModal(currentInlineSlide)"
                                        class="w-8 h-8 rounded-full bg-black/35 hover:bg-black/60 text-[#F3F4F6] flex items-center justify-center text-xs cursor-pointer" title="Layar Penuh">
                                    ⤢
                                </button>
                            </div>
                        </div>

                        <!-- Dynamic Inline Story Content -->
                        <div id="inline-story-body" class="my-auto py-4"></div>

                        <!-- Bottom Navigation Tap Controls -->
                        <div class="flex items-center justify-between pt-4 border-t border-white/10">
                            <button type="button" onclick="prevInlineSlide()"
                                    class="px-4 py-2 rounded-full bg-black/35 hover:bg-black/60 text-[#F3F4F6] font-mono-retro text-xs font-bold cursor-pointer">
                                ← Prev
                            </button>
                            <span id="inline-slide-indicator" class="font-mono-retro text-xs text-[#A1A6B3]">1 / 6</span>
                            <button type="button" onclick="nextInlineSlide()"
                                    class="px-4 py-2 rounded-full bg-[#A3C9A8] text-[#131514] hover:bg-[#b5d6b9] font-mono-retro text-xs font-bold cursor-pointer">
                                Next →
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 01: BENTO HIGHLIGHTS (SOFT PASTEL & SLATE) -->
    <section id="highlights" class="max-w-7xl mx-auto px-6 py-20 border-t border-white/10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
            <div>
                <span class="font-mono-label text-xs font-bold uppercase tracking-widest text-[#A3C9A8] block mb-2">
                    01 // YOUR SEMESTER IN BENTO
                </span>
                <h2 class="font-syne font-extrabold text-3xl sm:text-5xl text-[#F3F4F6] tracking-tight">
                    Momen Paling Ikonik.
                </h2>
            </div>
            <p class="text-[#A1A6B3] text-sm sm:text-base max-w-md">
                Sorotan angka, genre eksperimen, dan lagu pengiring selama mengerjakan seluruh rangkaian tugas praktikum.
            </p>
        </div>

        <!-- Asymmetric Soft-Colored Bento Grid -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
            <!-- Card 1: Muted Sage Mist (5 cols) -->
            <div class="md:col-span-5 rounded-[28px] bg-[#A3C9A8] text-[#131514] p-8 flex flex-col justify-between min-h-[280px]">
                <div class="flex items-center justify-between">
                    <span class="font-mono-retro text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-[#131514] text-[#A3C9A8]">
                        TOP ARCHETYPE
                    </span>
                    <span class="font-syne font-extrabold text-2xl">#01</span>
                </div>
                <div class="my-6">
                    <h3 class="font-syne font-extrabold text-4xl sm:text-5xl leading-none tracking-tight mb-3">
                        Creative AI &<br>Game Builder
                    </h3>
                    <p class="text-sm font-semibold text-[#131514]/80">
                        Kamu paling bersinar saat menggabungkan logika interaktif—mulai dari Vision AI TensorFlow, Catur, TTS, sampai Tetris klasik.
                    </p>
                </div>
                <a href="latihan5.1/index.php" class="inline-flex items-center gap-2 font-mono-retro text-xs font-bold uppercase underline underline-offset-4">
                    Coba Vision AI (Latihan 5.1) →
                </a>
            </div>

            <!-- Card 2: Deep Dusty Plum Soundtrack Card (7 cols) -->
            <div class="md:col-span-7 rounded-[28px] bg-gradient-to-br from-[#2B2540] to-[#1B1829] text-[#F3F4F6] p-8 flex flex-col justify-between min-h-[280px] border border-[#B8B0E8]/25">
                <div class="flex items-center justify-between gap-4">
                    <span class="font-mono-retro text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-black/30 text-[#B8B0E8]">
                        ON REPEAT • LATIHAN 7.1
                    </span>
                    <!-- Soft Equalizer -->
                    <div class="flex items-end gap-1 h-7">
                        <span class="eq-bar bg-[#B8B0E8]"></span>
                        <span class="eq-bar bg-[#A3C9A8]"></span>
                        <span class="eq-bar bg-[#B8B0E8]"></span>
                        <span class="eq-bar bg-[#A3C9A8]"></span>
                        <span class="eq-bar bg-[#B8B0E8]"></span>
                    </div>
                </div>

                <div class="my-6">
                    <span class="font-mono-retro text-xs text-[#B8B0E8] block mb-1">SOUNDTRACK PRAKTIKUM</span>
                    <h3 class="font-syne font-extrabold text-3xl sm:text-5xl tracking-tight mb-2">
                        LANY — XXL & you
                    </h3>
                    <p class="text-sm sm:text-base text-[#C7C4D6] max-w-lg">
                        Diputar langsung lewat pemutar musik klasik <strong class="text-white">Webamp</strong> buatanmu di modul Latihan 7.1.
                    </p>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-white/10">
                    <span class="font-mono-retro text-xs text-[#B8B0E8]">FORMAT: MP3 • WEBAMP SKIN</span>
                    <a href="latihan7.1/webamp.html"
                       class="px-5 py-2.5 rounded-full bg-[#B8B0E8] text-[#131514] hover:bg-[#c8c1ef] font-extrabold text-xs transition">
                        Putar di Webamp ▶
                    </a>
                </div>
            </div>

            <!-- Card 3: Warm Terracotta Clay Milestone (7 cols) -->
            <div class="md:col-span-7 rounded-[28px] bg-[#E2A387] text-[#181210] p-8 flex flex-col justify-between min-h-[260px]">
                <div class="flex items-center justify-between">
                    <span class="font-mono-retro text-xs font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-[#181210] text-[#E2A387]">
                        FINAL BOSS • LATIHAN 11.1
                    </span>
                    <span class="font-mono-retro text-xs font-bold">CLOUD READY</span>
                </div>

                <div class="my-5">
                    <h3 class="font-syne font-extrabold text-3xl sm:text-4xl leading-tight tracking-tight mb-2">
                        Pustaka Multimedia Cloud
                    </h3>
                    <p class="text-sm sm:text-base font-semibold text-[#181210]/85 max-w-xl">
                        Evolusi terbesar semester ini: dari file lokal XAMPP menjadi sistem CRUD lengkap yang terhubung ke PostgreSQL dan Supabase Storage.
                    </p>
                </div>

                <div>
                    <a href="latihan11.1/list.php"
                       class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#181210] text-[#F3F4F6] hover:bg-zinc-800 font-bold text-xs transition">
                        Buka Pustaka Multimedia →
                    </a>
                </div>
            </div>

            <!-- Card 4: Soft Slate Tech Stack (5 cols) -->
            <div class="md:col-span-5 rounded-[28px] bg-[#1A1C22] border border-white/10 p-8 flex flex-col justify-between min-h-[260px]">
                <div>
                    <span class="font-mono-retro text-xs font-bold uppercase tracking-wider text-[#A1A6B3] block mb-3">
                        ARSENAL TEKNOLOGI
                    </span>
                    <h3 class="font-syne font-extrabold text-2xl sm:text-3xl text-[#F3F4F6] mb-4">
                        6 Bahasa & Pustaka
                    </h3>
                </div>

                <div class="flex flex-wrap gap-2">
                    <span class="px-3.5 py-2 rounded-full bg-[#A3C9A8]/15 border border-[#A3C9A8]/35 text-[#A3C9A8] font-mono-retro text-xs font-bold">PHP 8.2</span>
                    <span class="px-3.5 py-2 rounded-full bg-[#B8B0E8]/15 border border-[#B8B0E8]/35 text-[#B8B0E8] font-mono-retro text-xs font-bold">TensorFlow.js</span>
                    <span class="px-3.5 py-2 rounded-full bg-[#E2A387]/15 border border-[#E2A387]/35 text-[#E2A387] font-mono-retro text-xs font-bold">PostgreSQL</span>
                    <span class="px-3.5 py-2 rounded-full bg-white/8 text-[#E5E7EB] font-mono-retro text-xs font-bold">HTML5 Canvas</span>
                    <span class="px-3.5 py-2 rounded-full bg-white/8 text-[#E5E7EB] font-mono-retro text-xs font-bold">Tailwind CSS</span>
                    <span class="px-3.5 py-2 rounded-full bg-white/8 text-[#E5E7EB] font-mono-retro text-xs font-bold">Supabase</span>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 02: WRAPPED TOP TRACKS (ALL 11 MODULES EXPLORER) -->
    <section id="top-tracks" class="max-w-7xl mx-auto px-6 py-20 border-t border-white/10">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
            <div>
                <span class="font-mono-retro text-xs font-bold uppercase tracking-widest text-[#A3C9A8] block mb-2">
                    02 // YOUR TOP 11 TRACKS
                </span>
                <h2 class="font-syne font-extrabold text-3xl sm:text-5xl text-[#F3F4F6] tracking-tight">
                    Playlist Seluruh Modul.
                </h2>
            </div>

            <!-- Filter Pills -->
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" data-filter="all"
                        class="track-pill active px-4 py-2 rounded-full border border-white/10 bg-[#1A1C22] text-xs font-bold transition cursor-pointer">
                    Semua (11)
                </button>
                <button type="button" data-filter="babak-1"
                        class="track-pill px-4 py-2 rounded-full border border-white/10 bg-[#1A1C22] text-[#A1A6B3] hover:text-white text-xs font-bold transition cursor-pointer">
                    01. Fondasi Web
                </button>
                <button type="button" data-filter="babak-2"
                        class="track-pill px-4 py-2 rounded-full border border-white/10 bg-[#1A1C22] text-[#A1A6B3] hover:text-white text-xs font-bold transition cursor-pointer">
                    02. Multimedia & AI
                </button>
                <button type="button" data-filter="babak-3"
                        class="track-pill px-4 py-2 rounded-full border border-white/10 bg-[#1A1C22] text-[#A1A6B3] hover:text-white text-xs font-bold transition cursor-pointer">
                    03. Arcade & Cloud
                </button>
            </div>
        </div>

        <!-- Tracklist Style Rows -->
        <div class="space-y-3" id="tracklist-container">
            <?php foreach ($modules as $mod): ?>
                <div class="track-row group rounded-2xl bg-[#1A1C22] hover:bg-[#22252E] border border-white/8 hover:border-[#A3C9A8]/45 p-4 sm:p-5 transition flex flex-col md:flex-row md:items-center justify-between gap-4"
                     data-chapter="<?php echo $mod['chapter']; ?>">
                    <div class="flex items-start sm:items-center gap-4 sm:gap-6">
                        <!-- Soft Pastel Track Number Badge -->
                        <div class="w-12 h-12 shrink-0 rounded-xl flex items-center justify-center font-syne font-extrabold text-lg text-[#131514]"
                             style="background-color: <?php echo $mod['accent']; ?>;">
                            <?php echo $mod['num']; ?>
                        </div>

                        <div>
                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                <span class="font-mono-retro text-[11px] text-[#A1A6B3] uppercase">
                                    <?php echo $mod['chapter_label']; ?>
                                </span>
                                <?php if ($mod['featured']): ?>
                                    <span class="font-mono-retro text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#A3C9A8]/15 text-[#A3C9A8]">
                                        ★ HIGHLIGHT
                                    </span>
                                <?php endif; ?>
                            </div>

                            <h3 class="font-syne font-bold text-lg sm:text-xl text-[#F3F4F6] group-hover:text-[#A3C9A8] transition">
                                <?php echo $mod['title']; ?>
                            </h3>

                            <p class="text-sm text-[#A1A6B3] mt-0.5 max-w-2xl">
                                <?php echo $mod['subtitle']; ?>
                            </p>
                        </div>
                    </div>

                    <!-- Right Controls -->
                    <div class="flex items-center justify-between md:justify-end gap-3 pl-16 md:pl-0">
                        <span class="font-mono-retro text-xs px-3 py-1.5 rounded-full bg-[#111215] border border-white/10 text-[#B4B8C4]">
                            <?php echo $mod['stack']; ?>
                        </span>

                        <?php if (!empty($mod['extra_url'])): ?>
                            <a href="<?php echo $mod['extra_url']; ?>"
                               class="px-3.5 py-2.5 rounded-full bg-white/8 hover:bg-white/15 text-[#F3F4F6] font-mono-retro text-xs font-bold transition"
                               title="<?php echo $mod['extra_label']; ?>">
                                <?php echo $mod['extra_label']; ?>
                            </a>
                        <?php endif; ?>

                        <a href="<?php echo $mod['url']; ?>"
                           class="px-5 py-2.5 rounded-full bg-[#F3F4F6] group-hover:bg-[#A3C9A8] text-[#131514] font-extrabold text-xs tracking-wide transition inline-flex items-center gap-1.5">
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
                <span class="font-mono-retro text-xs font-bold uppercase tracking-widest text-[#A3C9A8] block">
                    03 // OFFICIAL RECAP POSTER
                </span>
                <h2 class="font-syne font-extrabold text-4xl sm:text-5xl text-[#F3F4F6] leading-tight">
                    Kartu Wrapped Siap Dibagikan.
                </h2>
                <p class="text-[#B4B8C4] text-base sm:text-lg leading-relaxed">
                    Pilih palet warna pastel lembut untuk menyimpan rangkuman perjalanan praktikum Jaringan Cerdas Multimedia semester ini.
                </p>

                <!-- Calm Theme Switcher Buttons -->
                <div class="space-y-3">
                    <span class="font-mono-retro text-xs text-[#A1A6B3] uppercase block">Pilih Tema Kartu:</span>
                    <div class="flex flex-wrap gap-3">
                        <button type="button" onclick="setPosterTheme('sage')"
                                class="px-4 py-2.5 rounded-full bg-[#A3C9A8] text-[#131514] font-extrabold text-xs cursor-pointer">
                            Sage Mist
                        </button>
                        <button type="button" onclick="setPosterTheme('lavender')"
                                class="px-4 py-2.5 rounded-full bg-[#B8B0E8] text-[#131514] font-extrabold text-xs cursor-pointer">
                            Dusty Lavender
                        </button>
                        <button type="button" onclick="setPosterTheme('terracotta')"
                                class="px-4 py-2.5 rounded-full bg-[#E2A387] text-[#131514] font-extrabold text-xs cursor-pointer">
                            Warm Terracotta
                        </button>
                    </div>
                </div>

                <div class="pt-2 flex flex-wrap gap-3">
                    <button type="button" id="copy-wrapped-btn"
                            class="px-6 py-3.5 rounded-full bg-[#F3F4F6] text-[#131514] hover:bg-[#A3C9A8] font-extrabold text-xs uppercase tracking-wider transition cursor-pointer">
                        Salin Link Wrapped
                    </button>
                    <button type="button" onclick="openStoryModal(5)"
                            class="px-6 py-3.5 rounded-full bg-[#1A1C22] border border-white/10 text-[#F3F4F6] hover:border-[#A3C9A8] font-bold text-xs uppercase tracking-wider transition cursor-pointer">
                        Lihat di Story Mode
                    </button>
                </div>
            </div>

            <!-- Collectible Wrapped Poster Card -->
            <div class="lg:col-span-6 flex justify-center">
                <div id="wrapped-poster"
                     class="w-full max-w-[420px] rounded-[32px] p-8 bg-[#A3C9A8] text-[#131514] wrapped-card-shadow">
                    <div class="flex items-center justify-between pb-6 border-b-2 border-[#131514]/15">
                        <span class="font-syne font-extrabold text-xl tracking-tight">JCM WRAPPED</span>
                        <span class="font-mono-retro text-xs font-bold px-3 py-1 rounded-full bg-[#131514] text-[#F3F4F6]">
                            2026
                        </span>
                    </div>

                    <div class="py-6 border-b-2 border-[#131514]/15">
                        <span class="font-mono-retro text-xs font-bold uppercase opacity-75 block mb-1">CREATOR</span>
                        <h3 class="font-syne font-extrabold text-4xl tracking-tight">APEP</h3>
                        <p class="font-mono-retro text-xs font-bold mt-1 opacity-80">JARINGAN CERDAS MULTIMEDIA</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4 py-6 border-b-2 border-[#131514]/15">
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
        <div class="max-w-7xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#A1A6B3] font-mono-retro">
            <span>JCM WRAPPED 2026 — APEP</span>
            <span>BUILT WITH PHP 8, TAILWIND & SUPABASE</span>
        </div>
    </footer>

    <!-- FULLSCREEN SPOTIFY-STYLE WRAPPED STORY MODAL (EYE-FRIENDLY DARK) -->
    <div id="story-modal" class="fixed inset-0 z-50 hidden bg-[#0D0E11]/92 backdrop-blur-xl items-center justify-center p-4">
        <div class="relative w-full max-w-[420px] h-[86vh] max-h-[720px] rounded-[32px] overflow-hidden border border-white/15 shadow-2xl flex flex-col justify-between p-6 story-mesh-1"
             id="modal-story-surface">
            <!-- Top Progress Bars & Close -->
            <div class="relative z-20">
                <div class="grid grid-cols-6 gap-1.5 mb-4" id="modal-progress-bars"></div>
                <div class="flex items-center justify-between">
                    <span class="font-mono-retro text-xs font-bold uppercase tracking-widest px-3 py-1 rounded-full bg-black/35 text-[#F3F4F6]">
                        APEP • JCM WRAPPED
                    </span>
                    <button type="button" onclick="closeStoryModal()"
                            class="w-9 h-9 rounded-full bg-black/45 hover:bg-black/75 text-[#F3F4F6] font-bold text-sm flex items-center justify-center cursor-pointer">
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
            <div class="relative z-20 flex items-center justify-between pt-4 border-t border-white/15">
                <button type="button" onclick="prevModalSlide()"
                        class="px-4 py-2 rounded-full bg-black/45 hover:bg-black/75 text-[#F3F4F6] font-mono-retro text-xs font-bold cursor-pointer">
                    ← Back
                </button>
                <span id="modal-slide-counter" class="font-mono-retro text-xs font-bold text-[#B4B8C4]">1 / 6</span>
                <button type="button" onclick="nextModalSlide()"
                        class="px-5 py-2 rounded-full bg-[#A3C9A8] text-[#131514] hover:bg-[#b5d6b9] font-mono-retro text-xs font-bold cursor-pointer">
                    Next →
                </button>
            </div>
        </div>
    </div>

    <script>
        const wrappedSlides = [
            {
                mesh: 'story-mesh-1',
                kicker: 'SLIDE 01 / 06 • THE OPENER',
                title: '11 Modul.<br>1 Semester.<br>Zero Skip.',
                desc: 'Dari skrip PHP pertama di Latihan 1.1 hingga deployment cloud di Latihan 11.1, semua tuntas dikerjakan oleh Apep.',
                badge: 'JCM 2026 RECAP',
                accent: '#A3C9A8'
            },
            {
                mesh: 'story-mesh-2',
                kicker: 'SLIDE 02 / 06 • TOP GENRE',
                title: 'Creative AI &<br>Web Games.',
                desc: 'Kamu mengubah browser menjadi arena interaktif: deteksi objek real-time dengan TensorFlow.js MobileNet di Vision AI (Latihan 5.1).',
                badge: 'AI + INTERACTIVE',
                accent: '#B8B0E8'
            },
            {
                mesh: 'story-mesh-3',
                kicker: 'SLIDE 03 / 06 • SOUNDTRACK',
                title: 'LANY — XXL<br>& you.',
                desc: 'Dua lagu andalan yang menemani sesi ngoding, terpasang langsung di pemutar Webamp klasik pada Latihan 7.1.',
                badge: 'ON REPEAT',
                accent: '#E2A387'
            },
            {
                mesh: 'story-mesh-5',
                kicker: 'SLIDE 04 / 06 • ARCADE ERA',
                title: 'Catur, TTS,<br>& Tetris.',
                desc: 'Tiga permainan klasik (Latihan 6.1, 9.1, dan 10.1) membuktikan eksplorasi logika JavaScript dan HTML5 Canvas yang solid.',
                badge: '3 PLAYABLE GAMES',
                accent: '#93C5FD'
            },
            {
                mesh: 'story-mesh-4',
                kicker: 'SLIDE 05 / 06 • CROWN PROJECT',
                title: 'Pustaka<br>Multimedia<br>Cloud.',
                desc: 'Latihan 11.1 menjadi proyek puncak dengan arsitektur CRUD PHP 8, PostgreSQL, dan Supabase Storage.',
                badge: 'FINAL MILESTONE',
                accent: '#A3C9A8'
            },
            {
                mesh: 'story-mesh-6',
                kicker: 'SLIDE 06 / 06 • WRAPPED COMPLETE',
                title: 'Siap Eksplor<br>Semua Karya?',
                desc: 'Pilih modul mana pun di halaman landing page atau langsung uji aplikasi CRUD utama di Latihan 11.1.',
                badge: 'APEP • 2026',
                accent: '#E2A387'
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

            card.className = `relative h-[530px] rounded-[24px] overflow-hidden p-6 flex flex-col justify-between transition-all duration-500 border border-white/10 ${slide.mesh}`;

            for (let i = 0; i < bars.length; i++) {
                const fill = bars[i].firstElementChild;
                fill.style.width = i <= currentInlineSlide ? '100%' : '0%';
                fill.style.backgroundColor = slide.accent;
            }

            body.innerHTML = `
                <span class="font-mono-retro text-[11px] font-bold uppercase tracking-widest px-2.5 py-1 rounded-md bg-black/35 inline-block mb-3"
                      style="color: ${slide.accent};">
                    ${slide.badge}
                </span>
                <h2 class="font-syne font-extrabold text-4xl leading-tight text-[#F3F4F6] mb-3">
                    ${slide.title}
                </h2>
                <p class="text-sm text-[#C4C8D4] leading-relaxed">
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

            surface.className = `relative w-full max-w-[420px] h-[86vh] max-h-[720px] rounded-[32px] overflow-hidden border border-white/15 shadow-2xl flex flex-col justify-between p-6 transition-all duration-500 ${slide.mesh}`;

            progressWrap.innerHTML = wrappedSlides.map((_, idx) => `
                <div class="h-1.5 rounded-full bg-white/20 overflow-hidden">
                    <div class="h-full transition-all duration-300"
                         style="width: ${idx <= currentModalSlide ? '100%' : '0%'}; background-color: ${slide.accent};"></div>
                </div>
            `).join('');

            content.innerHTML = `
                <span class="font-mono-retro text-xs font-bold uppercase tracking-widest px-3 py-1 rounded-full bg-black/40 inline-block mb-4"
                      style="color: ${slide.accent};">
                    ${slide.kicker}
                </span>
                <h2 class="font-syne font-extrabold text-5xl leading-[1.04] text-[#F3F4F6] mb-5">
                    ${slide.title}
                </h2>
                <p class="text-base text-[#C4C8D4] leading-relaxed">
                    ${slide.desc}
                </p>
                ${currentModalSlide === wrappedSlides.length - 1 ? `
                    <div class="mt-6">
                        <a href="latihan11.1/list.php" class="inline-block px-6 py-3.5 rounded-full bg-[#A3C9A8] text-[#131514] font-extrabold text-xs uppercase tracking-wider">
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
                    p.classList.add('text-[#A1A6B3]');
                });
                pill.classList.add('active');
                pill.classList.remove('text-[#A1A6B3]');

                const filter = pill.dataset.filter;
                trackRows.forEach(row => {
                    row.style.display = (filter === 'all' || row.dataset.chapter === filter) ? 'flex' : 'none';
                });
            });
        });

        // 4. Collectible Poster Theme Switcher (Soft Pastel)
        function setPosterTheme(theme) {
            const poster = document.getElementById('wrapped-poster');
            poster.classList.remove('bg-[#A3C9A8]', 'bg-[#B8B0E8]', 'bg-[#E2A387]');

            if (theme === 'sage') {
                poster.classList.add('bg-[#A3C9A8]');
            } else if (theme === 'lavender') {
                poster.classList.add('bg-[#B8B0E8]');
            } else if (theme === 'terracotta') {
                poster.classList.add('bg-[#E2A387]');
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

        renderInlineSlide();
    </script>
</body>
</html>
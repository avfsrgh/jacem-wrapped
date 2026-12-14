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
        'tone' => 'dark',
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
        'tone' => 'light',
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
        'tone' => 'light',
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
        'tone' => 'light',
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
        'tone' => 'dark',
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
        'tone' => 'light',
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
        'tone' => 'dark',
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
        'tone' => 'light',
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
        'tone' => 'light',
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
        'tone' => 'light',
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
        'tone' => 'dark',
        'featured' => true
    ]
];
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JCM Wrapped 2026 — Afif | System Aggregation Edition</title>
    <link rel="icon" type="image/png" href="/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Inter:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --primary: #050505;
            --secondary: #EDEDED;
            --accent: #050505;
            --background: #E5E5E5;
            --surface: #EDEDED;
            --text-primary: #111827;
            --text-secondary: #4B5563;
            --border: #E5E7EB;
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
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-weight: 500;
            letter-spacing: 0;
        }

        .font-body {
            font-family: 'Inter', sans-serif;
        }

        .font-label {
            font-family: 'Space Mono', monospace;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.2;
        }

        /* System Aggregation Surface Card */
        .sys-card {
            background-color: var(--surface);
            border: 1px solid rgba(5, 5, 5, 0.1);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 1px 2px rgba(5, 5, 5, 0.04), 0 10px 25px -15px rgba(5, 5, 5, 0.12);
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .sys-card:hover {
            transform: translateY(-2px);
            border-color: rgba(5, 5, 5, 0.35);
            box-shadow: 0 14px 30px -14px rgba(5, 5, 5, 0.18);
        }

        /* Nested Operational Surface */
        .sys-nested {
            background-color: #E2E2E2;
            border: 1px solid rgba(5, 5, 5, 0.08);
            border-radius: 12px;
        }

        /* Kinetic Marquee */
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

        /* Monochrome Editorial Story Surfaces */
        .story-mono-1 {
            background: radial-gradient(circle at 85% 15%, rgba(255, 255, 255, 0.14) 0%, transparent 55%), #050505;
            color: #EDEDED;
        }
        .story-mono-2 {
            background: radial-gradient(circle at 18% 82%, rgba(5, 5, 5, 0.06) 0%, transparent 60%), #EDEDED;
            color: #111827;
        }
        .story-mono-3 {
            background: linear-gradient(155deg, #18181B 0%, #050505 100%);
            color: #EDEDED;
        }
        .story-mono-4 {
            background: radial-gradient(circle at 80% 20%, rgba(5, 5, 5, 0.07) 0%, transparent 55%), #E4E4E7;
            color: #111827;
        }
        .story-mono-5 {
            background: radial-gradient(circle at 50% 15%, rgba(255, 255, 255, 0.16) 0%, transparent 60%), #0A0A0A;
            color: #EDEDED;
        }
        .story-mono-6 {
            background: #EDEDED;
            color: #111827;
        }

        /* Monochrome Equalizer Bars */
        @keyframes eqBounce {
            0%, 100% { height: 7px; }
            50% { height: 24px; }
        }
        .eq-bar {
            width: 3px;
            border-radius: 9999px;
            animation: eqBounce 0.95s ease-in-out infinite;
        }
        .eq-bar:nth-child(2) { animation-delay: 0.2s; }
        .eq-bar:nth-child(3) { animation-delay: 0.4s; }
        .eq-bar:nth-child(4) { animation-delay: 0.15s; }
        .eq-bar:nth-child(5) { animation-delay: 0.35s; }

        /* Architectural Offset Shadow for Poster Card */
        .wrapped-poster-shadow {
            box-shadow: 8px 8px 0px rgba(5, 5, 5, 0.14);
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease, background-color 0.25s ease, color 0.25s ease;
        }
        .wrapped-poster-shadow:hover {
            transform: translate(-3px, -3px);
            box-shadow: 11px 11px 0px #050505;
        }

        .track-pill.active {
            background-color: #050505;
            color: #EDEDED;
            border-color: #050505;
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
<body class="relative selection:bg-[#050505] selection:text-[#EDEDED]">

    <!-- Dynamic Monochrome Ordered-Dither & Crosshair Matrix Canvas -->
    <canvas id="dither-canvas" aria-hidden="true" class="fixed inset-0 w-full h-full pointer-events-none z-0"></canvas>

    <!-- Top Kinetic Marquee Strip (Obsidian & Pearl) -->
    <div class="relative z-10 bg-[#050505] text-[#EDEDED] py-2 overflow-hidden border-b border-black/15">
        <div class="animate-marquee font-label uppercase tracking-wider">
            <span class="mx-4">■ JARINGAN CERDAS MULTIMEDIA 2026 WRAPPED</span>
            <span class="mx-4">/</span>
            <span class="mx-4">CREATOR: AFIF</span>
            <span class="mx-4">/</span>
            <span class="mx-4">11 MODUL PRAKTIKUM</span>
            <span class="mx-4">/</span>
            <span class="mx-4">VISION AI + WEBAMP + GAMES + CLOUD CRUD</span>
            <span class="mx-4">/</span>
            <span class="mx-4">■ JARINGAN CERDAS MULTIMEDIA 2026 WRAPPED</span>
            <span class="mx-4">/</span>
            <span class="mx-4">CREATOR: AFIF</span>
            <span class="mx-4">/</span>
            <span class="mx-4">11 MODUL PRAKTIKUM</span>
            <span class="mx-4">/</span>
            <span class="mx-4">VISION AI + WEBAMP + GAMES + CLOUD CRUD</span>
            <span class="mx-4">/</span>
        </div>
    </div>

    <!-- Landing Page Navbar -->
    <header class="sticky top-0 z-40 bg-[#E5E5E5]/85 backdrop-blur-md border-b border-black/10">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between gap-4">
            <a href="#hero" class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-[8px] bg-[#050505] text-[#EDEDED] font-label flex items-center justify-center">
                    26
                </div>
                <div>
                    <span class="font-display text-xl font-semibold tracking-tight text-[#111827] block leading-none">
                        JCM Wrapped
                    </span>
                    <span class="font-label text-[10px] text-[#4B5563] uppercase">AFIF // ARCHIVE</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-8 font-label text-[#4B5563]">
                <a href="#highlights" class="hover:text-[#050505] transition">01. HIGHLIGHTS</a>
                <a href="#top-tracks" class="hover:text-[#050505] transition">02. 11 TOP MODULES</a>
                <a href="#poster" class="hover:text-[#050505] transition">03. SHARE CARD</a>
            </nav>

            <div class="flex items-center gap-2.5">
                <button type="button" onclick="openStoryModal(0)"
                        class="px-4 py-2.5 rounded-[8px] bg-[#EDEDED] hover:bg-white border border-black/15 text-[#111827] font-label transition inline-flex items-center gap-2 cursor-pointer">
                    <span class="w-2 h-2 rounded-full bg-[#050505]"></span>
                    <span>Play Stories</span>
                </button>
                <a href="latihan11.1/list.php"
                   class="px-5 py-2.5 rounded-[8px] bg-[#050505] hover:bg-zinc-800 text-[#EDEDED] font-label transition">
                    Final App ↗
                </a>
            </div>
        </div>
    </header>

    <!-- HERO LANDING SECTION + EMBEDDED INTERACTIVE STORY STAGE -->
    <section id="hero" class="relative z-10 max-w-7xl mx-auto px-6 py-[64px] lg:py-[80px]">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
            <!-- Left Column: Editorial Landing Copy -->
            <div class="lg:col-span-7 space-y-6 animate-fade-up">
                <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-[#EDEDED] border border-black/10">
                    <span class="w-2 h-2 rounded-full bg-[#050505]"></span>
                    <span class="font-label text-[#111827] uppercase">SEMESTER 7 RECAP</span>
                    <span class="text-[#4B5563]">•</span>
                    <span class="font-label text-[#4B5563]">JARINGAN CERDAS MULTIMEDIA</span>
                </div>

                <h1 class="font-display text-5xl sm:text-6xl lg:text-[64px] font-medium leading-[1.04] text-[#111827]">
                    Satu Semester <br>
                    Penuh Kode, <br>
                    <span class="italic underline decoration-[#050505] decoration-2 underline-offset-8">
                        Di-Wrapped.
                    </span>
                </h1>

                <p class="font-body text-base sm:text-lg text-[#4B5563] max-w-xl leading-[1.6]">
                    Dari baris PHP pertama, deteksi objek <strong class="text-[#111827] font-semibold">Vision AI</strong>, alunan lagu <strong class="text-[#111827] font-semibold">LANY</strong> di Webamp, hingga sistem manajemen aset multimedia cloud milik <span class="text-[#111827] font-semibold border-b border-[#050505]">Afif</span>.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <button type="button" onclick="openStoryModal(0)"
                            class="px-6 py-3.5 rounded-[8px] bg-[#050505] hover:bg-zinc-800 text-[#EDEDED] font-label transition inline-flex items-center gap-3 cursor-pointer">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        <span>PUTAR WRAPPED STORIES</span>
                    </button>

                    <a href="#top-tracks"
                       class="px-6 py-3.5 rounded-[8px] bg-[#EDEDED] hover:bg-white border border-black/15 text-[#111827] font-label transition">
                        JELAJAHI 11 MODUL ↓
                    </a>
                </div>

                <!-- Compact Operational Metrics Row -->
                <div class="grid grid-cols-3 gap-[16px] pt-6 border-t border-black/10 max-w-lg">
                    <div class="bg-[#EDEDED] border border-black/10 rounded-[16px] p-4">
                        <span class="font-display text-3xl font-semibold text-[#111827] block leading-none">11</span>
                        <span class="font-label text-[#4B5563] mt-2 block">MODUL TUNTAS</span>
                    </div>
                    <div class="bg-[#EDEDED] border border-black/10 rounded-[16px] p-4">
                        <span class="font-display text-3xl font-semibold text-[#111827] block leading-none">05</span>
                        <span class="font-label text-[#4B5563] mt-2 block">AI &amp; WEB GAMES</span>
                    </div>
                    <div class="bg-[#EDEDED] border border-black/10 rounded-[16px] p-4">
                        <span class="font-display text-3xl font-semibold text-[#111827] block leading-none">100%</span>
                        <span class="font-label text-[#4B5563] mt-2 block">LIVE DI CLOUD</span>
                    </div>
                </div>
            </div>

            <!-- Right Column: Interactive Spotify-Style Wrapped Story Frame -->
            <div class="lg:col-span-5 flex justify-center animate-fade-up" style="animation-delay: 90ms;">
                <div class="relative w-full max-w-[380px] rounded-[16px] p-3 bg-[#EDEDED] border border-black/15 shadow-lg">
                    <!-- Story Card Screen -->
                    <div id="inline-story-card" class="relative h-[510px] rounded-[12px] overflow-hidden p-6 flex flex-col justify-between story-mono-1 transition-all duration-300 border border-black/10">
                        <!-- Top Story Segmented Progress Bars -->
                        <div>
                            <div class="grid grid-cols-6 gap-1.5 mb-4" id="inline-progress-bars">
                                <div class="h-1 rounded-full bg-current/20 overflow-hidden"><div class="h-full bg-current w-full"></div></div>
                                <div class="h-1 rounded-full bg-current/20 overflow-hidden"><div class="h-full bg-current w-0"></div></div>
                                <div class="h-1 rounded-full bg-current/20 overflow-hidden"><div class="h-full bg-current w-0"></div></div>
                                <div class="h-1 rounded-full bg-current/20 overflow-hidden"><div class="h-full bg-current w-0"></div></div>
                                <div class="h-1 rounded-full bg-current/20 overflow-hidden"><div class="h-full bg-current w-0"></div></div>
                                <div class="h-1 rounded-full bg-current/20 overflow-hidden"><div class="h-full bg-current w-0"></div></div>
                            </div>

                            <div class="flex items-center justify-between">
                                <span class="font-label text-[11px] uppercase px-3 py-1 rounded-full border border-current/20">
                                    JCM WRAPPED • 2026
                                </span>
                                <button type="button" onclick="openStoryModal(currentInlineSlide)"
                                        class="w-8 h-8 rounded-[8px] border border-current/20 hover:opacity-80 flex items-center justify-center font-label cursor-pointer" title="Layar Penuh">
                                    ⤢
                                </button>
                            </div>
                        </div>

                        <!-- Dynamic Inline Story Content -->
                        <div id="inline-story-body" class="my-auto py-4"></div>

                        <!-- Bottom Navigation Controls -->
                        <div class="flex items-center justify-between pt-4 border-t border-current/15">
                            <button type="button" onclick="prevInlineSlide()"
                                    class="px-4 py-2 rounded-[8px] border border-current/25 hover:opacity-80 font-label cursor-pointer">
                                ← Prev
                            </button>
                            <span id="inline-slide-indicator" class="font-label opacity-75">01 / 06</span>
                            <button type="button" onclick="nextInlineSlide()" id="inline-next-btn"
                                    class="px-4 py-2 rounded-[8px] bg-[#EDEDED] text-[#050505] font-label cursor-pointer">
                                Next →
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 01: BENTO HIGHLIGHTS (SYSTEM AGGREGATION MONOCHROME) -->
    <section id="highlights" class="relative z-10 max-w-7xl mx-auto px-6 py-[80px] border-t border-black/10">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
            <div>
                <span class="font-label uppercase text-[#4B5563] block mb-2">
                    01 // YOUR SEMESTER IN BENTO
                </span>
                <h2 class="font-display text-4xl sm:text-5xl text-[#111827]">
                    Momen Paling Ikonik.
                </h2>
            </div>
            <p class="font-body text-[#4B5563] text-base max-w-md">
                Sorotan angka, genre eksperimen, dan lagu pengiring selama mengerjakan seluruh rangkaian tugas praktikum.
            </p>
        </div>

        <!-- Asymmetric Monochrome Bento Grid -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-[16px]">
            <!-- Card 1: Obsidian Primary Block (5 cols) -->
            <div class="md:col-span-5 rounded-[16px] bg-[#050505] text-[#EDEDED] p-[24px] sm:p-8 flex flex-col justify-between min-h-[280px] border border-[#050505]">
                <div class="flex items-center justify-between">
                    <span class="font-label uppercase px-3 py-1 rounded-full bg-[#EDEDED] text-[#050505]">
                        TOP ARCHETYPE
                    </span>
                    <span class="font-label text-[#A1A1AA]">#01</span>
                </div>
                <div class="my-6">
                    <h3 class="font-display text-4xl sm:text-5xl leading-[1.05] text-white mb-3">
                        Creative AI &amp;<br>Game Builder
                    </h3>
                    <p class="font-body text-sm text-[#D4D4D8] leading-relaxed">
                        Kamu paling bersinar saat menggabungkan logika interaktif—mulai dari Vision AI TensorFlow, Catur, TTS, sampai Tetris klasik.
                    </p>
                </div>
                <a href="latihan5.1/index.php" class="inline-flex items-center gap-2 font-label uppercase text-white underline underline-offset-4 hover:opacity-80">
                    Coba Vision AI (Latihan 5.1) →
                </a>
            </div>

            <!-- Card 2: Surface Pearl Soundtrack Card (7 cols) -->
            <div class="md:col-span-7 sys-card sm:p-8 flex flex-col justify-between min-h-[280px]">
                <div class="flex items-center justify-between gap-4">
                    <span class="font-label uppercase px-3 py-1 rounded-full bg-[#050505] text-[#EDEDED]">
                        ON REPEAT • LATIHAN 7.1
                    </span>
                    <!-- Monochrome Equalizer -->
                    <div class="flex items-end gap-1 h-6">
                        <span class="eq-bar bg-[#050505]"></span>
                        <span class="eq-bar bg-[#4B5563]"></span>
                        <span class="eq-bar bg-[#050505]"></span>
                        <span class="eq-bar bg-[#4B5563]"></span>
                        <span class="eq-bar bg-[#050505]"></span>
                    </div>
                </div>

                <div class="my-6">
                    <span class="font-label text-[#4B5563] block mb-1">SOUNDTRACK PRAKTIKUM</span>
                    <h3 class="font-display text-4xl sm:text-5xl text-[#111827] mb-2">
                        LANY — XXL &amp; you
                    </h3>
                    <p class="font-body text-sm sm:text-base text-[#4B5563] max-w-lg">
                        Diputar langsung lewat pemutar musik klasik <strong class="text-[#111827] font-semibold">Webamp</strong> buatanmu di modul Latihan 7.1.
                    </p>
                </div>

                <div class="sys-nested px-4 py-3 flex flex-wrap items-center justify-between gap-4">
                    <span class="font-label text-[#4B5563]">FORMAT: MP3 • WEBAMP SKIN</span>
                    <a href="latihan7.1/webamp.html"
                       class="px-5 py-2.5 rounded-[8px] bg-[#050505] text-[#EDEDED] hover:bg-zinc-800 font-label transition">
                        Putar di Webamp ▶
                    </a>
                </div>
            </div>

            <!-- Card 3: Surface Pearl Cloud Milestone (7 cols) -->
            <div class="md:col-span-7 sys-card sm:p-8 flex flex-col justify-between min-h-[260px]">
                <div class="flex items-center justify-between">
                    <span class="font-label uppercase px-3 py-1 rounded-full border border-black/20 text-[#111827]">
                        FINAL BOSS • LATIHAN 11.1
                    </span>
                    <span class="font-label text-[#4B5563]">CLOUD READY</span>
                </div>

                <div class="my-5">
                    <h3 class="font-display text-3xl sm:text-4xl text-[#111827] leading-tight mb-2">
                        Pustaka Multimedia Cloud
                    </h3>
                    <p class="font-body text-sm sm:text-base text-[#4B5563] max-w-xl">
                        Evolusi terbesar semester ini: dari file lokal XAMPP menjadi sistem CRUD lengkap yang terhubung ke PostgreSQL dan Supabase Storage.
                    </p>
                </div>

                <div>
                    <a href="latihan11.1/list.php"
                       class="inline-flex items-center gap-2 px-6 py-3 rounded-[8px] bg-[#050505] text-[#EDEDED] hover:bg-zinc-800 font-label transition">
                        Buka Pustaka Multimedia →
                    </a>
                </div>
            </div>

            <!-- Card 4: Obsidian Tech Stack (5 cols) -->
            <div class="md:col-span-5 rounded-[16px] bg-[#050505] text-[#EDEDED] p-[24px] sm:p-8 flex flex-col justify-between min-h-[260px]">
                <div>
                    <span class="font-label uppercase text-[#A1A1AA] block mb-3">
                        ARSENAL TEKNOLOGI
                    </span>
                    <h3 class="font-display text-3xl sm:text-4xl text-white mb-4">
                        6 Bahasa &amp; Pustaka
                    </h3>
                </div>

                <div class="flex flex-wrap gap-2">
                    <span class="px-3.5 py-2 rounded-full bg-[#EDEDED] text-[#050505] font-label">PHP 8.2</span>
                    <span class="px-3.5 py-2 rounded-full border border-white/20 text-[#EDEDED] font-label">TensorFlow.js</span>
                    <span class="px-3.5 py-2 rounded-full border border-white/20 text-[#EDEDED] font-label">PostgreSQL</span>
                    <span class="px-3.5 py-2 rounded-full border border-white/20 text-[#EDEDED] font-label">HTML5 Canvas</span>
                    <span class="px-3.5 py-2 rounded-full border border-white/20 text-[#EDEDED] font-label">Tailwind CSS</span>
                    <span class="px-3.5 py-2 rounded-full border border-white/20 text-[#EDEDED] font-label">Supabase</span>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 02: WRAPPED TOP TRACKS (ALL 11 MODULES EXPLORER) -->
    <section id="top-tracks" class="relative z-10 max-w-7xl mx-auto px-6 py-[80px] border-t border-black/10">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
            <div>
                <span class="font-label uppercase text-[#4B5563] block mb-2">
                    02 // YOUR TOP 11 TRACKS
                </span>
                <h2 class="font-display text-4xl sm:text-5xl text-[#111827]">
                    Playlist Seluruh Modul.
                </h2>
            </div>

            <!-- Filter Pills -->
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" data-filter="all"
                        class="track-pill active px-4 py-2 rounded-full border border-black/15 bg-[#EDEDED] font-label transition cursor-pointer">
                    Semua (11)
                </button>
                <button type="button" data-filter="babak-1"
                        class="track-pill px-4 py-2 rounded-full border border-black/15 bg-[#EDEDED] text-[#4B5563] hover:text-[#111827] font-label transition cursor-pointer">
                    01. Fondasi Web
                </button>
                <button type="button" data-filter="babak-2"
                        class="track-pill px-4 py-2 rounded-full border border-black/15 bg-[#EDEDED] text-[#4B5563] hover:text-[#111827] font-label transition cursor-pointer">
                    02. Multimedia &amp; AI
                </button>
                <button type="button" data-filter="babak-3"
                        class="track-pill px-4 py-2 rounded-full border border-black/15 bg-[#EDEDED] text-[#4B5563] hover:text-[#111827] font-label transition cursor-pointer">
                    03. Arcade &amp; Cloud
                </button>
            </div>
        </div>

        <!-- Tracklist Style Rows -->
        <div class="space-y-[16px]" id="tracklist-container">
            <?php foreach ($modules as $mod): ?>
                <div class="track-row sys-card group flex flex-col md:flex-row md:items-center justify-between gap-4"
                     data-chapter="<?php echo $mod['chapter']; ?>">
                    <div class="flex items-start sm:items-center gap-4 sm:gap-6">
                        <!-- Monochrome Track Number Badge -->
                        <div class="w-12 h-12 shrink-0 rounded-[8px] flex items-center justify-center font-label text-sm <?php echo $mod['tone'] === 'dark' ? 'bg-[#050505] text-[#EDEDED]' : 'bg-[#E2E2E2] border border-black/15 text-[#111827]'; ?>">
                            <?php echo $mod['num']; ?>
                        </div>

                        <div>
                            <div class="flex flex-wrap items-center gap-2 mb-1">
                                <span class="font-label text-[11px] text-[#4B5563] uppercase">
                                    <?php echo $mod['chapter_label']; ?>
                                </span>
                                <?php if ($mod['featured']): ?>
                                    <span class="font-label text-[10px] px-2.5 py-0.5 rounded-full bg-[#050505] text-[#EDEDED]">
                                        ★ HIGHLIGHT
                                    </span>
                                <?php endif; ?>
                            </div>

                            <h3 class="font-display text-2xl text-[#111827] font-semibold">
                                <?php echo $mod['title']; ?>
                            </h3>

                            <p class="font-body text-sm text-[#4B5563] mt-0.5 max-w-2xl">
                                <?php echo $mod['subtitle']; ?>
                            </p>
                        </div>
                    </div>

                    <!-- Right Controls -->
                    <div class="flex items-center justify-between md:justify-end gap-3 pl-16 md:pl-0">
                        <span class="font-label px-3 py-1.5 rounded-full bg-[#E2E2E2] border border-black/10 text-[#111827]">
                            <?php echo $mod['stack']; ?>
                        </span>

                        <?php if (!empty($mod['extra_url'])): ?>
                            <a href="<?php echo $mod['extra_url']; ?>"
                               class="px-3.5 py-2.5 rounded-[8px] bg-[#E2E2E2] hover:bg-white border border-black/15 text-[#111827] font-label transition"
                               title="<?php echo $mod['extra_label']; ?>">
                                <?php echo $mod['extra_label']; ?>
                            </a>
                        <?php endif; ?>

                        <a href="<?php echo $mod['url']; ?>"
                           class="px-5 py-2.5 rounded-[8px] bg-[#050505] hover:bg-zinc-800 text-[#EDEDED] font-label transition inline-flex items-center gap-1.5">
                            <span>Buka</span>
                            <span>↗</span>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- SECTION 03: COLLECTIBLE WRAPPED POSTER CARD -->
    <section id="poster" class="relative z-10 max-w-7xl mx-auto px-6 py-[80px] border-t border-black/10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-6 space-y-6">
                <span class="font-label uppercase text-[#4B5563] block">
                    03 // OFFICIAL RECAP POSTER
                </span>
                <h2 class="font-display text-4xl sm:text-5xl text-[#111827] leading-[1.06]">
                    Kartu Wrapped Siap Dibagikan.
                </h2>
                <p class="font-body text-[#4B5563] text-base sm:text-lg leading-relaxed">
                    Pilih variasi tampilan monokrom editorial untuk menyimpan rangkuman perjalanan praktikum Jaringan Cerdas Multimedia semester ini.
                </p>

                <!-- Monochrome Theme Switcher Buttons -->
                <div class="space-y-3">
                    <span class="font-label text-[#4B5563] uppercase block">Pilih Tema Kartu:</span>
                    <div class="flex flex-wrap gap-3">
                        <button type="button" onclick="setPosterTheme('obsidian')"
                                class="px-4 py-2.5 rounded-[8px] bg-[#050505] text-[#EDEDED] font-label cursor-pointer">
                            Obsidian Ink
                        </button>
                        <button type="button" onclick="setPosterTheme('pearl')"
                                class="px-4 py-2.5 rounded-[8px] bg-[#EDEDED] border border-black/20 text-[#111827] font-label cursor-pointer">
                            Archival Pearl
                        </button>
                        <button type="button" onclick="setPosterTheme('graphite')"
                                class="px-4 py-2.5 rounded-[8px] bg-[#27272A] text-[#EDEDED] font-label cursor-pointer">
                            Graphite Slate
                        </button>
                    </div>
                </div>

                <div class="pt-2 flex flex-wrap gap-3">
                    <button type="button" id="copy-wrapped-btn"
                            class="px-6 py-3.5 rounded-[8px] bg-[#050505] text-[#EDEDED] hover:bg-zinc-800 font-label uppercase transition cursor-pointer">
                        Salin Link Wrapped
                    </button>
                    <button type="button" onclick="openStoryModal(5)"
                            class="px-6 py-3.5 rounded-[8px] bg-[#EDEDED] border border-black/15 text-[#111827] hover:bg-white font-label uppercase transition cursor-pointer">
                        Lihat di Story Mode
                    </button>
                </div>
            </div>

            <!-- Collectible Wrapped Poster Card -->
            <div class="lg:col-span-6 flex justify-center">
                <div id="wrapped-poster"
                     class="w-full max-w-[420px] rounded-[16px] p-8 bg-[#050505] text-[#EDEDED] border border-black/20 wrapped-poster-shadow">
                    <div class="flex items-center justify-between pb-6 border-b border-current/15">
                        <span class="font-display text-2xl font-semibold tracking-tight">JCM Wrapped</span>
                        <span id="poster-year-badge" class="font-label px-3 py-1 rounded-full bg-[#EDEDED] text-[#050505]">
                            2026
                        </span>
                    </div>

                    <div class="py-6 border-b border-current/15">
                        <span class="font-label uppercase opacity-70 block mb-1">CREATOR</span>
                        <h3 class="font-display text-5xl tracking-tight">Afif</h3>
                        <p class="font-label mt-1.5 opacity-80">JARINGAN CERDAS MULTIMEDIA</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4 py-6 border-b border-current/15">
                        <div>
                            <span class="font-label text-[11px] uppercase opacity-70 block">TOP MODULES</span>
                            <ol class="font-body font-medium text-sm mt-2 space-y-1">
                                <li>1. Pustaka Cloud (11.1)</li>
                                <li>2. Vision AI Hunt (5.1)</li>
                                <li>3. Webamp LANY (7.1)</li>
                                <li>4. Tetris Klasik (10.1)</li>
                                <li>5. Catur &amp; TTS (6.1/9.1)</li>
                            </ol>
                        </div>
                        <div class="flex flex-col justify-between">
                            <div>
                                <span class="font-label text-[11px] uppercase opacity-70 block">TOTAL MODUL</span>
                                <span class="font-display text-4xl font-semibold block mt-1">11</span>
                            </div>
                            <div>
                                <span class="font-label text-[11px] uppercase opacity-70 block">TOP VIBE</span>
                                <span class="font-body font-semibold text-base block mt-0.5">AI &amp; Arcade</span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-5 flex items-center justify-between font-label">
                        <span>jacem-wrapped.vercel.app</span>
                        <span>■ VERIFIED</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="relative z-10 border-t border-black/10 py-10 bg-[#E5E5E5]/70 backdrop-blur-xs">
        <div class="max-w-7xl mx-auto px-6 flex flex-col sm:flex-row items-center justify-between gap-4 font-label text-[#4B5563]">
            <span>JCM WRAPPED 2026 — Afif Addiba Saragih</span>
            <span>SYSTEM AGGREGATION EDITION • PHP 8 &amp; SUPABASE</span>
        </div>
    </footer>

    <!-- FULLSCREEN SPOTIFY-STYLE WRAPPED STORY MODAL (MONOCHROME EDITORIAL) -->
    <div id="story-modal" class="fixed inset-0 z-50 hidden bg-[#050505]/85 backdrop-blur-md items-center justify-center p-4">
        <div class="relative w-full max-w-[420px] h-[86vh] max-h-[700px] rounded-[16px] overflow-hidden border border-black/20 shadow-2xl flex flex-col justify-between p-6 story-mono-1"
             id="modal-story-surface">
            <!-- Top Progress Bars & Close -->
            <div class="relative z-20">
                <div class="grid grid-cols-6 gap-1.5 mb-4" id="modal-progress-bars"></div>
                <div class="flex items-center justify-between">
                    <span class="font-label uppercase px-3 py-1 rounded-full border border-current/20">
                        AFIF • JCM WRAPPED
                    </span>
                    <button type="button" onclick="closeStoryModal()"
                            class="w-9 h-9 rounded-[8px] border border-current/25 hover:opacity-80 font-label flex items-center justify-center cursor-pointer">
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
            <div class="relative z-20 flex items-center justify-between pt-4 border-t border-current/15">
                <button type="button" onclick="prevModalSlide()"
                        class="px-4 py-2 rounded-[8px] border border-current/25 hover:opacity-80 font-label cursor-pointer">
                    ← Back
                </button>
                <span id="modal-slide-counter" class="font-label opacity-80">01 / 06</span>
                <button type="button" onclick="nextModalSlide()" id="modal-next-btn"
                        class="px-5 py-2 rounded-[8px] bg-[#EDEDED] text-[#050505] font-label cursor-pointer">
                    Next →
                </button>
            </div>
        </div>
    </div>

    <script>
        // 0. Dynamic Monochrome Ordered-Dither & Crosshair Matrix Background
        (function initDitherBackground() {
            const canvas = document.getElementById('dither-canvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            let width = 0;
            let height = 0;
            let dpr = 1;
            const spacing = 26;
            const pointer = { x: -9999, y: -9999, targetX: -9999, targetY: -9999 };
            let time = 0;
            let animId = null;

            function resize() {
                dpr = Math.min(window.devicePixelRatio || 1, 2);
                width = window.innerWidth;
                height = window.innerHeight;
                canvas.width = Math.floor(width * dpr);
                canvas.height = Math.floor(height * dpr);
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            }

            window.addEventListener('resize', resize, { passive: true });
            window.addEventListener('mousemove', (e) => {
                pointer.targetX = e.clientX;
                pointer.targetY = e.clientY;
            }, { passive: true });
            window.addEventListener('mouseleave', () => {
                pointer.targetX = -9999;
                pointer.targetY = -9999;
            }, { passive: true });

            function renderFrame() {
                ctx.clearRect(0, 0, width, height);

                // Smooth pointer interpolation
                pointer.x += (pointer.targetX - pointer.x) * 0.08;
                pointer.y += (pointer.targetY - pointer.y) * 0.08;

                const scrollOffset = window.scrollY * 0.18;
                const cols = Math.ceil(width / spacing) + 1;
                const rows = Math.ceil(height / spacing) + 2;
                const startRow = Math.floor(scrollOffset / spacing);
                const offsetY = -(scrollOffset % spacing);

                for (let r = 0; r < rows; r++) {
                    const worldRow = r + startRow;
                    const y = r * spacing + offsetY;

                    for (let c = 0; c < cols; c++) {
                        const x = c * spacing;

                        // Ordered Bayer-like parity modulation + smooth trigonometric wave
                        const bayer = ((c & 1) ^ (worldRow & 1)) * 0.18;
                        const waveA = Math.sin(c * 0.19 + time) * Math.cos(worldRow * 0.17 - time * 0.75);
                        const waveB = Math.sin((c + worldRow) * 0.11 - time * 0.55);
                        let energy = (waveA * 0.55 + waveB * 0.45 + 1) * 0.5; // 0..1

                        // Subtle cursor lens distortion
                        const dx = x - pointer.x;
                        const dy = y - pointer.y;
                        const distSq = dx * dx + dy * dy;
                        const radius = 190;
                        let hoverBoost = 0;
                        if (distSq < radius * radius) {
                            const falloff = 1 - Math.sqrt(distSq) / radius;
                            hoverBoost = falloff * falloff;
                        }

                        const intensity = Math.min(1, energy * 0.75 + bayer + hoverBoost * 0.65);

                        // Architectural crosshair at major intersections when energized
                        if ((c % 6 === 0 && worldRow % 6 === 0) && (energy > 0.62 || hoverBoost > 0.2)) {
                            const arm = 3.5 + hoverBoost * 2.5;
                            ctx.strokeStyle = `rgba(5, 5, 5, ${(0.12 + hoverBoost * 0.18).toFixed(3)})`;
                            ctx.lineWidth = 1;
                            ctx.beginPath();
                            ctx.moveTo(x - arm, y);
                            ctx.lineTo(x + arm, y);
                            ctx.moveTo(x, y - arm);
                            ctx.lineTo(x, y + arm);
                            ctx.stroke();
                        } else {
                            // Crisp dither pixel square
                            const size = 1.2 + intensity * 2.2;
                            const alpha = 0.045 + intensity * 0.11;
                            ctx.fillStyle = `rgba(5, 5, 5, ${alpha.toFixed(3)})`;
                            ctx.fillRect(x - size * 0.5, y - size * 0.5, size, size);
                        }
                    }
                }

                if (!prefersReducedMotion) {
                    time += 0.014;
                    animId = requestAnimationFrame(renderFrame);
                }
            }

            document.addEventListener('visibilitychange', () => {
                if (document.hidden && animId) {
                    cancelAnimationFrame(animId);
                    animId = null;
                } else if (!document.hidden && !prefersReducedMotion && !animId) {
                    animId = requestAnimationFrame(renderFrame);
                }
            });

            resize();
            renderFrame();
        })();

        const wrappedSlides = [
            {
                mesh: 'story-mono-1',
                dark: true,
                kicker: 'SLIDE 01 / 06 • THE OPENER',
                title: '11 Modul.<br>1 Semester.<br>Zero Skip.',
                desc: 'Dari skrip PHP pertama di Latihan 1.1 hingga deployment cloud di Latihan 11.1, semua tuntas dikerjakan oleh Afif.',
                badge: 'JCM 2026 RECAP'
            },
            {
                mesh: 'story-mono-2',
                dark: false,
                kicker: 'SLIDE 02 / 06 • TOP GENRE',
                title: 'Creative AI &<br>Web Games.',
                desc: 'Kamu mengubah browser menjadi arena interaktif: deteksi objek real-time dengan TensorFlow.js MobileNet di Vision AI (Latihan 5.1).',
                badge: 'AI + INTERACTIVE'
            },
            {
                mesh: 'story-mono-3',
                dark: true,
                kicker: 'SLIDE 03 / 06 • SOUNDTRACK',
                title: 'LANY — XXL<br>& you.',
                desc: 'Dua lagu andalan yang menemani sesi ngoding, terpasang langsung di pemutar Webamp klasik pada Latihan 7.1.',
                badge: 'ON REPEAT'
            },
            {
                mesh: 'story-mono-4',
                dark: false,
                kicker: 'SLIDE 04 / 06 • ARCADE ERA',
                title: 'Catur, TTS,<br>& Tetris.',
                desc: 'Tiga permainan klasik (Latihan 6.1, 9.1, dan 10.1) membuktikan eksplorasi logika JavaScript dan HTML5 Canvas yang solid.',
                badge: '3 PLAYABLE GAMES'
            },
            {
                mesh: 'story-mono-5',
                dark: true,
                kicker: 'SLIDE 05 / 06 • CROWN PROJECT',
                title: 'Pustaka<br>Multimedia<br>Cloud.',
                desc: 'Latihan 11.1 menjadi proyek puncak dengan arsitektur CRUD PHP 8, PostgreSQL, dan Supabase Storage.',
                badge: 'FINAL MILESTONE'
            },
            {
                mesh: 'story-mono-6',
                dark: false,
                kicker: 'SLIDE 06 / 06 • WRAPPED COMPLETE',
                title: 'Siap Eksplor<br>Semua Karya?',
                desc: 'Pilih modul mana pun di halaman landing page atau langsung uji aplikasi CRUD utama di Latihan 11.1.',
                badge: 'AFIF • 2026'
            }
        ];

        // 1. Inline Story Card Logic
        let currentInlineSlide = 0;

        function renderInlineSlide() {
            const slide = wrappedSlides[currentInlineSlide];
            const card = document.getElementById('inline-story-card');
            const body = document.getElementById('inline-story-body');
            const indicator = document.getElementById('inline-slide-indicator');
            const nextBtn = document.getElementById('inline-next-btn');
            const bars = document.getElementById('inline-progress-bars').children;

            card.className = `relative h-[510px] rounded-[12px] overflow-hidden p-6 flex flex-col justify-between transition-all duration-300 border border-black/10 ${slide.mesh}`;

            for (let i = 0; i < bars.length; i++) {
                const fill = bars[i].firstElementChild;
                fill.style.width = i <= currentInlineSlide ? '100%' : '0%';
            }

            if (slide.dark) {
                nextBtn.className = 'px-4 py-2 rounded-[8px] bg-[#EDEDED] text-[#050505] font-label cursor-pointer';
            } else {
                nextBtn.className = 'px-4 py-2 rounded-[8px] bg-[#050505] text-[#EDEDED] font-label cursor-pointer';
            }

            body.innerHTML = `
                <span class="font-label text-[11px] uppercase px-2.5 py-1 rounded-full border border-current/20 inline-block mb-3">
                    ${slide.badge}
                </span>
                <h2 class="font-display text-4xl sm:text-[42px] leading-[1.06] mb-3">
                    ${slide.title}
                </h2>
                <p class="font-body text-sm opacity-80 leading-relaxed">
                    ${slide.desc}
                </p>
            `;
            indicator.textContent = `0${currentInlineSlide + 1} / 0${wrappedSlides.length}`;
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
            const nextBtn = document.getElementById('modal-next-btn');
            const progressWrap = document.getElementById('modal-progress-bars');

            surface.className = `relative w-full max-w-[420px] h-[86vh] max-h-[700px] rounded-[16px] overflow-hidden border border-black/20 shadow-2xl flex flex-col justify-between p-6 transition-all duration-300 ${slide.mesh}`;

            if (slide.dark) {
                nextBtn.className = 'px-5 py-2 rounded-[8px] bg-[#EDEDED] text-[#050505] font-label cursor-pointer';
            } else {
                nextBtn.className = 'px-5 py-2 rounded-[8px] bg-[#050505] text-[#EDEDED] font-label cursor-pointer';
            }

            progressWrap.innerHTML = wrappedSlides.map((_, idx) => `
                <div class="h-1 rounded-full bg-current/20 overflow-hidden">
                    <div class="h-full bg-current transition-all duration-300"
                         style="width: ${idx <= currentModalSlide ? '100%' : '0%'};"></div>
                </div>
            `).join('');

            const ctaBtnClass = slide.dark
                ? 'bg-[#EDEDED] text-[#050505] hover:bg-white'
                : 'bg-[#050505] text-[#EDEDED] hover:bg-zinc-800';

            content.innerHTML = `
                <span class="font-label uppercase px-3 py-1 rounded-full border border-current/20 inline-block mb-4">
                    ${slide.kicker}
                </span>
                <h2 class="font-display text-5xl leading-[1.04] mb-4">
                    ${slide.title}
                </h2>
                <p class="font-body text-base opacity-85 leading-relaxed">
                    ${slide.desc}
                </p>
                ${currentModalSlide === wrappedSlides.length - 1 ? `
                    <div class="mt-6">
                        <a href="latihan11.1/list.php" class="inline-block px-6 py-3.5 rounded-[8px] ${ctaBtnClass} font-label uppercase transition">
                            Buka Latihan 11.1 Sekarang ↗
                        </a>
                    </div>
                ` : ''}
            `;
            counter.textContent = `0${currentModalSlide + 1} / 0${wrappedSlides.length}`;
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
                    p.classList.add('text-[#4B5563]');
                });
                pill.classList.add('active');
                pill.classList.remove('text-[#4B5563]');

                const filter = pill.dataset.filter;
                trackRows.forEach(row => {
                    row.style.display = (filter === 'all' || row.dataset.chapter === filter) ? 'flex' : 'none';
                });
            });
        });

        // 4. Collectible Poster Theme Switcher (Monochrome Editorial)
        function setPosterTheme(theme) {
            const poster = document.getElementById('wrapped-poster');
            const badge = document.getElementById('poster-year-badge');

            poster.classList.remove('bg-[#050505]', 'bg-[#EDEDED]', 'bg-[#27272A]', 'text-[#EDEDED]', 'text-[#111827]');
            badge.classList.remove('bg-[#EDEDED]', 'text-[#050505]', 'bg-[#050505]', 'text-[#EDEDED]');

            if (theme === 'obsidian') {
                poster.classList.add('bg-[#050505]', 'text-[#EDEDED]');
                badge.classList.add('bg-[#EDEDED]', 'text-[#050505]');
            } else if (theme === 'pearl') {
                poster.classList.add('bg-[#EDEDED]', 'text-[#111827]');
                badge.classList.add('bg-[#050505]', 'text-[#EDEDED]');
            } else if (theme === 'graphite') {
                poster.classList.add('bg-[#27272A]', 'text-[#EDEDED]');
                badge.classList.add('bg-[#EDEDED]', 'text-[#050505]');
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
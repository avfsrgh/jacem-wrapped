<?php
include 'db.php';

$stmt = $pdo->query("SELECT * FROM multimedia_apep ORDER BY uploaded_at DESC");
$rows = $stmt->fetchAll();

$items = [];
$counts = ['image' => 0, 'video' => 0, 'audio' => 0, 'other' => 0];

foreach ($rows as $row) {
    $ext = strtolower($row['file_type']);
    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
        $row['_cat'] = 'image';
        $counts['image']++;
    } elseif (in_array($ext, ['mp4', 'webm'])) {
        $row['_cat'] = 'video';
        $counts['video']++;
    } elseif (in_array($ext, ['mp3', 'wav'])) {
        $row['_cat'] = 'audio';
        $counts['audio']++;
    } else {
        $row['_cat'] = 'other';
        $counts['other']++;
    }
    $items[] = $row;
}
$totalFiles = count($items);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lexicon — Pustaka Multimedia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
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
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 16px;
            line-height: 1.6;
            overflow-x: hidden;
        }
        .font-heading {
            font-family: 'Space Grotesk', sans-serif;
        }
        .font-ui {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        /* Ornamen garis penggaris berulang 24px khas Lexicon */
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
            transition: transform 0.25s ease, border-color 0.25s ease;
        }
        .lexicon-card:hover {
            transform: translateY(-3px);
            border-color: var(--primary);
        }
        .btn-primary {
            background-color: var(--primary);
            color: #FFFFFF;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            font-weight: 600;
            border-radius: 8px;
            transition: background-color 0.2s ease;
        }
        .btn-primary:hover {
            background-color: var(--accent);
        }
        .tab-btn.active {
            background-color: var(--primary);
            color: #FFFFFF;
            border-color: var(--primary);
        }
        @keyframes cardEnter {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-enter {
            animation: cardEnter 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
    </style>
</head>
<body class="min-h-screen selection:bg-[#F97316] selection:text-white">

    <!-- Top Navigation -->
    <header class="sticky top-0 z-30 bg-[#000000]/95 backdrop-blur-sm border-b border-[#27272A]">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between gap-4">
            <a href="list.php" class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-[8px] bg-[#F97316] text-white flex items-center justify-center">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                        <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                        <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                        <path d="M14 17.5h7M17.5 14v7"></path>
                    </svg>
                </span>
                <span class="font-heading text-xl font-bold tracking-tight text-white">Lexicon</span>
                <span class="hidden sm:inline-block text-xs font-semibold px-2.5 py-0.5 rounded-full bg-[#191C21] border border-[#27272A] text-[#A1A1AA]">
                    Creators
                </span>
            </a>

            <div class="flex items-center gap-3">
                <a href="upload.php" class="btn-primary px-4 py-2.5 inline-flex items-center gap-2">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 5v14M5 12h14"></path>
                    </svg>
                    <span>Upload Baru</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Hero Section dengan Ornamen Sudut '+' -->
    <section class="max-w-7xl mx-auto px-6 py-[64px]">
        <div class="relative border border-[#27272A] bg-[#191C21]/40 rounded-[8px] p-6 sm:p-10 animate-enter">
            <!-- Ornamen Tanda Silang Sudut -->
            <span class="absolute -top-2.5 -left-2 text-[#F97316] font-heading text-sm select-none">+</span>
            <span class="absolute -top-2.5 -right-2 text-[#F97316] font-heading text-sm select-none">+</span>
            <span class="absolute -bottom-2.5 -left-2 text-[#F97316] font-heading text-sm select-none">+</span>
            <span class="absolute -bottom-2.5 -right-2 text-[#F97316] font-heading text-sm select-none">+</span>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7">
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full bg-[#F97316]/15 text-[#F97316] mb-4">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path>
                        </svg>
                        Pustaka Aset Kreatif
                    </span>
                    <h1 class="font-heading text-3xl sm:text-5xl lg:text-[56px] font-bold leading-[1.06] tracking-tight text-white">
                        Kelola seluruh file <span class="text-[#F97316]">multimedia</span> dalam satu tempat.
                    </h1>
                    <p class="font-ui text-base sm:text-lg text-[#A1A1AA] max-w-2xl mt-4">
                        Simpan, pratinjau, perbarui metadata, dan atur distribusi aset gambar, video, audio, maupun dokumen secara terstruktur.
                    </p>
                </div>

                <!-- Ringkasan Kategori Aset -->
                <div class="lg:col-span-5 grid grid-cols-2 gap-3">
                    <div class="bg-[#191C21] border border-[#27272A] rounded-[8px] p-4 border-l-2 border-l-[#F97316]">
                        <span class="text-xs font-medium text-[#A1A1AA] block">Total Aset</span>
                        <span class="font-heading text-2xl sm:text-3xl font-bold text-white mt-1 block"><?php echo $totalFiles; ?></span>
                    </div>
                    <div class="bg-[#191C21] border border-[#27272A] rounded-[8px] p-4">
                        <span class="text-xs font-medium text-[#A1A1AA] block">Gambar</span>
                        <span class="font-heading text-2xl sm:text-3xl font-bold text-white mt-1 block"><?php echo $counts['image']; ?></span>
                    </div>
                    <div class="bg-[#191C21] border border-[#27272A] rounded-[8px] p-4">
                        <span class="text-xs font-medium text-[#A1A1AA] block">Video & Audio</span>
                        <span class="font-heading text-2xl sm:text-3xl font-bold text-white mt-1 block"><?php echo $counts['video'] + $counts['audio']; ?></span>
                    </div>
                    <div class="bg-[#191C21] border border-[#27272A] rounded-[8px] p-4">
                        <span class="text-xs font-medium text-[#A1A1AA] block">Dokumen Lain</span>
                        <span class="font-heading text-2xl sm:text-3xl font-bold text-white mt-1 block"><?php echo $counts['other']; ?></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Ornamen Strip Penggaris Berulang -->
    <div class="lexicon-ruler-strip w-full"></div>

    <!-- Main Gallery Section -->
    <main class="max-w-7xl mx-auto px-6 py-[64px]">
        <!-- Filter Tabs & Pencarian Cepat -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div class="flex flex-wrap items-center gap-2" id="category-tabs">
                <button type="button" data-filter="all" class="tab-btn active text-xs font-semibold px-4 py-2 rounded-full border border-[#27272A] bg-[#191C21] text-white transition cursor-pointer">
                    Semua (<?php echo $totalFiles; ?>)
                </button>
                <button type="button" data-filter="image" class="tab-btn text-xs font-semibold px-4 py-2 rounded-full border border-[#27272A] bg-[#191C21] text-[#A1A1AA] hover:text-white transition cursor-pointer">
                    Gambar (<?php echo $counts['image']; ?>)
                </button>
                <button type="button" data-filter="video" class="tab-btn text-xs font-semibold px-4 py-2 rounded-full border border-[#27272A] bg-[#191C21] text-[#A1A1AA] hover:text-white transition cursor-pointer">
                    Video (<?php echo $counts['video']; ?>)
                </button>
                <button type="button" data-filter="audio" class="tab-btn text-xs font-semibold px-4 py-2 rounded-full border border-[#27272A] bg-[#191C21] text-[#A1A1AA] hover:text-white transition cursor-pointer">
                    Audio (<?php echo $counts['audio']; ?>)
                </button>
                <button type="button" data-filter="other" class="tab-btn text-xs font-semibold px-4 py-2 rounded-full border border-[#27272A] bg-[#191C21] text-[#A1A1AA] hover:text-white transition cursor-pointer">
                    Dokumen (<?php echo $counts['other']; ?>)
                </button>
            </div>

            <div class="relative w-full sm:w-64">
                <input type="text" id="search-input" placeholder="Cari judul file..."
                    class="w-full pl-9 pr-4 py-2 bg-[#191C21] border border-[#27272A] rounded-[8px] text-sm text-white placeholder-[#A1A1AA] focus:outline-none focus:border-[#F97316]">
                <svg class="w-4 h-4 text-[#A1A1AA] absolute left-3 top-2.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.3-4.3"></path>
                </svg>
            </div>
        </div>

        <?php if ($totalFiles > 0) { ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-[16px]" id="cards-container">
                <?php foreach ($items as $idx => $row) {
                    $ext = strtolower($row['file_type']);
                ?>
                    <article class="lexicon-card media-card flex flex-col justify-between animate-enter"
                             data-category="<?php echo $row['_cat']; ?>"
                             data-title="<?php echo strtolower(htmlspecialchars($row['title'])); ?>"
                             style="animation-delay: <?php echo min($idx * 60, 360); ?>ms;">
                        <div>
                            <!-- Baris Info Atas -->
                            <div class="flex items-center justify-between gap-2 mb-4">
                                <span class="inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full bg-[#000000] border border-[#27272A] text-[#F97316] uppercase">
                                    <?php echo htmlspecialchars($row['file_type']); ?>
                                </span>
                                <span class="text-xs font-medium text-[#A1A1AA]">
                                    <?php echo $row['uploaded_at']; ?>
                                </span>
                            </div>

                            <!-- Area Pratinjau Media -->
                            <div class="w-full h-52 rounded-[8px] bg-[#000000] border border-[#27272A] overflow-hidden flex items-center justify-center mb-5 relative group">
                                <?php
                                if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                                    echo "<img src='".$row['file_path']."' alt='".htmlspecialchars($row['title'])."' class='w-full h-full object-cover group-hover:scale-105 transition duration-300'>";
                                } elseif (in_array($ext, ['mp4', 'webm'])) {
                                    echo "<video class='w-full h-full object-contain' controls><source src='".$row['file_path']."' type='video/$ext'></video>";
                                } elseif (in_array($ext, ['mp3', 'wav'])) {
                                    echo "<div class='w-full px-5 py-6 flex flex-col items-center gap-3'>
                                            <svg class='w-8 h-8 text-[#F97316]' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'>
                                                <path d='M9 18V5l12-2v13'></path>
                                                <circle cx='6' cy='18' r='3'></circle>
                                                <circle cx='18' cy='16' r='3'></circle>
                                            </svg>
                                            <audio class='w-full' controls><source src='".$row['file_path']."' type='audio/$ext'></audio>
                                          </div>";
                                } else {
                                    echo "<div class='text-center p-4 flex flex-col items-center gap-3'>
                                            <svg class='w-8 h-8 text-[#A1A1AA]' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.8'>
                                                <path d='M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z'></path>
                                                <polyline points='14 2 14 8 20 8'></polyline>
                                            </svg>
                                            <a href='".$row['file_path']."' target='_blank' class='btn-primary px-4 py-2 inline-block'>Unduh File (.".strtoupper($ext).")</a>
                                          </div>";
                                }
                                ?>
                            </div>

                            <!-- Judul & Deskripsi -->
                            <h2 class="font-heading text-xl font-bold text-white leading-snug mb-2">
                                <?php echo htmlspecialchars($row['title']); ?>
                            </h2>
                            <p class="font-ui text-sm text-[#A1A1AA] leading-relaxed mb-6">
                                <?php echo !empty($row['description']) ? htmlspecialchars($row['description']) : 'Tidak ada deskripsi untuk berkas ini.'; ?>
                            </p>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="pt-4 border-t border-[#27272A] flex items-center justify-between gap-2">
                            <span class="text-xs font-medium text-[#A1A1AA]">
                                ID <?php echo $row['id']; ?>
                            </span>
                            <div class="flex items-center gap-2">
                                <a href="edit.php?id=<?php echo $row['id']; ?>"
                                   class="inline-flex items-center gap-1.5 text-xs font-semibold px-3.5 py-2 rounded-[8px] border border-[#27272A] bg-[#000000] text-white hover:border-[#F97316] hover:text-[#F97316] transition">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                    </svg>
                                    Edit
                                </a>
                                <a href="delete.php?id=<?php echo $row['id']; ?>"
                                   onclick="return confirm('Yakin ingin menghapus file ini?')"
                                   class="inline-flex items-center gap-1.5 text-xs font-semibold px-3.5 py-2 rounded-[8px] bg-[#F97316]/15 border border-[#F97316]/30 text-[#F97316] hover:bg-[#EA580C] hover:text-white transition">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6"></polyline>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                    </svg>
                                    Hapus
                                </a>
                            </div>
                        </div>
                    </article>
                <?php } ?>
            </div>
        <?php } else { ?>
            <div class="lexicon-card text-center py-16 px-6 animate-enter">
                <div class="w-12 h-12 rounded-[8px] bg-[#000000] border border-[#27272A] text-[#F97316] flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="17 8 12 3 7 8"></polyline>
                        <line x1="12" y1="3" x2="12" y2="15"></line>
                    </svg>
                </div>
                <h2 class="font-heading text-2xl font-bold text-white mb-2">
                    Belum ada file multimedia
                </h2>
                <p class="font-ui text-sm text-[#A1A1AA] max-w-md mx-auto mb-6">
                    Unggah berkas gambar, video, audio, atau dokumen pertama Anda untuk mulai mengisi pustaka ini.
                </p>
                <a href="upload.php" class="btn-primary px-6 py-3 inline-flex items-center gap-2">
                    <span>+ Upload File Pertama</span>
                </a>
            </div>
        <?php } ?>
    </main>

    <script>
        const tabBtns = document.querySelectorAll('.tab-btn');
        const searchInput = document.getElementById('search-input');
        const cards = document.querySelectorAll('.media-card');
        let currentCat = 'all';

        function applyFilters() {
            const keyword = searchInput ? searchInput.value.toLowerCase().trim() : '';
            cards.forEach(card => {
                const matchCat = (currentCat === 'all' || card.dataset.category === currentCat);
                const matchText = (!keyword || card.dataset.title.includes(keyword));
                card.style.display = (matchCat && matchText) ? 'flex' : 'none';
            });
        }

        tabBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                tabBtns.forEach(b => {
                    b.classList.remove('active', 'text-white');
                    b.classList.add('text-[#A1A1AA]');
                });
                btn.classList.add('active', 'text-white');
                btn.classList.remove('text-[#A1A1AA]');
                currentCat = btn.dataset.filter;
                applyFilters();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyFilters);
        }
    </script>
</body>
</html>
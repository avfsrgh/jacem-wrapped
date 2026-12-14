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
    <title>Pustaka Multimedia Cloud — Latihan 11.1</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Inter:wght@400;500;600;700&family=Space+Mono:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --primary: #050505;
            --secondary: #EDEDED;
            --accent: #050505;
            --background: #E5E5E5;
            --surface: #EDEDED;
            --nested: #E2E2E2;
            --text-primary: #111827;
            --text-secondary: #4B5563;
            --border: rgba(5, 5, 5, 0.1);
        }
        body {
            background-color: var(--background);
            background-image: radial-gradient(rgba(5, 5, 5, 0.085) 1px, transparent 1px);
            background-size: 16px 16px;
            color: var(--text-primary);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 16px;
            line-height: 1.6;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }
        .font-heading { font-family: 'Cormorant Garamond', Georgia, serif; font-weight: 600; }
        .font-ui { font-family: 'Inter', sans-serif; }
        .font-label { font-family: 'Space Mono', monospace; font-size: 12px; font-weight: 600; line-height: 1.2; }
        .sys-card {
            background-color: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 10px 25px -15px rgba(5, 5, 5, 0.12);
            transition: transform 0.2s ease, border-color 0.2s ease;
        }
        .sys-card:hover {
            transform: translateY(-2px);
            border-color: rgba(5, 5, 5, 0.35);
        }
        .sys-nested {
            background-color: var(--nested);
            border: 1px solid rgba(5, 5, 5, 0.08);
            border-radius: 12px;
        }
        .btn-primary {
            background-color: var(--primary);
            color: var(--secondary);
            font-family: 'Space Mono', monospace;
            font-size: 12px;
            font-weight: 600;
            border-radius: 8px;
            transition: opacity 0.2s ease;
        }
        .btn-primary:hover { opacity: 0.86; }
        .tab-btn.active {
            background-color: var(--primary);
            color: var(--secondary);
            border-color: var(--primary);
        }
        @keyframes cardEnter {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-enter { animation: cardEnter 0.4s cubic-bezier(0.22, 1, 0.36, 1) both; }
    </style>
</head>
<body class="min-h-screen selection:bg-[#050505] selection:text-[#EDEDED]">

    <!-- Top Navigation -->
    <header class="sticky top-0 z-30 bg-[#E5E5E5]/90 backdrop-blur-md border-b border-black/10">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between gap-4">
            <a href="list.php" class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-[8px] bg-[#050505] text-[#EDEDED] font-label flex items-center justify-center">
                    11
                </span>
                <span class="font-heading text-2xl font-semibold text-[#111827] leading-none">Pustaka Multimedia</span>
                <span class="hidden sm:inline-block font-label px-2.5 py-0.5 rounded-full bg-[#EDEDED] border border-black/10 text-[#4B5563] uppercase">
                    Cloud
                </span>
            </a>

            <div class="flex items-center gap-2.5">
                <a href="upload.php" class="btn-primary px-4 py-2.5 inline-flex items-center gap-2">
                    <span>+ Upload Baru</span>
                </a>
                <a href="../index.php" class="font-label px-4 py-2.5 rounded-[8px] bg-[#EDEDED] hover:bg-white border border-black/15 text-[#111827] transition">
                    ← Wrapped
                </a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-6 py-12">
        <div class="sys-card p-6 sm:p-10 animate-enter">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7">
                    <span class="font-label inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#050505] text-[#EDEDED] uppercase mb-4">
                        Latihan 11.1 • Pustaka Aset Cloud
                    </span>
                    <h1 class="font-heading text-4xl sm:text-5xl lg:text-[54px] font-semibold leading-[1.06] text-[#111827]">
                        Kelola seluruh file <span class="italic underline decoration-[#050505] decoration-2 underline-offset-4">multimedia</span> dalam satu tempat.
                    </h1>
                    <p class="font-ui text-base text-[#4B5563] max-w-2xl mt-4">
                        Simpan, pratinjau, perbarui metadata, dan atur distribusi aset gambar, video, audio, maupun dokumen secara terstruktur di Supabase.
                    </p>
                </div>

                <!-- Ringkasan Kategori Aset -->
                <div class="lg:col-span-5 grid grid-cols-2 gap-3">
                    <div class="sys-nested p-4 border-l-4 border-l-[#050505]">
                        <span class="font-label text-[#4B5563] uppercase block">Total Aset</span>
                        <span class="font-heading text-3xl font-semibold text-[#111827] mt-1 block"><?php echo $totalFiles; ?></span>
                    </div>
                    <div class="sys-nested p-4">
                        <span class="font-label text-[#4B5563] uppercase block">Gambar</span>
                        <span class="font-heading text-3xl font-semibold text-[#111827] mt-1 block"><?php echo $counts['image']; ?></span>
                    </div>
                    <div class="sys-nested p-4">
                        <span class="font-label text-[#4B5563] uppercase block">Video &amp; Audio</span>
                        <span class="font-heading text-3xl font-semibold text-[#111827] mt-1 block"><?php echo $counts['video'] + $counts['audio']; ?></span>
                    </div>
                    <div class="sys-nested p-4">
                        <span class="font-label text-[#4B5563] uppercase block">Dokumen Lain</span>
                        <span class="font-heading text-3xl font-semibold text-[#111827] mt-1 block"><?php echo $counts['other']; ?></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Gallery Section -->
    <main class="max-w-7xl mx-auto px-6 pb-16">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div class="flex flex-wrap items-center gap-2" id="category-tabs">
                <button type="button" data-filter="all" class="tab-btn active font-label px-4 py-2 rounded-full border border-black/15 bg-[#EDEDED] text-[#EDEDED] transition cursor-pointer">
                    Semua (<?php echo $totalFiles; ?>)
                </button>
                <button type="button" data-filter="image" class="tab-btn font-label px-4 py-2 rounded-full border border-black/15 bg-[#EDEDED] text-[#4B5563] hover:text-[#111827] transition cursor-pointer">
                    Gambar (<?php echo $counts['image']; ?>)
                </button>
                <button type="button" data-filter="video" class="tab-btn font-label px-4 py-2 rounded-full border border-black/15 bg-[#EDEDED] text-[#4B5563] hover:text-[#111827] transition cursor-pointer">
                    Video (<?php echo $counts['video']; ?>)
                </button>
                <button type="button" data-filter="audio" class="tab-btn font-label px-4 py-2 rounded-full border border-black/15 bg-[#EDEDED] text-[#4B5563] hover:text-[#111827] transition cursor-pointer">
                    Audio (<?php echo $counts['audio']; ?>)
                </button>
                <button type="button" data-filter="other" class="tab-btn font-label px-4 py-2 rounded-full border border-black/15 bg-[#EDEDED] text-[#4B5563] hover:text-[#111827] transition cursor-pointer">
                    Dokumen (<?php echo $counts['other']; ?>)
                </button>
            </div>

            <div class="relative w-full sm:w-64">
                <input type="text" id="search-input" placeholder="Cari judul file..."
                    class="w-full pl-9 pr-4 py-2.5 bg-[#EDEDED] border border-black/15 rounded-[8px] text-sm text-[#111827] placeholder-[#4B5563] focus:outline-none focus:border-[#050505]">
                <svg class="w-4 h-4 text-[#4B5563] absolute left-3 top-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.3-4.3"></path>
                </svg>
            </div>
        </div>

        <?php if ($totalFiles > 0) { ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" id="cards-container">
                <?php foreach ($items as $idx => $row) {
                    $ext = strtolower($row['file_type']);
                ?>
                    <article class="sys-card media-card flex flex-col justify-between animate-enter"
                             data-category="<?php echo $row['_cat']; ?>"
                             data-title="<?php echo strtolower(htmlspecialchars($row['title'])); ?>"
                             style="animation-delay: <?php echo min($idx * 50, 300); ?>ms;">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-4">
                                <span class="font-label px-3 py-1 rounded-full bg-[#050505] text-[#EDEDED] uppercase">
                                    <?php echo htmlspecialchars($row['file_type']); ?>
                                </span>
                                <span class="font-label text-[11px] text-[#4B5563]">
                                    <?php echo $row['uploaded_at']; ?>
                                </span>
                            </div>

                            <div class="w-full h-52 rounded-[12px] bg-[#E2E2E2] border border-black/10 overflow-hidden flex items-center justify-center mb-5 relative group">
                                <?php
                                if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                                    echo "<img src='".$row['file_path']."' alt='".htmlspecialchars($row['title'])."' class='w-full h-full object-cover group-hover:scale-105 transition duration-300'>";
                                } elseif (in_array($ext, ['mp4', 'webm'])) {
                                    echo "<video class='w-full h-full object-contain' controls><source src='".$row['file_path']."' type='video/$ext'></video>";
                                } elseif (in_array($ext, ['mp3', 'wav'])) {
                                    echo "<div class='w-full px-5 py-6 flex flex-col items-center gap-3'>
                                            <svg class='w-8 h-8 text-[#050505]' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2'>
                                                <path d='M9 18V5l12-2v13'></path>
                                                <circle cx='6' cy='18' r='3'></circle>
                                                <circle cx='18' cy='16' r='3'></circle>
                                            </svg>
                                            <audio class='w-full' controls><source src='".$row['file_path']."' type='audio/$ext'></audio>
                                          </div>";
                                } else {
                                    echo "<div class='text-center p-4 flex flex-col items-center gap-3'>
                                            <svg class='w-8 h-8 text-[#4B5563]' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.8'>
                                                <path d='M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z'></path>
                                                <polyline points='14 2 14 8 20 8'></polyline>
                                            </svg>
                                            <a href='".$row['file_path']."' target='_blank' class='btn-primary px-4 py-2 inline-block'>Unduh File (.".strtoupper($ext).")</a>
                                          </div>";
                                }
                                ?>
                            </div>

                            <h2 class="font-heading text-2xl font-semibold text-[#111827] leading-snug mb-1.5">
                                <?php echo htmlspecialchars($row['title']); ?>
                            </h2>
                            <p class="font-ui text-sm text-[#4B5563] leading-relaxed mb-5">
                                <?php echo !empty($row['description']) ? htmlspecialchars($row['description']) : 'Tidak ada deskripsi untuk berkas ini.'; ?>
                            </p>
                        </div>

                        <div class="pt-4 border-t border-black/10 flex items-center justify-between gap-2">
                            <span class="font-label text-[#4B5563]">
                                ID <?php echo $row['id']; ?>
                            </span>
                            <div class="flex items-center gap-2">
                                <a href="edit.php?id=<?php echo $row['id']; ?>"
                                   class="font-label inline-flex items-center gap-1.5 px-3.5 py-2 rounded-[8px] border border-black/15 bg-[#E2E2E2] text-[#111827] hover:bg-white hover:border-[#050505] transition">
                                    Edit
                                </a>
                                <a href="delete.php?id=<?php echo $row['id']; ?>"
                                   onclick="return confirm('Yakin ingin menghapus file ini?')"
                                   class="font-label inline-flex items-center gap-1.5 px-3.5 py-2 rounded-[8px] bg-[#050505] text-[#EDEDED] hover:bg-zinc-800 transition">
                                    Hapus
                                </a>
                            </div>
                        </div>
                    </article>
                <?php } ?>
            </div>
        <?php } else { ?>
            <div class="sys-card text-center py-16 px-6 animate-enter">
                <h2 class="font-heading text-3xl font-semibold text-[#111827] mb-2">
                    Belum ada file multimedia
                </h2>
                <p class="font-ui text-sm text-[#4B5563] max-w-md mx-auto mb-6">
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
                    b.classList.remove('active', 'text-[#EDEDED]');
                    b.classList.add('text-[#4B5563]');
                });
                btn.classList.add('active', 'text-[#EDEDED]');
                btn.classList.remove('text-[#4B5563]');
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
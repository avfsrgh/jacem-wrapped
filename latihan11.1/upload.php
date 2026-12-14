<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Multimedia — Lexicon</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-color: #000000;
            color: #FFFFFF;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 16px;
            line-height: 1.6;
        }
        .font-heading { font-family: 'Space Grotesk', sans-serif; }
        .font-ui { font-family: 'Plus Jakarta Sans', sans-serif; }
        .lexicon-ruler-strip {
            height: 12px;
            background-image: repeating-linear-gradient(90deg, #27272A 0px, #27272A 1px, transparent 1px, transparent 24px);
            border-top: 1px solid #27272A;
            border-bottom: 1px solid #27272A;
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-enter { animation: slideUp 0.45s cubic-bezier(0.22, 1, 0.36, 1) both; }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between selection:bg-[#F97316] selection:text-white">

    <!-- Header -->
    <header class="border-b border-[#27272A]">
        <div class="max-w-5xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="list.php" class="inline-flex items-center gap-2 text-sm font-semibold text-[#A1A1AA] hover:text-[#F97316] transition">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M19 12H5M12 19l-7-7 7-7"></path>
                </svg>
                Kembali ke Daftar
            </a>
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-[#191C21] border border-[#27272A] text-[#F97316]">
                Unggah Aset Baru
            </span>
        </div>
    </header>

    <!-- 2-Column Upload Studio -->
    <main class="max-w-5xl w-full mx-auto px-6 py-12 my-auto animate-enter">
        <div class="relative grid grid-cols-1 lg:grid-cols-12 gap-[16px]">
            <!-- Kolom Kiri: Info & Status Berkas -->
            <div class="lg:col-span-5 bg-[#191C21] border border-[#27272A] rounded-[8px] p-[24px] flex flex-col justify-between relative">
                <span class="absolute -top-2.5 -left-2 text-[#F97316] font-heading text-sm select-none">+</span>
                <div>
                    <div class="w-10 h-10 rounded-[8px] bg-[#F97316]/15 text-[#F97316] flex items-center justify-center mb-5">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="17 8 12 3 7 8"></polyline>
                            <line x1="12" y1="3" x2="12" y2="15"></line>
                        </svg>
                    </div>
                    <h1 class="font-heading text-2xl sm:text-3xl font-bold text-white leading-tight mb-3">
                        Upload File Multimedia
                    </h1>
                    <p class="font-ui text-sm text-[#A1A1AA] mb-6">
                        Isi judul dan deskripsi berkas, lalu pilih file dari perangkat Anda untuk disimpan ke server.
                    </p>
                </div>

                <div class="space-y-3">
                    <div class="p-4 rounded-[8px] bg-[#000000] border border-[#27272A]">
                        <span class="block text-xs font-semibold text-[#A1A1AA] mb-2">Tipe Berkas Didukung</span>
                        <div class="flex flex-wrap gap-1.5">
                            <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-[#191C21] text-white">JPG / PNG / GIF</span>
                            <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-[#191C21] text-white">MP4 / WEBM</span>
                            <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-[#191C21] text-white">MP3 / WAV</span>
                        </div>
                    </div>

                    <div class="p-4 rounded-[8px] bg-[#000000] border border-[#27272A] border-l-2 border-l-[#F97316]">
                        <span class="block text-xs font-semibold text-[#A1A1AA] mb-1">Berkas Dipilih</span>
                        <p id="selected-file-label" class="text-xs font-semibold text-[#F97316] truncate">
                            Belum ada berkas dipilih
                        </p>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Form Unggah -->
            <div class="lg:col-span-7 bg-[#191C21] border border-[#27272A] rounded-[8px] p-[24px] sm:p-8 relative">
                <span class="absolute -bottom-2.5 -right-2 text-[#F97316] font-heading text-sm select-none">+</span>

                <form action="upload_process.php" method="post" enctype="multipart/form-data" class="space-y-5">
                    <div>
                        <label class="block text-xs font-semibold text-white mb-2">
                            Judul File
                        </label>
                        <input type="text" name="title" required placeholder="Contoh: Banner Promosi Produk"
                            class="w-full px-4 py-3 bg-[#000000] text-white placeholder-[#A1A1AA]/50 border border-[#27272A] rounded-[8px] text-sm focus:outline-none focus:border-[#F97316] transition">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-white mb-2">
                            Deskripsi
                        </label>
                        <textarea name="description" rows="4" placeholder="Tambahkan keterangan singkat mengenai berkas..."
                            class="w-full px-4 py-3 bg-[#000000] text-white placeholder-[#A1A1AA]/50 border border-[#27272A] rounded-[8px] text-sm focus:outline-none focus:border-[#F97316] transition"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-white mb-2">
                            Pilih Berkas
                        </label>
                        <input type="file" name="file" id="file-input" required
                            class="w-full text-xs font-medium text-[#A1A1AA] bg-[#000000] border border-[#27272A] rounded-[8px] p-2.5 file:mr-4 file:py-2 file:px-4 file:rounded-[8px] file:border-0 file:text-xs file:font-semibold file:bg-[#F97316] file:text-white hover:file:bg-[#EA580C] cursor-pointer transition">
                    </div>

                    <div class="pt-2 flex items-center gap-3">
                        <button type="submit"
                            class="flex-1 py-3 px-6 bg-[#F97316] hover:bg-[#EA580C] text-white text-sm font-semibold rounded-[8px] transition cursor-pointer">
                            Upload File
                        </button>
                        <a href="list.php"
                            class="py-3 px-5 bg-[#000000] hover:border-[#F97316] text-[#A1A1AA] hover:text-white border border-[#27272A] text-sm font-semibold rounded-[8px] transition">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <!-- Ornamen Strip Bawah -->
    <div class="lexicon-ruler-strip w-full"></div>

    <script>
        const fileInput = document.getElementById('file-input');
        const fileLabel = document.getElementById('selected-file-label');
        if (fileInput && fileLabel) {
            fileInput.addEventListener('change', () => {
                if (fileInput.files && fileInput.files.length > 0) {
                    const f = fileInput.files[0];
                    const kb = (f.size / 1024).toFixed(1);
                    fileLabel.textContent = `${f.name} (${kb} KB)`;
                } else {
                    fileLabel.textContent = 'Belum ada berkas dipilih';
                }
            });
        }
    </script>
</body>
</html>
<?php include 'db.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Multimedia — Latihan 11.1</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Inter:wght@400;500;600;700&family=Space+Mono:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-color: #E5E5E5;
            background-image: radial-gradient(rgba(5, 5, 5, 0.085) 1px, transparent 1px);
            background-size: 16px 16px;
            color: #111827;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 16px;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }
        .font-heading { font-family: 'Cormorant Garamond', Georgia, serif; font-weight: 600; }
        .font-label { font-family: 'Space Mono', monospace; font-size: 12px; font-weight: 600; line-height: 1.2; }
        .sys-card {
            background-color: #EDEDED;
            border: 1px solid rgba(5, 5, 5, 0.1);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 10px 25px -15px rgba(5, 5, 5, 0.12);
        }
        .sys-nested {
            background-color: #E2E2E2;
            border: 1px solid rgba(5, 5, 5, 0.08);
            border-radius: 12px;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between selection:bg-[#050505] selection:text-[#EDEDED]">

    <!-- Header -->
    <header class="border-b border-black/10 bg-[#E5E5E5]/90 backdrop-blur-md">
        <div class="max-w-5xl mx-auto px-6 h-16 flex items-center justify-between gap-3">
            <a href="list.php" class="font-label text-[#4B5563] hover:text-[#050505] transition">
                ← Kembali ke Daftar
            </a>
            <div class="flex items-center gap-2">
                <span class="hidden sm:inline-block font-label px-3 py-1 rounded-full bg-[#EDEDED] border border-black/10 text-[#4B5563] uppercase">
                    Unggah Aset Baru
                </span>
                <a href="../index.php" class="font-label px-4 py-2 rounded-[8px] bg-[#050505] text-[#EDEDED] hover:bg-zinc-800 transition">
                    ← Wrapped
                </a>
            </div>
        </div>
    </header>

    <!-- 2-Column Upload Studio -->
    <main class="max-w-5xl w-full mx-auto px-6 py-12 my-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <!-- Kolom Kiri: Info & Status Berkas -->
            <div class="lg:col-span-5 sys-card flex flex-col justify-between gap-6">
                <div>
                    <span class="font-label px-3 py-1 rounded-full bg-[#050505] text-[#EDEDED] uppercase inline-block mb-4">
                        Latihan 11.1
                    </span>
                    <h1 class="font-heading text-3xl sm:text-4xl font-semibold text-[#111827] leading-tight mb-3">
                        Upload File Multimedia
                    </h1>
                    <p class="text-sm text-[#4B5563]">
                        Isi judul dan deskripsi berkas, lalu pilih file dari perangkat Anda untuk disimpan ke server.
                    </p>
                </div>

                <div class="space-y-3">
                    <div class="p-4 sys-nested">
                        <span class="block font-label text-[#4B5563] uppercase mb-2">Tipe Berkas Didukung</span>
                        <div class="flex flex-wrap gap-1.5">
                            <span class="font-label px-2.5 py-1 rounded-full bg-[#EDEDED] border border-black/10 text-[#111827]">JPG / PNG / GIF</span>
                            <span class="font-label px-2.5 py-1 rounded-full bg-[#EDEDED] border border-black/10 text-[#111827]">MP4 / WEBM</span>
                            <span class="font-label px-2.5 py-1 rounded-full bg-[#EDEDED] border border-black/10 text-[#111827]">MP3 / WAV</span>
                        </div>
                    </div>

                    <div class="p-4 sys-nested border-l-4 border-l-[#050505]">
                        <span class="block font-label text-[#4B5563] uppercase mb-1">Berkas Dipilih</span>
                        <p id="selected-file-label" class="font-label text-[#111827] truncate">
                            Belum ada berkas dipilih
                        </p>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Form Unggah -->
            <div class="lg:col-span-7 sys-card sm:p-8">
                <form action="upload_process.php" method="post" enctype="multipart/form-data" class="space-y-5">
                    <div>
                        <label class="block font-label text-[#111827] uppercase mb-2">
                            Judul File
                        </label>
                        <input type="text" name="title" required placeholder="Contoh: Banner Promosi Produk"
                            class="w-full px-4 py-3 bg-[#E2E2E2] text-[#111827] placeholder-[#4B5563] border border-black/15 rounded-[8px] text-sm focus:outline-none focus:border-[#050505] transition">
                    </div>

                    <div>
                        <label class="block font-label text-[#111827] uppercase mb-2">
                            Deskripsi
                        </label>
                        <textarea name="description" rows="4" placeholder="Tambahkan keterangan singkat mengenai berkas..."
                            class="w-full px-4 py-3 bg-[#E2E2E2] text-[#111827] placeholder-[#4B5563] border border-black/15 rounded-[8px] text-sm focus:outline-none focus:border-[#050505] transition"></textarea>
                    </div>

                    <div>
                        <label class="block font-label text-[#111827] uppercase mb-2">
                            Pilih Berkas
                        </label>
                        <input type="file" name="file" id="file-input" required
                            class="w-full font-label text-[#4B5563] bg-[#E2E2E2] border border-black/15 rounded-[8px] p-2.5 file:mr-4 file:py-2 file:px-4 file:rounded-[8px] file:border-0 file:text-xs file:font-semibold file:bg-[#050505] file:text-[#EDEDED] hover:file:bg-zinc-800 cursor-pointer transition">
                    </div>

                    <div class="pt-2 flex items-center gap-3">
                        <button type="submit"
                            class="flex-1 py-3 px-6 bg-[#050505] hover:bg-zinc-800 text-[#EDEDED] font-label uppercase rounded-[8px] transition cursor-pointer">
                            Upload File
                        </button>
                        <a href="list.php"
                            class="py-3 px-5 bg-[#E2E2E2] hover:bg-white text-[#111827] border border-black/15 font-label uppercase rounded-[8px] transition">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <div class="h-4"></div>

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
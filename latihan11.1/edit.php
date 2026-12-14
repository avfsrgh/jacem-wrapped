<?php
include 'db.php';
$id   = (int) ($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM multimedia_apep WHERE id = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch();
$ext  = strtolower($data['file_type'] ?? '');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit File Multimedia — Lexicon</title>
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
                ID Aset #<?php echo $data['id']; ?>
            </span>
        </div>
    </header>

    <!-- 2-Column Editor Layout -->
    <main class="max-w-5xl w-full mx-auto px-6 py-12 my-auto animate-enter">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-[16px]">
            <!-- Kolom Kiri: Pratinjau File Saat Ini -->
            <div class="lg:col-span-5 bg-[#191C21] border border-[#27272A] rounded-[8px] p-[24px] flex flex-col justify-between relative">
                <span class="absolute -top-2.5 -left-2 text-[#F97316] font-heading text-sm select-none">+</span>

                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-xs font-semibold px-3 py-1 rounded-full bg-[#000000] border border-[#27272A] text-[#F97316]">
                            Berkas Saat Ini
                        </span>
                        <span class="text-xs font-semibold uppercase text-[#A1A1AA]">
                            .<?php echo htmlspecialchars($data['file_type']); ?>
                        </span>
                    </div>

                    <div class="w-full h-56 rounded-[8px] bg-[#000000] border border-[#27272A] overflow-hidden flex items-center justify-center mb-4">
                        <?php
                        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                            echo "<img src='".$data['file_path']."' alt='".htmlspecialchars($data['title'])."' class='w-full h-full object-cover'>";
                        } elseif (in_array($ext, ['mp4', 'webm'])) {
                            echo "<video class='w-full h-full object-contain' controls><source src='".$data['file_path']."' type='video/$ext'></video>";
                        } elseif (in_array($ext, ['mp3', 'wav'])) {
                            echo "<div class='w-full px-4'><audio class='w-full' controls><source src='".$data['file_path']."' type='audio/$ext'></audio></div>";
                        } else {
                            echo "<a href='".$data['file_path']."' target='_blank' class='text-xs font-semibold text-[#F97316] underline'>Buka Berkas Asli</a>";
                        }
                        ?>
                    </div>
                </div>

                <div class="p-4 bg-[#000000] rounded-[8px] border border-[#27272A] border-l-2 border-l-[#F97316]">
                    <span class="block text-xs font-semibold text-[#A1A1AA] mb-1">
                        Lokasi File Tersimpan
                    </span>
                    <a href="<?php echo $data['file_path']; ?>" target="_blank" class="text-xs font-medium text-[#F97316] hover:text-[#EA580C] underline break-all">
                        <?php echo $data['file_path']; ?>
                    </a>
                </div>
            </div>

            <!-- Kolom Kanan: Form Edit -->
            <div class="lg:col-span-7 bg-[#191C21] border border-[#27272A] rounded-[8px] p-[24px] sm:p-8 relative">
                <span class="absolute -bottom-2.5 -right-2 text-[#F97316] font-heading text-sm select-none">+</span>

                <h1 class="font-heading text-2xl sm:text-3xl font-bold text-white leading-tight mb-2">
                    Edit File Multimedia
                </h1>
                <p class="text-sm text-[#A1A1AA] mb-6">
                    Perbarui judul, deskripsi, atau unggah berkas pengganti untuk memperbarui entri ini.
                </p>

                <form action="edit_process.php" method="post" enctype="multipart/form-data" class="space-y-5">
                    <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

                    <div>
                        <label class="block text-xs font-semibold text-white mb-2">
                            Judul File
                        </label>
                        <input type="text" name="title" value="<?php echo htmlspecialchars($data['title']); ?>" required
                            class="w-full px-4 py-3 bg-[#000000] text-white border border-[#27272A] rounded-[8px] text-sm focus:outline-none focus:border-[#F97316] transition">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-white mb-2">
                            Deskripsi
                        </label>
                        <textarea name="description" rows="4"
                            class="w-full px-4 py-3 bg-[#000000] text-white border border-[#27272A] rounded-[8px] text-sm focus:outline-none focus:border-[#F97316] transition"><?php echo htmlspecialchars($data['description']); ?></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-white mb-2">
                            Ganti File (Opsional)
                        </label>
                        <input type="file" name="file"
                            class="w-full text-xs font-medium text-[#A1A1AA] bg-[#000000] border border-[#27272A] rounded-[8px] p-2.5 file:mr-4 file:py-2 file:px-4 file:rounded-[8px] file:border-0 file:text-xs file:font-semibold file:bg-[#F97316] file:text-white hover:file:bg-[#EA580C] cursor-pointer transition">
                    </div>

                    <div class="pt-2 flex items-center gap-3">
                        <button type="submit"
                            class="flex-1 py-3 px-6 bg-[#F97316] hover:bg-[#EA580C] text-white text-sm font-semibold rounded-[8px] transition cursor-pointer">
                            Update Data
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
</body>
</html>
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
    <title>Edit File Multimedia — Latihan 11.1</title>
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
                    ID Aset #<?php echo $data['id']; ?>
                </span>
                <a href="../index.php" class="font-label px-4 py-2 rounded-[8px] bg-[#050505] text-[#EDEDED] hover:bg-zinc-800 transition">
                    ← Wrapped
                </a>
            </div>
        </div>
    </header>

    <!-- 2-Column Editor Layout -->
    <main class="max-w-5xl w-full mx-auto px-6 py-12 my-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            <!-- Kolom Kiri: Pratinjau File Saat Ini -->
            <div class="lg:col-span-5 sys-card flex flex-col justify-between gap-5">
                <div>
                    <div class="flex items-center justify-between mb-4">
                        <span class="font-label px-3 py-1 rounded-full bg-[#050505] text-[#EDEDED] uppercase">
                            Berkas Saat Ini
                        </span>
                        <span class="font-label uppercase text-[#4B5563]">
                            .<?php echo htmlspecialchars($data['file_type']); ?>
                        </span>
                    </div>

                    <div class="w-full h-56 sys-nested overflow-hidden flex items-center justify-center">
                        <?php
                        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                            echo "<img src='".$data['file_path']."' alt='".htmlspecialchars($data['title'])."' class='w-full h-full object-cover'>";
                        } elseif (in_array($ext, ['mp4', 'webm'])) {
                            echo "<video class='w-full h-full object-contain' controls><source src='".$data['file_path']."' type='video/$ext'></video>";
                        } elseif (in_array($ext, ['mp3', 'wav'])) {
                            echo "<div class='w-full px-4'><audio class='w-full' controls><source src='".$data['file_path']."' type='audio/$ext'></audio></div>";
                        } else {
                            echo "<a href='".$data['file_path']."' target='_blank' class='font-label text-[#050505] underline'>Buka Berkas Asli</a>";
                        }
                        ?>
                    </div>
                </div>

                <div class="p-4 sys-nested border-l-4 border-l-[#050505]">
                    <span class="block font-label text-[#4B5563] uppercase mb-1">
                        Lokasi File Tersimpan
                    </span>
                    <a href="<?php echo $data['file_path']; ?>" target="_blank" class="text-xs font-medium text-[#111827] hover:underline break-all">
                        <?php echo $data['file_path']; ?>
                    </a>
                </div>
            </div>

            <!-- Kolom Kanan: Form Edit -->
            <div class="lg:col-span-7 sys-card sm:p-8">
                <h1 class="font-heading text-3xl sm:text-4xl font-semibold text-[#111827] leading-tight mb-2">
                    Edit File Multimedia
                </h1>
                <p class="text-sm text-[#4B5563] mb-6">
                    Perbarui judul, deskripsi, atau unggah berkas pengganti untuk memperbarui entri ini.
                </p>

                <form action="edit_process.php" method="post" enctype="multipart/form-data" class="space-y-5">
                    <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

                    <div>
                        <label class="block font-label text-[#111827] uppercase mb-2">
                            Judul File
                        </label>
                        <input type="text" name="title" value="<?php echo htmlspecialchars($data['title']); ?>" required
                            class="w-full px-4 py-3 bg-[#E2E2E2] text-[#111827] border border-black/15 rounded-[8px] text-sm focus:outline-none focus:border-[#050505] transition">
                    </div>

                    <div>
                        <label class="block font-label text-[#111827] uppercase mb-2">
                            Deskripsi
                        </label>
                        <textarea name="description" rows="4"
                            class="w-full px-4 py-3 bg-[#E2E2E2] text-[#111827] border border-black/15 rounded-[8px] text-sm focus:outline-none focus:border-[#050505] transition"><?php echo htmlspecialchars($data['description']); ?></textarea>
                    </div>

                    <div>
                        <label class="block font-label text-[#111827] uppercase mb-2">
                            Ganti File (Opsional)
                        </label>
                        <input type="file" name="file"
                            class="w-full font-label text-[#4B5563] bg-[#E2E2E2] border border-black/15 rounded-[8px] p-2.5 file:mr-4 file:py-2 file:px-4 file:rounded-[8px] file:border-0 file:text-xs file:font-semibold file:bg-[#050505] file:text-[#EDEDED] hover:file:bg-zinc-800 cursor-pointer transition">
                    </div>

                    <div class="pt-2 flex items-center gap-3">
                        <button type="submit"
                            class="flex-1 py-3 px-6 bg-[#050505] hover:bg-zinc-800 text-[#EDEDED] font-label uppercase rounded-[8px] transition cursor-pointer">
                            Update Data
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
</body>
</html>
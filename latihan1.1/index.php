<?php
include 'koneksi.php';

$message = "";

// Proses Upload hanya berjalan saat form dikirim (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['media_file'])) {
    $title = trim($_POST['title'] ?? '');
    $file = $_FILES['media_file'];

    $fileName = $file['name'] ?? '';
    $fileTmpName = $file['tmp_name'] ?? '';
    $fileSize = (int) ($file['size'] ?? 0);
    $fileError = (int) ($file['error'] ?? 4);

    $allowedImage = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $allowedAudio = ['mp3', 'wav', 'ogg'];
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

    if ($fileError === 0 && is_uploaded_file($fileTmpName)) {
        if (in_array($fileExt, array_merge($allowedImage, $allowedAudio), true)) {
            // Batasan ukuran maksimal 4MB
            if ($fileSize <= 4 * 1024 * 1024) {
                $mimeMap = [
                    'jpg'  => 'image/jpeg',
                    'jpeg' => 'image/jpeg',
                    'png'  => 'image/png',
                    'gif'  => 'image/gif',
                    'webp' => 'image/webp',
                    'mp3'  => 'audio/mpeg',
                    'wav'  => 'audio/wav',
                    'ogg'  => 'audio/ogg',
                ];
                $mimeType = $mimeMap[$fileExt] ?? 'application/octet-stream';
                $rawContent = file_get_contents($fileTmpName);

                if ($rawContent !== false) {
                    $dataUri = 'data:' . $mimeType . ';base64,' . base64_encode($rawContent);

                    try {
                        $stmt = $pdo->prepare("INSERT INTO assets_latihan1 (title, file_name, file_type, file_size) VALUES (?, ?, ?, ?)");
                        $stmt->execute([$title, $dataUri, $fileExt, $fileSize]);
                        $message = "<div class='sys-alert sys-alert-ok mb-6'>Aset multimedia berhasil diunggah ke Supabase!</div>";
                    } catch (PDOException $e) {
                        $message = "<div class='sys-alert sys-alert-err mb-6'>Gagal menyimpan ke database: " . htmlspecialchars($e->getMessage()) . "</div>";
                    }
                } else {
                    $message = "<div class='sys-alert sys-alert-err mb-6'>Gagal membaca file yang dipilih!</div>";
                }
            } else {
                $message = "<div class='sys-alert sys-alert-err mb-6'>Ukuran file terlalu besar! Maksimal 4MB.</div>";
            }
        } else {
            $message = "<div class='sys-alert sys-alert-err mb-6'>Format file tidak didukung! Gunakan Gambar (JPG/PNG/GIF/WEBP) atau Audio (MP3/WAV/OGG).</div>";
        }
    } else {
        $message = "<div class='sys-alert sys-alert-err mb-6'>Terjadi kesalahan saat upload file!</div>";
    }
}

// Ambil data aset dari Supabase
$stmt = $pdo->query("SELECT * FROM assets_latihan1 ORDER BY id DESC");
$assets = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Aset Multimedia — Latihan 1.1</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Inter:wght@400;500;600&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --bg: #E5E5E5;
            --surface: #EDEDED;
            --nested: #E2E2E2;
            --primary: #050505;
            --text-primary: #111827;
            --text-secondary: #4B5563;
        }
        body {
            background-color: var(--bg);
            background-image: radial-gradient(rgba(5,5,5,0.085) 1px, transparent 1px);
            background-size: 16px 16px;
            color: var(--text-primary);
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .font-display { font-family: 'Cormorant Garamond', Georgia, serif; font-weight: 500; }
        .font-label { font-family: 'Space Mono', monospace; font-size: 12px; font-weight: 600; line-height: 1.2; }
        .sys-card {
            background: var(--surface);
            border: 1px solid rgba(5,5,5,0.1);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 10px 25px -15px rgba(5,5,5,0.12);
        }
        .sys-nested {
            background: var(--nested);
            border: 1px solid rgba(5,5,5,0.08);
            border-radius: 12px;
        }
        .sys-alert {
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 14px;
            font-weight: 500;
            border: 1px solid rgba(5,5,5,0.15);
        }
        .sys-alert-ok { background: #EDEDED; color: #111827; border-left: 4px solid #050505; }
        .sys-alert-err { background: #E2E2E2; color: #111827; border: 1px dashed #050505; }
    </style>
</head>
<body class="min-h-screen px-4 py-8 sm:px-6 lg:py-12">

    <div class="max-w-5xl mx-auto space-y-6">
        <header class="sys-card flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="font-label text-[#4B5563] uppercase tracking-wider block mb-1">LATIHAN 1.1 • FONDASI PHP</span>
                <h1 class="font-display text-3xl sm:text-4xl font-semibold text-[#111827] leading-tight">Upload Asset Game &amp; Web Multimedia</h1>
            </div>
            <a href="../index.php" class="font-label inline-flex items-center justify-center px-4 py-2.5 rounded-[8px] bg-[#050505] text-[#EDEDED] hover:bg-zinc-800 transition self-start sm:self-center shrink-0">
                ← Wrapped
            </a>
        </header>

        <?= $message ?>

        <!-- Form Upload -->
        <section class="sys-card space-y-4">
            <div class="flex items-center justify-between border-b border-black/10 pb-3">
                <h2 class="font-display text-2xl font-semibold text-[#111827]">Unggah Aset Baru</h2>
                <span class="font-label px-3 py-1 rounded-full bg-[#E2E2E2] border border-black/10 text-[#4B5563] uppercase">MAKS 4MB</span>
            </div>
            <form action="" method="POST" enctype="multipart/form-data" class="sys-nested p-5 sm:p-6 space-y-5">
                <div class="flex flex-col">
                    <label for="title" class="font-label text-[#111827] uppercase mb-2">Judul / Nama Aset</label>
                    <input type="text" name="title" id="title" required placeholder="Contoh: Background Musik / Karakter Sprite"
                           class="bg-[#EDEDED] border border-black/15 rounded-[8px] px-4 py-3 text-[#111827] placeholder-[#4B5563] focus:outline-none focus:border-[#050505] transition">
                </div>
                <div class="flex flex-col">
                    <label class="font-label text-[#111827] uppercase mb-2">Pilih File (Gambar / Audio)</label>
                    <input type="file" name="media_file" accept=".jpg,.jpeg,.png,.gif,.webp,.mp3,.wav,.ogg" required
                           class="bg-[#EDEDED] border border-black/15 rounded-[8px] px-4 py-2.5 text-sm text-[#4B5563] file:mr-4 file:py-2 file:px-4 file:rounded-[8px] file:border-0 file:text-xs file:font-semibold file:bg-[#050505] file:text-[#EDEDED] hover:file:bg-zinc-800 cursor-pointer transition">
                </div>
                <button type="submit" class="font-label w-full sm:w-auto bg-[#050505] hover:bg-zinc-800 px-6 py-3 rounded-[8px] text-[#EDEDED] uppercase transition cursor-pointer">
                    Unggah Aset
                </button>
            </form>
        </section>

        <!-- Tabel Aset -->
        <section class="sys-card space-y-4">
            <div class="flex items-center justify-between border-b border-black/10 pb-3">
                <h2 class="font-display text-2xl font-semibold text-[#111827]">Daftar Aset Tersimpan di Server</h2>
                <span class="font-label px-3 py-1 rounded-full bg-[#050505] text-[#EDEDED]"><?= count($assets) ?> ITEM</span>
            </div>

            <div class="overflow-x-auto sys-nested">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-black/10 bg-[#EDEDED]/60 text-[#4B5563]">
                            <th class="p-4 font-label uppercase">No</th>
                            <th class="p-4 font-label uppercase">Preview / Media</th>
                            <th class="p-4 font-label uppercase">Judul</th>
                            <th class="p-4 font-label uppercase">Tipe</th>
                            <th class="p-4 font-label uppercase">Ukuran</th>
                            <th class="p-4 font-label uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/10 text-sm">
                        <?php if (empty($assets)): ?>
                            <tr>
                                <td colspan="6" class="p-8 text-center text-[#4B5563]">Belum ada aset yang diunggah.</td>
                            </tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($assets as $asset): ?>
                                <?php
                                $ext = strtolower($asset['file_type']);
                                $rawFile = $asset['file_name'];
                                $fileSrc = (strpos($rawFile, 'data:') === 0) ? $rawFile : 'uploads/' . htmlspecialchars($rawFile);
                                ?>
                                <tr class="hover:bg-[#EDEDED]/60 transition">
                                    <td class="p-4 font-label text-[#4B5563]"><?= sprintf('%02d', $no++) ?></td>
                                    <td class="p-4">
                                        <?php if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)): ?>
                                            <img src="<?= $fileSrc ?>" alt="<?= htmlspecialchars($asset['title']) ?>" class="w-16 h-16 object-cover rounded-[8px] border border-black/15">
                                        <?php elseif (in_array($ext, ['mp3', 'wav', 'ogg'], true)): ?>
                                            <audio controls class="h-9 w-48">
                                                <source src="<?= $fileSrc ?>" type="audio/<?= $ext === 'mp3' ? 'mpeg' : $ext ?>">
                                            </audio>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-4 text-[#111827] font-medium"><?= htmlspecialchars($asset['title']); ?></td>
                                    <td class="p-4">
                                        <span class="font-label bg-[#EDEDED] text-[#111827] px-2.5 py-1 rounded-full border border-black/15 uppercase">
                                            <?= htmlspecialchars($asset['file_type']); ?>
                                        </span>
                                    </td>
                                    <td class="p-4 font-label text-[#4B5563]"><?= number_format($asset['file_size'] / 1024, 2); ?> KB</td>
                                    <td class="p-4">
                                        <button type="button"
                                                data-src="<?= $fileSrc ?>"
                                                onclick="openMediaTab(this.dataset.src)"
                                                class="font-label bg-[#050505] hover:bg-zinc-800 text-[#EDEDED] px-4 py-2 rounded-[8px] transition cursor-pointer">
                                            Buka File
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <script>
        function openMediaTab(src) {
            if (!src.startsWith('data:')) {
                window.open(src, '_blank');
                return;
            }
            const [header, base64Data] = src.split(',');
            const mimeMatch = header.match(/data:(.*?);base64/);
            const mimeType = mimeMatch ? mimeMatch[1] : 'application/octet-stream';
            const byteCharacters = atob(base64Data);
            const byteNumbers = new Array(byteCharacters.length);
            for (let i = 0; i < byteCharacters.length; i++) {
                byteNumbers[i] = byteCharacters.charCodeAt(i);
            }
            const blob = new Blob([new Uint8Array(byteNumbers)], { type: mimeType });
            const blobUrl = URL.createObjectURL(blob);
            window.open(blobUrl, '_blank');
        }
    </script>
</body>
</html>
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
                        $message = "<div class='bg-green-500/20 backdrop-blur-md border border-green-500/50 text-green-300 p-4 rounded-lg mb-6 shadow-lg'>Aset multimedia berhasil diunggah ke Supabase!</div>";
                    } catch (PDOException $e) {
                        $message = "<div class='bg-red-500/20 backdrop-blur-md border border-red-500/50 text-red-300 p-4 rounded-lg mb-6 shadow-lg'>Gagal menyimpan ke database: " . htmlspecialchars($e->getMessage()) . "</div>";
                    }
                } else {
                    $message = "<div class='bg-red-500/20 backdrop-blur-md border border-red-500/50 text-red-300 p-4 rounded-lg mb-6 shadow-lg'>Gagal membaca file yang dipilih!</div>";
                }
            } else {
                $message = "<div class='bg-red-500/20 backdrop-blur-md border border-red-500/50 text-red-300 p-4 rounded-lg mb-6 shadow-lg'>Ukuran file terlalu besar! Maksimal 4MB.</div>";
            }
        } else {
            $message = "<div class='bg-red-500/20 backdrop-blur-md border border-red-500/50 text-red-300 p-4 rounded-lg mb-6 shadow-lg'>Format file tidak didukung! Gunakan Gambar (JPG/PNG/GIF/WEBP) atau Audio (MP3/WAV/OGG).</div>";
        }
    } else {
        $message = "<div class='bg-red-500/20 backdrop-blur-md border border-red-500/50 text-red-300 p-4 rounded-lg mb-6 shadow-lg'>Terjadi kesalahan saat upload file!</div>";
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
    <title>Manajemen Aset Multimedia</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-black via-gray-800 to-gray-500 text-gray-100 min-h-screen p-6 font-sans">

    <div class="max-w-5xl mx-auto bg-white/10 backdrop-blur-xl border border-white/20 p-8 rounded-2xl shadow-[0_8px_32px_0_rgba(255,255,255,0.1)] relative overflow-hidden">
        
        <div class="absolute top-0 left-1/2 transform -translate-x-1/2 w-3/4 h-32 bg-white/5 blur-[80px] rounded-full pointer-events-none"></div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 border-b border-white/20 pb-4">
            <h2 class="text-3xl font-bold text-white drop-shadow-md">Upload Asset Game & Web Multimedia</h2>
            <a href="../index.php" class="text-xs font-semibold bg-white/10 hover:bg-white/20 border border-white/20 px-4 py-2 rounded-lg text-gray-200 transition self-start">
                ← Kembali ke Wrapped
            </a>
        </div>
        
        <?= $message ?>

        <!-- Form Upload -->
        <form action="" method="POST" enctype="multipart/form-data" class="space-y-5 bg-black/40 p-6 rounded-xl border border-white/10 shadow-inner">
            <div class="flex flex-col">
                <label class="mb-2 font-semibold text-gray-200">Judul / Nama Aset:</label>
                <input type="text" name="title" id="title" required placeholder="Contoh: Background Musik / Karakter Sprite"
                       class="bg-black/50 border border-white/20 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-white focus:bg-white/10 transition">
            </div>
            <div class="flex flex-col">
                <label class="mb-2 font-semibold text-gray-200">Pilih File (Gambar/Audio, Maks 4MB):</label>
                <input type="file" name="media_file" accept=".jpg,.jpeg,.png,.gif,.webp,.mp3,.wav,.ogg" required
                       class="bg-black/50 border border-white/20 rounded-lg px-4 py-2 text-gray-300 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-white/20 file:text-white hover:file:bg-white/30 cursor-pointer transition">
            </div>
            <button type="submit" class="w-full sm:w-auto bg-white/20 hover:bg-white/30 border border-white/30 px-6 py-3 rounded-lg font-bold text-white transition shadow-lg backdrop-blur-sm cursor-pointer">
                Unggah Aset
            </button>
        </form>

        <h3 class="text-xl font-bold text-white mt-10 mb-4 drop-shadow-sm">Daftar Aset Tersimpan di Server</h3>
        
        <!-- Tabel Aset -->
        <div class="overflow-x-auto bg-black/40 rounded-xl border border-white/10 p-1 shadow-inner">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white/10 text-gray-200 border-b border-white/20">
                        <th class="p-4 font-semibold rounded-tl-lg">No</th>
                        <th class="p-4 font-semibold">Preview / Media</th>
                        <th class="p-4 font-semibold">Judul</th>
                        <th class="p-4 font-semibold">Tipe</th>
                        <th class="p-4 font-semibold">Ukuran</th>  
                        <th class="p-4 font-semibold rounded-tr-lg">Aksi</th>   
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($assets)): ?>
                        <tr>
                            <td colspan="6" class="p-6 text-center text-gray-400">Belum ada aset yang diunggah.</td>
                        </tr>
                    <?php else: ?>
                        <?php $no = 1; foreach ($assets as $asset): ?>
                            <?php
                            $ext = strtolower($asset['file_type']);
                            $rawFile = $asset['file_name'];
                            $fileSrc = (strpos($rawFile, 'data:') === 0) ? $rawFile : 'uploads/' . htmlspecialchars($rawFile);
                            ?>
                            <tr class="hover:bg-white/5 transition border-b border-white/5 last:border-0">
                                <td class="p-4 text-gray-300"><?= $no++ ?></td>
                                <td class="p-4">
                                    <?php if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)): ?>
                                        <img src="<?= $fileSrc ?>" alt="<?= htmlspecialchars($asset['title']) ?>" class="w-16 h-16 object-cover rounded-md border border-white/20 shadow-sm">
                                    <?php elseif (in_array($ext, ['mp3', 'wav', 'ogg'], true)): ?>
                                        <audio controls class="h-10 w-48 bg-white/10 rounded-full">
                                            <source src="<?= $fileSrc ?>" type="audio/<?= $ext === 'mp3' ? 'mpeg' : $ext ?>">
                                        </audio>
                                    <?php endif; ?>
                                </td>
                                <td class="p-4 text-white font-medium"><?= htmlspecialchars($asset['title']); ?></td>
                                <td class="p-4 text-gray-300">
                                    <span class="bg-white/10 px-2 py-1 rounded text-xs border border-white/20 uppercase tracking-wide">
                                        <?= htmlspecialchars($asset['file_type']); ?>
                                    </span>
                                </td>
                                <td class="p-4 text-gray-300"><?= number_format($asset['file_size'] / 1024, 2); ?> KB</td>
                                <td class="p-4">
                                    <button type="button"
                                            data-src="<?= $fileSrc ?>"
                                            onclick="openMediaTab(this.dataset.src)"
                                            class="text-sm bg-white/10 hover:bg-white/20 border border-white/30 text-white px-4 py-2 rounded-lg transition inline-block backdrop-blur-sm cursor-pointer">
                                        Buka File
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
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
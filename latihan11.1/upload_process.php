<?php
include 'db.php';

$title       = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';

$fileName   = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($_FILES["file"]["name"]));
$uniqueName = time() . "_" . $fileName;
$fileType   = strtolower(pathinfo($uniqueName, PATHINFO_EXTENSION));
$mimeType   = $_FILES["file"]["type"] ?? 'application/octet-stream';

$isSuccess     = false;
$statusTitle   = "";
$statusMessage = "";

$publicUrl = uploadToSupabaseStorage($_FILES["file"]["tmp_name"], $uniqueName, $mimeType);

if ($publicUrl) {
    try {
        $stmt = $pdo->prepare("INSERT INTO multimedia_apep (title, description, file_path, file_type) VALUES (:title, :description, :file_path, :file_type)");
        $stmt->execute([
            ':title'       => $title,
            ':description' => $description,
            ':file_path'   => $publicUrl,
            ':file_type'   => $fileType
        ]);
        $isSuccess     = true;
        $statusTitle   = "File berhasil diupload.";
        $statusMessage = "Berkas \"" . htmlspecialchars($title) . "\" telah tersimpan ke Supabase Storage dan dicatat dalam database.";
    } catch (PDOException $e) {
        $statusTitle   = "Database Error";
        $statusMessage = "Error: " . $e->getMessage();
    }
} else {
    $statusTitle   = "Gagal mengupload file.";
    $statusMessage = "Pastikan bucket 'multimedia-apep' dan Environment Variables Supabase sudah terpasang di Vercel.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Upload — Lexicon</title>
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
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-enter { animation: slideUp 0.45s cubic-bezier(0.22, 1, 0.36, 1) both; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6 selection:bg-[#F97316] selection:text-white">
    <div class="w-full max-w-lg animate-enter">
        <div class="relative bg-[#191C21] text-white rounded-[8px] p-[24px] sm:p-8 border border-[#27272A] border-t-4 <?php echo $isSuccess ? 'border-t-[#F97316]' : 'border-t-red-500'; ?>">
            <span class="absolute -bottom-2.5 -left-2 text-[#F97316] font-heading text-sm select-none">+</span>
            <span class="absolute -bottom-2.5 -right-2 text-[#F97316] font-heading text-sm select-none">+</span>

            <div class="flex items-center gap-3 mb-5">
                <div class="w-10 h-10 rounded-[8px] flex items-center justify-center <?php echo $isSuccess ? 'bg-[#F97316]/15 text-[#F97316]' : 'bg-red-950 text-red-400'; ?>">
                    <?php if ($isSuccess) { ?>
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    <?php } else { ?>
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="15" y1="9" x2="9" y2="15"></line>
                            <line x1="9" y1="9" x2="15" y2="15"></line>
                        </svg>
                    <?php } ?>
                </div>
                <span class="text-xs font-semibold px-3 py-1 rounded-full <?php echo $isSuccess ? 'bg-[#F97316]/15 text-[#F97316]' : 'bg-red-950 text-red-300'; ?>">
                    <?php echo $isSuccess ? 'Berhasil Diunggah' : 'Proses Gagal'; ?>
                </span>
            </div>

            <h2 class="font-heading text-2xl font-bold text-white leading-tight mb-2">
                <?php echo $statusTitle; ?>
            </h2>

            <p class="text-sm text-[#A1A1AA] leading-relaxed mb-8">
                <?php echo $statusMessage; ?>
            </p>

            <div class="flex flex-wrap items-center gap-3">
                <a href="list.php"
                   class="px-5 py-3 bg-[#F97316] hover:bg-[#EA580C] text-white text-xs font-semibold rounded-[8px] transition">
                    Lihat Daftar File
                </a>
                <a href="upload.php"
                   class="px-5 py-3 bg-[#000000] border border-[#27272A] text-white hover:border-[#F97316] hover:text-[#F97316] text-xs font-semibold rounded-[8px] transition">
                    + Upload Lagi
                </a>
            </div>
        </div>
    </div>
</body>
</html>
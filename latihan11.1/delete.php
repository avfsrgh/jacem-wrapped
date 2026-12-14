<?php
include 'db.php';
$id = (int) ($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM multimedia_apep WHERE id = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch();
$file = $data['file_path'] ?? '';

if ($file) {
    deleteFromSupabaseStorage($file);
}

$isSuccess     = false;
$statusTitle   = "";
$statusMessage = "";

try {
    $del = $pdo->prepare("DELETE FROM multimedia_apep WHERE id = :id");
    $del->execute([':id' => $id]);
    $isSuccess     = true;
    $statusTitle   = "File berhasil dihapus.";
    $statusMessage = "Berkas fisik beserta entri data terkait telah dihapus secara permanen.";
} catch (PDOException $e) {
    $statusTitle   = "Gagal menghapus file.";
    $statusMessage = "Error: " . $e->getMessage();
}
?>cmdkey /delete:git:https://github.com

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Hapus — Lexicon</title>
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
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="3 6 5 6 21 6"></polyline>
                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                    </svg>
                </div>
                <span class="text-xs font-semibold px-3 py-1 rounded-full <?php echo $isSuccess ? 'bg-[#F97316]/15 text-[#F97316]' : 'bg-red-950 text-red-300'; ?>">
                    <?php echo $isSuccess ? 'Berkas Dihapus' : 'Gagal Menghapus'; ?>
                </span>
            </div>

            <h2 class="font-heading text-2xl font-bold text-white leading-tight mb-2">
                <?php echo $statusTitle; ?>
            </h2>

            <p class="text-sm text-[#A1A1AA] leading-relaxed mb-8">
                <?php echo $statusMessage; ?>
            </p>

            <a href="list.php"
               class="inline-block px-6 py-3 bg-[#F97316] hover:bg-[#EA580C] text-white text-xs font-semibold rounded-[8px] transition">
                Kembali ke Daftar
            </a>
        </div>
    </div>
</body>
</html>
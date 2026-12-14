<?php
// ==========================================================================
// LOGIKA PEMROSESAN TEXT-TO-SPEECH (TTS) VIA PHP
// ==========================================================================

$text_to_speak = "";
$audio_base64  = "";
$message       = "";
$status        = "";

// Preset kata untuk latihan Flashcard Suara
$flashcards = [
    "Selamat datang di praktikum Jaringan Cerdas Multimedia berbasis PHP.",
    "Sistem mampu mengubah teks menjadi suara secara otomatis.",
    "PHP mengolah data biner audio dan mengirimkannya ke antarmuka web.",
    "Multimedia interaktif meningkatkan efektivitas proses pembelajaran."
];

// Proses saat form dikirimkan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['custom_text'])) {
        $text_to_speak = trim($_POST['custom_text']);
    } elseif (!empty($_POST['flashcard_text'])) {
        $text_to_speak = trim($_POST['flashcard_text']);
    }

    if (!empty($text_to_speak)) {
        $language = "id"; 
        $encoded_text = urlencode($text_to_speak);
        $tts_url = "https://translate.google.com/translate_tts?ie=UTF-8&q={$encoded_text}&tl={$language}&client=tw-ob";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $tts_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)');

        $audio_binary = curl_exec($ch);
        $http_code    = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($http_code === 200 && !empty($audio_binary)) {
            $audio_base64 = 'data:audio/mp3;base64,' . base64_encode($audio_binary);
            $status  = "success";
            $message = "Sintesis suara berhasil diproses.";
        } else {
            $status  = "error";
            $message = "Gagal mengambil data suara dari server TTS (HTTP Status: {$http_code}).";
        }
    } else {
        $status  = "error";
        $message = "Silakan masukkan teks atau pilih salah satu kartu terlebih dahulu.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Narasi (TTS) — Latihan 4.4</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Inter:wght@400;500;600&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-color: #E5E5E5;
            background-image: radial-gradient(rgba(5,5,5,0.085) 1px, transparent 1px);
            background-size: 16px 16px;
            color: #111827;
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        .font-display { font-family: 'Cormorant Garamond', Georgia, serif; font-weight: 500; }
        .font-label { font-family: 'Space Mono', monospace; font-size: 12px; font-weight: 600; line-height: 1.2; }
        .sys-card {
            background: #EDEDED;
            border: 1px solid rgba(5,5,5,0.1);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 10px 25px -15px rgba(5,5,5,0.12);
        }
        .sys-nested {
            background: #E2E2E2;
            border: 1px solid rgba(5,5,5,0.08);
            border-radius: 12px;
        }
    </style>
</head>
<body class="min-h-screen px-4 py-8 sm:px-6 lg:py-12">

    <div class="max-w-5xl mx-auto space-y-6">
        <header class="sys-card flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="font-label text-[#4B5563] uppercase tracking-wider block mb-1">LATIHAN 4.4 • TEXT-TO-SPEECH</span>
                <h1 class="font-display text-3xl sm:text-4xl font-semibold text-[#111827] leading-tight">Sistem Narasi</h1>
                <p class="text-sm text-[#4B5563] mt-1">Antarmuka pemrosesan Text-to-Speech (TTS) via PHP.</p>
            </div>
            <a href="../index.php" class="font-label px-4 py-2.5 rounded-[8px] bg-[#050505] hover:bg-zinc-800 text-[#EDEDED] transition self-start sm:self-center shrink-0">
                ← Wrapped
            </a>
        </header>

        <main class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Left Section: Flashcards -->
            <section class="lg:col-span-6 sys-card space-y-4">
                <div class="flex items-center justify-between border-b border-black/10 pb-3">
                    <h2 class="font-display text-2xl font-semibold text-[#111827]">Data Latih</h2>
                    <span class="font-label px-3 py-1 rounded-full bg-[#E2E2E2] border border-black/10 text-[#4B5563]"><?= count($flashcards) ?> KARTU</span>
                </div>

                <div class="grid grid-cols-1 gap-3">
                    <?php foreach ($flashcards as $index => $card_text): ?>
                        <form action="" method="POST" class="m-0">
                            <input type="hidden" name="flashcard_text" value="<?php echo htmlspecialchars($card_text); ?>">
                            <button type="submit" class="w-full text-left p-5 sys-nested hover:bg-white hover:border-[#050505] transition cursor-pointer">
                                <span class="block font-label uppercase text-[#4B5563] mb-2">
                                    KARTU <?php echo sprintf("%02d", $index + 1); ?>
                                </span>
                                <span class="block text-[#111827] text-sm sm:text-base leading-relaxed">
                                    "<?php echo htmlspecialchars($card_text); ?>"
                                </span>
                            </button>
                        </form>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- Right Section: Custom Input & Result -->
            <div class="lg:col-span-6 space-y-6">
                <section class="sys-card space-y-4">
                    <div class="border-b border-black/10 pb-3">
                        <h2 class="font-display text-2xl font-semibold text-[#111827]">Input Manual</h2>
                    </div>

                    <form action="" method="POST" class="sys-nested p-5 space-y-4">
                        <label for="custom_text" class="block font-label uppercase text-[#111827]">
                            Teks Target
                        </label>
                        <textarea name="custom_text" id="custom_text" rows="4" placeholder="Ketik parameter teks..."
                                  class="w-full bg-[#EDEDED] border border-black/15 rounded-[8px] p-4 text-sm text-[#111827] placeholder-[#4B5563] focus:outline-none focus:border-[#050505] resize-none transition"><?php echo htmlspecialchars($text_to_speak); ?></textarea>
                        <button type="submit" class="font-label bg-[#050505] hover:bg-zinc-800 text-[#EDEDED] h-[44px] px-6 rounded-[8px] uppercase transition w-full sm:w-auto cursor-pointer">
                            Proses Suara
                        </button>
                    </form>
                </section>

                <?php if (!empty($message)): ?>
                    <section class="sys-card">
                        <?php if ($status === 'error'): ?>
                            <div class="sys-nested border-dashed border-[#050505] p-5 flex items-start gap-3">
                                <span class="font-label px-2 py-0.5 rounded-full bg-[#050505] text-[#EDEDED] shrink-0">ERR</span>
                                <p class="text-sm font-medium text-[#111827]"><?php echo $message; ?></p>
                            </div>
                        <?php else: ?>
                            <div class="space-y-4">
                                <div class="flex items-center gap-3">
                                    <span class="font-label px-2.5 py-1 rounded-full bg-[#050505] text-[#EDEDED]">OK</span>
                                    <p class="text-sm font-semibold text-[#111827]"><?php echo $message; ?></p>
                                </div>

                                <?php if (!empty($audio_base64)): ?>
                                    <div class="sys-nested p-4 space-y-3">
                                        <p class="font-label text-[#4B5563] break-words">
                                            &gt; <?php echo htmlspecialchars($text_to_speak); ?>
                                        </p>
                                        <audio controls autoplay class="w-full h-[40px] outline-none">
                                            <source src="<?php echo $audio_base64; ?>" type="audio/mp3">
                                            Browser tidak mendukung audio.
                                        </audio>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </section>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
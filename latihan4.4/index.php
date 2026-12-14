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
    <title>Sistem Narasi - AMOLED Pixel</title>
    
    <!-- Google Fonts: Pixelify Sans, Silkscreen, VT323 -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Pixelify+Sans:wght@400;500;600;700&family=Silkscreen:wght@400;700&family=VT323&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        void: '#000000',
                        surface: '#0A0A0A',
                        surfaceRaised: '#141414',
                        borderDef: '#2A2A2A',
                        borderStr: '#4A4A4A',
                        gray500: '#6B6B6B',
                        gray300: '#A3A3A3',
                        gray100: '#E5E5E5',
                        white: '#FFFFFF'
                    },
                    fontFamily: {
                        display: ['"Pixelify Sans"', 'monospace'],
                        body: ['"Pixelify Sans"', 'monospace'],
                        label: ['"Silkscreen"', 'monospace'],
                        mono: ['"VT323"', 'monospace']
                    }
                }
            }
        }
    </script>
    <style>
        /* Pengaturan Pixel AMOLED Spesifik */
        html, body {
            -webkit-font-smoothing: none;
            font-smooth: never;
        }
        
        .pixel-shadow {
            box-shadow: 4px 4px 0 var(--borderStr);
        }
        .pixel-shadow:hover {
            box-shadow: 6px 6px 0 var(--borderStr);
        }
        .pixel-shadow:active {
            box-shadow: none;
            transform: translate(4px, 4px);
        }
        
        /* Animasi Stepped */
        .stepped-transition {
            transition-property: all;
            transition-duration: 150ms;
            transition-timing-function: steps(4);
        }
        
        /* Kustomisasi Scrollbar (Opsional) */
        ::-webkit-scrollbar {
            width: 12px;
        }
        ::-webkit-scrollbar-track {
            background: #000000;
        }
        ::-webkit-scrollbar-thumb {
            background: #4A4A4A;
            border-radius: 0;
        }
    </style>
</head>
<body class="bg-void text-gray100 font-body text-[18px] leading-[1.6] selection:bg-white selection:text-void">

    <div class="max-w-[1200px] mx-auto px-6 md:px-12 py-12 md:py-24">
        
        <!-- Header -->
        <header class="mb-16 md:mb-24 border-b-2 border-borderDef pb-8">
            <h1 class="font-display font-bold text-[40px] md:text-[56px] text-white mb-4 uppercase">
                Sistem Narasi
            </h1>
            <p class="text-gray300 text-[18px] max-w-[60ch]">
                Antarmuka pemrosesan Text-to-Speech (TTS) via PHP.
            </p>
        </header>

        <!-- Main Content Layout (12 Columns) -->
        <main class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">
            
            <!-- Left Section: Flashcards (Span 6) -->
            <div class="lg:col-span-6 space-y-8">
                <section>
                    <div class="border-b-2 border-borderStr pb-4 mb-6">
                        <h2 class="font-display font-semibold text-[24px] text-white">DATA LATIH</h2>
                    </div>
                    
                    <div class="grid grid-cols-1 gap-4">
                        <?php foreach ($flashcards as $index => $card_text): ?>
                            <form action="" method="POST" class="m-0">
                                <input type="hidden" name="flashcard_text" value="<?php echo htmlspecialchars($card_text); ?>">
                                <!-- Card: bg Surface, border 2px, radius 0 -->
                                <button type="submit" class="w-full text-left p-6 bg-surface border-2 border-borderDef rounded-none hover:border-white hover:bg-surfaceRaised stepped-transition outline-none">
                                    <span class="block font-label text-[12px] uppercase text-gray300 mb-3 tracking-[0.08em]">
                                        KARTU <?php echo sprintf("%02d", $index + 1); ?>
                                    </span>
                                    <span class="block text-gray100 text-[18px] leading-[1.6]">
                                        "<?php echo htmlspecialchars($card_text); ?>"
                                    </span>
                                </button>
                            </form>
                        <?php endforeach; ?>
                    </div>
                </section>
            </div>

            <!-- Right Section: Custom Input & Result (Span 6) -->
            <div class="lg:col-span-6 space-y-12 mt-8 lg:mt-0">
                
                <section>
                    <div class="border-b-2 border-borderStr pb-4 mb-6">
                        <h2 class="font-display font-semibold text-[24px] text-white">INPUT MANUAL</h2>
                    </div>
                    
                    <!-- Input Form -->
                    <form action="" method="POST" class="bg-surface border-2 border-borderDef p-6 md:p-8">
                        <label for="custom_text" class="block font-label text-[16px] tracking-[0.08em] uppercase text-gray100 mb-4">
                            TEKS TARGET
                        </label>
                        <!-- Textarea: bg Void, border tebal 2px -->
                        <textarea name="custom_text" id="custom_text" rows="4" placeholder="KETIK PARAMETER TEKS..."
                                  class="w-full bg-void border-2 border-borderStr rounded-none p-4 text-[18px] font-body text-white placeholder-gray500 focus:outline-none focus:border-white caret-white resize-none mb-6 stepped-transition"><?php echo htmlspecialchars($text_to_speak); ?></textarea>
                        
                        <div class="flex">
                            <!-- Tombol Primary: Pixel shadow, uppercase -->
                            <button type="submit" class="bg-white text-void border-2 border-white font-label text-[18px] h-[48px] px-[24px] rounded-none uppercase pixel-shadow stepped-transition outline-none w-full md:w-auto">
                                PROSES SUARA
                            </button>
                        </div>
                    </form>
                </section>

                <!-- Audio Result Output -->
                <?php if (!empty($message)): ?>
                    <section>
                        <?php if ($status === 'error'): ?>
                            <!-- Status Error: border putus-putus -->
                            <div class="border-2 border-dashed border-white p-6">
                                <div class="flex items-start gap-4">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="miter" stroke-linecap="square" class="text-white shrink-0">
                                        <path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                    </svg>
                                    <p class="font-body text-[18px] text-white uppercase"><?php echo $message; ?></p>
                                </div>
                            </div>
                        <?php else: ?>
                            <!-- Status Success -->
                            <div class="bg-surface border-2 border-borderDef p-6 md:p-8">
                                <div class="flex items-center gap-4 mb-6">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="miter" stroke-linecap="square" class="text-white shrink-0">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                    <p class="font-body text-[18px] text-white uppercase"><?php echo $message; ?></p>
                                </div>

                                <?php if (!empty($audio_base64)): ?>
                                    <div class="bg-void border-2 border-borderStr p-4">
                                        <p class="text-gray300 font-mono text-[16px] leading-[1.5] mb-4 break-words">
                                            > <?php echo htmlspecialchars($text_to_speak); ?>_
                                        </p>
                                        <!-- Audio Player: difilter invert & grayscale agar tetap nge-blend di mode gelap -->
                                        <audio controls autoplay class="w-full h-[40px] outline-none grayscale invert contrast-200">
                                            <source src="<?php echo $audio_base64; ?>" type="audio/mp3">
                                            BROWSER TIDAK MENDUKUNG AUDIO.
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
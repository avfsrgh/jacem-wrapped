<?php
session_start();

// ===========================================================================
// 1. DAFTAR TARGET OBJEK GAME (Kata kunci AI & Label Bahasa Indonesia)
// ===========================================================================
$daftar_target = [
    'cat'                => 'Kucing',
    'dog'                => 'Anjing',
    'banana'             => 'Pisang',
    'sports car'         => 'Mobil Balap / Mobil',
    'coffee mug'         => 'Cangkir Kopi',
    'laptop'             => 'Laptop / Komputer',
    'acoustic guitar'    => 'Gitar',
    'cellular telephone' => 'Handphone / HP',
    'water bottle'       => 'Botol Minum'
];

// Logika Acak Target: Jika tombol "Ganti Misi" diklik ATAU target belum ada di session
if (isset($_GET['reset']) || !isset($_SESSION['target_key'])) {
    $random_key = array_rand($daftar_target);
    $_SESSION['target_key']   = $random_key;
    $_SESSION['target_label'] = $daftar_target[$random_key];

    // Redirect sederhana untuk membersihkan query string ?reset=1
    if (isset($_GET['reset'])) {
        header("Location: index.php");
        exit;
    }
}

$target_key   = $_SESSION['target_key'];   // Keyword Bahasa Inggris untuk AI
$target_label = $_SESSION['target_label']; // Label Tampilan Bahasa Indonesia

$message = "";
$status = "";

// ===========================================================================
// 2. LOGIKA VALIDASI GAME PADA BACKEND PHP
// ===========================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ai_label'])) {
    $detected_label = strtolower(trim($_POST['ai_label']));
    $confidence = isset($_POST['ai_confidence']) ? $_POST['ai_confidence'] : '0';

    if (!empty($detected_label)) {
        // Pengecekan kecocokan keyword target pada hasil AI
        if (stripos($detected_label, $target_key) !== false || stripos($detected_label, explode(' ', $target_key)[0]) !== false) {
            $status = "success";
            $message = "BERHASIL! AI mendeteksi " . strtoupper($detected_label) . " dengan keyakinan " . $confidence . "%!";

            // Otomatis acak target baru untuk ronde berikutnya setelah berhasil
            $random_key = array_rand($daftar_target);
            $_SESSION['target_key']   = $random_key;
            $_SESSION['target_label'] = $daftar_target[$random_key];
        } else {
            $status = "danger";
            $message = "SALAH! Gambar terdeteksi sebagai '" . strtoupper($detected_label) . "', padahal targetnya adalah " . strtoupper($target_label) . ".";
        }
    } else {
        $status = "warning";
        $message = "AI tidak menemukan objek yang dikenali pada gambar.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game AI Vision - Lexicon Design</title>
    
    <!-- Pustaka AI TensorFlow.js & MobileNet -->
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow-models/mobilenet"></script>

    <!-- Google Fonts: Inter, Playfair Display, JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;600&family=Playfair+Display:ital,wght@0,400;1,400&display=swap" rel="stylesheet">

    <style>
        /* =================================================================
           LEXICON FOR CREATORS DESIGN TOKENS 
           ================================================================= */
        :root {
            --color-primary: #F97316;
            --color-secondary: #000000;
            --color-accent: #EA580C;
            --color-bg: #000000;
            --color-surface: #191C21;
            --color-text-primary: #FFFFFF;
            --color-text-secondary: #A1A1AA;
            --color-border: #27272A;

            --font-display: "Inter", sans-serif;
            --font-body: "Playfair Display", serif;
            --font-label: "JetBrains Mono", monospace;

            --space-base: 8px;
            --space-gap: 16px;
            --space-card: 24px;
            --space-section: 80px;

            --radius-card: 8px;
            --radius-control: 8px;
            --radius-pill: 9999px;
        }

        * { box-sizing: border-box; }

        body { 
            background-color: var(--color-bg); 
            color: var(--color-text-primary); 
            font-family: var(--font-body);
            font-size: 16px;
            line-height: 1.6;
            margin: 0; 
            padding: 60px 20px;
            min-height: 100vh;
        }

        .container { 
            max-width: 500px; 
            margin: auto; 
        }

        /* Typography */
        h1, h2, h3, h4 {
            font-family: var(--font-display);
            font-weight: 500;
            margin: 0;
            color: var(--color-text-primary);
        }
        
        h2 { 
            font-size: 40px; 
            line-height: 1.04;
            letter-spacing: -1px;
            margin-bottom: var(--space-base); 
            text-align: center;
        }

        .subtitle { 
            color: var(--color-text-secondary); 
            font-size: 16px; 
            margin-bottom: 40px; 
            text-align: center;
        }

        /* Cards */
        .card { 
            background: var(--color-surface); 
            border: 1px solid var(--color-border); 
            border-radius: var(--radius-card); 
            padding: var(--space-card); 
            margin-bottom: var(--space-gap); 
            box-shadow: 0 4px 20px rgba(0,0,0,0.5);
        }

        /* Mission Specifics */
        .mission-label {
            font-family: var(--font-label);
            font-size: 12px;
            font-weight: 600;
            color: var(--color-text-secondary);
            margin-bottom: 12px;
            display: block;
            text-transform: uppercase;
        }

        .target-display {
            font-family: var(--font-display);
            font-size: 32px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--color-text-primary);
        }

        .ai-keyword {
            font-family: var(--font-label);
            background: var(--color-bg);
            color: var(--color-primary);
            padding: 4px 8px;
            border-radius: 4px;
            border: 1px solid var(--color-border);
            font-size: 13px;
        }

        /* Buttons */
        .btn-outline, .btn-primary { 
            font-family: var(--font-display);
            font-size: 14px;
            font-weight: 500;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-outline {
            background: transparent;
            color: var(--color-text-primary);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-pill);
            padding: 8px 16px;
            margin-top: 24px;
        }
        .btn-outline:hover { background: var(--color-border); }

        .btn-primary {
            background: var(--color-primary);
            color: var(--color-text-primary);
            border-radius: var(--radius-control);
            padding: 14px 24px;
            width: 100%;
            margin-top: 24px;
            box-shadow: 0 4px 14px 0 rgba(249, 115, 22, 0.39);
        }
        .btn-primary:hover:not(:disabled) {
            background: var(--color-accent);
        }
        .btn-primary:disabled { 
            background: var(--color-border); 
            color: var(--color-text-secondary); 
            box-shadow: none;
            cursor: not-allowed; 
        }

        /* Form Elements */
        label {
            font-family: var(--font-label);
            font-size: 12px;
            font-weight: 600;
            color: var(--color-text-secondary);
            margin-bottom: 8px;
            display: block;
        }

        input[type="file"] {
            font-family: var(--font-label);
            display: block;
            width: 100%;
            padding: 12px;
            font-size: 14px;
            color: var(--color-text-primary);
            border: 1px dashed var(--color-border);
            border-radius: var(--radius-control);
            background: var(--color-bg);
            cursor: pointer;
        }
        input[type="file"]::-webkit-file-upload-button {
            font-family: var(--font-display);
            background: var(--color-surface);
            color: var(--color-text-primary);
            border: 1px solid var(--color-border);
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            margin-right: 12px;
            font-weight: 500;
        }

        #preview { 
            max-height: 250px; 
            display: none; 
            margin: 24px auto 0; 
            border-radius: var(--radius-control); 
            width: 100%;
            object-fit: contain;
            background: var(--color-bg);
            border: 1px solid var(--color-border);
        }

        #loading_status { 
            font-family: var(--font-label);
            font-size: 13px; 
            color: var(--color-primary); 
            display: none; 
            margin-top: 16px;
            text-align: center;
        }

        /* Result Alerts */
        .result-card {
            border-radius: var(--radius-card); 
            padding: 16px; 
            margin-top: 24px; 
            font-family: var(--font-body);
            font-size: 16px;
        }
        .result-card h4 { 
            font-family: var(--font-display);
            font-size: 14px; 
            margin: 0 0 8px 0; 
        }
        .result-card.success { 
            background: rgba(249, 115, 22, 0.1); 
            border: 1px solid var(--color-primary); 
            color: #FFDCC3;
        }
        .result-card.danger { 
            background: rgba(255, 68, 68, 0.1); 
            border: 1px solid #FF4444; 
            color: #FFD5D5;
        }
        .result-card.warning { 
            background: var(--color-bg); 
            border: 1px solid var(--color-border); 
            color: var(--color-text-secondary);
        }
    </style>
</head>
<body>

    <main class="container">
        <h2>Vision AI</h2>
        <p class="subtitle">Powered by Lexicon Architecture</p>

        <!-- Box Target Misi Acak -->
        <div class="card">
            <span class="mission-label">Target Object</span>
            <div class="target-display">
                <?php echo strtoupper($target_label); ?>
            </div>
            <p style="margin: 0; color: var(--color-text-secondary); font-family: var(--font-body);">
                Model Keyword: <span class="ai-keyword"><?php echo $target_key; ?></span>
            </p>

            <a href="index.php?reset=1" class="btn-outline">Refresh Target</a>
        </div>

        <!-- Form Upload -->
        <div class="card">
            <form id="game_form" action="" method="POST">
                <div>
                    <label for="image_input">UPLOAD IMAGE DATA</label>
                    <input type="file" id="image_input" accept="image/*" onchange="processImage(event)" required>
                </div>

                <img id="preview" src="#" alt="Preview">
                <p id="loading_status">Processing via MobileNet...</p>

                <input type="hidden" name="ai_label" id="ai_label">
                <input type="hidden" name="ai_confidence" id="ai_confidence">

                <button type="submit" id="submit_btn" class="btn-primary" disabled>Analyze Image</button>
            </form>
        </div>

        <!-- Alert Hasil -->
        <?php if (!empty($message)): ?>
            <div class="result-card <?php echo $status; ?>">
                <h4>Evaluation Result</h4>
                <p style="margin: 0;"><?php echo $message; ?></p>
            </div>
        <?php endif; ?>
    </main>

    <script>
        let model = null;

        async function loadModel() {
            model = await mobilenet.load();
            console.log("Model AI MobileNet Siap!");
        }
        loadModel();

        async function processImage(event) {
            const file = event.target.files[0];
            if (!file) return;

            const preview = document.getElementById('preview');
            const loading = document.getElementById('loading_status');
            const submitBtn = document.getElementById('submit_btn');

            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';

            if (!model) {
                alert("Model AI masih dimuat, mohon tunggu sebentar...");
                return;
            }

            loading.style.display = 'block';
            submitBtn.disabled = true;
            submitBtn.textContent = 'Processing...';

            preview.onload = async () => {
                const predictions = await model.classify(preview);
                loading.style.display = 'none';

                if (predictions.length > 0) {
                    const topPrediction = predictions[0];
                    document.getElementById('ai_label').value = topPrediction.className;
                    document.getElementById('ai_confidence').value = Math.round(topPrediction.probability * 100);

                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Analyze Image';
                }
            };
        }
    </script>
</body>
</html>
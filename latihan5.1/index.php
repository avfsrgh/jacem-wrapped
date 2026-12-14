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
    <title>Vision AI Object Hunt — Latihan 5.1</title>
    
    <!-- Pustaka AI TensorFlow.js & MobileNet -->
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow-models/mobilenet"></script>

    <!-- Google Fonts: Cormorant Garamond, Inter, Space Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Inter:wght@400;500;600&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --color-primary: #050505;
            --color-secondary: #EDEDED;
            --color-accent: #050505;
            --color-bg: #E5E5E5;
            --color-surface: #EDEDED;
            --color-nested: #E2E2E2;
            --color-text-primary: #111827;
            --color-text-secondary: #4B5563;
            --color-border: rgba(5, 5, 5, 0.1);

            --font-display: "Cormorant Garamond", Georgia, serif;
            --font-body: "Inter", sans-serif;
            --font-label: "Space Mono", monospace;

            --radius-card: 16px;
            --radius-nested: 12px;
            --radius-control: 8px;
            --radius-pill: 9999px;
        }

        * { box-sizing: border-box; }

        body {
            background-color: var(--color-bg);
            background-image: radial-gradient(rgba(5, 5, 5, 0.085) 1px, transparent 1px);
            background-size: 16px 16px;
            color: var(--color-text-primary);
            font-family: var(--font-body);
            font-size: 16px;
            line-height: 1.6;
            margin: 0;
            padding: 36px 20px 60px;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        .container {
            max-width: 640px;
            margin: auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .page-header {
            background: var(--color-surface);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-card);
            padding: 20px 24px;
            box-shadow: 0 10px 25px -15px rgba(5, 5, 5, 0.12);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .eyebrow {
            font-family: var(--font-label);
            font-size: 12px;
            font-weight: 600;
            color: var(--color-text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            display: block;
            margin-bottom: 4px;
        }

        h1, h2, h3, h4 {
            font-family: var(--font-display);
            font-weight: 600;
            margin: 0;
            color: var(--color-text-primary);
        }

        .page-header h2 {
            font-size: 36px;
            line-height: 1.05;
        }

        .subtitle {
            color: var(--color-text-secondary);
            font-size: 14px;
            margin: 4px 0 0;
        }

        .back-btn {
            font-family: var(--font-label);
            font-size: 12px;
            font-weight: 600;
            background: var(--color-primary);
            color: var(--color-secondary);
            padding: 10px 16px;
            border-radius: var(--radius-control);
            text-decoration: none;
            transition: opacity 0.2s ease;
        }
        .back-btn:hover { opacity: 0.85; }

        .card {
            background: var(--color-surface);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-card);
            padding: 24px;
            box-shadow: 0 10px 25px -15px rgba(5, 5, 5, 0.12);
        }

        .mission-label {
            font-family: var(--font-label);
            font-size: 12px;
            font-weight: 600;
            color: var(--color-text-secondary);
            margin-bottom: 10px;
            display: block;
            text-transform: uppercase;
        }

        .mission-box {
            background: var(--color-nested);
            border: 1px solid rgba(5, 5, 5, 0.08);
            border-radius: var(--radius-nested);
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .target-display {
            font-family: var(--font-display);
            font-size: 36px;
            font-weight: 600;
            line-height: 1.1;
            color: var(--color-text-primary);
        }

        .ai-keyword {
            font-family: var(--font-label);
            background: var(--color-primary);
            color: var(--color-secondary);
            padding: 3px 10px;
            border-radius: var(--radius-pill);
            font-size: 12px;
            font-weight: 600;
        }

        .btn-outline, .btn-primary {
            font-family: var(--font-label);
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-outline {
            background: var(--color-surface);
            color: var(--color-text-primary);
            border: 1px solid rgba(5, 5, 5, 0.2);
            border-radius: var(--radius-pill);
            padding: 9px 18px;
            margin-top: 16px;
        }
        .btn-outline:hover { background: #FFFFFF; border-color: var(--color-primary); }

        .btn-primary {
            background: var(--color-primary);
            color: var(--color-secondary);
            border-radius: var(--radius-control);
            padding: 14px 24px;
            width: 100%;
            margin-top: 20px;
        }
        .btn-primary:hover:not(:disabled) { opacity: 0.88; }
        .btn-primary:disabled {
            background: #D4D4D8;
            color: var(--color-text-secondary);
            cursor: not-allowed;
        }

        label {
            font-family: var(--font-label);
            font-size: 12px;
            font-weight: 600;
            color: var(--color-text-primary);
            margin-bottom: 10px;
            display: block;
            text-transform: uppercase;
        }

        input[type="file"] {
            font-family: var(--font-label);
            display: block;
            width: 100%;
            padding: 14px;
            font-size: 12px;
            color: var(--color-text-secondary);
            border: 1px dashed rgba(5, 5, 5, 0.3);
            border-radius: var(--radius-control);
            background: var(--color-nested);
            cursor: pointer;
        }
        input[type="file"]::-webkit-file-upload-button {
            font-family: var(--font-label);
            background: var(--color-primary);
            color: var(--color-secondary);
            border: none;
            padding: 8px 14px;
            border-radius: var(--radius-control);
            cursor: pointer;
            font-size: 11px;
            margin-right: 12px;
            font-weight: 600;
        }

        #preview {
            max-height: 280px;
            display: none;
            margin: 20px auto 0;
            border-radius: var(--radius-nested);
            width: 100%;
            object-fit: contain;
            background: var(--color-nested);
            border: 1px solid var(--color-border);
        }

        #loading_status {
            font-family: var(--font-label);
            font-size: 12px;
            color: var(--color-text-primary);
            display: none;
            margin-top: 14px;
            text-align: center;
        }

        .result-card {
            border-radius: var(--radius-card);
            padding: 20px 24px;
            font-family: var(--font-body);
            font-size: 15px;
            box-shadow: 0 10px 25px -15px rgba(5, 5, 5, 0.12);
        }
        .result-card h4 {
            font-family: var(--font-label);
            font-size: 12px;
            text-transform: uppercase;
            margin: 0 0 6px 0;
        }
        .result-card.success {
            background: var(--color-primary);
            color: var(--color-secondary);
            border: 1px solid var(--color-primary);
        }
        .result-card.success h4 { color: var(--color-secondary); }
        .result-card.danger {
            background: var(--color-nested);
            border: 1px dashed var(--color-primary);
            color: var(--color-text-primary);
        }
        .result-card.warning {
            background: var(--color-surface);
            border: 1px solid var(--color-border);
            color: var(--color-text-secondary);
        }
    </style>
</head>
<body>

    <main class="container">
        <header class="page-header">
            <div>
                <span class="eyebrow">Latihan 5.1 • TensorFlow.js &amp; MobileNet</span>
                <h2>Vision AI Object Hunt</h2>
                <p class="subtitle">Deteksi objek real-time berbasis klasifikasi gambar browser.</p>
            </div>
            <a href="../index.php" class="back-btn">← Wrapped</a>
        </header>

        <!-- Box Target Misi Acak -->
        <div class="card">
            <span class="mission-label">Target Object</span>
            <div class="mission-box">
                <div class="target-display">
                    <?php echo strtoupper($target_label); ?>
                </div>
                <p style="margin: 0; color: var(--color-text-secondary); font-size: 14px;">
                    Model Keyword: <span class="ai-keyword"><?php echo $target_key; ?></span>
                </p>
            </div>

            <a href="index.php?reset=1" class="btn-outline">Refresh Target</a>
        </div>

        <!-- Form Upload -->
        <div class="card">
            <form id="game_form" action="" method="POST">
                <div>
                    <label for="image_input">Upload Image Data</label>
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
<?php
// Inisialisasi variabel hasil
$result = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetUrl = trim($_POST['url'] ?? '');

    // Validasi URL sederhana
    if (!preg_match("~^(?:f|ht)tps?://~i", $targetUrl)) {
        $targetUrl = "https://" . $targetUrl;
    }

    $parsedUrl = parse_url($targetUrl);
    $domain = $parsedUrl['host'] ?? '';

    if ($domain) {
        // --- 1. DETEKSI JARINGAN (IP & Latensi) ---
        $ip = gethostbyname($domain);

        // Ukur latensi menggunakan fsockopen ke port 80/443
        $startTime = microtime(true);
        $port = ($parsedUrl['scheme'] === 'https') ? 443 : 80;
        $connection = @fsockopen($domain, $port, $errno, $errstr, 2);
        $latency = 0;

        if ($connection) {
            $latency = round((microtime(true) - $startTime) * 1000, 2); // dalam milidetik (ms)
            fclose($connection);
        } else {
            $latency = -1; // Timeout / Gagal terhubung
        }

        // --- 2. DETEKSI HARDWARE & SERVER (Header Fingerprinting) ---
        $ch = curl_init($targetUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, true);
        curl_setopt($ch, CURLOPT_NOBODY, true); // Hanya ambil header agar cepat
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        $headersResponse = curl_exec($ch);
        $curlInfo = curl_getinfo($ch);
        curl_close($ch);

        $serverHeader = $curlInfo['primary_ip'] ?? $ip;
        $httpCode = $curlInfo['http_code'] ?? 0;

        // Ekstrak Server Software dari Header
        preg_match('/Server: (.*)/i', $headersResponse, $matches);
        $serverSoftware = $matches[1] ?? 'Unknown / Hidden';

        // --- 3. LOGIKA "AI" / RULE-BASED ESTIMATOR HARDWARE & JARINGAN ---
        // Karena kita tidak bisa membobol hardware asli, AI sederhana menebak berdasarkan Latensi & Server Header
        $aiScore = 100;
        $predictedHardware = "Standard Cloud Instance (2 vCPU, 4GB RAM)";
        $networkQuality = "Excellent";

        if ($latency > 300 || $latency == -1) {
            $aiScore -= 40;
            $networkQuality = "Poor / High Congestion";
        } elseif ($latency > 150) {
            $aiScore -= 20;
            $networkQuality = "Moderate / Average";
        }

        // Prediksi hardware berdasarkan jenis web server / response time
        if (stripos($serverSoftware, 'cloudflare') !== false) {
            $predictedHardware = "Edge CDN Network (Distributed Proxy)";
        } elseif (stripos($serverSoftware, 'nginx') !== false && $latency < 50) {
            $predictedHardware = "High-Performance Dedicated Server (SSD, Optimized RAM)";
        } elseif ($httpCode >= 400) {
            $aiScore -= 30;
            $predictedHardware = "Server Down / Restricted Access";
        }

        $result = [
            'domain' => $domain,
            'ip' => $ip,
            'latency' => $latency,
            'http_code' => $httpCode,
            'server_software' => trim($serverSoftware),
            'ai_score' => $aiScore,
            'network_quality' => $networkQuality,
            'predicted_hardware' => $predictedHardware
        ];
    } else {
        $error = "Domain tidak valid. Silakan masukkan URL yang benar.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>AI Web Network & Server Scanner — Latihan 3.3</title>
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

    <div class="max-w-4xl mx-auto space-y-6">
        <header class="sys-card flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="font-label text-[#4B5563] uppercase tracking-wider block mb-1">LATIHAN 3.3 • LOGIKA &amp; DATA</span>
                <h1 class="font-display text-3xl sm:text-4xl font-semibold text-[#111827] leading-tight">AI Network &amp; Server Scanner</h1>
            </div>
            <a href="../index.php" class="font-label px-4 py-2.5 rounded-[8px] bg-[#050505] hover:bg-zinc-800 text-[#EDEDED] transition self-start sm:self-center shrink-0">
                ← Wrapped
            </a>
        </header>

        <section class="sys-card space-y-4">
            <p class="text-sm text-[#4B5563]">Praktikum Jaringan Cerdas Multimedia: Deteksi jaringan &amp; hardware server target via PHP.</p>
            <form method="POST" class="sys-nested p-4 sm:p-5 flex flex-col sm:flex-row gap-3">
                <input type="text" name="url" placeholder="Contoh: github.com atau google.com" required
                       class="flex-1 bg-[#EDEDED] border border-black/15 rounded-[8px] px-4 py-3 text-[#111827] placeholder-[#4B5563] focus:outline-none focus:border-[#050505] transition">
                <button type="submit" class="font-label bg-[#050505] hover:bg-zinc-800 px-8 py-3 rounded-[8px] text-[#EDEDED] uppercase transition cursor-pointer">
                    Scan Target
                </button>
            </form>
        </section>

        <?php if ($error): ?>
            <div class="sys-nested border-dashed border-[#050505] p-4 text-sm font-medium text-[#111827]">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <?php if ($result): ?>
            <section class="sys-card space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-black/10 pb-4">
                    <div>
                        <span class="font-label text-[#4B5563] uppercase block mb-1">HASIL ANALISIS</span>
                        <h2 class="font-display text-2xl sm:text-3xl font-semibold text-[#111827]"><?= htmlspecialchars($result['domain']) ?></h2>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <span class="font-label px-3 py-1 rounded-full bg-[#E2E2E2] border border-black/10 text-[#111827]">IP: <?= $result['ip'] ?></span>
                        <span class="font-label px-3 py-1 rounded-full bg-[#050505] text-[#EDEDED]">HTTP <?= $result['http_code'] ?></span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="sys-nested p-5">
                        <span class="font-label text-[#4B5563] uppercase block mb-2">Latensi Jaringan</span>
                        <p class="font-display text-3xl font-semibold text-[#111827]"><?= $result['latency'] === -1 ? 'Timeout' : $result['latency'] . ' ms' ?></p>
                    </div>
                    <div class="sys-nested p-5">
                        <span class="font-label text-[#4B5563] uppercase block mb-2">Kualitas Jaringan (AI)</span>
                        <p class="text-base font-semibold text-[#111827] mt-1"><?= $result['network_quality'] ?></p>
                    </div>
                    <div class="sys-nested p-5">
                        <span class="font-label text-[#4B5563] uppercase block mb-2">Skor Kesehatan</span>
                        <p class="font-display text-3xl font-semibold text-[#111827]"><?= $result['ai_score'] ?> / 100</p>
                    </div>
                </div>

                <div class="sys-nested p-5 space-y-2">
                    <h3 class="font-label uppercase text-[#111827] border-b border-black/10 pb-2">Estimasi Server &amp; Hardware (Rule-Based AI)</h3>
                    <p class="text-sm text-[#4B5563]"><strong class="text-[#111827]">Web Server Signature:</strong> <?= htmlspecialchars($result['server_software']) ?></p>
                    <p class="text-sm text-[#4B5563]"><strong class="text-[#111827]">Prediksi Kapasitas Hardware:</strong> <?= $result['predicted_hardware'] ?></p>
                </div>
            </section>
        <?php endif; ?>
    </div>
</body>
</html>
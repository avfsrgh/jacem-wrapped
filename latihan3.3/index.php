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
    <title>AI Web Network & Server Scanner</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-black via-gray-900 to-gray-800 text-gray-100 min-h-screen p-6 font-sans">
    
    <!-- Elemen dekoratif untuk memperkuat efek kaca -->
    <div class="fixed top-20 left-20 w-72 h-72 bg-gray-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 pointer-events-none"></div>
    <div class="fixed bottom-20 right-20 w-72 h-72 bg-white rounded-full mix-blend-overlay filter blur-3xl opacity-10 pointer-events-none"></div>

    <div class="max-w-3xl mx-auto relative z-10">
        <h1 class="text-3xl font-bold mb-2 text-white drop-shadow-md">AI Network & Server Scanner</h1>
        <p class="text-gray-400 mb-8 drop-shadow-sm">Praktikum Jaringan Cerdas Multimedia: Deteksi Jaringan & Hardware Server Target via PHP.</p>

        <!-- Form Input (Frosted Glass) -->
        <form method="POST" class="bg-white/5 backdrop-blur-lg border border-white/10 p-6 rounded-2xl shadow-2xl mb-6 flex flex-col sm:flex-row gap-4">
            <input type="text" name="url" placeholder="Contoh: github.com atau google.com" required
                   class="flex-1 bg-black/40 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-500 focus:outline-none focus:border-white focus:bg-white/10 transition shadow-inner">
            <button type="submit" class="bg-white/10 hover:bg-white/20 border border-white/20 px-8 py-3 rounded-lg font-bold text-white transition backdrop-blur-md shadow-lg">
                Scan Target
            </button>
        </form>

        <?php if ($error): ?>
            <div class="bg-red-900/40 backdrop-blur-md border border-red-500/50 text-gray-200 p-4 rounded-xl mb-6 shadow-lg">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <!-- Hasil Analisis (Frosted Glass) -->
        <?php if ($result): ?>
            <div class="bg-white/5 backdrop-blur-lg border border-white/10 rounded-2xl p-6 shadow-2xl space-y-6">
                <div class="border-b border-white/10 pb-4">
                    <h2 class="text-xl font-bold text-white tracking-wide">Hasil Analisis untuk: <?= htmlspecialchars($result['domain']) ?></h2>
                    <span class="text-xs text-gray-400 font-medium tracking-widest uppercase">IP Server: <?= $result['ip'] ?> | HTTP Status: <?= $result['http_code'] ?></span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-black/30 border border-white/10 p-5 rounded-xl shadow-inner backdrop-blur-sm">
                        <span class="text-sm text-gray-400 font-medium">Latensi Jaringan</span>
                        <p class="text-2xl font-bold text-white mt-1"><?= $result['latency'] === -1 ? 'Timeout' : $result['latency'] . ' ms' ?></p>
                    </div>
                    <div class="bg-black/30 border border-white/10 p-5 rounded-xl shadow-inner backdrop-blur-sm">
                        <span class="text-sm text-gray-400 font-medium">Kualitas Jaringan (AI)</span>
                        <p class="text-lg font-bold text-white mt-1"><?= $result['network_quality'] ?></p>
                    </div>
                    <div class="bg-black/30 border border-white/10 p-5 rounded-xl shadow-inner backdrop-blur-sm">
                        <span class="text-sm text-gray-400 font-medium">Skor Kesehatan</span>
                        <p class="text-2xl font-bold text-white mt-1"><?= $result['ai_score'] ?> / 100</p>
                    </div>
                </div>

                <div class="bg-black/30 border border-white/10 p-5 rounded-xl space-y-3 shadow-inner backdrop-blur-sm">
                    <h3 class="font-bold text-white border-b border-gray-700 pb-2">Estimasi Server & Hardware (Rule-Based AI):</h3>
                    <p class="text-sm text-gray-300"><strong class="text-gray-100">Web Server Signature:</strong> <?= htmlspecialchars($result['server_software']) ?></p>
                    <p class="text-sm text-gray-300"><strong class="text-gray-100">Prediksi Kapasitas Hardware:</strong> <?= $result['predicted_hardware'] ?></p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
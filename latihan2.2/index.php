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
        $ip = gethostbyname($domain);

        $startTime = microtime(true);
        $port = ($parsedUrl['scheme'] === 'https') ? 443 : 80;
        $connection = @fsockopen($domain, $port, $errno, $errstr, 2);
        $latency = 0;

        if ($connection) {
            $latency = round((microtime(true) - $startTime) * 1000, 2);
            fclose($connection);
        } else {
            $latency = -1;
        }

        $ch = curl_init($targetUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HEADER, true);
        curl_setopt($ch, CURLOPT_NOBODY, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        $headersResponse = curl_exec($ch);
        $curlInfo = curl_getinfo($ch);
        curl_close($ch);

        $serverHeader = $curlInfo['primary_ip'] ?? $ip;
        $httpCode = $curlInfo['http_code'] ?? 0;

        preg_match('/Server: (.*)/i', $headersResponse, $matches);
        $serverSoftware = $matches[1] ?? 'Unknown / Hidden';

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
<body class="bg-gradient-to-b from-gray-900 to-black text-gray-100 min-h-screen p-6">
    <div class="max-w-3xl mx-auto">
        <h1 class="text-3xl font-bold mb-2 text-white">AI Network & Server Scanner</h1>
        <p class="text-gray-400 mb-6">Praktikum Jaringan Cerdas Multimedia: Deteksi Jaringan & Hardware Server Target via PHP.</p>

        <!-- Form Input (Dark Glassmorphism) -->
        <form method="POST" class="bg-white/5 backdrop-blur-md border border-white/10 p-6 rounded-xl shadow-2xl mb-6 flex gap-4">
            <input type="text" name="url" placeholder="Contoh: github.com atau google.com" required
                   class="flex-1 bg-black/50 border border-white/10 rounded-lg px-4 py-2 text-white placeholder-gray-500 focus:outline-none focus:border-indigo-400 focus:bg-black/70 transition">
            <button type="submit" class="bg-white/10 hover:bg-white/20 border border-white/10 px-6 py-2 rounded-lg font-semibold text-white transition backdrop-blur-sm">
                Scan Target
            </button>
        </form>

        <?php if ($error): ?>
            <div class="bg-red-500/10 backdrop-blur-md border border-red-500/30 text-red-300 p-4 rounded-lg mb-6 shadow-lg"><?= $error ?></div>
        <?php endif; ?>

        <!-- Hasil Analisis -->
        <?php if ($result): ?>
            <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-xl p-6 shadow-2xl space-y-6">
                <div class="border-b border-white/10 pb-4">
                    <h2 class="text-xl font-semibold text-emerald-400">Hasil Analisis untuk: <?= htmlspecialchars($result['domain']) ?></h2>
                    <span class="text-xs text-gray-400">IP Server: <?= $result['ip'] ?> | HTTP Status: <?= $result['http_code'] ?></span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-black/40 border border-white/5 p-4 rounded-lg">
                        <span class="text-sm text-gray-400">Latensi Jaringan</span>
                        <p class="text-2xl font-bold text-indigo-300"><?= $result['latency'] === -1 ? 'Timeout' : $result['latency'] . ' ms' ?></p>
                    </div>
                    <div class="bg-black/40 border border-white/5 p-4 rounded-lg">
                        <span class="text-sm text-gray-400">Kualitas Jaringan (AI)</span>
                        <p class="text-lg font-bold text-amber-300"><?= $result['network_quality'] ?></p>
                    </div>
                    <div class="bg-black/40 border border-white/5 p-4 rounded-lg">
                        <span class="text-sm text-gray-400">Skor Kesehatan</span>
                        <p class="text-2xl font-bold text-emerald-400"><?= $result['ai_score'] ?> / 100</p>
                    </div>
                </div>

                <div class="bg-black/40 border border-white/5 p-4 rounded-lg space-y-2">
                    <h3 class="font-semibold text-indigo-300">Estimasi Server & Hardware (Rule-Based AI):</h3>
                    <p class="text-sm text-gray-300"><strong class="text-white">Web Server Signature:</strong> <?= htmlspecialchars($result['server_software']) ?></p>
                    <p class="text-sm text-gray-300"><strong class="text-white">Prediksi Kapasitas Hardware:</strong> <?= $result['predicted_hardware'] ?></p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
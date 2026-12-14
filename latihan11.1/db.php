<?php
$host   = getenv('DB_HOST');
$port   = getenv('DB_PORT') ?: '6543';
$dbname = getenv('DB_DATABASE') ?: 'postgres';
$user   = getenv('DB_USERNAME');
$pass   = getenv('DB_PASSWORD');

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}

function uploadToSupabaseStorage($tmpFilePath, $destFileName, $mimeType) {
    $supabaseUrl = rtrim(getenv('SUPABASE_URL'), '/');
    $serviceKey  = getenv('SUPABASE_SERVICE_KEY');
    $bucket      = 'multimedia-apep';

    if (!$supabaseUrl || !$serviceKey) {
        return false;
    }

    $encodedName = rawurlencode($destFileName);
    $endpoint    = "$supabaseUrl/storage/v1/object/$bucket/$encodedName";
    $fileData    = file_get_contents($tmpFilePath);

    $ch = curl_init($endpoint);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST  => 'POST',
        CURLOPT_POSTFIELDS     => $fileData,
        CURLOPT_HTTPHEADER     => [
            "Authorization: Bearer $serviceKey",
            "apikey: $serviceKey",
            "Content-Type: " . ($mimeType ?: 'application/octet-stream'),
            "x-upsert: true"
        ]
    ]);

    curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode >= 200 && $httpCode < 300) {
        return "$supabaseUrl/storage/v1/object/public/$bucket/$encodedName";
    }
    return false;
}

function deleteFromSupabaseStorage($publicUrl) {
    $supabaseUrl = rtrim(getenv('SUPABASE_URL'), '/');
    $serviceKey  = getenv('SUPABASE_SERVICE_KEY');
    $bucket      = 'multimedia-apep';
    $prefix      = "$supabaseUrl/storage/v1/object/public/$bucket/";

    if (!$supabaseUrl || !$serviceKey || strpos($publicUrl, $prefix) !== 0) {
        return;
    }

    $objectName = substr($publicUrl, strlen($prefix));
    $endpoint   = "$supabaseUrl/storage/v1/object/$bucket/$objectName";

    $ch = curl_init($endpoint);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST  => 'DELETE',
        CURLOPT_HTTPHEADER     => [
            "Authorization: Bearer $serviceKey",
            "apikey: $serviceKey"
        ]
    ]);
    curl_exec($ch);
    curl_close($ch);
}
?>
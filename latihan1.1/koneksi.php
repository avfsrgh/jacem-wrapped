<?php
$host     = getenv('DB_HOST') ?: 'aws-0-ap-northeast-1.pooler.supabase.com';
$port     = getenv('DB_PORT') ?: '6543';
$dbname   = getenv('DB_DATABASE') ?: 'postgres';
$username = getenv('DB_USERNAME') ?: 'postgres.luwphkpvrpyzxkwvyzgr';
$password = getenv('DB_PASSWORD') ?: 'JaCeM@2026.';

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require";
    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => true,
    ]);

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS assets_latihan1 (
            id SERIAL PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            file_name TEXT NOT NULL,
            file_type VARCHAR(20) NOT NULL,
            file_size INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
} catch (PDOException $e) {
    die("Koneksi Supabase gagal: " . $e->getMessage());
}
?>
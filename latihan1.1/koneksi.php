<?php
// Deteksi otomatis apakah berjalan di Vercel atau Lokal
$isVercel = getenv('VERCEL') !== false || getenv('SUPABASE_DB_HOST') !== false;

try {
    if ($isVercel) {
        // Koneksi ke Supabase PostgreSQL (isi sesuai konfigurasi latihan11.1)
        $host = getenv('SUPABASE_DB_HOST') ?: 'aws-0-ap-southeast-1.pooler.supabase.com';
        $port = getenv('SUPABASE_DB_PORT') ?: '6543';
        $dbname = getenv('SUPABASE_DB_NAME') ?: 'postgres';
        $username = getenv('SUPABASE_DB_USER') ?: 'postgres.PROJECT_REF_KAMU';
        $password = getenv('SUPABASE_DB_PASS') ?: 'JaCeM@2026.';

        $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Gunakan tabel terpisah agar tidak bentrok dengan struktur tabel latihan11.1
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
    } else {
        // Koneksi Lokal XAMPP (MySQL TCP/IP)
        $host = '127.0.0.1';
        $dbname = 'multimedia_2';
        $username = 'root';
        $password = '';

        $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname`");
        $pdo->exec("USE `$dbname`");
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS assets_latihan1 (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                file_name LONGTEXT NOT NULL,
                file_type VARCHAR(20) NOT NULL,
                file_size INT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
    }
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>
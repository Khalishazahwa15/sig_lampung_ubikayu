<?php
/**
 * ==============================================================================
 * KONEKSI BASIS DATA POSTGRESQL + POSTGIS (DENGAN FALLBACK DINAMIS GEOJSON)
 * ==============================================================================
 */

// Membaca file .env (jika ada) tanpa library tambahan
function muatEnv($path) {
    $env = [];
    if (is_readable($path)) {
        foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $baris) {
            $baris = trim($baris);
            if ($baris === '' || $baris[0] === '#' || strpos($baris, '=') === false) continue;
            [$kunci, $nilai] = explode('=', $baris, 2);
            $env[trim($kunci)] = trim($nilai, " \t\"'");
        }
    }
    return $env;
}

// Bawaan: PostgreSQL lokal di Laragon. Sesuaikan lewat DATABASE_URL di file .env,
// jangan menulis password asli langsung di file ini (repo GitHub bersifat publik).
$db_host = '127.0.0.1';
$db_port = '5432';
$db_name = 'db_ubikayu_lampung';
$db_user = 'postgres';
$db_pass = 'postgres'; // password bawaan lokal; password database online (mis. Neon) cukup di .env
$db_ssl  = '';

$env = muatEnv(__DIR__ . '/.env');
$databaseUrl = getenv('DATABASE_URL') ?: ($env['DATABASE_URL'] ?? '');
$u = $databaseUrl !== '' ? parse_url($databaseUrl) : false;
// Abaikan contoh bawaan dari .env.example yang belum diisi
if ($u && !empty($u['host']) && ($u['pass'] ?? '') !== 'PASSWORD_KAMU') {
    $db_host = $u['host'];
    $db_port = (string)($u['port'] ?? 5432);
    $db_name = isset($u['path']) ? ltrim($u['path'], '/') : $db_name;
    $db_user = isset($u['user']) ? urldecode($u['user']) : $db_user;
    $db_pass = isset($u['pass']) ? urldecode($u['pass']) : '';
    parse_str($u['query'] ?? '', $q);
    $db_ssl = $q['sslmode'] ?? '';
}

$pdo = null;
$usePostgres = false;

try {
    $dsn = "pgsql:host={$db_host};port={$db_port};dbname={$db_name};" . ($db_ssl !== '' ? "sslmode={$db_ssl};" : '');
    $pdo = new PDO($dsn, $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 10 // database online yang "tidur" butuh waktu bangun
    ]);

    // Verifikasi ekstensi PostGIS
    $stmt = $pdo->query("SELECT postgis_version()");
    if ($stmt && $stmt->fetch()) {
        // Pakai PostgreSQL hanya jika seluruh tabel skema sudah ada.
        // Jika belum (skema belum diimpor), otomatis pakai file GeoJSON/JSON lokal.
        $usePostgres = true;
        foreach (['titik_sentra_ubikayu', 'harga_histori_ubikayu', 'periode_harga', 'direktori_pabrik'] as $tbl) {
            $chk = $pdo->query("SELECT to_regclass('public.{$tbl}') IS NOT NULL AS ada")->fetch();
            if (!$chk || !$chk['ada']) { $usePostgres = false; break; }
        }
    }
} catch (Exception $e) {
    // Mode offline / fallback ke penyimpanan file GeoJSON lokal
    $usePostgres = false;
}

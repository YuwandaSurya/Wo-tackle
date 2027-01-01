<?php
require_once __DIR__ . '/../koneksi.php';

// Muat konfigurasi dari server/.env
$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) continue;
        [$k, $v] = explode('=', $line, 2);
        putenv(trim($k) . '=' . trim($v));
        $_ENV[trim($k)] = trim($v);
    }
}

require_login();

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    json_response(['success' => false, 'message' => 'Gunakan POST'], 405);
}

if (empty($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    json_response(['success' => false, 'message' => 'Tidak ada file yang dikirim'], 400);
}

$allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $_FILES['file']['tmp_name']);
finfo_close($finfo);

if (!isset($allowed[$mime])) {
    json_response(['success' => false, 'message' => 'Format harus JPG / PNG / WebP'], 400);
}
if ($_FILES['file']['size'] > 5 * 1024 * 1024) {
    json_response(['success' => false, 'message' => 'Ukuran maksimal 5 MB'], 400);
}

$url    = getenv('SUPABASE_URL');
$key    = getenv('SUPABASE_SERVICE_KEY');
$bucket = getenv('SUPABASE_BUCKET');

if (!$url || !$key || !$bucket) {
    json_response(['success' => false, 'message' => 'Konfigurasi Supabase di .env belum lengkap'], 500);
}

$ext      = $allowed[$mime];
$filename = 'produk/' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
$binary   = file_get_contents($_FILES['file']['tmp_name']);

$ch = curl_init(rtrim($url, '/') . '/storage/v1/object/' . $bucket . '/' . $filename);
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $binary,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        'Authorization: Bearer ' . $key,
        'Content-Type: ' . $mime,
        'x-upsert: true',
    ],
]);
$body = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$err  = curl_error($ch);
curl_close($ch);

if ($code >= 200 && $code < 300) {
    $public = rtrim($url, '/') . '/storage/v1/object/public/' . $bucket . '/' . $filename;
    json_response(['success' => true, 'url' => $public]);
}

json_response([
    'success' => false,
    'message' => 'Upload ke cloud gagal',
    'http' => $code,
    'detail' => $err ?: substr((string) $body, 0, 300),
], 502);

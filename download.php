<?php
session_start();

// Pastikan request POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Method Not Allowed");
}

if (!isset($_POST['download_id'], $_POST['code_input'])) {
    http_response_code(400);
    exit("Bad Request");
}

$download_id = $_POST['download_id'];   // contoh: 0_1
$input_code = $_POST['code_input'];

// Baca JSON
$json_file = 'data_sekolah.json';
$json_data = file_get_contents($json_file);
if ($json_data === false) exit("Gagal membaca JSON");

$data = json_decode($json_data, true);
if (json_last_error() !== JSON_ERROR_NONE) exit("JSON error");

// Pisahkan ID
list($schoolIndex, $pendampingIndex) = explode("_", $download_id);

// Validasi index
if (!isset($data[$schoolIndex])) exit("Data sekolah tidak ditemukan");
if (!isset($data[$schoolIndex]['pendamping'][$pendampingIndex])) exit("Data pendamping tidak ditemukan");

// Ambil data asli
$real_pdf_file = $data[$schoolIndex]['pdf_file'];
$real_code = $data[$schoolIndex]['verification_codes'][$pendampingIndex];

// Brute force protection
$bf_key = "attempt_" . $download_id;

if (!isset($_SESSION[$bf_key])) {
    $_SESSION[$bf_key] = 0;
}

if ($_SESSION[$bf_key] >= 5) {
    http_response_code(429);
    exit("Terlalu banyak percobaan. Coba lagi nanti.");
}

// Cek kode
if ($input_code !== $real_code) {
    $_SESSION[$bf_key]++;
    exit("Kode salah.");
}

// Jika benar, reset attempt
$_SESSION[$bf_key] = 0;

// File path aman
$PRIVATE_DIR = __DIR__ . "/pdf_files/";
$target = realpath($PRIVATE_DIR . $real_pdf_file);

// Validasi path tidak keluar folder
if (!$target || strpos($target, realpath($PRIVATE_DIR)) !== 0) {
    exit("Akses file ilegal.");
}

// Kirim file
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . basename($real_pdf_file) . '"');
header('Content-Length: ' . filesize($target));

readfile($target);
exit;
?>

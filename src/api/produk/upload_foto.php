<?php
// Perusahaan: unggah foto produk (JPG/PNG/WebP, maks 5 MB). Dipakai form
// tambah/edit produk di dashboard perusahaan: foto diunggah dulu, nama
// file-nya yang dikirim ke api/produk/simpan.php (kolom gambar).
// Pola validasi sama seperti bukti pengiriman di api/order/kirim.php.
require_once __DIR__ . '/../../lib/db.php';
require_once __DIR__ . '/../../lib/response.php';
require_once __DIR__ . '/../../lib/auth.php';

$user = auth_user();
if (!$user || ($user['role'] ?? '') !== 'perusahaan') {
    json_error('Hanya perusahaan yang boleh mengunggah foto produk', 403);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_error('Metode tidak diizinkan', 405);
}

if (empty($_FILES['foto']) || ($_FILES['foto']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
    json_error('Foto produk wajib diunggah', 400);
}
if (($_FILES['foto']['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
    $kodeUnggah = (int) $_FILES['foto']['error'];
    if ($kodeUnggah === UPLOAD_ERR_INI_SIZE || $kodeUnggah === UPLOAD_ERR_FORM_SIZE) {
        json_error('Foto terlalu besar untuk server (maks 5 MB). Coba foto yang lebih kecil atau kompres dulu', 400);
    }
    if ($kodeUnggah === UPLOAD_ERR_PARTIAL) {
        json_error('Foto hanya terunggah sebagian. Coba lagi', 400);
    }
    if ($kodeUnggah === UPLOAD_ERR_NO_TMP_DIR || $kodeUnggah === UPLOAD_ERR_CANT_WRITE) {
        json_error('Server tidak bisa menerima foto (folder sementara bermasalah)', 500);
    }
    json_error('Gagal mengunggah foto produk', 400);
}
$infoGambar = @getimagesize($_FILES['foto']['tmp_name']);
$tipeDiizinkan = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
if ($infoGambar === false || !isset($tipeDiizinkan[$infoGambar['mime']])) {
    json_error('Foto harus berformat JPG, PNG, atau WebP', 400);
}
if ((int) $_FILES['foto']['size'] > 5 * 1024 * 1024) {
    json_error('Ukuran foto maksimal 5 MB', 400);
}

// Resolve id profil perusahaan dari session (id_pengguna != id_perusahaan).
try {
    $pdo = db();
    $stmt = $pdo->prepare('SELECT id_perusahaan FROM pengguna WHERE id_pengguna = ? LIMIT 1');
    $stmt->execute([(int) $user['id']]);
    $profil = $stmt->fetch();
    $idPerusahaan = $profil && $profil['id_perusahaan'] !== null ? (int) $profil['id_perusahaan'] : 0;
} catch (Throwable $e) {
    json_error('Database belum siap. Jalankan online_marketplace_v2.sql dulu.', 500);
}
if ($idPerusahaan <= 0) {
    json_error('Akun Anda belum terhubung ke profil perusahaan', 403);
}

// Foto produk disimpan di src/assets/img/ (satu folder dengan gambar
// bawaan), supaya path-nya sama seperti yang dipakai katalog/detail penjual:
// '../../assets/img/' + nama file.
$dirFoto = dirname(__DIR__, 2) . '/assets/img';
if (!is_dir($dirFoto) && !@mkdir($dirFoto, 0777, true)) {
    json_error('Folder foto produk tidak bisa dibuat di server', 500);
}
$namaFoto = 'produk-' . $idPerusahaan . '-' . time() . '.' . $tipeDiizinkan[$infoGambar['mime']];
$pathFoto = $dirFoto . '/' . $namaFoto;
if (!@move_uploaded_file($_FILES['foto']['tmp_name'], $pathFoto)) {
    json_error('Foto tidak bisa disimpan di server (periksa izin tulis folder assets/img)', 500);
}

json_ok(['foto' => $namaFoto]);

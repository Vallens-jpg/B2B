<?php
// Perusahaan: setujui atau tolak pesanan yang menunggu konfirmasi (order_id, aksi).
// - aksi 'setuju': menunggu_konfirmasi -> menunggu_bayar (permintaan disetujui,
//   penawaran disetujui). Pembeli lalu menerima notifikasi perubahan status
//   (dari riwayat_status, lihat api/notifikasi.php) dan bisa membayar.
// - aksi 'tolak': menunggu_konfirmasi -> dibatalkan (permintaan ditolak +
//   alasan_penolakan, penawaran ditolak, stok dikembalikan, invoice pending
//   jadi kedaluwarsa). Alasan wajib diisi; pembeli melihatnya di detail
//   pesanan dan bisa mengajukan ulang sesuai saran perusahaan.
require_once __DIR__ . '/../../lib/db.php';
require_once __DIR__ . '/../../lib/response.php';
require_once __DIR__ . '/../../lib/auth.php';

$user = auth_user();
if (!$user || ($user['role'] ?? '') !== 'perusahaan') {
    json_error('Hanya perusahaan yang boleh mengonfirmasi pesanan', 403);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_error('Metode tidak diizinkan', 405);
}

$input = json_input();
$orderId = (int) ($input['order_id'] ?? 0);
$aksi = (string) ($input['aksi'] ?? '');
$alasan = trim((string) ($input['alasan'] ?? ''));
if ($orderId <= 0) {
    json_error('Order tidak ditemukan', 404);
}
if (!in_array($aksi, ['setuju', 'tolak'], true)) {
    json_error('Aksi tidak dikenal (pakai setuju atau tolak)', 400);
}
if ($aksi === 'tolak' && $alasan === '') {
    json_error('Alasan penolakan wajib diisi supaya pembeli bisa mengajukan ulang', 400);
}

try {
    $pdo = db();
    // $user['id'] adalah pengguna.id_pengguna, bukan id profil: resolve dulu
    // ke id_perusahaan sebelum membandingkan dengan pesanan.id_perusahaan.
    $stmt = $pdo->prepare('SELECT id_perusahaan FROM pengguna WHERE id_pengguna = ? LIMIT 1');
    $stmt->execute([(int) $user['id']]);
    $profil = $stmt->fetch();
    $idPerusahaan = $profil['id_perusahaan'] !== null ? (int) $profil['id_perusahaan'] : null;

    $stmt = $pdo->prepare(
        'SELECT ps.status, ps.id_perusahaan, ps.jumlah, pn.id_penawaran, pn.id_permintaan, pn.id_produk ' .
        'FROM pesanan ps JOIN penawaran pn ON pn.id_penawaran = ps.id_penawaran WHERE ps.id_pesanan = ? FOR UPDATE'
    );
    $stmt->execute([$orderId]);
    $order = $stmt->fetch();
    if (!$order) {
        json_error('Order tidak ditemukan', 404);
    }
    if ($idPerusahaan === null || (int) $order['id_perusahaan'] !== $idPerusahaan) {
        json_error('Order ini bukan milik perusahaan Anda', 403);
    }
    if ($order['status'] !== 'menunggu_konfirmasi') {
        json_error('Pesanan ini sudah tidak menunggu konfirmasi lagi', 409);
    }

    $pdo->beginTransaction();
    if ($aksi === 'setuju') {
        $stmt = $pdo->prepare("UPDATE permintaan SET status = 'disetujui' WHERE id_permintaan = ?");
        $stmt->execute([(int) $order['id_permintaan']]);
        $stmt = $pdo->prepare("UPDATE penawaran SET status = 'disetujui' WHERE id_penawaran = ?");
        $stmt->execute([(int) $order['id_penawaran']]);
        $stmt = $pdo->prepare("UPDATE pesanan SET status = 'menunggu_bayar' WHERE id_pesanan = ?");
        $stmt->execute([$orderId]);
        $statusBaru = 'menunggu_bayar';
    } else {
        // Tolak = batal. Alasan ditulis di permintaan (kolom yang memang
        // disiapkan skema v2) dan dicerminkan ke pesanan.alasan_batal supaya
        // detail pesanan bisa menampilkannya tanpa join tambahan.
        $stmt = $pdo->prepare("UPDATE permintaan SET status = 'ditolak', alasan_penolakan = ? WHERE id_permintaan = ?");
        $stmt->execute([$alasan, (int) $order['id_permintaan']]);
        $stmt = $pdo->prepare("UPDATE penawaran SET status = 'ditolak' WHERE id_penawaran = ?");
        $stmt->execute([(int) $order['id_penawaran']]);
        $stmt = $pdo->prepare("UPDATE pesanan SET status = 'dibatalkan', alasan_batal = ? WHERE id_pesanan = ?");
        $stmt->execute([$alasan, $orderId]);
        // Kembalikan stok yang sempat dikurangi saat pesanan dibuat
        // (sama seperti batal.php): tambah ke baris stok terbaru produk.
        $stmt = $pdo->prepare('SELECT id_stok FROM stok WHERE id_produk = ? ORDER BY tanggal_stok DESC LIMIT 1 FOR UPDATE');
        $stmt->execute([(int) $order['id_produk']]);
        $stok = $stmt->fetch();
        if ($stok) {
            $stmt = $pdo->prepare('UPDATE stok SET jumlah_stok = jumlah_stok + ? WHERE id_stok = ?');
            $stmt->execute([(float) $order['jumlah'], (int) $stok['id_stok']]);
        }
        // Belum dibayar: invoice pending jadi kedaluwarsa.
        $stmt = $pdo->prepare("UPDATE pembayaran SET status = 'expired' WHERE id_pesanan = ? AND status = 'pending'");
        $stmt->execute([$orderId]);
        $statusBaru = 'dibatalkan';
    }
    $stmt = $pdo->prepare('INSERT INTO riwayat_status (id_pesanan, status_lama, status_baru, id_pengguna) VALUES (?, ?, ?, ?)');
    $stmt->execute([$orderId, 'menunggu_konfirmasi', $statusBaru, (int) $user['id']]);
    $pdo->commit();
} catch (Throwable $e) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    json_error('Database belum siap. Jalankan online_marketplace_v2.sql dulu.', 500);
}

json_ok(['order_id' => $orderId, 'status' => $statusBaru]);

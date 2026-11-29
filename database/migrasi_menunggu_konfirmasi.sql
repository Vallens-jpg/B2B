-- Migrasi: tambah status pesanan 'menunggu_konfirmasi' (Bagian C revisi 2026-11-29).
-- Dijalankan SEKALI pada database yang sudah ada (mis. laptop Len): di phpMyAdmin
-- pilih database staplr -> tab SQL -> tempel isi file ini -> Go.
-- Database baru (tim) TIDAK perlu file ini: online_marketplace_v2.sql sudah
-- berisi ENUM yang baru.
-- Efek: pesanan baru berstatus 'menunggu_konfirmasi' sampai perusahaan menyetujui;
-- pesanan lama yang sudah menunggu_bayar/dibayar/dst tidak berubah.
ALTER TABLE pesanan
  MODIFY status ENUM('menunggu_konfirmasi','menunggu_bayar','dibayar','diproses','dikirim','diterima','selesai','dibatalkan')
  NOT NULL DEFAULT 'menunggu_konfirmasi';

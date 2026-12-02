---
title: Lumyna Distribusi
emoji: 🕌
colorFrom: red
colorTo: purple
sdk: docker
app_port: 7860
pinned: false
short_description: Pencatatan barang masuk & pelacakan distribusi QR Code
---

# Lumyna — Modul Pencatatan Barang Masuk & Pelacakan Distribusi

Modul 1 Sistem Informasi Dana Kebajikan (Lumyna by Rekyndness):
pencatatan barang masuk per jenis, distribusi dengan QR Code unik, pelacakan status
(disiapkan → dikirim → diterima / bermasalah), dan konfirmasi penerimaan oleh masjid/musala.

## Teknologi
Laravel 13 · PHP 8.4 · MySQL/MariaDB (XAMPP) · Simple QrCode 4.2 · Endroid QrCode 5 ·
html5-qrcode · Spatie Activitylog 5 · PHPUnit

## Menjalankan (Windows + XAMPP)
1. Nyalakan MySQL dari XAMPP Control Panel.
2. Buat database `lumyna_distribusi` (sekali saja), lalu:
   ```
   php artisan migrate:fresh --seed
   php artisan serve
   ```
3. Buka http://127.0.0.1:8000

Akun demo:
- Admin: `admin@lumyna.id` / `admin123`
- Pengurus masjid: `pengurus@masjid.com` / `pengurus123`

## Fitur
| Menu | Isi |
|---|---|
| Dashboard | Ringkasan barang masuk, stok, status distribusi, aktivitas terbaru |
| Jenis Barang | Master jenis perlengkapan (mukena, sarung, sajadah, ...) + rekap stok |
| Data Mitra | Pemberi barang dan penerima (diasumsikan sudah tersedia) |
| Barang Masuk | Pencatatan barang masuk + rekap per jenis |
| Distribusi | Buat distribusi (kode + token UUID + QR Code), tandai dikirim, cetak label, unduh PNG |
| Riwayat Pelacakan | Log perubahan status (Spatie Activitylog) |
| Uji Keterbacaan QR | Bandingkan Simple QrCode vs Endroid (layar/kertas, 2/3/5 cm), catat hasil, hitung % |
| Pindai QR Code | Scanner kamera di peramban (html5-qrcode) |
| /konfirmasi/{token} | Halaman publik penerima: konfirmasi diterima atau lapor tidak sesuai |

Library QR aktif diatur di `.env`: `QR_LIBRARY=simple` atau `QR_LIBRARY=endroid`.

## Pengujian black box (Tabel 3.4)
```
php artisan test
```
File: `tests/Feature/SkenarioBlackBoxTest.php` (skenario 1–12 + uji stok).

## Deploy (Hugging Face Spaces + TiDB Cloud)
- Database: TiDB Cloud Starter (gratis, kompatibel MySQL, port 4000, TLS).
- Aplikasi: Hugging Face Space tipe Docker (blok YAML di atas README ini).
- Atur di *Space settings → Variables and secrets*:
  variabel `APP_URL`, `DB_HOST`, `DB_USERNAME`, `DB_DATABASE`, `DB_PORT=4000`, `DB_SSL=true`,
  `APP_LOCALE=id`, `SESSION_DRIVER=database`, `CACHE_STORE=database`;
  secret `APP_KEY`, `DB_PASSWORD`, `ADMIN_PASSWORD`, `PENGURUS_PASSWORD`.

## Catatan
- Uji pindai dari HP: jalankan `php artisan serve --host=0.0.0.0` dan ubah `APP_URL`
  ke IP laptop (mis. `http://192.168.1.10:8000`) agar tautan di QR bisa dibuka HP
  pada jaringan Wi-Fi yang sama. Kamera di halaman *Pindai QR* butuh HTTPS/localhost;
  kamera bawaan HP tetap bisa membaca QR langsung.
- Logo resmi: simpan sebagai `public/img/logo.png`, otomatis dipakai.

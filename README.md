# URL Shortener & QR Code Generator

Web untuk memendekkan URL panjang menjadi link pendek yang mudah dibagikan, lengkap dengan custom alias dan QR code. Aplikasi ini juga bisa membuat QR code langsung dari link apa pun tanpa memendekkannya.

## Target Pengguna

- Masyarakat umum
- Pelajar/mahasiswa
- Panitia acara/organisasi
- Pelaku UMKM, dll

## Role & Hak Akses

| Role | Hak Akses |
| :--- | :--- |
| **Guest** | Memendekkan URL, custom alias, copy link, QR code, QR generator |
| **User** | Semua fitur guest, dashboard, jumlah klik, menonaktifkan, mengaktifkan, dan menghapus link sendiri |
| **Admin** | Dashboard, melihat statistik dan daftar user, serta mengelola semua link |

## Fitur

### Halaman Utama
- **Shorten URL:** Input URL panjang dan alias opsional, hasilnya short link, tombol copy, dan QR code yang bisa diunduh.
- **QR Generator:** Membuat QR code langsung dari link. Tidak disimpan dan klik tidak dihitung.

### Dashboard User
- Daftar link milik sendiri beserta jumlah klik dan QR code.
- Menonaktifkan, mengaktifkan, dan menghapus link.

### Dashboard Admin
- Statistik: total user, total link, total web visitor.
- Daftar user dan daftar seluruh link.
- Menonaktifkan link berbahaya. Link ini tidak bisa diaktifkan lagi oleh pemiliknya.

## Tech Stack

- **Backend:** Laravel 13 (PHP 8.3+)
- **Database:** PostgreSQL
- **Web server:** Nginx + PHP-FPM
- **Auth user:** Laravel Socialite (Google OAuth)
- **Auth admin:** Login bawaan Filament
- **Frontend:** Blade + Livewire + Tailwind CSS
- **Admin panel:** Filament
- **QR code:** `simplesoftwareio/simple-qrcode`
- **CAPTCHA:** Cloudflare Turnstile

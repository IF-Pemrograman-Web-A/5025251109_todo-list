# KalaWaktu - [E07] The Surface Realm

Aplikasi ToDo List (Personal & Shared) berbasis PHP Native, MySQL, RESTful API, dan PWA yang telah di-deploy ke server produksi.

## Informasi Deployment
- **Live URL:** https://ISI_DOMAIN_KAMU_DI_SINI
- **Jenis Hosting:** ISI_JENIS_HOSTING (contoh: Shared Hosting - InfinityFree / PaaS - Railway)

## Langkah-langkah Deployment
1. Memisahkan kredensial database dan API Key dari `config.php` ke dalam file `.env` serta menyediakan `.env.example` dan `.gitignore`.
2. Membuat database dan user baru di panel hosting, lalu mengimpor struktur tabel dan data awal dari `data.sql`.
3. Mengunggah seluruh file aplikasi ke server dan mengatur nilai `.env` sesuai konfigurasi server produksi (`APP_ENV=production`, `APP_DEBUG=false`).
4. Mengaktifkan sertifikat SSL/TLS agar aplikasi dapat diakses melalui protokol `HTTPS`.

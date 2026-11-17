# PPL_Modul2

## Capstone Project - Modul 2 Administrator

Aplikasi pengelolaan unit usaha untuk ARAYA BUSINESS HUB.

### Fitur yang Dikembangkan

- Pengelolaan data unit usaha.
- Pengelolaan kategori unit usaha.
- Pengelolaan divisi.
- Pembuatan kode unit usaha secara otomatis dan unik.
- REST API untuk data unit usaha.
- Kerangka Dashboard Operasional Dasar.

### Teknologi

- Laravel
- PHP
- MySQL
- Tailwind CSS
- Vite

### Persiapan Instalasi

1. Clone repository:

   ```bash
   git clone https://github.com/DwiyanYusup/PPL_Modul2.git
   ```

2. Masuk ke folder proyek:

   ```bash
   cd PPL_Modul2
   ```

3. Install dependency:

   ```bash
   composer install
   npm install
   ```

4. Salin konfigurasi:

   ```bash
   copy .env.example .env
   ```

5. Buat application key:

   ```bash
   php artisan key:generate
   ```

6. Atur konfigurasi database MySQL di `.env`, kemudian jalankan:

   ```bash
   php artisan migrate
   ```

7. Jalankan aplikasi:

   ```bash
   php artisan serve
   ```

   Di terminal lain:

   ```bash
   npm run dev
   ```

### Kontribusi

Repository ini digunakan untuk pengembangan bersama tim Capstone Modul 2.
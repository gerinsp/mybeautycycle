# My Beauty Cycle

Prototipe layanan pengumpulan kemasan skincare, makeup, dan body care. Dibuat dengan Laravel 12, Livewire 3, Blade, CSS, dan MySQL. Laravel dijalankan lewat PHP 8.3 seperti pada panduan dosen. Tampilan dapat langsung digunakan tanpa Node.js.

## Menjalankan di komputer lokal

1. Aktifkan MySQL dari XAMPP dan buka phpMyAdmin. Buat database bernama `mybeautycycle`.
2. Buka terminal di folder proyek dan jalankan `composer install`.
3. Salin `.env.example` menjadi `.env`. Gunakan `copy .env.example .env` di CMD Windows atau `cp .env.example .env` di macOS dan Linux. Sesuaikan bagian database jika konfigurasi MySQL berbeda dari contoh berikut.

   ```dotenv
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=mybeautycycle
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Jalankan perintah berikut pada instalasi baru.

   ```bash
   php artisan key:generate
   php artisan migrate --seed
   php artisan app:create-admin admin admin@mybeautycycle.example
   php artisan serve
   ```

   Perintah pembuatan akun meminta kata sandi admin secara interaktif. Kata sandi minimal 12 karakter.

5. Buka [beranda](http://localhost:8000) atau [login admin](http://localhost:8000/admin/login). Masuk dengan username dan kata sandi yang dibuat pada langkah sebelumnya.

## Fitur

- **Beranda** memuat profil, panduan pemilahan, pencarian lokasi, informasi jenis kemasan, program dan kampanye, serta formulir kontak dan pengajuan kemitraan.
- **Akses akun** menyediakan login dengan username dan pendaftaran akun pengunjung melalui Livewire. Akun pengunjung bisa mengisi nama dan email secara otomatis pada formulir. Admin dibuat dengan perintah Artisan.
- **Dashboard admin** menyediakan ringkasan, pengelolaan titik pengumpulan dan kampanye, pembaruan konten beranda, serta tindak lanjut pesan dan pengajuan. Data yang berstatus draf hanya tampil di dashboard.
- Lokasi, jadwal, dan alamat email awal merupakan data contoh. Pesan dan pengajuan masuk ke database. Admin dapat menggunakan alamat email pengirim untuk menindaklanjuti dari dashboard.

## Pengujian

Jalankan `php artisan test`. Pengujian bawaan menggunakan SQLite dalam memori. Untuk menguji dengan MySQL, arahkan `DB_CONNECTION` ke `mysql` dan `DB_DATABASE` ke database pengujian yang terpisah karena pengujian menjalankan ulang migrasi.

Panduan instalasi mengikuti [Pembuatan Website dengan Vibecoder](https://docs.google.com/document/d/19rqrREIlHP3l4DwcH3BeCuZBHIAfSV4qgSMVJJfEb4w/edit).

## Hosting

Ikuti [panduan upload ke InfinityFree](deploy/infinityfree/README.md) untuk FileZilla atau GitHub Actions.

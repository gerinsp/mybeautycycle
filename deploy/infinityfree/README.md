# Upload My Beauty Cycle ke InfinityFree

Domain `mybeautycycle.freedev.app`

## 1. Buat database

1. Di [dashboard domain](https://dash.infinityfree.com/accounts/if0_43762088/domains/mybeautycycle.freedev.app), buka **Control Panel → MySQL Databases**.
2. Buat database baru dengan nama pendek `mybeautycycle`. Salin nama lengkap, username, dan hostname yang diberikan panel.
3. Buka **phpMyAdmin** untuk database tersebut, pilih tab **Import**, lalu impor `database.sql` dari paket ini. File SQL berisi tabel, data contoh, dan akun admin awal.

[Panduan membuat database](https://forum.infinityfree.com/t/how-to-setup-a-new-mysql-database/49342) · [Panduan impor SQL](https://forum.infinityfree.com/t/how-to-import-a-mysql-database-backup/49341)

## 2. Siapkan konfigurasi Laravel di komputer

Buka Terminal di folder hasil ekstrak dan jalankan dua perintah berikut.

```bash
cp htdocs/_app/.env.example htdocs/_app/.env
php htdocs/_app/artisan key:generate --force
```

Buka `htdocs/_app/.env` di VS Code. Isi empat nilai ini sesuai panel.

| Pengaturan | Nilai dari InfinityFree |
| --- | --- |
| `DB_HOST` | **MySQL Host Name** |
| `DB_DATABASE` | **MySQL DB Name**, termasuk awalan dari panel |
| `DB_USERNAME` | **MySQL User Name** |
| `DB_PASSWORD` | **Hosting Account Password** |

`APP_URL`, mode produksi, dan pengaturan HTTPS sudah diisi di template. Perintah pembuatan kunci cukup dijalankan sekali untuk instalasi ini.

## 3. Upload file dengan FileZilla Client

1. Di dashboard InfinityFree, buka **FTP Details**. Di **FileZilla → Site Manager**, pilih **FTP**, **Require explicit FTP over TLS**, dan port **21**. Masukkan hostname, username, dan password dari panel.
2. Di panel kanan FileZilla, masuk ke **Directory** yang ditampilkan untuk domain. Folder terakhirnya bernama `htdocs`.
3. Dari panel kiri, masuk ke `htdocs` hasil ekstrak. Upload **isinya** ke folder `htdocs` domain. Sertakan `index.php`, `assets`, `robots.txt`, `_app`, dan `.htaccess`. Pastikan `_app/.htaccess` dan `_app/.env` ikut terunggah. Di Finder Mac, tekan **⌘ + Shift + .** untuk menampilkan file bertitik.
4. Periksa tab **Failed transfers** di FileZilla. Unggah ulang file yang gagal sebelum mencoba situs.

Gunakan `database.sql` hanya lewat phpMyAdmin. File `.htaccess` di dalam `_app` memblokir akses HTTP ke konfigurasi, log, dan file internal Laravel.

[Panduan resmi upload dengan FTP](https://forum.infinityfree.com/t/how-to-upload-files-with-ftp/49306)

## 4. Coba situs

- [Beranda](https://mybeautycycle.freedev.app/)
- [Login admin](https://mybeautycycle.freedev.app/admin/login). Gunakan username `admin` dan kata sandi di file kredensial hosting yang diberikan terpisah.
- [Cek akses ke folder internal](https://mybeautycycle.freedev.app/_app/.env.example). Alamat ini harus ditolak dengan 403 atau 404.

Sesudah masuk, coba buka dashboard, cari satu lokasi dari beranda, lalu kirim satu pesan uji.

## Pilihan GitHub Actions

1. Buat database dan isi berkas `.env` produksi seperti pada langkah 1 dan 2. Jika bekerja dari repo, buat folder upload dengan `bash deploy/infinityfree/build.sh build-infinityfree`. Folder `htdocs` berada di dalam `build-infinityfree`.
2. Buka **Settings → Secrets and variables → Actions** di repo GitHub. Buat dua **Secrets** untuk `INFINITYFREE_FTP_USERNAME` dan `INFINITYFREE_FTP_PASSWORD`. Tambahkan **Variable** `INFINITYFREE_FTP_DIRECTORY` dengan nilai **Directory** dari panel InfinityFree, misalnya `/htdocs` atau `/mybeautycycle.freedev.app/htdocs`.
3. Untuk mengirim konfigurasi lewat workflow, buat **Secret** `INFINITYFREE_APP_ENV` berisi seluruh isi `htdocs/_app/.env` produksi tadi. Jika konfigurasi sudah ada di hosting, nilai ini bisa dikosongkan.
4. Di tab **Actions → Deploy InfinityFree → Run workflow**, centang **Unggah ke InfinityFree setelah build** untuk mengirim file lewat FTPS. Tanpa centang, workflow menjalankan pengujian dan build saja.

File `.env` disimpan di `_app` setelah unggahan aplikasi berhasil. Pertahankan `APP_KEY` yang sama pada rilis berikutnya.

[Panduan menjalankan workflow GitHub secara manual](https://docs.github.com/en/actions/how-tos/manage-workflow-runs/manually-run-a-workflow)

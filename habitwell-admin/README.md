# HabitWell Admin Dashboard

Dashboard ini menyimpan dan membaca data melalui API Laravel, bukan `localStorage` atau Firebase. Pastikan MySQL Laragon aktif dan konfigurasi `.env` di folder `habitwell-admin-laravel` menunjuk ke database yang benar.

## Menjalankan

1. Dari folder `habitwell-admin-laravel`, jalankan API:

   ```powershell
   php artisan serve --host=127.0.0.1 --port=8000
   ```

2. Jalankan `index.html` dari folder ini melalui VS Code Live Server.
3. Login menggunakan akun administrator yang sudah tersimpan di database. Kredensial admin dikelola melalui konfigurasi Laravel, bukan disimpan di halaman web.

MySQL lokal sudah memiliki migrasi tabel HabitWell. Untuk database baru, jalankan `php artisan migrate --seed` dari folder Laravel. Jangan jalankan seeder pada database berisi data tanpa memahami bahwa seeder memperbarui katalog dan kredensial admin dari `.env`.

Data lama yang hanya tersimpan di `localStorage` browser tidak dihapus oleh perubahan ini dan tidak otomatis dipindahkan ke MySQL. Data seperti itu perlu diekspor atau dimasukkan ulang secara terpisah.

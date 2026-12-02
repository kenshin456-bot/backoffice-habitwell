# HabitWell Admin API

Laravel backoffice API dan dashboard HabitWell. Server Laragon dari koneksi HeidiSQL `Habitfinal` menggunakan MySQL di `127.0.0.1:3306`; database aplikasi yang digunakan adalah database baru `habitwell_admin`. Database lain tidak diubah.

## Menjalankan di Laragon

1. Pastikan MySQL Laragon aktif dan database `habitwell_admin` tersedia di koneksi HeidiSQL `Habitfinal`.
2. Jika database belum tersedia, jalankan `database/schema/mysql-schema.sql` di HeidiSQL. Jika database baru dibuat kosong tanpa mengimpor snapshot, migrasi Laravel akan membuat tabelnya.
3. Periksa konfigurasi koneksi di `.env` (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`). Konfigurasi lokal saat ini memakai `root` tanpa password.
4. Dari folder proyek jalankan:

   ```powershell
   composer install
   php artisan migrate --seed
   php artisan serve --host=127.0.0.1 --port=8000
   ```

4. Buka <http://127.0.0.1:8000/habitwell/index.html>.

`database/schema/mysql-schema.sql` adalah query MySQL lengkap untuk database baru: membuat tabel dan mengisi katalog awal (kategori, pencapaian, dan konten). Jalankan di HeidiSQL hanya satu kali pada database kosong. Setelah import, jalankan `php artisan db:seed --force` untuk membuat akun admin. Jangan import ulang ke database yang sudah berisi tabel/data.

## Data awal

Seeder memastikan akun admin, 7 kategori, 6 achievement, dan 4 konten contoh tersedia. Snapshot SQL juga berisi katalog awal. Data pengguna, kebiasaan, serta achievement yang sudah diraih sengaja tidak diisi dengan data palsu; data tersebut masuk dari frontoffice.

Kredensial awal di `.env`:

- Email: `admin@habitwell.id`
- Password: `Admin2026!`

Ubah `HABITWELL_ADMIN_PASSWORD` sebelum deployment. Jangan bagikan atau commit file `.env`.

## API

Admin login memakai token Sanctum. Kirim token pada header `Authorization: Bearer <token>` untuk API admin:

- `POST /api/admin/login`
- `POST /api/admin/logout`
- `GET /api/admin/me`
- `PUT /api/admin/password`
- `GET|POST /api/backoffice/{users,categories,habits,achievements,contents,user_achievements}`
- `PUT|DELETE /api/backoffice/{resource}/{id}`

Frontoffice dapat membaca katalog aktif di `GET /api/frontoffice/catalog`; endpoint registrasi/login mengeluarkan token pengguna:

- `POST /api/frontoffice/register` (name, email, password, password_confirmation)
- `POST /api/frontoffice/login` (email, password)
- `GET|POST /api/frontoffice/habits`
- `PUT|DELETE /api/frontoffice/habits/{id}`
- `POST /api/frontoffice/achievements/{id}/claim`

Endpoint frontoffice selain katalog memerlukan token pengguna. Token pengguna tidak dapat mengakses backoffice. Dashboard menggunakan tabel yang sama sehingga akun dan kebiasaan yang masuk lewat API frontoffice akan terlihat di panel admin.

### Tabel utama

- `users`: akun frontoffice, status, dan tanggal bergabung.
- `habits`: pengguna, kategori (`cat`), target, progres, dan status.
- `categories`, `achievements`, `contents`: katalog yang dikelola admin dan dibaca frontoffice.
- `user_achievements`: pencapaian pengguna, unik per email dan achievement.
- `admins`, `personal_access_tokens`: akun admin dan token API.

Laravel migrations di `database/migrations` adalah sumber utama struktur tabel; `database/schema/mysql-schema.sql` disediakan sebagai query import HeidiSQL.

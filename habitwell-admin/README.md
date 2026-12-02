# HabitWell Admin Dashboard

Login demo: admin@habitwell.id / Admin2026!

## Menjalankan
1. Buka folder di Visual Studio Code, install ekstensi **Live Server**, klik kanan index.html > Open with Live Server
   (harus lewat http://localhost, bukan klik ganda file, karena enkripsi SHA-256 butuh localhost/https).
2. Tanpa konfigurasi Firebase, data tersimpan di localStorage browser (mode lokal).

## Database online (Firebase Firestore, gratis)
1. console.firebase.google.com > Add project > Build > Firestore Database > Create database.
2. Project settings > Your apps > Web (</>) > salin firebaseConfig ke `window.FIREBASE_CONFIG` di index.html.
3. Tab Rules Firestore (untuk pengembangan/uji coba): `allow read, write: if true;` lalu Publish.
   Sebelum dipakai sungguhan, perketat rules + pakai Firebase Authentication.
4. Muat ulang: data awal + akun admin otomatis dibuat di koleksi admins, users, categories, habits, achievements, contents.

## Revisi: data asli dari database
- Pengguna, Kebiasaan, dan Konten dimulai KOSONG (terbaca 0). Pengguna dan kebiasaan diisi oleh aplikasi mobile, konten oleh admin.
- Categories dan Achievement tetap berisi data awal dan bisa di-CRUD.
- Halaman web otomatis memuat ulang data tiap 20 detik dan setiap pindah menu.

### Struktur data untuk aplikasi mobile (koleksi Firestore)
- `users`: name, email, status ("Aktif" / "Nonaktif"), joined ("YYYY-MM-DD")
- `habits`: user (nama), email (SAMA dengan email di users), name, cat (nama kategori), target, done, total, status ("Berjalan" / "Selesai" / "Belum Mulai"), icon (opsional, nama ikon lucide)
  Jumlah kebiasaan per pengguna dihitung dari kecocokan email. Progress = done / total.

### Mengubah / menambah akun Admin
Buka Firestore > koleksi `admins`. Edit field name, email, role langsung di sana.
Untuk akun baru: Add document, isi name, email, role, since, lalu `passwordPlain` = kata sandi.
Saat login pertama, kata sandi otomatis diubah menjadi hash SHA-256 dan field passwordPlain dihapus.
Lupa kata sandi? Tambahkan field `passwordPlain` baru di dokumen admin itu.
Di website, admin hanya bisa mengubah kata sandi (Admin Profile).

## Revisi: Achievement & akun Admin
- Form Achievement hanya berisi: Nama, Deskripsi, Reward XP, Ikon, Status (Aktif/Nonaktif).
- Jumlah pengguna yang meraih pencapaian dibaca otomatis dari koleksi `user_achievements`
  (satu dokumen per pengguna per pencapaian): `email` (sama dengan email di users) dan `achievementId` (ID dokumen di koleksi achievements).
  Aplikasi mobile menambahkan dokumen ini saat pengguna meraih lencana. Persentase = jumlah peraih / total pengguna.
- Akun Admin: ubah `window.ADMIN_ACCOUNT` (name, email, password) di index.html, simpan, lalu Ctrl+F5.
  Perubahan hanya diterapkan jika isinya berubah, jadi kata sandi yang diubah lewat halaman Admin Profile tidak tertimpa.

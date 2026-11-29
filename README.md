# GALAKSI 2027

Aplikasi web untuk acara GALAKSI 2027. Aplikasi ini menyediakan halaman informasi acara, pendaftaran tiket, informasi tenant, dan panel admin untuk mengelola pesanan tiket, tenant, sponsor, serta pengaturan acara.

## Teknologi

- PHP 8.3 atau lebih baru
- Laravel 13
- Composer
- Node.js dan npm
- Database yang didukung Laravel (SQLite, MySQL, atau PostgreSQL)

## Menjalankan secara lokal

1. Pasang dependensi PHP dan JavaScript:

   ```bash
   composer install
   npm install
   ```

2. Siapkan konfigurasi lingkungan dan kunci aplikasi:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Atur koneksi database di `.env`. Untuk menggunakan SQLite, buat berkas database terlebih dahulu dan atur `DB_CONNECTION=sqlite` serta `DB_DATABASE` ke path berkas tersebut.

4. Jalankan migrasi dan (opsional) data contoh:

   ```bash
   php artisan migrate
   php artisan db:seed
   ```

   Seeder membuat akun admin dan data contoh tiket, tenant, serta sponsor. Kredensial admin awal: `admin@galaksi.sch.id` / `password`. Ganti kata sandi tersebut sebelum aplikasi digunakan di lingkungan bersama atau produksi.

### Mengimpor roster siswa

Form tiket memerlukan data roster. Setelah migrasi, masuk sebagai admin dan buka **Data Siswa** untuk melihat roster serta mengimpor CSV melalui tombol **Import CSV**. Data juga dapat diimpor melalui perintah Artisan.

Siapkan CSV UTF-8 dengan header berikut:

```text
jenjang,kelas,rombel,nama_lengkap,nama_orang_tua_1,nama_orang_tua_2,email,whatsapp
```

```bash
php artisan students:import /path/ke/roster.csv
```

Baris dengan identitas siswa yang sama (jenjang, kelas, rombel, dan nama lengkap) akan memperbarui informasi orang tua dan kontak. Email dan WhatsApp boleh kosong; pemesan dapat mengisinya saat mendaftar tiket. Simpan file roster dengan aman karena berisi data pribadi siswa dan orang tua.

5. Jalankan server Laravel dan Vite di terminal terpisah:

   ```bash
   php artisan serve
   ```

   ```bash
   npm run dev
   ```

   Buka alamat lokal yang ditampilkan oleh `php artisan serve`.

Untuk membuat aset frontend siap produksi, jalankan `npm run build`.

## Fitur dan halaman

- `/` — halaman utama acara GALAKSI 2027.
- `/tiket` — formulir pendaftaran tiket; setelah mendaftar, pemesan dapat melihat ringkasan melalui kode pesanan.
- `/tenant` — informasi tenant.
- `/admin/login` — masuk ke panel admin.
- `/admin` — ringkasan admin setelah login.
- `/admin/tiket`, `/admin/tenant`, `/admin/sponsor` — pengelolaan data acara.
- `/admin/pengaturan` — pengaturan informasi dan tautan acara.

Panel admin mengharuskan akun dengan hak admin. Gunakan akun seeder hanya untuk pengembangan lokal.

## Perintah pengembangan

```bash
php artisan route:list
php artisan migrate
php artisan db:seed
npm run build
```

Jalankan pengujian aplikasi dengan:

```bash
php artisan test
```

## Struktur proyek

- `app/Http/Controllers` — pengendali halaman publik dan panel admin.
- `app/Models` — model pesanan tiket, tenant, sponsor, pengguna, dan pengaturan acara.
- `database/migrations` — skema database.
- `database/seeders/DatabaseSeeder.php` — akun admin dan data contoh untuk pengembangan.
- `resources/views` — tampilan Blade.
- `routes/web.php` — rute web aplikasi.

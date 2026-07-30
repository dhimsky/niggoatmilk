# NIG Dairy Manufacturing — Website + Dashboard (Laravel 13)

Website resmi untuk **PT Nusatama Indolacto Gemilang** — brand manufaktur **NIG Dairy Manufacturing**
(pengolahan susu kambing) dan **NIG Milkworks** (maklon/private label), lengkap dengan **dashboard admin**
untuk mengelola konten (blog/insight, produk, FAQ, halaman statis, pesan kontak, dan pengaturan situs).

Styling & animasi mengikuti template asli (`templateweb.zip`) yang sudah menggunakan **GSAP + ScrollTrigger**
(`assets/js/gsap.min.js`, `ScrollTrigger.min.js`, `animations.js`, `master.js`). Semua atribut animasi bawaan
template (`data-appear-animation`, `data-gsap-text-anim-1`, dst.) tetap dipakai apa adanya di semua halaman baru,
jadi transisi/animasi tetap konsisten dengan gaya template.

## ⚠️ Catatan penting sebelum mulai

Kode ini ditulis secara manual **tanpa akses internet dan tanpa PHP/Composer** di lingkungan pembuatannya,
sehingga belum pernah dijalankan/diuji langsung (`composer install`, `php artisan serve`, dll tidak bisa
dieksekusi di sana). Semua file sudah ditulis dengan sangat hati-hati mengikuti struktur resmi Laravel 13,
tapi **wajib** dijalankan `composer install` di komputer/server Anda (yang punya PHP 8.3+ dan Composer)
sebelum situs ini bisa diakses. Jika menemukan error saat instalasi, cek dulu bagian "Troubleshooting" di bawah.

## Struktur menu (setiap menu = halaman terpisah)

| Menu           | URL              | Sumber konten                                    |
|----------------|------------------|---------------------------------------------------|
| Beranda        | `/`              | tabel `page_contents` (key: `home`)               |
| Perusahaan     | `/perusahaan`    | tabel `page_contents` (key: `company`)            |
| Produk         | `/produk`        | tabel `products` + `page_contents` (`products`)   |
| Teknologi      | `/teknologi`     | tabel `page_contents` (key: `technology`)         |
| NIG Milkworks  | `/nig-milkworks` | tabel `page_contents` (key: `milkworks`)          |
| Insight        | `/insight`       | tabel `posts`                                     |
| Insight Detail | `/insight/{slug}`| tabel `posts`                                     |
| FAQ            | `/faq`           | tabel `faqs` + `page_contents` (key: `faq`)       |
| Kontak         | `/kontak`        | tabel `page_contents` (`contact`) + form → `contact_messages` |

## Dashboard Admin

URL: `/admin/login`

Akun default (dibuat oleh seeder):

```
Email    : admin@nigdairy.co.id
Password : password
```

**Segera ganti password ini setelah login pertama kali** (belum ada halaman ganti password di UI —
paling cepat lewat `php artisan tinker`, lihat bagian Troubleshooting, atau tambahkan fitur ganti password
sendiri di `SettingController`/`AuthController`).

Dashboard bisa mengelola:
- **Blog / Insight** — CRUD artikel, upload gambar sampul, publish/draft
- **Produk** — CRUD kapabilitas produk + kategori + urutan tampil
- **FAQ** — CRUD pertanyaan umum
- **Halaman Web** — edit judul, sub judul, isi, dan tombol CTA untuk halaman Beranda, Perusahaan, Produk,
  Teknologi, NIG Milkworks, Insight, FAQ, dan Kontak (tanpa perlu sentuh kode)
- **Pesan Masuk** — daftar & detail submission form kontak
- **Pengaturan Situs** — nama perusahaan, tagline, email, WhatsApp, alamat, sosial media, catatan footer
  (otomatis tampil di header/footer seluruh situs)

## Instalasi

1. **Clone / extract** project ini ke server atau komputer lokal Anda (PHP ≥ 8.3, Composer, dan MySQL/MariaDB
   atau SQLite).

2. **Install dependency PHP:**
   ```bash
   composer install
   ```

3. **Salin file environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Siapkan database.** Pilih salah satu:

   **Opsi A — MySQL/MariaDB** (default di `.env`):
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=nig_dairy
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Buat database kosong bernama `nig_dairy` terlebih dahulu (`CREATE DATABASE nig_dairy;`).

   **Opsi B — SQLite** (paling cepat untuk uji coba lokal):
   ```bash
   touch database/database.sqlite
   ```
   lalu ubah `.env`:
   ```env
   DB_CONNECTION=sqlite
   ```
   (baris `DB_HOST`, `DB_DATABASE`, dst boleh dibiarkan / dihapus, tidak dipakai oleh driver sqlite).

5. **Jalankan migrasi + seeder** (otomatis mengisi konten dari copywriting + membuat akun admin):
   ```bash
   php artisan migrate --seed
   ```

6. **Buat symlink storage** (supaya gambar upload dari dashboard bisa diakses publik):
   ```bash
   php artisan storage:link
   ```

7. **Jalankan server:**
   ```bash
   php artisan serve
   ```
   Buka `http://localhost:8000` untuk situs publik, dan `http://localhost:8000/admin/login` untuk dashboard.

## Troubleshooting

- **Error kelas tidak ditemukan / autoload** → jalankan ulang `composer dump-autoload`.
- **`SQLSTATE[HY000] [1049] Unknown database`** → pastikan database `nig_dairy` sudah dibuat manual di MySQL
  sebelum `php artisan migrate`.
- **Halaman blank / 500 tanpa pesan jelas** → set `APP_DEBUG=true` di `.env`, refresh, baca pesan error di layar
  atau di `storage/logs/laravel.log`.
- **Gambar upload tidak muncul** → pastikan sudah menjalankan `php artisan storage:link` (langkah 6) dan folder
  `storage/app/public` writable.
- **Ingin ganti password admin lewat CLI:**
  ```bash
  php artisan tinker
  >>> $u = App\Models\User::first();
  >>> $u->password = bcrypt('password-baru-anda');
  >>> $u->save();
  ```
- **CSS/JS template tidak termuat** → pastikan folder `public/assets/` ikut ter-upload ke server (folder ini
  berisi seluruh CSS/JS/gambar dari template asli, ukurannya cukup besar ~6MB).

## Struktur konten yang bisa dikembangkan lebih lanjut

- Tabel `products.category` saat ini memakai nilai bebas (teks), disarankan diseragamkan dari dashboard agar
  filter kategori di halaman `/produk` konsisten.
- Artikel Insight menyimpan isi sebagai teks biasa (paragraf dipisah baris baru). Jika ingin rich text/HTML,
  pertimbangkan menambahkan editor WYSIWYG (mis. TinyMCE/Quill) pada form `admin/posts/form.blade.php`.
- Logo saat ini berupa teks (nama brand), karena belum ada file logo resmi. Untuk mengganti dengan logo gambar,
  edit `resources/views/partials/header.blade.php` dan tambahkan file logo ke `public/assets/images/`.

Selamat mengembangkan situs NIG Dairy Manufacturing! 🐐🥛

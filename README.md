# Cat Care Konsultasi

Aplikasi web **Cat Care Konsultasi** untuk proyek UAS Sistem Informasi — menggabungkan **Chatbot Konsultasi Kesehatan Kucing & Anjing (Gemini AI REST Native)** dan **Sistem Kasir / POS + CRUD Produk** di atas Laravel, Breeze (Blade), Tailwind CSS, Vite, dan MariaDB.

---

## Ringkasan Fitur

1. **Autentikasi & Hak Akses Berbasis Role (Laravel Breeze)**
   - Registrasi mandiri otomatis terdaftar sebagai `customer`.
   - Login berbasis session dengan middleware role (`admin` dan `customer`).
   - Proteksi rute admin: pengguna `customer` yang mengakses `/admin/*` mendapat respons `403 Forbidden`.

2. **Chatbot AI Skrining Hewan (Customer & Admin)**
   - Porting native dari Flask ke Laravel menggunakan `Http::withHeaders(['x-goog-api-key' => ...])->timeout(30)->post(...)` langsung ke endpoint Gemini REST `generateContent`.
   - **Mode Simulasi (Mock)**: Jika `GEMINI_API_KEY` kosong atau `CHAT_MOCK=true`, chatbot otomatis merespons dengan simulasi skrining (termasuk `DARURAT` / `SEGERA` / `PANTAU`) agar demo tetap berjalan tanpa koneksi/API key.
   - Riwayat percakapan tersimpan persisten per pengguna di tabel `chat_messages` dan dikirim ulang sebagai konteks pada setiap request.
   - Mendeteksi tingkat urgensi (`DARURAT`, `SEGERA`, `PANTAU`) dan menampilkan badge berwarna.
   - Tombol **Chat Baru** dengan dialog konfirmasi `<dialog>` untuk mereset riwayat user.
   - Penanganan timeout/error ramah pengguna (HTTP 503 JSON, tidak 500) serta pembatasan laju (*rate limit*) `throttle:20,1` pada endpoint kirim pesan.

3. **Kasir & Manajemen Produk (Admin Only)**
   - **Dashboard Ringkas**: Total penjualan hari ini, jumlah transaksi hari ini, daftar produk stok menipis (`<= 5`), dan transaksi terbaru.
   - **CRUD Produk**: Tambah, edit, hapus, pencarian, filter kategori/stok menipis, dan pagination dengan validasi `FormRequest`.
   - **Point of Sale (POS)**: Keranjang interaktif, pilihan metode bayar (`Tunai`, `QRIS`, `E-Wallet`, `M-Banking`), hitung otomatis total & kembalian, pengurangan stok atomik menggunakan `DB::transaction` + `lockForUpdate()`, dan penolakan transaksi jika stok kurang atau nominal bayar kurang.
   - **Riwayat Transaksi & Struk Siap Cetak**: Pencarian invoice/tanggal, halaman detail transaksi, dan halaman struk dengan CSS `@media print`.

4. **Tema Glassmorphism Terpadu**
   - Palet ungu `#6e56cf`, latar `#f5f5ff`, kartu kaca (*glassmorphism*), tipografi `Inter` & `Instrument Serif`, serta latar shader WebGL Glass Tiles (dengan fallback gradien CSS).

---

## Cara Menjalankan (Dari Nol)

Pastikan XAMPP **MariaDB** berjalan di port **3307** (atau sesuaikan `.env`) serta PHP 8.3, Composer, dan Node.js tersedia.

1. **Masuk ke direktori project**
   ```powershell
   cd C:\XAMPP\htdocs\catcare
   ```

2. **Install dependensi PHP & Node (jika clone baru)**
   ```powershell
   composer install
   npm install
   ```

3. **Siapkan file `.env`**
   ```powershell
   copy .env.example .env
   php artisan key:generate
   ```
   Edit `.env` lalu sesuaikan konfigurasi database dan Gemini API:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3307
   DB_DATABASE=db_catcare
   DB_USERNAME=root
   DB_PASSWORD=

   GEMINI_API_KEY=isi_api_key_gemini_anda
   GEMINI_MODEL=gemini-3.5-flash
   CHAT_MOCK=false
   ```
   *(Jika `GEMINI_API_KEY` dikosongkan atau `CHAT_MOCK=true`, chatbot otomatis berjalan pada mode simulasi offline).*

4. **Buat database `db_catcare` di MariaDB (port 3307)**
   ```powershell
   C:\XAMPP\mysql\bin\mysql.exe -u root -P 3307 -h 127.0.0.1 -e "CREATE DATABASE IF NOT EXISTS db_catcare CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```

5. **Jalankan migrasi & seeder** *(atau import cadangan `database/db_catcare.sql`)*
   ```powershell
   php artisan migrate:fresh --seed
   ```
   *(Opsional cadangan SQL: `cmd /c "C:\XAMPP\mysql\bin\mysql.exe -u root -P 3307 -h 127.0.0.1 db_catcare < database\db_catcare.sql"`)*

6. **Build aset frontend (Tailwind + Vite)**
   ```powershell
   npm run build
   ```

7. **Jalankan server aplikasi**
   ```powershell
   php artisan serve --host=127.0.0.1 --port=8000
   ```
   Buka browser ke: `http://127.0.0.1:8000`

8. **Menjalankan Pengujian Otomatis (PHPUnit)**
   ```powershell
   php artisan test
   ```

---

## Kredensial Demo

| Role | Email | Kata Sandi | Akses Utama |
|---|---|---|---|
| **Admin (Kasir)** | `admin@catcare.test` | `admin123` | `/admin/dashboard`, `/admin/pos`, `/admin/products`, `/admin/transactions`, `/chat` |
| **Customer** | `customer@catcare.test` | `customer123` | `/dashboard`, `/chat` |

---

## Struktur Tabel Database Utama (`db_catcare`)

- `users`: `id`, `name`, `email`, `role` (`admin` / `customer`), `email_verified_at`, `password`, `remember_token`, `timestamps`
- `chat_messages`: `id`, `user_id` (FK -> `users.id`), `role` (`user` / `model`), `content`, `timestamps`
- `products`: `id`, `name`, `category`, `price`, `stock`, `description`, `timestamps`
- `transactions`: `id`, `invoice_code`, `user_id` (FK -> `users.id`), `customer_name`, `payment_method`, `total_amount`, `paid_amount`, `change_amount`, `notes`, `timestamps`
- `transaction_items`: `id`, `transaction_id` (FK -> `transactions.id`), `product_id` (FK nullable -> `products.id`), `product_name`, `unit_price`, `quantity`, `subtotal`, `timestamps`


---

## Dokumentasi Sistem (`docs/`)

- [ERD (Mermaid)](docs/erd.md)
- [Use Case Diagram (Mermaid)](docs/use-case.md)
- [Alur Transaksi Kasir (Mermaid)](docs/alur-transaksi-kasir.md)
- [Ringkasan Proses Bisnis (1 Halaman)](docs/ringkasan-proses-bisnis.md)
- Cadangan SQL (schema + seed): `database/db_catcare.sql`

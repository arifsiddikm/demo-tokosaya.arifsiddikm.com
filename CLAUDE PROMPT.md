# CLAUDE PROMPT — TokoSaya: Online Shop Produk Digital

> **Cara pakai:** Upload file ini ke Claude (claude.ai) lalu ketik:
> *"Baca prompt ini dan bantu saya membangun website TokoSaya dari nol sesuai spesifikasi."*
> Claude akan memahami seluruh konteks dan siap membantu coding, revisi, dan debugging.

---

## 1. Gambaran Proyek

**Nama:** TokoSaya
**Konsep:** Website toko online produk digital dari **satu toko saja** (bukan marketplace). Pembeli bisa browse produk, tambah ke keranjang, checkout dengan payment gateway atau transfer bank manual, dan menerima notifikasi email. Ada dashboard user untuk riwayat order dan download file produk, serta admin panel penuh untuk mengelola semua konten.

**Demo Live:** `https://demo-tokosaya.arifsiddikm.com`

---

## 2. Tech Stack

| Layer | Teknologi |
|---|---|
| Backend | PHP 8.3 + Laravel 11 |
| Database | MySQL (atau SQLite untuk lokal) |
| Frontend | Tailwind CSS CDN + Alpine.js |
| Notifikasi | SweetAlert2 |
| Payment | Midtrans Snap via Riplabs proxy |
| Email | PHPMailer / SMTP (Hostinger) |
| PDF Export | barryvdh/laravel-dompdf |
| Font | Google Fonts |

**Package composer yang wajib:**
```
laravel/framework: ^11.0
barryvdh/laravel-dompdf: ^3.0
phpmailer/phpmailer: ^6.9
midtrans/midtrans-php: ^2.5
```

---

## 3. Struktur Database (Migrations)

### Tabel `users`
```
id, name, email, password, phone, role (enum: admin|user), avatar, email_verified_at, remember_token, timestamps
```

### Tabel `categories`
```
id, name, slug (unique), icon (nullable), description (nullable), is_active (bool, default true), sort_order (int, default 0), timestamps
```

### Tabel `products`
```
id, category_id (FK), name, slug (unique), short_description (nullable),
description (longText, nullable), price (decimal 15,2), price_sale (decimal 15,2, nullable),
thumbnail (nullable), gallery (json, nullable), stock (int, default -1 = unlimited),
sold_count (int, default 0), is_featured (bool), is_active (bool),
type (enum: ebook|source_code|game_account|voucher|other),
rating_avg (float, default 0), rating_count (int, default 0), timestamps
```

### Tabel `product_files`
```
id, product_id (FK cascade), file_name, file_path, file_type (nullable),
file_size (bigint, nullable), label (nullable), timestamps
```

### Tabel `orders`
```
id, order_number (unique), user_id (FK nullable), buyer_name, buyer_email, buyer_phone (nullable),
subtotal (decimal 15,2), discount (decimal 15,2, nullable), total (decimal 15,2),
payment_method (enum: bank_transfer|midtrans), status (enum: pending|waiting_payment|paid|processing|completed|cancelled|refund),
notes (text, nullable), paid_at (timestamp, nullable), completed_at (timestamp, nullable), timestamps
```

### Tabel `order_items`
```
id, order_id (FK cascade), product_id (FK nullable set null), product_name,
price (decimal 15,2), quantity (int), subtotal (decimal 15,2), timestamps
```

### Tabel `payments`
```
id, order_id (FK cascade), payment_code (nullable), method (bank_transfer|midtrans),
bank_name (nullable), bank_account (nullable), bank_account_name (nullable),
amount (decimal 15,2), proof_image (nullable), status (enum: pending|uploaded|confirmed|failed),
midtrans_transaction_id (nullable), midtrans_payment_type (nullable),
midtrans_response (json, nullable), confirmed_at (timestamp, nullable),
confirmed_by (FK users, nullable), admin_notes (text, nullable), timestamps
```

### Tabel `reviews`
```
id, product_id (FK cascade), order_id (FK nullable), user_id (FK nullable),
reviewer_name, reviewer_email, rating (int 1-5, default 5), comment (text),
status (enum: pending|approved|rejected, default pending),
approved_at (timestamp, nullable), timestamps
```

### Tabel `testimonials`
```
id, order_id (FK nullable — bisa null untuk dummy data), user_id (FK nullable),
buyer_name, buyer_email (nullable), avatar (nullable), content (text),
rating (int, default 5), status (enum: pending|approved|rejected),
is_featured (bool, default false), approved_at (timestamp, nullable), timestamps
```

### Tabel `bank_accounts`
```
id, bank_name, account_number, account_name, logo (nullable),
is_active (bool, default true), sort_order (int, default 0), timestamps
```

### Tabel `settings`
```
id, key (unique), value (text, nullable), group (default general), timestamps
```

---

## 4. Models & Relasi

```
User       → hasMany Orders, hasMany Reviews
Product    → belongsTo Category, hasMany ProductFiles, hasMany Reviews, hasMany OrderItems
Order      → belongsTo User, hasMany OrderItems, hasOne Payment, hasOne Review, hasOne Testimonial
OrderItem  → belongsTo Order, belongsTo Product
Payment    → belongsTo Order
Review     → belongsTo Product, belongsTo Order, belongsTo User
Testimonial→ belongsTo Order, belongsTo User
BankAccount→ scope: active()
```

**Accessor di Product:**
- `getEffectivePriceAttribute()` → `price_sale ?? price`
- `getFormattedPriceAttribute()` → `'Rp ' . number_format(price, 0, ',', '.')`

**Accessor di Order:**
- `getFormattedTotalAttribute()` → format rupiah
- `getStatusLabelAttribute()` → label bahasa Indonesia

---

## 5. Routes

### Public
```
GET  /                          → HomeController@index
GET  /products                  → ProductController@index
GET  /products/{slug}           → ProductController@show
POST /cart/add                  → CartController@add
GET  /cart                      → CartController@index
POST /cart/update/{id}          → CartController@update
DELETE /cart/remove/{id}        → CartController@remove
POST /cart/clear                → CartController@clear
GET  /checkout                  → CheckoutController@index
POST /checkout                  → CheckoutController@store
GET  /checkout/success/{order}  → CheckoutController@success
POST /checkout/upload-proof/{order} → CheckoutController@uploadProof
```

### Payment (Midtrans)
```
POST /payment/snap-token        → PaymentController@getSnapToken
POST /payment/midtrans-success  → PaymentController@midtransSuccess
GET  /payment/finish-redirect   → PaymentController@finishRedirect
GET  /payment/finish/{order}    → PaymentController@finish
GET  /payment/status/{order}    → PaymentController@checkStatus
POST /payment/callback          → PaymentController@callback (TANPA CSRF)
POST /payment/midtrans/notification → PaymentController@callback (TANPA CSRF)
```

### Auth (middleware: guest)
```
GET/POST /login     → AuthController@showLogin / login
GET/POST /register  → AuthController@showRegister / register
POST /logout        → AuthController@logout (middleware: auth)
```

### User Dashboard (middleware: auth, prefix: /dashboard)
```
GET  /                      → DashboardController@index
GET  /orders                → OrderController@index
GET  /orders/{order}        → OrderController@show
POST /orders/{order}/upload-proof       → OrderController@uploadProof
POST /orders/{order}/review             → ReviewController@store
POST /orders/{order}/testimonial        → ReviewController@storeTestimonial
GET  /profile               → DashboardController@profile
PUT  /profile               → DashboardController@updateProfile
```

### Admin Panel (middleware: auth + admin, prefix: /admin)
```
GET  /dashboard
CRUD /products (resource) + upload-file + delete-file
GET/POST /orders, /orders/{order}/confirm-payment, /orders/{order}/complete, PUT status
CRUD /users (resource)
GET /reviews + approve/reject/destroy per review
GET /testimonials + approve/reject/destroy per testimonial
GET /reports + export pdf + export excel
GET/POST/PUT/DELETE /bank-accounts + toggle active
```

---

## 6. Services

### `MidtransService`
- Method: `requestSnapToken(Order $order): array`
- Kirim POST ke Riplabs proxy URL
- Field: `key`, `order_id` (prefix `TOKOSAYA-{order_number}`), `total_harga` (integer bulat), `nama`, `email`, `notelp`, `namaproduk` (max 50 char)
- Return: `['success' => bool, 'snap_token' => string, 'midtrans_order_id' => string]`
- Config dari `.env`: `RIPLABS_KEY`, `RIPLABS_SNAPTOKEN_URL`, `MIDTRANS_CLIENT_KEY`, `MIDTRANS_SNAP_JS_URL`

### `MailService`
- `sendOrderCreatedToAdmin(Order $order)` → notif ke admin
- `sendOrderCreatedToBuyer(Order $order, Payment $payment)` → konfirmasi ke pembeli
- `sendPaymentConfirmedToBuyer(Order $order)` → notif pembayaran dikonfirmasi
- `sendOrderCompletedToBuyer(Order $order)` → notif order selesai + link download
- Menggunakan PHPMailer + SMTP, HTML template inline

---

## 7. Fitur Detail

### Halaman Beranda (`/`)
- Hero section dengan CTA ke produk
- Grid produk unggulan (`is_featured = true`)
- Kategori produk
- Testimoni featured (`is_featured = true`, `status = approved`)
- Section keunggulan toko

### Halaman Produk (`/products`)
- Filter by kategori
- Search by nama produk
- Card produk: thumbnail, nama, harga (coret jika ada sale), rating, tipe produk
- Thumbnail pakai `{{ $product->thumbnail }}` langsung (bukan `Storage::url()`) karena URL sudah lengkap

### Detail Produk (`/products/{slug}`)
- Gambar produk + gallery
- Deskripsi lengkap
- Harga & tombol tambah ke keranjang / beli langsung
- Review & rating dari pembeli
- Produk terkait (same category)

### Keranjang (`/cart`)
- List item, quantity, subtotal
- Update qty atau hapus item
- Total harga
- Tombol checkout

### Checkout (`/checkout`)
- Form: nama, email, nomor HP
- Pilih metode pembayaran: Midtrans Snap atau Transfer Bank Manual
- Jika transfer bank: tampilkan pilihan rekening bank dari DB
- Submit → buat Order + OrderItem + Payment record
- Kirim email ke admin dan buyer
- Redirect ke halaman success

### Halaman Success / Payment
- Tampilkan detail order
- Jika Midtrans: tombol bayar → load Snap JS → open Snap popup
- Jika transfer: tampilkan info rekening + form upload bukti transfer

### Dashboard User (`/dashboard`)
- Ringkasan: jumlah order, total belanja
- List order dengan status
- Detail order: item, status payment, tombol upload bukti, tombol download file (jika completed)
- Form review & testimonial setelah order completed
- Edit profil (nama, email, HP, avatar)

### Admin Dashboard (`/admin`)
- Statistik: total revenue hari ini / bulan ini, jumlah order, produk terlaris
- Tabel order terbaru
- Chart revenue (bisa pakai JS chart sederhana)

### Admin Produk
- Tabel produk dengan thumbnail kecil
- CRUD: form create/edit dengan field lengkap (nama, slug, kategori, deskripsi rich text, harga, harga sale, thumbnail URL, gallery, tipe, stok, is_featured, is_active)
- Upload file produk (product_files): bisa multi-file, tampil list file dengan tombol hapus

### Admin Order
- Tabel semua order dengan filter status
- Detail order: info buyer, item, payment info, bukti transfer (jika ada)
- Tombol konfirmasi pembayaran (bank transfer) → update status ke `paid`
- Tombol selesaikan order → update ke `completed` → kirim email + file bisa didownload

### Admin Users
- CRUD user biasa (bukan admin)
- Toggle role

### Admin Review & Testimonial
- Tabel pending/approved/rejected
- Tombol approve / reject / hapus

### Admin Rekening Bank
- CRUD rekening (nama bank, nomor, nama pemilik, logo)
- Toggle aktif / nonaktif
- Sort order

### Admin Laporan
- Filter by tanggal
- Tabel revenue, jumlah order, produk terlaku
- Export PDF (DomPDF) dan Export Excel

---

## 8. Konfigurasi `.env` Penting

```env
APP_NAME="TokoSaya"
APP_URL=https://demo-tokosaya.arifsiddikm.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tokosaya
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=465
MAIL_USERNAME=noreply@tokosaya.com
MAIL_PASSWORD=
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS=noreply@tokosaya.com
MAIL_FROM_NAME="TokoSaya"

MIDTRANS_CLIENT_KEY=
MIDTRANS_SNAP_JS_URL=https://app.sandbox.midtrans.com/snap/snap.js
MIDTRANS_ORDER_PREFIX=TOKOSAYA
RIPLABS_KEY=
RIPLABS_SNAPTOKEN_URL=
```

---

## 9. Catatan Implementasi Penting

1. **Thumbnail produk** → simpan sebagai URL lengkap (https://...) langsung di field `thumbnail`, render pakai `{{ $product->thumbnail }}` bukan `Storage::url()`.

2. **File produk** → simpan di `storage/app/private/products/` atau public storage, render pakai `Storage::url($file->file_path)`.

3. **Midtrans via Riplabs:**
   - `total_harga` harus integer bulat: `(int) round((float) $order->total)`
   - `namaproduk` max 50 karakter
   - `order_id` harus pakai prefix: `TOKOSAYA-{order_number}`
   - Callback endpoint (`/payment/callback`) harus exclude dari CSRF middleware

4. **Middleware Admin:** Cek `auth()->user()->role === 'admin'`, redirect ke login jika tidak.

5. **Cart:** Bisa pakai session (guest) atau DB tabel `carts` (user login). Model Cart: `user_id (nullable)`, `session_id`, `product_id`, `quantity`.

6. **Order status flow:**
   ```
   pending → waiting_payment → paid → processing → completed
                                                 ↘ cancelled / refund
   ```

7. **Testimonial seeder:** `order_id` dan `buyer_email` harus nullable di migration karena data dummy tidak punya order nyata.

8. **Email:** Wrap semua `MailService` call dalam `try/catch` agar order tidak gagal jika SMTP error.

9. **Download file:** Hanya bisa diakses jika `order->status === 'completed'` dan `order->user_id === auth()->id()`.

---

## 10. Seeder (Data Awal)

Seeder harus membuat:
- 1 user admin (`admin@tokosaya.com` / `admin123`, role: admin)
- 3–5 user biasa
- 4–6 kategori produk (Ebook, Source Code, Game Account, Voucher, dll)
- 6–10 produk dengan thumbnail URL dari Unsplash/placeholder
- 2 rekening bank (misal BCA dan BRI)
- 6 testimonial featured (status: approved, order_id: null, buyer_email: nullable)
- Beberapa order dummy dengan status bervariasi
- Review approved untuk beberapa produk

---

## 11. Perintah Setup Lengkap

```bash
composer install
cp .env.example .env  # lalu isi konfigurasi
php artisan key:generate
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

---

*File ini dibuat sebagai master prompt untuk rebuild project TokoSaya. Update sesuai perkembangan fitur terbaru.*

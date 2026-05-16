# TokoSaya — Online Shop Produk Digital

Website toko online khusus produk digital dari satu toko, dilengkapi payment gateway, notifikasi email, dan admin panel untuk mengelola seluruh konten.

🌐 **Live Demo:** [demo-tokosaya.arifsiddikm.com](https://demo-tokosaya.arifsiddikm.com)

---

## Tech Stack

- **Backend:** PHP 8.3 + Laravel 11
- **Database:** SQLite / MySQL
- **Frontend:** Tailwind CSS CDN · Alpine.js · SweetAlert2
- **Payment:** Midtrans (Snap)
- **Email:** PHPMailer / SMTP
- **PDF Export:** DomPDF
- **Font:** Google Fonts

---

## Fitur

**Frontend Publik**
- Halaman beranda dengan produk unggulan & testimonial
- Daftar & detail produk digital
- Keranjang belanja
- Checkout dengan dua metode pembayaran (Midtrans Snap & Transfer Bank manual)
- Upload bukti transfer
- Notifikasi email otomatis (order & konfirmasi pembayaran)

**User Panel** (`/dashboard`)
- Register & Login
- Riwayat pesanan & status pembayaran
- Download file produk setelah order selesai
- Kirim review & testimoni produk

**Admin Panel** (`/admin`)
- Dashboard statistik (revenue, order, produk terlaris)
- CRUD Produk digital + upload file produk
- Manajemen Order & konfirmasi pembayaran manual
- Manajemen User
- Moderasi Review & Testimoni
- Kelola Rekening Bank Transfer
- Export Laporan (PDF & Excel)

---

## Instalasi

```bash
# 1. Clone repo
git clone https://github.com/arifsiddikm/tokosaya.git
cd tokosaya

# 2. Install dependencies
composer install

# 3. Copy dan konfigurasi .env
cp file env to .env and setting your password
php artisan key:generate

# 4. Setup database (SQLite default)
touch database/database.sqlite
php artisan migrate
php artisan db:seed

# 5. Storage link
php artisan storage:link

# 6. Jalankan server
php artisan serve
```

Akses di `http://localhost:8000`

---

## Login Admin

```
URL   : http://localhost:8000/admin
Email : admin@tokosaya.com
Pass  : admin123
```

---

## Konfigurasi MySQL (opsional)

Edit `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tokosaya
DB_USERNAME=root
DB_PASSWORD=
```

Lalu jalankan ulang:
```bash
php artisan migrate
php artisan db:seed
```

---

## Konfigurasi Midtrans

Edit `.env`:
```env
MIDTRANS_SERVER_KEY=your-server-key
MIDTRANS_CLIENT_KEY=your-client-key
MIDTRANS_IS_PRODUCTION=false
```

---

## Konfigurasi Email (SMTP)

Edit `.env`:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=465
MAIL_USERNAME=your@email.com
MAIL_PASSWORD=yourpassword
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS=your@email.com
MAIL_FROM_NAME="TokoSaya"
```

---

### Support me on

<a href="https://saweria.co/arifsiddikm" target="_blank"><img src="https://user-images.githubusercontent.com/26188697/180601310-e82c63e4-412b-4c36-b7b5-7ba713c80380.png" alt="Sawer me" height="41" width="174"></a>

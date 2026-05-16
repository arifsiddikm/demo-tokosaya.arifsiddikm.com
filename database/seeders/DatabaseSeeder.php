<?php
namespace Database\Seeders;

use App\Models\BankAccount;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Review;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Users ────────────────────────────────────────────────────────────
        $admin = User::firstOrCreate(['email' => 'admin@tokosaya.com'], [
            'name' => 'Admin TokoSaya', 'password' => Hash::make('password123'),
            'role' => 'admin', 'is_active' => true, 'phone' => '6282188889602',
        ]);

        $users = [];
        $userData = [
            ['Budi Santoso',   'budi@example.com',  '081234567890'],
            ['Siti Rahayu',    'siti@example.com',  '082345678901'],
            ['Ahmad Fauzi',    'ahmad@example.com', '083456789012'],
            ['Diana Putri',    'diana@example.com', '084567890123'],
            ['Rizky Pratama',  'rizky@example.com', '085678901234'],
            ['Anisa Wulandari','anisa@example.com', '086789012345'],
            ['User Test',      'user@tokosaya.com', '089514392694'],
        ];
        foreach ($userData as $u) {
            $users[] = User::firstOrCreate(['email' => $u[1]], [
                'name' => $u[0], 'password' => Hash::make('password123'),
                'role' => 'user', 'is_active' => true, 'phone' => $u[2],
            ]);
        }

        // ── Bank Accounts ────────────────────────────────────────────────────
        $banks = [
            ['BCA',     '1234567890', 'TokoSaya Official', 1],
            ['BRI',     '0987654321', 'TokoSaya Official', 2],
            ['Mandiri', '1122334455', 'TokoSaya Official', 3],
            ['BNI',     '9988776655', 'TokoSaya Official', 4],
        ];
        foreach ($banks as $b) {
            BankAccount::firstOrCreate(['bank_name' => $b[0], 'account_number' => $b[1]], [
                'account_name' => $b[2], 'is_active' => true, 'sort_order' => $b[3],
            ]);
        }

        // ── Categories ───────────────────────────────────────────────────────
        $cats = [
            ['Ebook',         'ebook',        '📚', 1],
            ['Source Code',   'source-code',  '💻', 2],
            ['Akun Game',     'akun-game',    '🎮', 3],
            ['Voucher',       'voucher',      '🎟️', 4],
            ['Template',      'template',     '🎨', 5],
            ['Tools & Plugin','tools-plugin', '🔧', 6],
            ['Kursus Online', 'kursus-online','🎓', 7],
            ['Video Tutorial','video',        '🎬', 8],
        ];
        foreach ($cats as $c) {
            Category::firstOrCreate(['slug' => $c[1]], [
                'name' => $c[0], 'icon' => $c[2], 'sort_order' => $c[3], 'is_active' => true,
            ]);
        }

        $ebook   = Category::where('slug', 'ebook')->first();
        $code    = Category::where('slug', 'source-code')->first();
        $game    = Category::where('slug', 'akun-game')->first();
        $voucher = Category::where('slug', 'voucher')->first();
        $template= Category::where('slug', 'template')->first();

        // ── Products (with Unsplash thumbnails) ──────────────────────────────
        // Unsplash source URL — reliable CDN, langsung bisa pakai di img tag
        $productsData = [
            [
                'name'              => 'Ebook Belajar Laravel 12 dari Nol',
                'category_id'       => $ebook->id,
                'type'              => 'ebook',
                'price'             => 89000,
                'price_sale'        => 59000,
                'is_featured'       => true,
                'sold_count'        => 147,
                'thumbnail_url'     => 'https://images.unsplash.com/photo-1488590528505-98d2b5aba04b?w=600&q=80',
                'short_description' => 'Panduan lengkap Laravel 12 dari dasar hingga mahir. Cocok untuk pemula dan intermediate.',
                'description'       => '<h2>Tentang Ebook Ini</h2><p>Pelajari Laravel 12 secara menyeluruh mulai instalasi, routing, Eloquent ORM, hingga deployment production.</p><h3>Yang Akan Dipelajari</h3><ul><li>Instalasi & konfigurasi environment</li><li>MVC architecture & best practices</li><li>Eloquent ORM & relasi database</li><li>Auth & middleware</li><li>REST API dengan Sanctum</li><li>Deploy ke cPanel, VPS, Docker</li></ul><h3>Spesifikasi</h3><ul><li>PDF, 380+ halaman</li><li>Bahasa Indonesia</li><li>Update gratis selamanya</li></ul>',
            ],
            [
                'name'              => 'Ebook Masteri JavaScript ES2025',
                'category_id'       => $ebook->id,
                'type'              => 'ebook',
                'price'             => 129000,
                'price_sale'        => null,
                'is_featured'       => false,
                'sold_count'        => 89,
                'thumbnail_url'     => 'https://images.unsplash.com/photo-1579468118864-1b9ea3c0db4a?w=600&q=80',
                'short_description' => 'Kuasai JavaScript modern ES2025 dengan pendekatan praktis dan project nyata.',
                'description'       => '<h2>JavaScript Modern 2025</h2><p>Semua fitur ES2025 beserta cara penggunaannya dalam project nyata.</p><h3>Konten</h3><ul><li>Arrow functions, Destructuring, Spread/Rest</li><li>Async/Await & Promise chaining</li><li>Module system ESM</li><li>TypeScript basics</li><li>50+ coding exercises</li></ul>',
            ],
            [
                'name'              => 'Source Code E-Commerce Laravel + Vue 3',
                'category_id'       => $code->id,
                'type'              => 'source_code',
                'price'             => 350000,
                'price_sale'        => 249000,
                'is_featured'       => true,
                'sold_count'        => 56,
                'thumbnail_url'     => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=600&q=80',
                'short_description' => 'Source code e-commerce full stack Laravel 11 + Vue 3 lengkap dengan admin panel dan payment gateway.',
                'description'       => '<h2>Source Code E-Commerce Lengkap</h2><p>Template siap pakai untuk toko online modern.</p><h3>Fitur</h3><ul><li>Auth system lengkap</li><li>Product management & variasi</li><li>Cart & checkout</li><li>Midtrans payment</li><li>Admin dashboard Chart.js</li><li>Tailwind CSS responsive</li></ul><h3>Tech Stack</h3><ul><li>Laravel 11, MySQL</li><li>Vue 3, Pinia, Vite</li><li>Tailwind CSS 3</li></ul>',
            ],
            [
                'name'              => 'Source Code Landing Page Premium (Tailwind)',
                'category_id'       => $code->id,
                'type'              => 'source_code',
                'price'             => 150000,
                'price_sale'        => null,
                'is_featured'       => false,
                'sold_count'        => 34,
                'thumbnail_url'     => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=600&q=80',
                'short_description' => 'Template landing page modern responsif dengan Tailwind CSS 3, Alpine.js, dan animasi smooth.',
                'description'       => '<h2>Landing Page Premium</h2><p>Template profesional siap deploy dengan performa tinggi.</p><h3>Yang Termasuk</h3><ul><li>Hero section dengan animasi</li><li>Features & pricing section</li><li>Testimonial carousel</li><li>Dark/Light mode</li><li>PageSpeed score 95+</li></ul>',
            ],
            [
                'name'              => 'Akun Mobile Legends Diamond S32',
                'category_id'       => $game->id,
                'type'              => 'game_account',
                'price'             => 500000,
                'price_sale'        => 399000,
                'is_featured'       => true,
                'sold_count'        => 23,
                'thumbnail_url'     => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?w=600&q=80',
                'short_description' => 'Akun Mobile Legends rank Diamond dengan 50+ skin epic & legend. Aman & terverifikasi.',
                'description'       => '<h2>Akun ML Diamond S32</h2><p>Akun siap main dengan rank tinggi dan koleksi skin lengkap.</p><h3>Detail</h3><ul><li>Rank: Diamond III</li><li>Win Rate: 58%</li><li>80+ hero, 35 skin epic, 8 skin legend</li><li>Battle Points: 50.000+</li></ul><h3>Garansi</h3><ul><li>Ganti email sebelum dikirim</li><li>Garansi 3x24 jam</li><li>Support via WhatsApp</li></ul>',
            ],
            [
                'name'              => 'Voucher Google Play Rp 50.000',
                'category_id'       => $voucher->id,
                'type'              => 'voucher',
                'price'             => 55000,
                'price_sale'        => null,
                'is_featured'       => false,
                'sold_count'        => 210,
                'thumbnail_url'     => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=600&q=80',
                'short_description' => 'Voucher Google Play Store Rp 50.000. Terkirim otomatis ke email dalam 5 menit.',
                'description'       => '<h2>Voucher Google Play Rp 50.000</h2><p>Beli aplikasi, game, musik, film di Google Play.</p><h3>Cara Pakai</h3><ul><li>Buka Google Play Store</li><li>Menu > Payments > Redeem Gift Code</li><li>Masukkan kode dari email</li></ul><h3>Ketentuan</h3><ul><li>Akun Google Indonesia</li><li>Berlaku 1 tahun</li><li>Tidak dapat ditarik tunai</li></ul>',
            ],
            [
                'name'              => 'Voucher Netflix 1 Bulan Premium',
                'category_id'       => $voucher->id,
                'type'              => 'voucher',
                'price'             => 186000,
                'price_sale'        => 159000,
                'is_featured'       => true,
                'sold_count'        => 78,
                'thumbnail_url'     => 'https://images.unsplash.com/photo-1522869635100-9f4c5e86aa37?w=600&q=80',
                'short_description' => 'Netflix Premium 1 bulan — 4K Ultra HD, 4 perangkat, konten tanpa batas.',
                'description'       => '<h2>Netflix Premium 1 Bulan</h2><p>Nikmati ribuan konten Netflix selama 1 bulan penuh.</p><h3>Keunggulan</h3><ul><li>4K Ultra HD + HDR</li><li>4 perangkat bersamaan</li><li>Download offline</li><li>Semua konten Netflix</li></ul>',
            ],
            [
                'name'              => 'Template Dashboard Admin (HTML + Tailwind)',
                'category_id'       => $template->id,
                'type'              => 'other',
                'price'             => 99000,
                'price_sale'        => 75000,
                'is_featured'       => false,
                'sold_count'        => 45,
                'thumbnail_url'     => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&q=80',
                'short_description' => 'Template dashboard admin modern dengan Tailwind CSS, Chart.js, 20+ komponen, dark mode.',
                'description'       => '<h2>Dashboard Admin Template</h2><p>Template bersih, modern, fully customizable untuk SaaS, CMS, atau web app.</p><h3>Komponen</h3><ul><li>Sidebar responsif</li><li>20+ chart Chart.js</li><li>Data table sortable</li><li>Dark mode</li><li>Calendar & kanban</li></ul>',
            ],
        ];

        $createdProducts = [];
        foreach ($productsData as $p) {
            $thumbnailUrl = $p['thumbnail_url'];
            unset($p['thumbnail_url']);

            $slug = Str::slug($p['name']);
            // Hindari duplikat slug
            $existing = Product::where('slug', 'like', $slug . '%')->count();
            if ($existing > 0) $slug .= '-' . ($existing + 1);

            $product = Product::firstOrCreate(['name' => $p['name']], array_merge($p, [
                'slug'         => $slug,
                'stock'        => -1,
                'is_active'    => true,
                'rating_avg'   => 0,
                'rating_count' => 0,
                // Simpan URL langsung sebagai thumbnail (external URL)
                'thumbnail'    => $thumbnailUrl,
            ]));
            $createdProducts[] = $product;
        }

        // ── Sample Reviews ───────────────────────────────────────────────────
        $reviewTexts = [
            ['Budi Santoso',    5, 'Kualitasnya luar biasa! File langsung terkirim ke email setelah pembayaran dikonfirmasi. Kontennya lengkap dan mudah dipahami. Sangat recommended!'],
            ['Siti Rahayu',     5, 'Worth banget harganya! Lebih murah dari kursus online tapi isinya tidak kalah. Terima kasih TokoSaya, pasti beli lagi.'],
            ['Ahmad Fauzi',     4, 'Bagus dan sesuai deskripsi. File dikirim cepat sekali. Satu-satunya kekurangan adalah tidak ada versi cetak, tapi overall puas banget.'],
            ['Diana Putri',     5, 'Sudah saya praktikkan langsung dan berhasil bikin project sendiri! Penjelasan step by step sangat membantu pemula seperti saya.'],
            ['Rizky Pratama',   5, 'Top banget! Sudah beli 3 produk di sini dan semuanya memuaskan. Proses transaksi mudah dan pengirimannya kilat. 5 bintang!'],
            ['Anisa Wulandari', 4, 'Produknya sesuai harapan. Admin juga responsif saat saya ada pertanyaan lewat WhatsApp. Recommended untuk yang mau belajar mandiri.'],
        ];

        foreach ($createdProducts as $idx => $product) {
            // 3 review per produk, rotasi dari list
            for ($i = 0; $i < 3; $i++) {
                $rv = $reviewTexts[($idx + $i) % count($reviewTexts)];
                Review::firstOrCreate(
                    ['product_id' => $product->id, 'reviewer_email' => strtolower(str_replace(' ', '.', $rv[0])) . '@example.com'],
                    [
                        'order_id'      => null,
                        'user_id'       => null,
                        'reviewer_name' => $rv[0],
                        'rating'        => $rv[1],
                        'comment'       => $rv[2],
                        'status'        => 'approved',
                        'approved_at'   => now()->subDays(rand(1, 60)),
                    ]
                );
            }
            // Update rating product
            $avg = Review::where('product_id', $product->id)->where('status', 'approved')->avg('rating');
            $cnt = Review::where('product_id', $product->id)->where('status', 'approved')->count();
            $product->update(['rating_avg' => round($avg, 1), 'rating_count' => $cnt]);
        }

        // ── Testimonials ─────────────────────────────────────────────────────
        $testiData = [
            ['Budi Santoso',    'budi.santoso@example.com',    5, 'Toko digital terpercaya! Sudah beli beberapa kali dan selalu puas. Pengiriman cepat, produk berkualitas, admin ramah.', true],
            ['Siti Rahayu',     'siti.rahayu@example.com',     5, 'TokoSaya jadi referensi utama saya kalau mau beli produk digital. Harga bersaing dan kualitas terjamin. Highly recommended!', true],
            ['Ahmad Fauzi',     'ahmad.fauzi@example.com',     5, 'Awalnya ragu beli produk digital, tapi setelah coba di TokoSaya langsung ketagihan. Prosesnya mudah dan aman.', true],
            ['Diana Putri',     'diana.putri@example.com',     4, 'Pengalaman belanja yang menyenangkan. Produknya sesuai deskripsi dan dikirim cepat. Akan beli lagi di sini.', true],
            ['Rizky Pratama',   'rizky.pratama@example.com',   5, 'Best digital store! Pernah ada kendala kecil tapi admin langsung bantu lewat WhatsApp. Pelayanannya top banget!', true],
            ['Anisa Wulandari', 'anisa.wulandari@example.com', 5, 'Variannya lengkap banget dari ebook, source code, sampai voucher. Harga juga bersaing. Saya langganan belanja di sini.', true],
        ];
        foreach ($testiData as $t) {
            Testimonial::firstOrCreate(['buyer_name' => $t[0]], [
                'buyer_email' => $t[1],
                'user_id'     => null,
                'order_id'    => null,
                'rating'      => $t[2],
                'content'     => $t[3],
                'is_featured' => $t[4],
                'status'      => 'approved',
            ]);
        }

        // ── Dummy Orders ─────────────────────────────────────────────────────
        $statuses = ['completed', 'completed', 'completed', 'waiting_payment', 'cancelled', 'completed'];
        $bca  = BankAccount::where('bank_name', 'BCA')->first();
        $bri  = BankAccount::where('bank_name', 'BRI')->first();

        foreach ($users as $uIdx => $user) {
            // Setiap user beli 1-3 produk
            $numOrders = rand(1, 3);
            for ($o = 0; $o < $numOrders; $o++) {
                $product  = $createdProducts[($uIdx + $o) % count($createdProducts)];
                $price    = $product->price_sale ?? $product->price;
                $status   = $statuses[($uIdx + $o) % count($statuses)];
                $isMidtrans = ($uIdx % 2 === 0);
                $bank     = ($uIdx % 3 === 0) ? $bri : $bca;

                $orderNum = 'ORD-' . strtoupper(Str::random(8));

                $order = Order::create([
                    'order_number'   => $orderNum,
                    'user_id'        => $user->id,
                    'buyer_name'     => $user->name,
                    'buyer_email'    => $user->email,
                    'buyer_phone'    => $user->phone ?? '081234567890',
                    'payment_method' => $isMidtrans ? 'midtrans' : 'bank_transfer',
                    'subtotal'       => $price,
                    'total'          => $price,
                    'status'         => $status,
                    'paid_at'        => in_array($status, ['completed', 'paid']) ? now()->subDays(rand(1, 30)) : null,
                    'completed_at'   => $status === 'completed' ? now()->subDays(rand(1, 25)) : null,
                    'created_at'     => now()->subDays(rand(5, 60)),
                    'updated_at'     => now()->subDays(rand(1, 5)),
                ]);

                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'price'        => $price,
                    'quantity'     => 1,
                    'subtotal'     => $price,
                ]);

                $paymentStatus = match($status) {
                    'completed' => 'confirmed',
                    'waiting_payment' => 'uploaded',
                    'cancelled' => 'failed',
                    default => 'pending',
                };

                Payment::create([
                    'order_id'         => $order->id,
                    'method'           => $isMidtrans ? 'midtrans' : 'bank_transfer',
                    'amount'           => $price,
                    'status'           => $paymentStatus,
                    'bank_name'        => !$isMidtrans ? $bank->bank_name : null,
                    'bank_account'     => !$isMidtrans ? $bank->account_number : null,
                    'bank_account_name'=> !$isMidtrans ? $bank->account_name : null,
                    'payment_code'     => 'ORD-' . strtoupper(Str::random(6)),
                    'confirmed_at'     => $paymentStatus === 'confirmed' ? now()->subDays(rand(1, 20)) : null,
                ]);
            }
        }

        $this->command->info('✅ Seeder selesai!');
        $this->command->info('   Admin : admin@tokosaya.com / password123');
        $this->command->info('   User  : user@tokosaya.com  / password123');
        $this->command->info('   Users : budi/siti/ahmad/diana/rizky/anisa @example.com / password123');
    }
}

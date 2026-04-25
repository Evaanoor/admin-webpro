<?php

namespace Database\Seeders;

use App\Models\Harga;
use App\Models\Kontak;
use App\Models\Layanan;
use App\Models\Portfolio;
use App\Models\Setting;
use App\Models\Testimoni;
use Illuminate\Database\Seeder;

class WebproSeeder extends Seeder
{
    public function run(): void
    {
        // =============================================
        // 1. LAYANAN
        // =============================================
        $layanan = [
            [
                'nama_layanan'    => 'Landingpage',
                'slug'            => 'landingpage',
                'ikon'            => 'document',
                'deskripsi_singkat' => 'Cocok untuk promosi produk',
                'deskripsi'       => 'Website satu halaman yang fokus untuk mempromosikan produk atau jasa Anda secara efektif.',
                'fitur_layanan'   => ['Cocok untuk promosi produk', '1 halaman fokus', 'Cepat jadi (3–5 hari)'],
                'is_active'       => true,
                'urutan'          => 1,
            ],
            [
                'nama_layanan'    => 'Website Company Profile',
                'slug'            => 'website-company-profile',
                'ikon'            => 'building',
                'deskripsi_singkat' => 'Untuk bisnis / sekolah / kantor',
                'deskripsi'       => 'Website multi halaman lengkap dengan tampilan profesional untuk kebutuhan bisnis, sekolah, atau institusi.',
                'fitur_layanan'   => ['Untuk bisnis / sekolah / kantor', 'Multi halaman lengkap', 'Tampilan profesional'],
                'is_active'       => true,
                'urutan'          => 2,
            ],
            [
                'nama_layanan'    => 'Toko Online / Ecommerce',
                'slug'            => 'toko-online-ecommerce',
                'ikon'            => 'cart',
                'deskripsi_singkat' => 'Lengkap dengan keranjang belanja',
                'deskripsi'       => 'Website toko online lengkap dengan sistem keranjang belanja, pembayaran online, dan manajemen produk.',
                'fitur_layanan'   => ['Keranjang belanja', 'Pembayaran online', 'Kelola produk mudah'],
                'is_active'       => true,
                'urutan'          => 3,
            ],
        ];

        foreach ($layanan as $item) {
            Layanan::create($item);
        }

        // =============================================
        // 2. PORTFOLIO
        // =============================================
        $portfolio = [
            [
                'judul_proyek'     => 'Website Sekolah',
                'slug'             => 'website-sekolah',
                'kategori'         => 'Pendidikan',
                'deskripsi'        => 'Website sekolah modern dengan fitur informasi lengkap.',
                'gambar_thumbnail' => null,
                'url_link'         => null,
                'gradient_from'    => '#06b6d4',
                'gradient_to'      => '#3b82f6',
                'urutan'           => 1,
            ],
            [
                'judul_proyek'     => 'Toko Online Fashion',
                'slug'             => 'toko-online-fashion',
                'kategori'         => 'Ecommerce',
                'deskripsi'        => 'Toko online fashion dengan katalog produk lengkap.',
                'gambar_thumbnail' => null,
                'url_link'         => null,
                'gradient_from'    => '#ec4899',
                'gradient_to'      => '#f472b6',
                'urutan'           => 2,
            ],
            [
                'judul_proyek'     => 'Website Jasa Cleaning',
                'slug'             => 'website-jasa-cleaning',
                'kategori'         => 'Jasa',
                'deskripsi'        => 'Website jasa cleaning service profesional.',
                'gambar_thumbnail' => null,
                'url_link'         => null,
                'gradient_from'    => '#10b981',
                'gradient_to'      => '#34d399',
                'urutan'           => 3,
            ],
            [
                'judul_proyek'     => 'Website Perusahaan',
                'slug'             => 'website-perusahaan',
                'kategori'         => 'Company Profile',
                'deskripsi'        => 'Company profile modern untuk perusahaan.',
                'gambar_thumbnail' => null,
                'url_link'         => null,
                'gradient_from'    => '#8b5cf6',
                'gradient_to'      => '#a78bfa',
                'urutan'           => 4,
            ],
            [
                'judul_proyek'     => 'Landingpage Produk',
                'slug'             => 'landingpage-produk',
                'kategori'         => 'Landingpage',
                'deskripsi'        => 'Landing page promosi produk dengan konversi tinggi.',
                'gambar_thumbnail' => null,
                'url_link'         => null,
                'gradient_from'    => '#f97316',
                'gradient_to'      => '#fb923c',
                'urutan'           => 5,
            ],
            [
                'judul_proyek'     => 'Website Klinik',
                'slug'             => 'website-klinik',
                'kategori'         => 'Kesehatan',
                'deskripsi'        => 'Website klinik dengan fitur jadwal dokter dan pendaftaran online.',
                'gambar_thumbnail' => null,
                'url_link'         => null,
                'gradient_from'    => '#06b6d4',
                'gradient_to'      => '#14b8a6',
                'urutan'           => 6,
            ],
        ];

        foreach ($portfolio as $item) {
            Portfolio::create($item);
        }

        // =============================================
        // 3. HARGA (Pricing Plans)
        // =============================================
        $harga = [
            [
                'nama_paket'        => 'Paket Basic',
                'slug'              => 'paket-basic',
                'deskripsi'         => 'Cocok untuk personal & UMKM',
                'harga'             => 500000,
                'durasi_pengerjaan' => '3–5 hari',
                'jumlah_revisi'     => 2,
                'fitur_detail'      => [
                    '1 Halaman (Landingpage)',
                    'Design modern',
                    'Responsive mobile',
                    'SEO dasar',
                    'Revisi 2×',
                    'Selesai 3–5 hari',
                ],
                'is_populer'        => false,
                'urutan'            => 1,
            ],
            [
                'nama_paket'        => 'Paket Pro',
                'slug'              => 'paket-pro',
                'deskripsi'         => 'Paling populer untuk bisnis',
                'harga'             => 1500000,
                'durasi_pengerjaan' => '7–14 hari',
                'jumlah_revisi'     => 5,
                'fitur_detail'      => [
                    '5 Halaman lengkap',
                    'Design premium',
                    'Responsive semua device',
                    'SEO optimasi',
                    'Revisi 5×',
                    'Free domain .com',
                    'Support 1 bulan',
                ],
                'is_populer'        => true,
                'urutan'            => 2,
            ],
            [
                'nama_paket'        => 'Paket Bisnis',
                'slug'              => 'paket-bisnis',
                'deskripsi'         => 'Untuk toko online & perusahaan',
                'harga'             => 3500000,
                'durasi_pengerjaan' => '14–30 hari',
                'jumlah_revisi'     => 10,
                'fitur_detail'      => [
                    'Unlimited halaman',
                    'Toko online lengkap',
                    'Pembayaran online',
                    'Dashboard admin',
                    'SEO advanced',
                    'Free domain + hosting 1 tahun',
                    'Support 3 bulan',
                ],
                'is_populer'        => false,
                'urutan'            => 3,
            ],
        ];

        foreach ($harga as $item) {
            Harga::create($item);
        }

        // =============================================
        // 4. TESTIMONI
        // =============================================
        $testimoni = [
            [
                'nama_klien'         => 'Budi Santoso',
                'jabatan_perusahaan' => 'Owner, PT Maju Bersama',
                'foto_klien'         => null,
                'rating'             => 5,
                'isi_testimoni'      => 'Website company profile yang dibuat sangat profesional. Tim sangat responsif dan hasilnya memuaskan. Sangat direkomendasikan!',
                'is_active'          => true,
                'urutan'             => 1,
            ],
            [
                'nama_klien'         => 'Siti Rahayu',
                'jabatan_perusahaan' => 'Founder, Skincare Glow',
                'foto_klien'         => null,
                'rating'             => 5,
                'isi_testimoni'      => 'Landing page produk saya jadi sangat menarik. Penjualan naik 40% setelah pakai website dari sini. Terima kasih!',
                'is_active'          => true,
                'urutan'             => 2,
            ],
            [
                'nama_klien'         => 'Ahmad Hidayat',
                'jabatan_perusahaan' => 'Pemilik Toko Batik Online',
                'foto_klien'         => null,
                'rating'             => 4,
                'isi_testimoni'      => 'Toko online saya sekarang mudah dikelola. Fitur pembayaran online-nya lengkap dan customer bisa belanja dengan nyaman.',
                'is_active'          => true,
                'urutan'             => 3,
            ],
            [
                'nama_klien'         => 'Dewi Lestari',
                'jabatan_perusahaan' => 'Kepala Sekolah, SDN 01',
                'foto_klien'         => null,
                'rating'             => 5,
                'isi_testimoni'      => 'Website sekolah kami jadi lebih informatif. Orang tua murid sekarang bisa akses info dengan mudah. Desainnya modern dan mudah digunakan.',
                'is_active'          => true,
                'urutan'             => 4,
            ],
            [
                'nama_klien'         => 'Eko Prasetya',
                'jabatan_perusahaan' => 'Marketing Manager, Resto Sedap',
                'foto_klien'         => null,
                'rating'             => 4,
                'isi_testimoni'      => 'Landing page promosi resto kami sangat eye-catching. Proses pembuatan cepat dan harganya terjangkau.',
                'is_active'          => true,
                'urutan'             => 5,
            ],
        ];

        foreach ($testimoni as $item) {
            Testimoni::create($item);
        }

        // =============================================
        // 5. KONTAK / PESAN MASUK
        // =============================================
        $kontak = [
            [
                'nama_pengirim'  => 'Rini Wulandari',
                'email'          => 'rini@email.com',
                'nomor_whatsapp' => '081234567890',
                'pesan'          => 'Halo, saya tertarik dengan Paket Pro untuk website company profile toko kue saya. Bisa konsultasi dulu?',
                'status'         => 'unread',
            ],
            [
                'nama_pengirim'  => 'Agus Firmansyah',
                'email'          => 'agus@email.com',
                'nomor_whatsapp' => '081298765432',
                'pesan'          => 'Saya ingin buat toko online untuk jualan sepatu. Apakah bisa custom fitur dan warna?',
                'status'         => 'unread',
            ],
            [
                'nama_pengirim'  => 'Mega Putri',
                'email'          => 'mega@email.com',
                'nomor_whatsapp' => '081355566677',
                'pesan'          => 'Berapa lama pengerjaan untuk website sekolah? Apakah sudah termasuk hosting?',
                'status'         => 'read',
            ],
            [
                'nama_pengirim'  => 'Fajar Nugroho',
                'email'          => 'fajar@email.com',
                'nomor_whatsapp' => '081277788899',
                'pesan'          => 'Saya sudah order Paket Basic, website sudah jadi dan sangat bagus. Terima kasih!',
                'status'         => 'replied',
            ],
        ];

        foreach ($kontak as $item) {
            Kontak::create($item);
        }

        // =============================================
        // 6. PENGATURAN UMUM (Settings)
        // =============================================
        $settings = [
            // Hero Section
            ['key' => 'hero_judul',       'value' => 'Jasa Pembuatan Website Profesional',               'group' => 'hero',    'type' => 'text',     'label' => 'Judul Hero Header'],
            ['key' => 'hero_deskripsi',   'value' => 'Kami membantu bisnis Anda hadir secara online dengan website modern, cepat, dan responsif.', 'group' => 'hero', 'type' => 'textarea', 'label' => 'Deskripsi Hero'],
            ['key' => 'hero_gambar',      'value' => null,                                                'group' => 'hero',    'type' => 'image',    'label' => 'Gambar Hero Background'],

            // Kontak
            ['key' => 'whatsapp_number',  'value' => '6281234567890',                                     'group' => 'contact', 'type' => 'text',     'label' => 'Nomor WhatsApp'],
            ['key' => 'email_kontak',     'value' => 'info@webpro.co.id',                                 'group' => 'contact', 'type' => 'text',     'label' => 'Email Kontak'],
            ['key' => 'alamat',           'value' => 'Jl. Contoh No. 123, Jakarta Selatan',               'group' => 'contact', 'type' => 'textarea', 'label' => 'Alamat Kantor'],

            // Sosial Media
            ['key' => 'link_instagram',   'value' => 'https://instagram.com/webpro',                      'group' => 'social',  'type' => 'url',      'label' => 'Link Instagram'],
            ['key' => 'link_facebook',    'value' => 'https://facebook.com/webpro',                       'group' => 'social',  'type' => 'url',      'label' => 'Link Facebook'],
            ['key' => 'link_tiktok',      'value' => 'https://tiktok.com/@webpro',                        'group' => 'social',  'type' => 'url',      'label' => 'Link TikTok'],
            ['key' => 'link_youtube',     'value' => 'https://youtube.com/@webpro',                       'group' => 'social',  'type' => 'url',      'label' => 'Link YouTube'],

            // General
            ['key' => 'nama_website',     'value' => 'WebPro',                                            'group' => 'general', 'type' => 'text',     'label' => 'Nama Website'],
            ['key' => 'tagline',          'value' => 'Solusi Website untuk Bisnis Anda',                  'group' => 'general', 'type' => 'text',     'label' => 'Tagline'],
            ['key' => 'logo',             'value' => null,                                                'group' => 'general', 'type' => 'image',    'label' => 'Logo Website'],
            ['key' => 'footer_text',      'value' => '© 2026 WebPro. All rights reserved.',               'group' => 'general', 'type' => 'text',     'label' => 'Teks Footer'],
        ];

        foreach ($settings as $item) {
            Setting::create($item);
        }
    }
}

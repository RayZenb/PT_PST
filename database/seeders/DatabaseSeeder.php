<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\ContactMessage;
use App\Models\Gallery;
use App\Models\News;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@pratamatechsolution.co.id'],
            [
                'name' => 'Hendra Pratama',
                'password' => Hash::make('PratamaAdmin#2026'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        $editor = User::updateOrCreate(
            ['email' => 'editor@pratamatechsolution.co.id'],
            [
                'name' => 'Nadia Kusuma',
                'password' => Hash::make('PratamaEditor#2026'),
                'role' => 'editor',
                'email_verified_at' => now(),
            ]
        );

        SiteSetting::updateOrCreate(
            ['id' => 1],
            [
                'logo' => null,
                'company_name' => 'PT Pratama Solusi Teknologi',
                'address' => 'Jl. Rusa I No. 57, Nagri Kidul, Purwakarta, Jawa Barat 41111, Indonesia',
                'email' => 'office@pratamatechsolution.co.id',
                'phone' => '+62 851-2126-6700',
                'whatsapp' => '+62 851-2126-6700',
                'instagram' => 'https://instagram.com/pratamatechsolution',
                'linkedin' => 'https://linkedin.com/company/pratama-solusi-teknologi',
                'facebook' => 'https://facebook.com/pratamatechsolution',
                'youtube' => 'https://youtube.com/@pratamatechsolution',
            ]
        );

        CompanyProfile::updateOrCreate(
            ['id' => 1],
            [
                'about' => 'Berdiri di Purwakarta dan melayani berbagai daerah di Indonesia, PT Pratama Solusi Teknologi memadukan keahlian rekayasa perangkat lunak, implementasi ERP, infrastruktur jaringan, serta komunikasi kreatif untuk menghadirkan transformasi digital yang benar-benar diadopsi pengguna.',
                'goal' => 'Mengelompokkan produk dan layanan IT, multimedia, advertising, dan event organizer dalam sistem terintegrasi untuk mewujudkan Smart City, Smart Company, dan Smart Government.',
                'vision' => 'Menjadi perusahaan teknologi terdepan yang memberikan solusi digital inovatif, terpercaya, dan berdampak positif bagi masyarakat dan dunia usaha.',
                'mission' => implode("\n", [
                    'Mengembangkan produk dan layanan berbasis teknologi terkini',
                    'Memberikan pelayanan terbaik kepada klien secara profesional dan berkelanjutan',
                    'Membangun kemitraan yang kuat untuk mendukung transformasi digital',
                    'Mendorong inovasi dan pengembangan SDM dalam dunia teknologi informasi',
                ]),
            ]
        );

        $categoriesData = [
            ['name' => 'Artikel', 'slug' => 'artikel'],
            ['name' => 'Teknologi & ERP', 'slug' => 'teknologi-erp'],
            ['name' => 'Tips UMKM', 'slug' => 'tips-umkm'],
            ['name' => 'Smart Government', 'slug' => 'smart-government'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $model = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                ['name' => $cat['name']]
            );
            $categories[$cat['slug']] = $model->id;
        }

        $newsItems = [
            [
                'slug' => 'mengapa-proyek-erp-sering-gagal-dipakai-setelah-serah-terima',
                'title' => 'Mengapa Proyek ERP Sering Gagal Dipakai Setelah Serah Terima?',
                'category_id' => $categories['teknologi-erp'],
                'user_id' => $admin->id,
                'thumbnail' => 'images/news/erp-adoption.svg',
                'excerpt' => 'Kunci keberhasilan ERP bukan hanya pada fitur aplikasi, melainkan pada pemetaan SOP dan pendampingan operator lapangan.',
                'content' => "<p>Banyak organisasi menginvestasikan anggaran besar untuk membangun sistem ERP, namun dalam hitungan bulan kembali menggunakan spreadsheet manual. Masalah utamanya jarang terletak pada bahasa pemrograman atau server, melainkan pada kesenjangan antara alur sistem dengan kebiasaan kerja nyata di lapangan.</p><p>Di PT Pratama Solusi Teknologi, setiap proyek dimulai dengan audit SOP lintas divisi: gudang, pengadaan, keuangan, hingga manajemen puncak. Kami menyusun modul yang menyesuaikan ritme kerja operator sehingga entri data terasa lebih cepat dibandingkan cara lama.</p><p>Setelah sistem resmi beroperasi, tim kami memberikan pendampingan langsung dan dukungan responsif 1×24 jam agar setiap kendala teknis dapat segera diselesaikan sebelum menghambat operasional harian.</p>",
                'status' => 'published',
                'published_at' => now()->subDays(3),
            ],
            [
                'slug' => 'integrasi-data-puskesmas-menuju-layanan-kesehatan-daerah-akurat',
                'title' => 'Integrasi Data Puskesmas Menuju Layanan Kesehatan Daerah Akurat',
                'category_id' => $categories['artikel'],
                'user_id' => $editor->id,
                'thumbnail' => 'images/news/health-integration.svg',
                'excerpt' => 'Belajar dari implementasi sistem pelaporan terpadu di Purwakarta yang memangkas input berulang di tingkat fasilitas kesehatan.',
                'content' => "<p>Sinkronisasi data antara puskesmas dan dinas kesehatan daerah merupakan fondasi penting dalam pengambilan keputusan medis dan distribusi logistik obat. Sebelum integrasi dilakukan, petugas lapangan harus menyusun ulang laporan bulanan dari beberapa format file yang berbeda.</p><p>Melalui portal pelaporan terpadu yang kami kembangkan bersama mitra kesehatan daerah, waktu rekapitulasi bulanan berhasil dipangkas hingga 60% dengan validasi otomatis sejak titik input pertama.</p><p>Kepala bidang kini dapat memantau capaian program imunisasi, ketersediaan stok obat, dan tren kunjungan pasien secara real-time dari satu dasbor terpusat.</p>",
                'status' => 'published',
                'published_at' => now()->subDays(10),
            ],
            [
                'slug' => '5-tanda-bisnis-berkembang-sudah-waktunya-beralih-dari-spreadsheet-ke-erp',
                'title' => '5 Tanda Bisnis Berkembang Sudah Waktunya Beralih dari Spreadsheet ke ERP',
                'category_id' => $categories['tips-umkm'],
                'user_id' => $editor->id,
                'thumbnail' => 'images/news/spreadsheet-to-erp.svg',
                'excerpt' => 'Selisih stok gudang dan keterlambatan rekap piutang adalah sinyal awal bahwa perusahaan membutuhkan satu sumber data terpusat.',
                'content' => "<p>Spreadsheet sangat membantu di fase awal merintis usaha. Namun ketika transaksi harian meningkat dan cabang mulai bertambah, file yang tersebar di berbagai komputer justru memicu duplikasi data dan kesalahan hitung.</p><p>Lima tanda utama perusahaan perlu beralih ke ERP terintegrasi antara lain: (1) sering terjadi selisih stok fisik dan catatan, (2) laporan laba rugi baru selesai berminggu-minggu setelah tutup buku, (3) persetujuan pembelian masih bergantung pada pesan chat yang sulit diaudit, (4) tim penjualan tidak mengetahui stok terkini di gudang, dan (5) pemilik bisnis kesulitan memantau arus kas harian.</p><p>Implementasi ERP bertahap memungkinkan UMKM beradaptasi secara nyaman tanpa mengganggu aktivitas penjualan yang sedang berjalan.</p>",
                'status' => 'published',
                'published_at' => now()->subDays(17),
            ],
            [
                'slug' => 'audit-jaringan-pabrik-sebelum-menjalankan-aplikasi-produksi-real-time',
                'title' => 'Audit Jaringan Pabrik Sebelum Menjalankan Aplikasi Produksi Real-Time',
                'category_id' => $categories['teknologi-erp'],
                'user_id' => $admin->id,
                'thumbnail' => 'images/news/network-audit.svg',
                'excerpt' => 'Memastikan redundansi access point dan segmentasi VLAN agar terminal lantai produksi selalu terhubung ke server ERP.',
                'content' => "<p>Aplikasi pencatatan produksi real-time di lingkungan manufaktur sangat bergantung pada kestabilan jaringan lokal. Gangguan interferensi mesin atau titik buta sinyal nirkabel dapat menyebabkan antrean input di lini produksi.</p><p>Sebelum implementasi perangkat lunak lantai pabrik, tim infrastruktur kami melakukan survei heatmap sinyal, penataan jalur kabel fiber optik antar gedung, serta segmentasi VLAN untuk memisahkan trafik operasional mesin dari jaringan tamu.</p><p>Hasilnya adalah konektivitas yang tangguh dengan failover otomatis sehingga sistem ERP tetap responsif di setiap shift kerja.</p>",
                'status' => 'published',
                'published_at' => now()->subDays(26),
            ],
            [
                'slug' => 'transparansi-informasi-publik-melalui-portal-lembaga-yang-terstruktur',
                'title' => 'Transparansi Informasi Publik Melalui Portal Lembaga yang Terstruktur',
                'category_id' => $categories['artikel'],
                'user_id' => $editor->id,
                'thumbnail' => 'images/news/public-portal.svg',
                'excerpt' => 'Standar aksesibilitas dokumen agenda dan arsip resmi agar masyarakat memperoleh informasi secara cepat.',
                'content' => "<p>Portal instansi pemerintah modern bukan sekadar papan pengumuman digital, melainkan sarana akuntabilitas publik. Masyarakat membutuhkan akses cepat terhadap agenda kegiatan, produk hukum daerah, hingga kanal aspirasi yang terdokumentasi.</p><p>Dengan tata letak responsif, indeks pencarian dokumen yang cepat, serta alur persetujuan redaksi yang tertib, portal resmi lembaga menjadi lebih mudah dikelola oleh tim humas maupun operator sekretariat.</p>",
                'status' => 'published',
                'published_at' => now()->subDays(34),
            ],
            [
                'slug' => 'menghitung-roi-kampanye-periklanan-digital-dan-event-korporat',
                'title' => 'Menghitung ROI Kampanye Periklanan Digital & Event Korporat',
                'category_id' => $categories['tips-umkm'],
                'user_id' => $editor->id,
                'thumbnail' => 'images/news/event-roi.svg',
                'excerpt' => 'Cara sederhana menghubungkan pendaftaran acara luring ke corong penjualan agar anggaran promosi lebih terukur.',
                'content' => "<p>Banyak penyelenggaraan seminar atau peluncuran produk korporat berakhir hanya dengan laporan jumlah peserta hadir. Padahal, integrasi antara sistem registrasi QR, materi multimedia, dan tindak lanjut digital dapat mengukur kontribusi acara terhadap prospek bisnis secara akurat.</p><p>Kombinasi layanan kreatif periklanan, event organizer, dan sistem pelacakan prospek terintegrasi membantu perusahaan memaksimalkan dampak setiap rupiah anggaran promosi.</p>",
                'status' => 'published',
                'published_at' => now()->subDays(43),
            ],
            [
                'slug' => 'arsitektur-smart-government-terintegrasi-untuk-pemerintah-daerah',
                'title' => 'Arsitektur Smart Government Terintegrasi untuk Pemerintah Daerah',
                'category_id' => $categories['smart-government'],
                'user_id' => $admin->id,
                'thumbnail' => 'images/news/smart-gov.svg',
                'excerpt' => 'Menyatukan layanan kependudukan, persuratan elektronik, dan dasbor pimpinan daerah dalam satu ekosistem aman.',
                'content' => "<p>Konsep Smart Government menuntut kolaborasi lintas dinas agar layanan kepada warga tidak lagi berjalan secara terpisah-pisah. Melalui arsitektur API terstandar dan single sign-on internal, pertukaran data antar perangkat daerah berlangsung lebih cepat dan aman.</p><p>PT Pratama Solusi Teknologi mendampingi pemerintah daerah mulai dari penyusunan cetak biru sistem hingga pelatihan administrator lokal.</p>",
                'status' => 'published',
                'published_at' => now()->subDays(52),
            ],
            [
                'slug' => 'standarisasi-keamanan-data-dan-backup-otomatis-di-instansi-publik',
                'title' => 'Standarisasi Keamanan Data dan Backup Otomatis di Instansi Publik',
                'category_id' => $categories['smart-government'],
                'user_id' => $admin->id,
                'thumbnail' => 'images/news/security-backup.svg',
                'excerpt' => 'Strategi pencadangan 3-2-1 dan kontrol akses berbasis peran untuk menjaga kontinuitas layanan publik.',
                'content' => "<p>Keberlangsungan layanan digital instansi sangat bergantung pada kesiapan pemulihan bencana dan manajemen hak akses pengguna. Penerapan kontrol akses berbasis peran (RBAC) meminimalkan risiko perubahan data sensitif secara tidak sengaja.</p><p>Kami menerapkan skema pencadangan terenkripsi terjadwal sehingga sistem dapat dipulihkan dalam waktu singkat apabila terjadi gangguan perangkat keras.</p>",
                'status' => 'published',
                'published_at' => now()->subDays(60),
            ],
            [
                'slug' => 'digitalisasi-registrasi-qr-dan-manajemen-acara-skala-provinsi',
                'title' => 'Digitalisasi Registrasi QR dan Manajemen Acara Skala Provinsi',
                'category_id' => $categories['artikel'],
                'user_id' => $editor->id,
                'thumbnail' => 'images/news/qr-event.svg',
                'excerpt' => 'Mempercepat check-in ribuan peserta forum resmi dengan tiket QR real-time dan rekap kehadiran otomatis.',
                'content' => "<p>Antrean registrasi manual kerap menjadi titik kemacetan pada forum pemerintahan dan konferensi korporat berskala besar. Dengan sistem undangan QR terintegrasi yang dikembangkan tim kami, proses verifikasi peserta di meja registrasi berlangsung kurang dari lima detik.</p><p>Panitia langsung memperoleh statistik kehadiran per sesi secara real-time sekaligus sertifikat digital otomatis bagi peserta.</p>",
                'status' => 'published',
                'published_at' => now()->subDays(68),
            ],
            [
                'slug' => 'draft-roadmap-implementasi-analitik-operasional-sektor-manufaktur',
                'title' => 'Roadmap Implementasi Analitik Operasional untuk Sektor Manufaktur',
                'category_id' => $categories['teknologi-erp'],
                'user_id' => $admin->id,
                'thumbnail' => 'images/news/erp-adoption.svg',
                'excerpt' => 'Draf panduan internal penyusunan metrik efisiensi mesin dan pengendalian limbah bahan baku.',
                'content' => '<p>Artikel ini masih dalam proses penyusunan oleh tim arsitektur sistem PT Pratama Solusi Teknologi.</p>',
                'status' => 'draft',
                'published_at' => null,
            ],
            [
                'slug' => 'draft-panduan-migrasi-infrastruktur-server-lokal-ke-hybrid-cloud',
                'title' => 'Panduan Migrasi Infrastruktur Server Lokal ke Hybrid Cloud',
                'category_id' => $categories['smart-government'],
                'user_id' => $editor->id,
                'thumbnail' => 'images/news/network-audit.svg',
                'excerpt' => 'Draf teknis tata cara migrasi aplikasi pemerintahan dari server on-premise ke arsitektur hybrid.',
                'content' => '<p>Draf artikel menunggu tinjauan akhir tim infrastruktur.</p>',
                'status' => 'draft',
                'published_at' => null,
            ],
        ];

        foreach ($newsItems as $item) {
            News::updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }

        $galleryItems = [
            [
                'title' => 'Pendampingan Operator DINKES Purwakarta',
                'type' => 'photo',
                'file_path' => 'images/gallery/dinkes-purwakarta.svg',
                'video_url' => null,
                'caption' => 'Pelatihan teknis penggunaan dasbor pelaporan terpadu bagi tim kesehatan daerah.',
            ],
            [
                'title' => 'Implementasi ERP Lantai Produksi PT Mitoku Rubber',
                'type' => 'video',
                'file_path' => 'images/gallery/erp-mitoku.svg',
                'video_url' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ',
                'caption' => 'Cuplikan integrasi pencatatan produksi, gudang bahan baku, dan laporan pengiriman.',
            ],
            [
                'title' => 'Instalasi Sistem Informasi DPRD Purwakarta',
                'type' => 'photo',
                'file_path' => 'images/gallery/dprd-purwakarta.svg',
                'video_url' => null,
                'caption' => 'Integrasi tampilan agenda rapat dan arsip persuratan digital terpusat.',
            ],
            [
                'title' => 'Penyelenggaraan Forum Smart Government Jawa Barat',
                'type' => 'video',
                'file_path' => 'images/gallery/forum-smart-gov.svg',
                'video_url' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ',
                'caption' => 'Dokumentasi produksi panggung LED, registrasi QR peserta, dan siaran langsung.',
            ],
            [
                'title' => 'Lokakarya Pemetaan SOP Keuangan & Pengadaan',
                'type' => 'photo',
                'file_path' => 'images/gallery/workshop-sop.svg',
                'video_url' => null,
                'caption' => 'Sesi kolaborasi bersama divisi akuntansi klien sebelum konfigurasi modul ERP.',
            ],
            [
                'title' => 'Demo Integrasi Command Center & Layanan Publik',
                'type' => 'video',
                'file_path' => 'images/gallery/command-center.svg',
                'video_url' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ',
                'caption' => 'Penjelasan arsitektur pemantauan layanan masyarakat secara real-time.',
            ],
        ];

        foreach ($galleryItems as $gallery) {
            Gallery::updateOrCreate(
                ['title' => $gallery['title']],
                $gallery
            );
        }

        if (ContactMessage::count() === 0) {
            ContactMessage::create([
                'name' => 'Budi Santoso',
                'company' => 'PT Sinar Manufaktur Nusantara',
                'email' => 'budi.santoso@sinarmanufaktur.co.id',
                'phone' => '+62 812-3456-7890',
                'subject' => 'Konsultasi Implementasi ERP Manufaktur',
                'message' => 'Kami ingin menjadwalkan demo sistem ERP untuk modul gudang bahan baku dan pelaporan produksi di pabrik Purwakarta.',
                'is_read' => false,
            ]);
        }
    }
}

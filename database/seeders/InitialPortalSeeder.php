<?php

namespace Database\Seeders;

use App\Models\AdSlot;
use App\Models\Categories;
use App\Models\News;
use App\Models\Page;
use App\Models\Profile;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class InitialPortalSeeder extends Seeder
{
    public function run()
    {
        // 1. Admin & Author User
        $admin = User::updateOrCreate(
            ['email' => 'admin@portalberita.com'],
            [
                'name' => 'Afdal Rahman',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
            ]
        );

        Profile::updateOrCreate(
            ['user_id' => $admin->id],
            [
                'age' => 28,
                'bio' => 'Jurnalis teknologi dan arsitek sistem komputasi berfokus pada infrastruktur AI serta rekayasa perangkat lunak modern.',
                'address' => 'Jakarta, Indonesia',
                'photo_profile' => 'default.png',
            ]
        );

        // 2. Categories matching DESIGN.md
        $categoriesData = [
            ['name' => 'AI', 'slug' => 'ai', 'description' => 'Kecerdasan Buatan, model bahasa, dan riset pembelajaran mesin terkini.'],
            ['name' => 'Software Dev', 'slug' => 'software-dev', 'description' => 'Arsitektur sistem, pemrograman backend, frontend, dan praktik rekayasa.'],
            ['name' => 'Open Source', 'slug' => 'open-source', 'description' => 'Ekosistem perangkat lunak terbuka, komunitas, dan proyek berbasis komunitas.'],
            ['name' => 'Hardware', 'slug' => 'hardware', 'description' => 'Inovasi silikon, semikonduktor, chip komputasi, dan infrastruktur data center.'],
            ['name' => 'Guides', 'slug' => 'guides', 'description' => 'Panduan teknis, tutorial teruji, dan dokumentasi arsitektur nyata.'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Categories::updateOrCreate(
                ['slug' => $cat['slug']],
                ['name' => $cat['name'], 'description' => $cat['description']]
            );
        }

        // 3. Tags
        $tagsData = ['Machine Learning', 'LLM', 'Laravel', 'DevOps', 'Semikonduktor', 'Keamanan Siber', 'Database'];
        $tags = [];
        foreach ($tagsData as $tagName) {
            $tags[$tagName] = Tag::updateOrCreate(
                ['slug' => Str::slug($tagName)],
                ['name' => $tagName]
            );
        }

        // 4. Default Ad Slots
        $adSlots = [
            [
                'slot_key' => 'header_leaderboard',
                'name' => 'Header Leaderboard (728x90)',
                'code' => null,
                'is_active' => true,
            ],
            [
                'slot_key' => 'in_article_1',
                'name' => 'Dalam Artikel (Paragraf 3)',
                'code' => null,
                'is_active' => true,
            ],
            [
                'slot_key' => 'in_article_2',
                'name' => 'Dalam Artikel (Paragraf 7)',
                'code' => null,
                'is_active' => true,
            ],
            [
                'slot_key' => 'sidebar_sticky',
                'name' => 'Sidebar Sticky (300x250 / 300x600)',
                'code' => null,
                'is_active' => true,
            ],
        ];

        foreach ($adSlots as $slot) {
            AdSlot::updateOrCreate(
                ['slot_key' => $slot['slot_key']],
                $slot
            );
        }

        // 5. Essential Static Pages
        $pages = [
            [
                'title' => 'Tentang Kami',
                'slug' => 'about',
                'meta_description' => 'Profil redaksi, visi jurnalistik, dan standar peliputan teknologi di portal berita independen kami.',
                'content' => "<h2>Misi Jurnalistik Kami</h2>
<p>Portal Berita Baru didirikan sebagai ruang publikasi teknologi independen yang mengedepankan akurasi fakta, kedalaman teknis, dan verifikasi menyeluruh. Kami meliput perkembangan kecerdasan buatan, rekayasa perangkat lunak, sistem terbuka, dan perangkat keras tanpa retorika sensasional.</p>
<h2>Standar Redaksi</h2>
<p>Setiap naskah yang diterbitkan melalui proses peninjauan fakta oleh tim redaksi kami. Penulis kami memiliki latar belakang praktisi dalam rekayasa perangkat lunak dan jurnalisme investigasi komputasi. Kami menolak publikasi berbayar tanpa penandaan eksplisit dan menjaga independensi penilaian produk secara utuh.</p>
<h2>Struktur Organisasi</h2>
<p>Redaksi kami dipimpin oleh jurnalis teknologi berintegritas tinggi dengan dewan penasihat yang terdiri dari praktisi industri teknologi dan akademisi ilmu komputer.</p>",
                'is_published' => true,
            ],
            [
                'title' => 'Kontak Redaksi',
                'slug' => 'contact',
                'meta_description' => 'Kanal resmi menghubungi meja redaksi, pengiriman siaran pers, dan koreksi naskah berita.',
                'content' => "<h2>Hubungi Ruang Redaksi</h2>
<p>Kami menyambut informasi berita terverifikasi, siaran pers resmi, dan korespondensi pembaca melalui saluran resmi berikut:</p>
<ul>
    <li><strong>Surel Redaksi:</strong> redaksi@portalberita.com</li>
    <li><strong>Koreksi Naskah:</strong> koreksi@portalberita.com</li>
    <li><strong>Kemitraan & Iklan:</strong> sponsorship@portalberita.com</li>
</ul>
<h2>Prosedur Pengajuan Hak Jawab dan Koreksi</h2>
<p>Jika Anda menemukan kekeliruan data atau klaim dalam artikel kami, mohon sertakan tautan artikel, nomor paragraf, serta dokumen bukti pembanding. Meja redaksi kami berkomitmen merespons dan meninjau setiap permintaan koreksi dalam waktu 1x24 jam kerja.</p>",
                'is_published' => true,
            ],
            [
                'title' => 'Kebijakan Privasi',
                'slug' => 'privacy-policy',
                'meta_description' => 'Komitmen perlindungan data pribadi pengunjung, penggunaan cookie, dan transparansi layanan iklan kami.',
                'content' => "<h2>Prinsip Perlindungan Data</h2>
<p>Privasi Anda adalah prioritas kami. Kebijakan Privasi ini menjelaskan bagaimana informasi dikumpulkan, digunakan, dan dilindungi saat Anda mengakses portal berita kami.</p>
<h2>Informasi yang Dikumpulkan</h2>
<p>Kami hanya mengumpulkan data teknis standar seperti alamat IP anonim, tipe peramban web, bahasa sistem, dan waktu kunjungan untuk keperluan analitik performa server serta mencegah serangan siber.</p>
<h2>Penggunaan Cookie dan Layanan Iklan Pihak Ketiga</h2>
<p>Portal kami dapat menampilkan materi periklanan melalui Google AdSense dan mitra terverifikasi lainnya. Vendor pihak ketiga, termasuk Google, menggunakan cookie untuk menayangkan iklan berdasarkan kunjungan pengguna ke situs ini atau situs web lain di internet. Pengunjung dapat memilih untuk menonaktifkan penggunaan cookie yang dipersonalisasi melalui setelan iklan Google di peramban masing-masing.</p>
<h2>Hak Pengguna</h2>
<p>Pengguna berhak meminta penghapusan akun, riwayat komentar, dan data identitas yang tersimpan pada basis data kami dengan menghubungi petugas privasi kami melalui surel redaksi.</p>",
                'is_published' => true,
            ],
            [
                'title' => 'Kebijakan Editorial',
                'slug' => 'editorial-policy',
                'meta_description' => 'Pedoman integritas jurnalisme, kebijakan atribusi sumber, koreksi fakta, dan penggunaan perangkat lunak kecerdasan buatan.',
                'content' => "<h2>Integritas dan Independensi</h2>
<p>Redaksi kami beroperasi secara independen dari kepentingan politik, investor komersial, maupun sponsor pihak ketiga. Keputusan pemilihan topik dan penilaian perangkat lunak sepenuhnya didasarkan pada signifikansi publik dan nilai edukasi teknis bagi komunitas pembaca.</p>
<h2>Pedoman Penggunaan Alat Bantu AI</h2>
<p>Kami membatasi penggunaan model komputasi kecerdasan buatan hanya untuk riset awal, pemformatan naskah, dan analisis data mentah. Seluruh artikel disusun, diverifikasi, dan disunting secara bertanggung jawab oleh jurnalis manusia. Publikasi tidak mentolerir konten sintetis yang diproduksi secara otomatis tanpa verifikasi fakta lapangan.</p>
<h2>Kebijakan Ralat dan Pembaruan Berita</h2>
<p>Setiap artikel yang mengalami pembaruan informasi substansial atau koreksi fakta akan ditandai dengan catatan editor pada bagian akhir naskah, lengkap dengan stempel waktu pembaruan.</p>",
                'is_published' => true,
            ],
        ];

        foreach ($pages as $p) {
            Page::updateOrCreate(
                ['slug' => $p['slug']],
                $p
            );
        }

        // 6. Seed initial articles if news table is empty
        if (News::count() === 0) {
            $articles = [
                [
                    'title' => 'Arsitektur Inferensi LLM Skala Produksi: Reduksi Latensi dan Manajemen Memori GPU',
                    'slug' => 'arsitektur-inferensi-llm-skala-produksi-reduksi-latensi',
                    'category_id' => $categories['ai']->id,
                    'user_id' => $admin->id,
                    'status' => 'published',
                    'published_at' => now()->subHours(2),
                    'views' => 1240,
                    'thumbnail' => 'lead_inference_arch.jpg',
                    'content' => "<p>Penggelaran model bahasa skala besar (LLM) pada lingkungan produksi menuntut efisiensi komputasi ekstrem. Biaya infrastruktur GPU yang tinggi memaksa tim rekayasa untuk mengoptimalkan setiap siklus tensor dan alokasi bandwidth memori.</p>
<p>Salah satu terobosan signifikan dalam optimasi inferensi adalah adopsi teknik continuous batching dan optimasi manajemen KV-cache melalui PagedAttention. Dengan memperlakukan memori cache konteks serupa manajemen memori virtual pada sistem operasi, fragmentasi internal dapat ditekan hingga di bawah empat persen.</p>
<p>Selain alokasi memori, teknik kuantisasi adaptif seperti AWQ dan FP8 memungkinkan model 70 miliar parameter dimuat ke dalam memori VRAM server tunggal tanpa degradasi akurasi nalar yang terukur pada benchmark standar.</p>
<p>Bagi tim pengembang yang membangun layanan berorientasi pengguna langsung, latensi token pertama (Time to First Token) menjadi metrik kunci. Implementasi pipeline prefill terdistribusi yang memisahkan komputasi awal dari fase dekode terbukti memangkas waktu tunggu hingga 45 persen.</p>
<p>Ke depan, konvergensi antara kompilator perangkat keras khusus dan kernel inferensi tingkat rendah akan menjadi pembeda utama dalam kelayakan ekonomi produk komputasi kecerdasan buatan.</p>",
                    'tags' => ['LLM', 'Machine Learning', 'DevOps'],
                ],
                [
                    'title' => 'Transisi Arsitektur Monolith ke Komputasi Terdistribusi: Analisis Kasus Nyata',
                    'slug' => 'transisi-arsitektur-monolith-ke-komputasi-terdistribusi',
                    'category_id' => $categories['software-dev']->id,
                    'user_id' => $admin->id,
                    'status' => 'published',
                    'published_at' => now()->subHours(5),
                    'views' => 890,
                    'thumbnail' => 'distributed_systems.jpg',
                    'content' => "<p>Keputusan memecah aplikasi modular tunggal menjadi sekumpulan layanan mikro sering kali didorong oleh tren ketimbang kebutuhan struktural beban kerja. Artikel ini mendokumentasikan evaluasi pragmatis sebelum melakukan dekomposisi sistem.</p>
<p>Beban operasional yang menyertai komputasi terdistribusi mencakup konsistensi data eventual, latensi jaringan antar-layanan, dan kompleksitas observabilitas transaksi lintas simpul. Tanpa infrastruktur telemetri yang mapan, mendiagnosis kegagalan dalam jaringan terdistribusi menjadi tantangan berat.</p>
<p>Pola desain yang terbukti efektif adalah menjaga monolith modular dengan batas domain yang ketat, sebelum mengisolasi subsistem yang memiliki karakteristik penskalaan komputasi yang sangat berbeda.</p>",
                    'tags' => ['Laravel', 'DevOps', 'Database'],
                ],
                [
                    'title' => 'Standar Keamanan Rantai Pasok Perangkat Lunak Terbuka Pasca Insiden XZ Utils',
                    'slug' => 'standar-keamanan-rantai-pasok-perangkat-lunak-terbuka',
                    'category_id' => $categories['open-source']->id,
                    'user_id' => $admin->id,
                    'status' => 'published',
                    'published_at' => now()->subHours(8),
                    'views' => 640,
                    'thumbnail' => 'open_source_security.jpg',
                    'content' => "<p>Percobaan penyusupan terencana pada utilitas kompresi XZ telah mengubah paradigma komunitas terhadap kepercayaan paket open-source. Serangan rekayasa sosial jangka panjang ini menunjukkan bahwa repositori penting sering kali dipelihara oleh sukarelawan dengan sumber daya minim.</p>
<p>Komunitas kini beralih pada penerapan reproducible builds, verifikasi tanda tangan kriptografis otomatis dengan Sigstore, dan analisis asal-usul dependensi menggunakan SLSA (Supply-chain Levels for Software Artifacts).</p>
<p>Perusahaan komersial yang mengandalkan fondasi perangkat lunak terbuka diharapkan berkontribusi langsung pada audit keamanan dan pendanaan pengelola independen demi ketahanan bersama.</p>",
                    'tags' => ['Keamanan Siber', 'DevOps'],
                ],
                [
                    'title' => 'Perang Semikonduktor 2nm: Arsitektur Transistor GAA dan Inovasi Lithography EUV High-NA',
                    'slug' => 'perang-semikonduktor-2nm-arsitektur-transistor-gaa',
                    'category_id' => $categories['hardware']->id,
                    'user_id' => $admin->id,
                    'status' => 'published',
                    'published_at' => now()->subHours(12),
                    'views' => 970,
                    'thumbnail' => 'semiconductor_2nm.jpg',
                    'content' => "<p>Industri fabrikasi silikon global tengah bersiap memasuki era komersialisasi litografi 2 nanometer. Transisi dari transistor FinFET konvensional menuju arsitektur Gate-All-Around (GAA) nanosheet menjadi prasyarat fisik untuk mengendalikan kebocoran arus pada skala atomik.</p>
<p>Peralatan litografi High-NA EUV generasi terbaru memungkinkan pencetakan pola sirkuit yang lebih rapat tanpa teknik multipatterning yang mahal dan rentan cacat. Hal ini berdampak langsung pada efisiensi daya komputasi di pusat data kecerdasan buatan.</p>",
                    'tags' => ['Semikonduktor'],
                ],
                [
                    'title' => 'Panduan Pengaturan Pipeline CI/CD Bebas Celah Keamanan Menggunakan GitHub Actions',
                    'slug' => 'panduan-pipeline-cicd-bebas-celah-keamanan',
                    'category_id' => $categories['guides']->id,
                    'user_id' => $admin->id,
                    'status' => 'published',
                    'published_at' => now()->subHours(18),
                    'views' => 530,
                    'thumbnail' => 'cicd_pipeline_guide.jpg',
                    'content' => "<p>Otomatisasi pengujian dan deployment adalah tulang punggung tim rekayasa modern. Namun, konfigurasi hak akses token yang longgar pada skrip pipeline kerap menjadi pintu masuk bagi aktor jahat untuk mencuri kredensial produksi.</p>
<p>Panduan ini menguraikan penerapan prinsip least privilege pada permission GITHUB_TOKEN, validasi commit pihak ketiga menggunakan hash SHA permanen, serta pemanfaatan OIDC untuk autentikasi nir-kunci ke penyedia cloud.</p>",
                    'tags' => ['DevOps', 'Keamanan Siber'],
                ],
            ];

            // Create a simple placeholder image in public/uploads if missing
            $uploadDir = public_path('uploads');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            foreach ($articles as $artData) {
                $tagsToSync = $artData['tags'] ?? [];
                unset($artData['tags']);

                $article = News::create($artData);

                // Attach tags
                $tagIds = [];
                foreach ($tagsToSync as $tName) {
                    if (isset($tags[$tName])) {
                        $tagIds[] = $tags[$tName]->id;
                    }
                }
                $article->tags()->sync($tagIds);
            }
        }
    }
}

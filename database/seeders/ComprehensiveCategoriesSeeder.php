<?php

namespace Database\Seeders;

use App\Models\Categories;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ComprehensiveCategoriesSeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'Nasional',
                'slug' => 'nasional',
                'description' => 'Isu kebijakan publik, tata kelola pemerintahan, hukum, regulasi negara, dan dinamika nasional Indonesia.',
            ],
            [
                'name' => 'Ekonomi & Bisnis',
                'slug' => 'ekonomi-bisnis',
                'description' => 'Pasar modal, perbankan, keuangan digital, korporasi, investasi, dan analisis makroekonomi terpercaya.',
            ],
            [
                'name' => 'Teknologi & Gadget',
                'slug' => 'teknologi-gadget',
                'description' => 'Inovasi perangkat keras konsumen, gawai mutakhir, ekosistem telekomunikasi, dan transformasi digital.',
            ],
            [
                'name' => 'AI & Sains Data',
                'slug' => 'ai',
                'description' => 'Kecerdasan Buatan, model bahasa besar (LLM), pembelajaran mesin, riset algoritma, dan otomasi cerdas.',
            ],
            [
                'name' => 'Software Dev',
                'slug' => 'software-dev',
                'description' => 'Arsitektur sistem perangkat lunak, pemrograman backend & frontend, komputasi awan, dan rekayasa data.',
            ],
            [
                'name' => 'Keamanan Siber',
                'slug' => 'keamanan-siber',
                'description' => 'Kriptografi, mitigasi insiden siber, privasi data digital, audit sistem keamanan, dan pertahanan jaringan enterprise.',
            ],
            [
                'name' => 'Open Source',
                'slug' => 'open-source',
                'description' => 'Ekosistem perangkat lunak terbuka, komunitas pengembang bebas, kernel Linux, dan proyek publik kolaboratif.',
            ],
            [
                'name' => 'Hardware & Chip',
                'slug' => 'hardware',
                'description' => 'Inovasi silikon, arsitektur prosesor, kartu grafis akselerator, fabrikasi semikonduktor, dan pusat data.',
            ],
            [
                'name' => 'Internasional',
                'slug' => 'internasional',
                'description' => 'Dinamika geopolitik global, diplomasi internasional, hubungan luar negeri, dan perkembangan mancanegara.',
            ],
            [
                'name' => 'Sains & Lingkungan',
                'slug' => 'sains-lingkungan',
                'description' => 'Krisis iklim, transisi energi hijau terbarukan, eksplorasi antariksa, bioteknologi, dan riset ilmiah.',
            ],
            [
                'name' => 'Otomotif & Mobilitas',
                'slug' => 'otomotif',
                'description' => 'Kendaraan listrik (EV), teknologi kemudi otonom, ekosistem transportasi publik, dan industri mobilitas modern.',
            ],
            [
                'name' => 'Olahraga & E-Sports',
                'slug' => 'olahraga',
                'description' => 'Kompetisi atletik, kejuaraan cabang olahraga nasional & internasional, serta turnamen e-sports profesional.',
            ],
            [
                'name' => 'Gaya Hidup & Budaya',
                'slug' => 'gaya-hidup-budaya',
                'description' => 'Produktivitas kerja modern, kesehatan mental di era layar, literasi digital, dan kebudayaan perkotaan.',
            ],
            [
                'name' => 'Opini & Kolom',
                'slug' => 'opini-kolom',
                'description' => 'Esai analisis mendalam, sudut pandang cendekiawan, dan ulasan kritis dari para kontributor serta pakar terkurasi.',
            ],
            [
                'name' => 'Panduan & Edukasi',
                'slug' => 'guides',
                'description' => 'Panduan praktis terverifikasi, studi kasus rekayasa nyata, dan peta jalan karir profesional di era komputasi.',
            ],
        ];

        foreach ($categories as $cat) {
            Categories::updateOrCreate(
                ['slug' => $cat['slug']],
                [
                    'name' => $cat['name'],
                    'description' => $cat['description'],
                ]
            );
        }
    }
}

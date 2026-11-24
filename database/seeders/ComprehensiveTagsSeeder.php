<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ComprehensiveTagsSeeder extends Seeder
{
    public function run()
    {
        $tags = [
            // AI & Data Science
            'Artificial Intelligence', 'Machine Learning', 'LLM', 'Generative AI',
            'Deep Learning', 'Data Science', 'Robotika', 'Komputasi Awan',

            // Software Engineering
            'Laravel', 'PHP', 'Python', 'JavaScript', 'TypeScript',
            'Rust', 'Go', 'DevOps', 'Docker', 'Kubernetes',
            'Microservices', 'Database', 'PostgreSQL', 'API Architecture',

            // Keamanan Siber
            'Keamanan Siber', 'Kriptografi', 'Privasi Data', 'Ransomware',
            'Ethical Hacking', 'Zero Trust', 'Malware',

            // Hardware & Silikon
            'Semikonduktor', 'Hardware', 'Prosesor 2nm', 'GPU',
            'NVIDIA', 'Intel', 'Apple Silicon', 'Pusat Data',

            // Politik & Kebijakan
            'Kebijakan Publik', 'Hukum', 'Regulasi', 'Pemerintahan',
            'Pilkada', 'DPR', 'KPK', 'Reformasi Birokrasi',

            // Ekonomi & Bisnis
            'IHSG', 'Inflasi', 'Startup', 'Perbankan',
            'Investasi', 'Fintech', 'Pasar Modal', 'BUMN', 'UMKM',

            // Internasional & Diplomasi
            'Geopolitik', 'Hubungan Internasional', 'Diplomasi', 'Asia Tenggara', 'PBB',

            // Sains & Energi
            'Perubahan Iklim', 'Energi Terbarukan', 'Panel Surya', 'Bioteknologi', 'Eksplorasi Antariksa',

            // Otomotif & Mobilitas
            'Mobil Listrik', 'Kendaraan Otonom', 'Baterai EV', 'Transportasi Publik',

            // Olahraga & E-Sports
            'Sepak Bola', 'Liga Champions', 'Badminton', 'Mobile Legends', 'E-Sports',

            // Gaya Hidup & Karir
            'Kesehatan Mental', 'Produktivitas', 'Work Life Balance', 'Karier Digital',
        ];

        foreach (array_unique($tags) as $tagName) {
            $trimmed = trim($tagName);
            Tag::updateOrCreate(
                ['slug' => Str::slug($trimmed)],
                ['name' => $trimmed]
            );
        }
    }
}

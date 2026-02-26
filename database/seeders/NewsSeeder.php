<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $newsItems = [
            [
                'title'        => 'Bravo Motor Resmi Hadir: Menggebrak Industri Otomotif Indonesia',
                'content'      => 'Bravo Motor, brand motor performa tinggi asli Indonesia, resmi memperkenalkan diri kepada publik. Dengan lineup lengkap dari bebek sport hingga hyperbike 1400cc, Bravo Motor siap menjadi pemain serius di pasar otomotif nasional dan internasional.',
                'thumbnail'    => 'news/bravo-launch.png',
                'is_published' => true,
                'published_at' => '2026-01-01',
            ],
            [
                'title'        => 'Launching Bravo Evo 250R: Sport Fairing Kelas Menengah Terbaik',
                'content'      => 'Bravo Motor resmi meluncurkan Evo 250R, motor sport fairing 250cc yang dirancang untuk pengendara yang menginginkan performa tinggi. Dibekali mesin 250cc bertenaga 35HP, suspensi fully adjustable, dan rem cakram ganda.',
                'thumbnail'    => 'news/launch-evo250r.png',
                'is_published' => true,
                'published_at' => '2026-01-15',
            ],
            [
                'title'        => 'Bravo Durandal: Kebangkitan Motor 2-Tak Modern',
                'content'      => 'Bravo Motor mengejutkan industri dengan meluncurkan Bravo Durandal, motor bebek sport 2-tak modern yang memenuhi regulasi emisi terbaru. Dengan teknologi injeksi langsung 2-tak, Durandal menghasilkan tenaga 21HP dari mesin 150cc.',
                'thumbnail'    => 'news/launch-durandal.png',
                'is_published' => true,
                'published_at' => '2026-02-01',
            ],
            [
                'title'        => 'Bravo Helios: Hyperbike 1400cc Raja Trek Indonesia',
                'content'      => 'Puncak lineup Bravo Motor, Helios 1400cc V4, resmi diperkenalkan. Dengan tenaga 250HP dan bobot hanya 198kg, Helios diklaim sebagai hyperbike paling bertenaga yang pernah diproduksi di Asia Tenggara.',
                'thumbnail'    => 'news/launch-helios.png',
                'is_published' => true,
                'published_at' => '2026-02-15',
            ],
            [
                'title'        => 'Bravo Shark Q: Ambisi MotoGP Dimulai dari Sini',
                'content'      => 'Bravo Motor secara resmi mengumumkan program MotoGP mereka dengan memperkenalkan prototipe Shark Q. Motor balap 1000cc ini sedang dalam tahap pengujian intensif dan Bravo Motor menargetkan debut kompetisi internasional pada musim 2027.',
                'thumbnail'    => 'news/bravo-shark-q-proto.png',
                'is_published' => true,
                'published_at' => '2026-02-20',
            ],
        ];

        foreach ($newsItems as $item) {
            News::create($item);
        }
    }
}

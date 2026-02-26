<?php

namespace Database\Seeders;

use App\Models\Motorcycle;
use Illuminate\Database\Seeder;

class MotorcycleSeeder extends Seeder
{
    public function run(): void
    {
        $models = [
            // Sport Fairing
            ['name_models' => 'Bravo Evo 125',        'type' => 'Sport Fairing',          'engine_cc' => 125,  'stroke' => '4T', 'power' => 15.0,  'price' => 45000000,   'price_label' => 'normal',    'description' => 'Motor sport fairing entry-level 125cc, cocok untuk harian dengan tampilan sporty penuh.'],
            ['name_models' => 'Bravo Evo 150R',       'type' => 'Sport Fairing',          'engine_cc' => 150,  'stroke' => '4T', 'power' => 20.0,  'price' => 52000000,   'price_label' => 'normal',    'description' => 'Penerus Evo 125 dengan tenaga lebih besar, desain fairing full-cover untuk performa optimal.'],
            ['name_models' => 'Bravo Super Evo 150R', 'type' => 'Sport Fairing (Limited)','engine_cc' => 150,  'stroke' => '4T', 'power' => 22.5,  'price' => 75000000,   'price_label' => 'normal',    'description' => 'Edisi limited dari Evo 150R dengan finishing premium, livery khusus, dan part racing pilihan.'],
            ['name_models' => 'Bravo Evo 250R',       'type' => 'Sport Fairing',          'engine_cc' => 250,  'stroke' => '4T', 'power' => 35.0,  'price' => 85000000,   'price_label' => 'normal',    'description' => 'Motor sport 250cc dengan karakter balap, suspensi adjustable, dan rem cakram ganda.'],
            ['name_models' => 'Bravo Evo 350R',       'type' => 'Sport Fairing',          'engine_cc' => 350,  'stroke' => '4T', 'power' => 48.0,  'price' => 115000000,  'price_label' => 'normal',    'description' => 'Jembatan antara sport harian dan superbike. Tenaga besar dengan bobot ringan untuk pengalaman intens.'],
            ['name_models' => 'Bravo Evo 650R',       'type' => 'Sport Fairing',          'engine_cc' => 650,  'stroke' => '4T', 'power' => 85.0,  'price' => 185000000,  'price_label' => 'normal',    'description' => 'Sport fairing kelas menengah dengan mesin parallel twin 650cc, responsif di segala kondisi jalan.'],
            ['name_models' => 'Bravo Evo 1000R',      'type' => 'Sport Fairing',          'engine_cc' => 1000, 'stroke' => '4T', 'power' => 185.0, 'price' => 420000000,  'price_label' => 'normal',    'description' => 'Superbike jalanan 1000cc 4-silinder inline, teknologi MotoGP-derived untuk sensasi trek di jalan raya.'],

            // Superbike / Hyperbike
            ['name_models' => 'Bravo Super Evo 1',    'type' => 'Superbike Flagship',     'engine_cc' => 1240, 'stroke' => '4T', 'power' => 210.0, 'price' => 1200000000, 'price_label' => 'normal',    'description' => 'Flagship superbike Bravo Motor. Mesin 1240cc inline-4 dengan teknologi terdepan.'],
            ['name_models' => 'Bravo Helios',          'type' => 'Hyperbike / Drag GT',    'engine_cc' => 1400, 'stroke' => '4T', 'power' => 250.0, 'price' => 1350000000, 'price_label' => 'normal',    'description' => 'Hyperbike puncak lineup Bravo. Mesin 1400cc V4 bertenaga 250HP, dirancang untuk drag strip dan GT touring ekstrem.'],

            // Naked / Street Fighter
            ['name_models' => 'Bravo Leo 150',        'type' => 'Naked Bike',             'engine_cc' => 150,  'stroke' => '4T', 'power' => 18.0,  'price' => 38000000,   'price_label' => 'normal',    'description' => 'Naked bike harian 150cc yang lincah dan nyaman. Cocok untuk pengendara muda yang ingin tampil beda.'],
            ['name_models' => 'Bravo Leo 150T',       'type' => 'Street Fighter',         'engine_cc' => 150,  'stroke' => '4T', 'power' => 20.0,  'price' => 48000000,   'price_label' => 'normal',    'description' => 'Versi street fighter agresif dari Leo 150. Setang tinggi, posisi tunggang tegak, dan tampilan fighter.'],
            ['name_models' => 'Bravo Leo 350T',       'type' => 'Street Fighter',         'engine_cc' => 350,  'stroke' => '4T', 'power' => 45.0,  'price' => 125000000,  'price_label' => 'normal',    'description' => 'Street fighter kelas menengah dengan torsi besar di putaran rendah, ideal untuk stop-and-go kota besar.'],
            ['name_models' => 'Bravo Leo 650T',       'type' => 'Street Fighter',         'engine_cc' => 650,  'stroke' => '4T', 'power' => 80.0,  'price' => 210000000,  'price_label' => 'normal',    'description' => 'Street fighter bertenaga besar dengan mesin 650cc twin, kombinasi performa tinggi dan gaya urban premium.'],
            ['name_models' => 'Bravo Extreme 1K',     'type' => 'Extreme Street Fighter', 'engine_cc' => 1000, 'stroke' => '4T', 'power' => 180.0, 'price' => 480000000,  'price_label' => 'normal',    'description' => 'Street fighter paling ekstrem dari Bravo. Mesin 1000cc naked bertenaga hampir setara Evo 1000R.'],

            // Bebek / Underbone
            ['name_models' => 'Bravo Durandal',       'type' => 'Bebek Sport',            'engine_cc' => 150,  'stroke' => '2T', 'power' => 21.0,  'price' => 38000000,   'price_label' => 'normal',    'description' => 'Bebek sport 2-tak modern. Menghidupkan kembali sensasi motor 2-tak dengan teknologi emisi yang lebih bersih.'],
            ['name_models' => 'Bravo Viper 150',      'type' => 'Bebek Sport',            'engine_cc' => 150,  'stroke' => '4T', 'power' => 18.5,  'price' => 32000000,   'price_label' => 'normal',    'description' => 'Bebek sport 4-tak harian yang irit dan tangguh. Cocok untuk pelajar dan pekerja yang butuh motor andalan.'],

            // Trail / Cross
            ['name_models' => 'Bravo RV 150 Trail',   'type' => 'Trail / Cross',          'engine_cc' => 150,  'stroke' => '2T', 'power' => 25.0,  'price' => 42000000,   'price_label' => 'normal',    'description' => 'Trail 2-tak 150cc ringan dan lincah. Didesain untuk medan off-road namun tetap bisa dipakai harian.'],
            ['name_models' => 'Bravo RV 250 Trail',   'type' => 'Trail / Cross',          'engine_cc' => 250,  'stroke' => '2T', 'power' => 42.0,  'price' => 68000000,   'price_label' => 'normal',    'description' => 'Trail 2-tak 250cc untuk petualang serius. Suspensi panjang, ground clearance tinggi, tenaga melimpah.'],

            // Cruiser
            ['name_models' => 'Bravo Desmonio',       'type' => 'Cruiser',                'engine_cc' => 1400, 'stroke' => '4T', 'power' => 105.0, 'price' => 980000000,  'price_label' => 'normal',    'description' => 'Cruiser mewah 1400cc dengan karakter mesin V-twin. Ideal untuk touring jarak jauh dengan gaya premium.'],

            // Prototype / Concept
            ['name_models' => 'Bravo Shark Q',        'type' => 'MotoGP Prototype',       'engine_cc' => 1000, 'stroke' => '4T', 'power' => 280.0, 'price' => null,       'price_label' => 'prototype', 'description' => 'Prototipe MotoGP Bravo Motor pertama. Dikembangkan sebagai kendaraan balap pure bred untuk kompetisi dunia.'],
            ['name_models' => 'Bravo Megalodon HSP',  'type' => 'MotoGP 2027 Prototype',  'engine_cc' => 1000, 'stroke' => '4T', 'power' => 295.0, 'price' => null,       'price_label' => 'prototype', 'description' => 'Prototipe generasi berikutnya untuk MotoGP 2027. Teknologi aerodinamika aktif dan powertrain hybrid.'],
            ['name_models' => 'Bravo Proto M1',       'type' => 'Concept Hyper Naked',    'engine_cc' => 1400, 'stroke' => '4T', 'power' => 240.0, 'price' => null,       'price_label' => 'concept',   'description' => 'Konsep hyper naked dengan desain futuristik. Menggabungkan DNA hyperbike dengan kebebasan naked bike.'],
        ];

        foreach ($models as $model) {
            $slug = strtolower(str_replace([' ', '/'], ['-', '-'], $model['name_models']));
            Motorcycle::create(array_merge($model, [
                'brand_id'  => 1,
                'thumbnail' => 'motorcycles/' . $slug . '.png',
                'is_active' => true,
            ]));
        }
    }
}

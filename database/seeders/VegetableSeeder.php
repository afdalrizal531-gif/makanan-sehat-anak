<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Vegetable;

class VegetableSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'name' => 'Bayam',
                'emoji' => '🥬',
                'summary' => 'Sayuran hijau yang kaya zat besi dan vitamin A.',
                'benefit1' => 'Membantu pembentukan sel darah merah karena mengandung zat besi.',
                'benefit2' => 'Membantu menjaga kesehatan tubuh.',
                'benefit3' => 'Mengandung vitamin A untuk kesehatan mata.',
                'serving' => 'Tumis bayam bening dengan jagung atau campurkan ke dalam telur dadar.',
            ],
            [
                'name' => 'Wortel',
                'emoji' => '🥕',
                'summary' => 'Sayuran berwarna oranye yang mengandung beta-karoten.',
                'benefit1' => 'Membantu menjaga kesehatan mata.',
                'benefit2' => 'Mengandung beta-karoten yang diubah tubuh menjadi vitamin A.',
                'benefit3' => 'Membantu menjaga daya tahan tubuh.',
                'serving' => 'Sajikan wortel dalam sup, perkedel, atau potongan kecil yang dikukus.',
            ],
            [
                'name' => 'Brokoli',
                'emoji' => '🥦',
                'summary' => 'Sayuran hijau yang mengandung vitamin C dan serat.',
                'benefit1' => 'Membantu menjaga daya tahan tubuh.',
                'benefit2' => 'Mengandung vitamin C.',
                'benefit3' => 'Membantu melancarkan pencernaan karena mengandung serat.',
                'serving' => 'Kukus brokoli hingga empuk dan sajikan dengan saus favorit anak.',
            ],
            [
                'name' => 'Kangkung',
                'emoji' => '🌿',
                'summary' => 'Sayuran hijau yang mengandung vitamin A dan serat.',
                'benefit1' => 'Mengandung vitamin A.',
                'benefit2' => 'Membantu menjaga kesehatan mata.',
                'benefit3' => 'Mengandung serat untuk membantu pencernaan.',
                'serving' => 'Masak hingga matang, misalnya menjadi tumis kangkung sederhana.',
            ],
            [
                'name' => 'Kol (Kubis)',
                'emoji' => '🥬',
                'summary' => 'Sayuran yang dapat diolah menjadi sup atau tumisan.',
                'benefit1' => 'Mengandung vitamin C.',
                'benefit2' => 'Membantu menjaga daya tahan tubuh.',
                'benefit3' => 'Mengandung serat untuk membantu kesehatan pencernaan.',
                'serving' => 'Iris tipis dan tambahkan ke sup ayam atau tumisan sayur.',
            ],
            [
                'name' => 'Tomat',
                'emoji' => '🍅',
                'summary' => 'Buah yang sering diolah sebagai sayuran dan kaya antioksidan.',
                'benefit1' => 'Mengandung vitamin C.',
                'benefit2' => 'Mengandung likopen yang berfungsi sebagai antioksidan.',
                'benefit3' => 'Membantu menjaga kesehatan tubuh.',
                'serving' => 'Sajikan matang dalam sup atau saus rumahan; cuci bersih sebelum dimakan.',
            ],
            [
                'name' => 'Labu Siam',
                'emoji' => '🥒',
                'summary' => 'Sayuran dengan kandungan air dan serat.',
                'benefit1' => 'Mengandung serat untuk membantu pencernaan.',
                'benefit2' => 'Mengandung vitamin dan mineral.',
                'benefit3' => 'Membantu memenuhi kebutuhan cairan karena kandungan airnya tinggi.',
                'serving' => 'Masak menjadi sayur bening atau sup hingga teksturnya empuk.',
            ],
            [
                'name' => 'Kacang Panjang',
                'emoji' => '🫛',
                'summary' => 'Sayuran polong yang mengandung serat, vitamin, dan mineral.',
                'benefit1' => 'Mengandung serat.',
                'benefit2' => 'Membantu menjaga kesehatan pencernaan.',
                'benefit3' => 'Mengandung vitamin dan mineral untuk mendukung pertumbuhan.',
                'serving' => 'Potong kecil lalu masak hingga matang dalam sup atau tumisan.',
            ],
        ];

        foreach ($data as $item) {
            Vegetable::firstOrCreate(
                ['name' => $item['name']],
                $item
            );
        }
    }
}

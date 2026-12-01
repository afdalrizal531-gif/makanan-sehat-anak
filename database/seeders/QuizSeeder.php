<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Quiz;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        Quiz::insert([
            [
                'question' => 'Sayuran apa yang terkenal mengandung beta-karoten dan baik untuk kesehatan mata?',
                'option_a' => 'Bayam',
                'option_b' => 'Wortel',
                'option_c' => 'Brokoli',
                'option_d' => 'Tomat',
                'correct_answer' => 'b',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Sayuran apa yang mengandung vitamin C dan serat?',
                'option_a' => 'Brokoli',
                'option_b' => 'Labu Siam',
                'option_c' => 'Kangkung',
                'option_d' => 'Kol',
                'correct_answer' => 'a',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Sayuran apa yang kaya zat besi dan membantu pembentukan sel darah merah?',
                'option_a' => 'Tomat',
                'option_b' => 'Wortel',
                'option_c' => 'Bayam',
                'option_d' => 'Kol',
                'correct_answer' => 'c',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
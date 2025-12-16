<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Quiz;

class QuizSeeder extends Seeder
{
    public function run()
    {
        $quizzes = [
            ['title' => 'Programowanie', 'category' => 'IT'],
            ['title' => 'Filmy i seriale', 'category' => 'Rozrywka'],
            ['title' => 'Muzyka', 'category' => 'Kultura'],
            ['title' => 'Zwierzęta', 'category' => 'Przyroda'],
            ['title' => 'Technologia', 'category' => 'IT'],
            ['title' => 'Gry komputerowe', 'category' => 'Rozrywka'],
            ['title' => 'Kosmos', 'category' => 'Nauka'],
            ['title' => 'Kuchnia i jedzenie', 'category' => 'Żywność'],
        ];

        foreach ($quizzes as $quiz) {
            Quiz::create($quiz);
        }
    }
}

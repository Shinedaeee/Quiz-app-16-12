<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Quiz;
use App\Models\Question;

class QuestionSeeder extends Seeder
{
    public function run()
    {
        $questions = [

            // 1. PROGRAMOWANIE
            ['quiz_id' => 1, 'text' => 'Który język jest używany w Laravel?', 'correct_answer' => 'PHP'],
            ['quiz_id' => 1, 'text' => 'JavaScript działa głównie po stronie:', 'correct_answer' => 'klienta'],
            ['quiz_id' => 1, 'text' => 'Co oznacza skrót OOP?', 'correct_answer' => 'programowanie obiektowe'],
            ['quiz_id' => 1, 'text' => 'Który język jest kompilowany?', 'correct_answer' => 'C++'],
            ['quiz_id' => 1, 'text' => 'GIT służy do:', 'correct_answer' => 'kontroli wersji'],
            ['quiz_id' => 1, 'text' => 'CSS służy do:', 'correct_answer' => 'stylowania'],
            ['quiz_id' => 1, 'text' => 'SQL jest językiem:', 'correct_answer' => 'zapytaniowym'],
            ['quiz_id' => 1, 'text' => 'Który framework jest dla JavaScript?', 'correct_answer' => 'React'],
            ['quiz_id' => 1, 'text' => 'Backend to:', 'correct_answer' => 'serwer'],
            ['quiz_id' => 1, 'text' => 'Kompilator zamienia kod na:', 'correct_answer' => 'kod maszynowy'],

            // 2. FILMY I SERIALE
            ['quiz_id' => 2, 'text' => 'Kto wyreżyserował „Titanic”?', 'correct_answer' => 'James Cameron'],
            ['quiz_id' => 2, 'text' => 'Serial o nauczycielu chemii:', 'correct_answer' => 'Breaking Bad'],
            ['quiz_id' => 2, 'text' => 'Hogwart pochodzi z:', 'correct_answer' => 'Harry Potter'],
            ['quiz_id' => 2, 'text' => 'Batman to bohater z:', 'correct_answer' => 'DC'],
            ['quiz_id' => 2, 'text' => 'Postać z Avengers:', 'correct_answer' => 'Iron Man'],
            ['quiz_id' => 2, 'text' => 'W filmie „Matrix” Neo gra:', 'correct_answer' => 'Keanu Reeves'],
            ['quiz_id' => 2, 'text' => 'Film z dinozaurami:', 'correct_answer' => 'Jurassic Park'],
            ['quiz_id' => 2, 'text' => 'Który serial opowiada o zombie?', 'correct_answer' => 'The Walking Dead'],
            ['quiz_id' => 2, 'text' => 'Gollum pochodzi z:', 'correct_answer' => 'Władca Pierścieni'],
            ['quiz_id' => 2, 'text' => '„Wakanda” pochodzi z:', 'correct_answer' => 'Czarna Pantera'],

            // 3. MUZYKA
            ['quiz_id' => 3, 'text' => 'Kto śpiewa „Billie Jean”?', 'correct_answer' => 'Michael Jackson'],
            ['quiz_id' => 3, 'text' => 'Zespół Metallica gra:', 'correct_answer' => 'metal'],
            ['quiz_id' => 3, 'text' => 'Instrument strunowy:', 'correct_answer' => 'gitara'],
            ['quiz_id' => 3, 'text' => '„Bohemian Rhapsody” wykonuje:', 'correct_answer' => 'Queen'],
            ['quiz_id' => 3, 'text' => 'Muzyka klasyczna kojarzy się z:', 'correct_answer' => 'Mozart'],
            ['quiz_id' => 3, 'text' => 'Kto śpiewa „Shape of You”?', 'correct_answer' => 'Ed Sheeran'],
            ['quiz_id' => 3, 'text' => 'Najpopularniejszy instrument perkusyjny:', 'correct_answer' => 'bęben'],
            ['quiz_id' => 3, 'text' => 'Rap najczęściej kojarzy się z:', 'correct_answer' => 'hip-hop'],
            ['quiz_id' => 3, 'text' => 'Zespół z Australii:', 'correct_answer' => 'ACDC'],
            ['quiz_id' => 3, 'text' => 'Muzyka techno jest:', 'correct_answer' => 'elektroniczna'],

            // 4. ZWIERZĘTA
            ['quiz_id' => 4, 'text' => 'Największy kot świata:', 'correct_answer' => 'tygrys'],
            ['quiz_id' => 4, 'text' => 'Ptak, który nie lata:', 'correct_answer' => 'pingwin'],
            ['quiz_id' => 4, 'text' => 'Największy ssak:', 'correct_answer' => 'płetwal błękitny'],
            ['quiz_id' => 4, 'text' => 'Panda żywi się głównie:', 'correct_answer' => 'bambusem'],
            ['quiz_id' => 4, 'text' => 'Szybki drapieżnik:', 'correct_answer' => 'gepard'],
            ['quiz_id' => 4, 'text' => 'Krowa daje:', 'correct_answer' => 'mleko'],
            ['quiz_id' => 4, 'text' => 'Zwierzę domowe:', 'correct_answer' => 'pies'],
            ['quiz_id' => 4, 'text' => 'Zwierzę w oceanach:', 'correct_answer' => 'delfin'],
            ['quiz_id' => 4, 'text' => 'Mały koń to:', 'correct_answer' => 'kucyk'],
            ['quiz_id' => 4, 'text' => 'Największy ptak:', 'correct_answer' => 'struś'],

            // 5. TECHNOLOGIA
            ['quiz_id' => 5, 'text' => 'Apple tworzy:', 'correct_answer' => 'iPhone'],
            ['quiz_id' => 5, 'text' => 'Android należy do:', 'correct_answer' => 'Google'],
            ['quiz_id' => 5, 'text' => 'GPU odpowiada za:', 'correct_answer' => 'grafikę'],
            ['quiz_id' => 5, 'text' => 'SSD to dysk:', 'correct_answer' => 'pamięci flash'],
            ['quiz_id' => 5, 'text' => '5G dotyczy:', 'correct_answer' => 'sieci'],
            ['quiz_id' => 5, 'text' => 'VR oznacza:', 'correct_answer' => 'wirtualną rzeczywistość'],
            ['quiz_id' => 5, 'text' => 'Laptop to:', 'correct_answer' => 'komputer przenośny'],
            ['quiz_id' => 5, 'text' => 'USB służy do:', 'correct_answer' => 'łączenia urządzeń'],
            ['quiz_id' => 5, 'text' => 'Co to jest AI?', 'correct_answer' => 'sztuczna inteligencja'],
            ['quiz_id' => 5, 'text' => 'Kto stworzył Windows?', 'correct_answer' => 'Microsoft'],

            // 6. GRY KOMPUTEROWE
            ['quiz_id' => 6, 'text' => 'Główna postać w „Wiedźminie”:', 'correct_answer' => 'Geralt'],
            ['quiz_id' => 6, 'text' => 'Minecraft został napisany w:', 'correct_answer' => 'Java'],
            ['quiz_id' => 6, 'text' => 'Gry typu FPS to:', 'correct_answer' => 'strzelanki'],
            ['quiz_id' => 6, 'text' => 'Postać Mario pochodzi z:', 'correct_answer' => 'Nintendo'],
            ['quiz_id' => 6, 'text' => 'Gra o piłce nożnej:', 'correct_answer' => 'FIFA'],
            ['quiz_id' => 6, 'text' => 'GTA to skrót od:', 'correct_answer' => 'Grand Theft Auto'],
            ['quiz_id' => 6, 'text' => 'Fortnite to gra typu:', 'correct_answer' => 'battle royale'],
            ['quiz_id' => 6, 'text' => 'League of Legends to:', 'correct_answer' => 'MOBA'],
            ['quiz_id' => 6, 'text' => 'Kratos pochodzi z:', 'correct_answer' => 'God of War'],
            ['quiz_id' => 6, 'text' => 'Konsola Sony to:', 'correct_answer' => 'PlayStation'],

            // 7. KOSMOS
            ['quiz_id' => 7, 'text' => 'Najbliższa gwiazda Ziemi:', 'correct_answer' => 'Słońce'],
            ['quiz_id' => 7, 'text' => 'Pierścienie ma planeta:', 'correct_answer' => 'Saturn'],
            ['quiz_id' => 7, 'text' => 'Czarna dziura to:', 'correct_answer' => 'obiekt o dużej grawitacji'],
            ['quiz_id' => 7, 'text' => 'Która planeta jest czerwona?', 'correct_answer' => 'Mars'],
            ['quiz_id' => 7, 'text' => 'Galaktyka, w której żyjemy:', 'correct_answer' => 'Droga Mleczna'],
            ['quiz_id' => 7, 'text' => 'NASA zajmuje się:', 'correct_answer' => 'kosmosem'],
            ['quiz_id' => 7, 'text' => 'Księżyc Ziemi to:', 'correct_answer' => 'Księżyc'],
            ['quiz_id' => 7, 'text' => 'Astronautą jest:', 'correct_answer' => 'kosmonauta'],
            ['quiz_id' => 7, 'text' => 'Słońce jest:', 'correct_answer' => 'gwiazdą'],
            ['quiz_id' => 7, 'text' => 'Statek kosmiczny to:', 'correct_answer' => 'rakieta'],

            // 8. KUCHNIA
            ['quiz_id' => 8, 'text' => 'Sushi pochodzi z:', 'correct_answer' => 'Japonii'],
            ['quiz_id' => 8, 'text' => 'Główny składnik pizzy:', 'correct_answer' => 'ser'],
            ['quiz_id' => 8, 'text' => 'Hummus robimy z:', 'correct_answer' => 'ciecierzycy'],
            ['quiz_id' => 8, 'text' => 'Tiramisu pochodzi z:', 'correct_answer' => 'Włoch'],
            ['quiz_id' => 8, 'text' => 'Zupa miso pochodzi z:', 'correct_answer' => 'Japonii'],
            ['quiz_id' => 8, 'text' => 'Potrawa z mięsa mielonego:', 'correct_answer' => 'kotlet'],
            ['quiz_id' => 8, 'text' => 'Co jest ostre?', 'correct_answer' => 'papryczka chili'],
            ['quiz_id' => 8, 'text' => 'Kebab pochodzi z:', 'correct_answer' => 'Turcji'],
            ['quiz_id' => 8, 'text' => 'Guacamole robimy z:', 'correct_answer' => 'awokado'],
            ['quiz_id' => 8, 'text' => 'Słodki deser to:', 'correct_answer' => 'ciasto'],
        ];

        foreach ($questions as $q) {
            Question::create($q);
        }
    }
}

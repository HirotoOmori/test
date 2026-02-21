<?php

namespace Database\Seeders;

use App\Models\Person;
use Illuminate\Database\Seeder;

class PersonSeeder extends Seeder
{
    public function run(): void
    {
        $persons = [
            ['name' => '田中 太郎', 'age' => 30, 'from' => '東京'],
            ['name' => '佐藤 花子', 'age' => 25, 'from' => '大阪'],
            ['name' => '鈴木 一郎', 'age' => 40, 'from' => '名古屋'],
        ];

        foreach ($persons as $person) {
            Person::create($person);
        }
    }
}

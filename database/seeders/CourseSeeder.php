<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;
use Str;

class CourseSeeder extends Seeder
{
    private array $courses = [
        [
            'name' => 'Основы программирования JS',
            'description' => 'Обучаем основам программирования на JS и смежных технологиях',
            'price' => 799,
            'start_date' => '2025-06-13',
            'duration' => 30,
        ],
        [
            'name' => 'Продвинутый курс на C#',
            'description' => 'Курс предназчен для людей, владеющих основами C# и хочет продолжить обучение на данном языке',
            'price' => 1099,
            'start_date' => '2025-06-24',
            'duration' => 60,
        ],
    ];
    public function run(): void
    {
        foreach ($this->courses as $course) {
            Course::create([
                'name' => $course['name'],
                'slug' => Str::slug($course['name']),
                'description' => $course['description'],
                'price' => $course['price'],
                'start_date' => $course['start_date'],
                'duration' => $course['duration'],
            ]);
        }
    }
}

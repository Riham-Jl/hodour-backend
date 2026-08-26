<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {

        $courses = [

            [
                'name' => 'تطوير تطبيقات Flutter',
                'owner_id' => 2
            ],

            [
                'name' => 'أساسيات Laravel',
                'owner_id' => 3
            ],

            [
                'name' => 'تصميم واجهات المستخدم UI/UX',
                'owner_id' => 4
            ],

            [
                'name' => 'تحليل النظم وقواعد البيانات',
                'owner_id' => 5
            ],
        ];

        foreach ($courses as $courseData) {

            $course = Course::create($courseData);

            $course->users()->attach(
                $courseData['owner_id'],
                ['admin' => true]
            );
        }
    }
}
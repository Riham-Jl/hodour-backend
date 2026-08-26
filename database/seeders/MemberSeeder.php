<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    public function run(): void
    {

        $names = [

            'محمد أحمد',
            'علي حسن',
            'سارة خالد',
            'ريم يوسف',
            'نور محمد',
            'لانا سمير',
            'عبدالله عمر',
            'ياسمين علي',
            'رامي خالد',
            'زينب محمود',
            'آية أحمد',
            'كريم مصطفى',
            'جود سامر',
            'ليان يوسف',
            'حسن إبراهيم',
        ];

        foreach ($names as $index => $name) {

            Member::create([
                'course_id' => ($index % 4) + 1,
                'name' => $name
            ]);
        }
    }
}
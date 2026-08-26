<?php

namespace Database\Seeders;

use App\Models\Session;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class SessionSeeder extends Seeder
{
    public function run(): void
    {

        for ($course = 1; $course <= 4; $course++) {

            for ($i = 1; $i <= 5; $i++) {

                Session::create([
                    'course_id' => $course,
                    'Session' => Carbon::now()
                        ->subDays(10 - $i)
                        ->setHour(10)
                        ->setMinute(0)
                        ->toDateTimeString()
                ]);
            }
        }
    }
}
<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Member;
use App\Models\Session;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {

        $sessions = Session::all();
        $members = Member::all();

        foreach ($sessions as $session) {

            $courseMembers = $members->where(
                'course_id',
                $session->course_id
            );

            foreach ($courseMembers as $member) {

                Attendance::create([

                    'course_id' => $session->course_id,

                    'member_id' => $member->id,

                    'session_id' => $session->id,

                    'attendance' => rand(0, 1),

                    'note' => rand(0, 1)
                        ? 'ملتزم بالحضور'
                        : 'تأخر 10 دقائق'
                ]);
            }
        }
    }
}
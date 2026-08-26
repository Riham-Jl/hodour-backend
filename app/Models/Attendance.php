<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'member_id',
        'session_id',
        'attendance',
        'note'
    ];

    public function scopeAttendancemember($query ,$course_id ,$member_id , $session_ids ){
       return $query->select('Attendances.id','Attendances.session_id', 'Sessions.session' , 'Attendances.attendance' , 'Attendances.note')
        ->where('Attendances.course_id', $course_id)
        ->where('Attendances.member_id',$member_id)
        ->whereIn('Attendances.session_id',$session_ids)
        ->Join('Sessions', 'Sessions.id', '=', 'Attendances.session_id')
        ->orderBy('Sessions.session', 'asc');
        
    }
    public function scopeAttendanceAllMembers($query, $course_id, $session_ids) {
        return $query->select(
            'Attendances.id',
            'Attendances.session_id',
            'Sessions.Session',
            'Attendances.attendance',
            'Attendances.note',
            'members.name as member_name',
            DB::raw('ROUND(sum(Attendances.attendance) OVER (PARTITION BY Attendances.member_id) * 100.0 / count(Attendances.attendance) OVER (PARTITION BY Attendances.member_id), 1) as percentage')
        )
        ->where('Attendances.course_id', $course_id)
        ->whereIn('Attendances.session_id', $session_ids)
        ->join('Sessions', 'Sessions.id', '=', 'Attendances.session_id')
        ->join('members', 'members.id', '=', 'Attendances.member_id')
        ->orderBy('Sessions.Session', 'asc');
    }
    public function scopeResults($query ,$course_id , $session_ids ){
        return $query->select(
            'members.id', 'members.name',
            DB::raw('sum(Attendances.attendance) AS attendance'),
            DB::raw('count(Attendances.attendance) AS all_days'),
            DB::raw('ROUND(sum(Attendances.attendance)*100/count(Attendances.attendance) , 1)as percentage ')
            )         
            ->where('Attendances.course_id', $course_id)
         ->whereIn('Attendances.session_id',$session_ids)
         ->Join('members', 'members.id', '=', 'Attendances.member_id')
       ->groupBy('Attendances.member_id' )
       ->orderBy('members.name');
         
     }

}

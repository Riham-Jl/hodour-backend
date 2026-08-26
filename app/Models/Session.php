<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Session extends Model
{
    use HasFactory;

    protected $fillable = [
        'session',
        'course_id',
        'note'
    ];

    public function Course(){
        return $this->belongsTo(Course::class);
    }


    public function members_attendance()
    {
              return Attendance::select(
                DB::raw('sum(attendance) AS attendance')
                )         
                ->where('course_id', $this->Course->id)
             ->where('session_id',$this->id)
             ->value('attendance');
            
    }

}

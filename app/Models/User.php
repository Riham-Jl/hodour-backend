<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Interfaces\IndexRequestFilters;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable  implements IndexRequestFilters
{
    use HasApiTokens, HasFactory, Notifiable , SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'admin',
        'fcmtoken',
        'Courses_count',
        'members_count',
        'google_id',
        'language',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];
    

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'admin' => 'boolean',
    ];


    public static function getTranslateableSeachingValues()
    {
        return [
           
        ];
    }

    public static function getSeachableColumns()
    {
        return [
            'email' , 
            'name' ,
        ];
    }


    public static function getFilterableColumns()
    {
        return [
             'admin' => 'field',
        ];
    }

    public function myCourses(){
        return $this->hasMany(Course::class , "owner_id");
    }

    public function Courses(){
        return $this->belongsToMany(Course::class , 'Courses_users')->withPivot('admin' , 'pinned' )->orderByPivot('pinned' , 'DESC')->orderBy('created_at', 'DESC');
    }

    public function CoursesInvitations(){
        return $this->belongsToMany(Course::class , 'Course_invitations')->withPivot('invitor_id');
    }

    protected function canAddCourse(): Attribute
    {
        return Attribute::make(
            get: function () {
                return $this->Courses()->count()<$this->Courses_count;
            },
        );
    }


    protected function canUseDashboard(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->admin == true,
        );
    }

    // public function scopeAdmin($query)
    // {
    //     return $query->where('admin', '=', true);
    // }

    // public function scopeNormalUser($query)
    // {
    //     return $query->where('admin', '=', false);
    // }
    
}

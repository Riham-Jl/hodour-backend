<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'image',
        'owner_id'
    ];


    public static function getTranslateableSeachingValues()
    {
        return [];
    }

    public static function getSeachableColumns()
    {
        return [
            'name',
        ];
    }


    public static function getFilterableColumns()
    {
        return [];
    }

    public function owner()
    {
        return $this->belongsTo(User::class, foreignKey: 'owner_id');
    }

    public function members()
    {
        return $this->HasMany(Member::class)->orderBy('name');
    }

    public function Sessions()
    {
        return $this->HasMany(Session::class)->orderBy('Session', 'DESC');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'Courses_users')->withPivot('admin', 'pinned')->orderByPivot('admin', 'desc');
    }


    public function invitations()
    {
        return $this->belongsToMany(User::class, 'Course_invitations');
    }


    public function canAddMembers($newCount)
    {
        $allowedCount = $this->owner->members_count;
        $oldmemberscount = count($this->members);
        return $newCount <= $allowedCount - $oldmemberscount;
    }

    protected function isOwner(): Attribute
    {
        return Attribute::make(
            get: function () {
                return $this->owner_id == Auth::user()->id;
            },
        );
    }

    protected function isAdmin(): Attribute
    {
        return Attribute::make(
            get: function () {
                $user =  $this->users->where('id', Auth::user()->id)->first();
                if ($user) {
                    return $user->pivot->admin == true ?? false;
                } else {
                    return false;
                }
            },
        );
    }

    protected function isEditable(): Attribute
    {
        return Attribute::make(
            get: function () {
                return $this->users->where('id', Auth::user()->id)->first() != null;
            },
        );
    }

    public function getSessionRangeIds($start_Session, $end_Session)
    {
        $query = $this->Sessions();

        if ($start_Session && $end_Session) {
            $query->whereBetween('Session', [
                \Carbon\Carbon::parse($start_Session)->startOfDay(),
                \Carbon\Carbon::parse($end_Session)->endOfDay(),
            ]);
        }

        return $query->pluck('id');
    }


    protected function getLastSessionsId(): Attribute
    {
        return Attribute::make(
            get: function () {
                $session_ids = collect();
                $lastSessions = $this->HasMany(Session::class)->orderBy('Session', 'desc')->take(7)->get();
                foreach ($lastSessions as $Session) {
                    $session_ids[] = ($Session->id);
                }
                $last = array(
                    "three_days" => [],
                    "five_days" => [],
                    "seven_days" => [],
                );
                if (count($lastSessions) >= 3) $last['three_days'] = $session_ids->slice(0, 3);
                if (count($lastSessions) >= 5) $last['five_days'] = $session_ids->slice(0, 5);
                if (count($lastSessions) >= 7) $last['seven_days'] = $session_ids->slice(0, 7);
                return $last;
            },
        );
    }
}

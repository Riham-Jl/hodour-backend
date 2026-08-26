<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Notification extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $hidden = [
        'updated_at',
    ];

    protected $casts = [
    'data' => 'array',
];

    public function scopeMyNotifications($query){
        return $query->select()->where('notifications.user_id', Auth::user()->id);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function Courses()
    {
        return $this->belongsTo(Course::class);
    }

    public function scopeNonReadNotificationsCount()
        {
              $nonRead=  $this->MyNotifications()->latest()->take(10)->get();
              return count( $nonRead->where('is_read', 0));
    }
}

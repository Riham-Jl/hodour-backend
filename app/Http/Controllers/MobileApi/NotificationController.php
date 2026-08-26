<?php

namespace App\Http\Controllers\MobileApi;

use App\Http\Controllers\Controller;
use App\Http\Resources\MobileApi\NotificationResource;
use App\Models\Notification;
use App\Traits\NotificationTrait;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
  use NotificationTrait;

    public function sendNotification(Request $request){
    return $this->sendNotificationTest($request->title , $request->body , $request->token , null);

}

public function myNotifications()
{
    $notifictions = Notification::MyNotifications()->latest()->take(10)->get();
    return response()->success(NotificationResource::collection($notifictions)->resource);

}
public function markAsRead($id)
{
    $notification = Notification::findOrFail($id);
    $notification->is_read = true;
    $notification->save();
    return response()->success(['message' => 'Notification marked as read']);
}
}
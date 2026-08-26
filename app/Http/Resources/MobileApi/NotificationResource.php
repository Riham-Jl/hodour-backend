<?php

namespace App\Http\Resources\MobileApi;

use App\Traits\NotificationTrait;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    use NotificationTrait;

    public function toArray($request)
    {
        $message = $this->notificationMessage(
            $request->user(),
            $this->type,
            $this->data ?? []
        );

        return [
            'id' => $this->id,
            'title' => $message['title'],
            'body' => $message['body'],
            'type' => $this->type,
            'course_id' => $this->course_id,
            'is_critical' => $this->is_critical,
            'is_read' => $this->is_read,
            'created_at' => $this->created_at->toW3cString(),
        ];
    }
}
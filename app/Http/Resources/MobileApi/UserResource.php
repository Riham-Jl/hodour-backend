<?php

namespace App\Http\Resources\MobileApi;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'access_token' => $this->access_token,
            'image' => $this->image ? route('getImage', ['file' => $this->image]) : null,
            'fcm_token' => $this->fcmtoken,
            'courses_count_allowed' => $this->Courses_count,
            'members_count_allowed' => $this->members_count,
            'language' => $this->language,
            'is_admin' => $this->admin
            

        ];
    }
}

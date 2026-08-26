<?php

namespace App\Http\Resources\AdminApi;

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
            'type' => $this->admin ? "admin" : "normal_user",
            'allowed_Courses_count' => $this->Courses_count,
            'allowed_members_count' => $this->members_count,
            'Courses_count' => $this->Courses->count(),
            'is_admin' => $this->admin,
            'image' => $this->image ? route('getImage', ['file' => $this->image]) : null,
            'Courses' => $this->Courses->map(function ($course) {
                return [
                    'id' => $course->id,
                    'name' => $course->name,
                ];
            }),


        ];
    }
}

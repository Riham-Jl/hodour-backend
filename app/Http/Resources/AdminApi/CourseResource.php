<?php

namespace App\Http\Resources\AdminApi;

use App\Http\Resources\MobileApi\UserResource;
use App\Models\Attendance;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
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
            'description' => $this->description,
            'image' =>$this->image ? route('getImage', ['file' => $this->image]) : null,
            'owner_id' => $this->owner_id,
            'owner_name' => $this->owner->name,
            'owner_email' => $this->owner->email,
            'members_count' => $this->members->count(),
            'Sessions_count' => $this->Sessions->count(),      
            'last_update' => Attendance::where('course_id' , $this->id)->latest('id')->first()->updated_at ?? null,
            'users_count' => $this->users->count()-1,
            'users' => CourseUserResource::collection($this->users)


        ];
    }
}

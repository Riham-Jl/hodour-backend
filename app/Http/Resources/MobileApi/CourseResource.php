<?php

namespace App\Http\Resources\MobileApi;

use App\Models\Attendance;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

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
            'is_owner' => $this->owner_id==Auth::user()->id,
            'members_count' => $this->members->count(),
            'days_count' => $this->Sessions->count(),
            'image' =>$this->image ? route('getImage', ['file' => $this->image]) : null,
            'pinned' => $this->pivot->pinned ?? 0,
            'last_update' => Attendance::where('course_id' , $this->id)->latest('id')->first()->updated_at ?? null
            

        ];
    }
}

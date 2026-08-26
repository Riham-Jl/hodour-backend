<?php

namespace App\Http\Resources\MobileApi;

use Illuminate\Http\Resources\Json\JsonResource;

class CourseInvitationResource extends JsonResource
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
            'course_id' => $this->pivot->course_id,
            'course_name' => $this->name,
            'owner_id' => $this->owner_id,
            'owner_name' => $this->owner->name,
            'owner_email' =>$this->owner->email,
            // 'invitor_id' => $this->pivot->invitor_id,
            // 'invitor_name' => $this->users->where('id',$this->pivot->invitor_id)->first()->name ?? null,
            // 'invitor_email' => $this->users->where('id',$this->pivot->invitor_id)->first()->email?? null
            

        ];
    }
}

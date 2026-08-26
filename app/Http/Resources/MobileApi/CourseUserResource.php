<?php

namespace App\Http\Resources\MobileApi;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class CourseUserResource extends JsonResource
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
            //'is_owner' => $this->owner_id==Auth::user()->id,
            'admin' => $this->pivot->admin  ?? null   ,
            'invited' => $this->invited   

        ];
    }
}

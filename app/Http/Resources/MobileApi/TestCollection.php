<?php

namespace App\Http\Resources\MobileApi;

//use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;

class TestCollection extends ResourceCollection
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
            'session_id' => $this->member_id,
            'session' => $this->name,
            'attendance' => $this->attendance,
            'note' => $this->note,
            

        ];
    }
}

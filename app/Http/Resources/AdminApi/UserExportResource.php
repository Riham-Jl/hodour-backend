<?php

namespace App\Http\Resources\AdminApi;

use Illuminate\Http\Resources\Json\JsonResource;

class UserExportResource extends JsonResource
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
            'type' =>$this->admin? "admin":"normal User",
            'allowed Courses count' => $this->Courses_count,
            'allowed members count' => $this->members_count,
            'Courses_count' => $this->Courses->count()

        ];
    }
}

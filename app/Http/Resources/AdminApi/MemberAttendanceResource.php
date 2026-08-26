<?php

namespace App\Http\Resources\AdminApi;

use Illuminate\Http\Resources\Json\JsonResource;


class MemberAttendanceResource extends JsonResource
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
            'Session' => $this->session,
            'attendance' => $this->attendance,
            'note' => $this->note,
        ];
    }
}

<?php

namespace App\Traits;

trait UploadImageTrait
{
    public function uploadImage($image  ){
        $imageName = $image->hashName();
        $image->storeAs('uploads', $imageName);
        return $imageName;

    }
}
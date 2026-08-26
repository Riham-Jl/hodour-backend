<?php

namespace App\Http\Controllers\MobileApi;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\MobileApi\EditUserRequest;
use App\Http\Resources\MobileApi\CourseInvitationResource;
use App\Http\Resources\MobileApi\UserResource;
use App\Traits\UploadImageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    use UploadImageTrait;

    public function profile()
    {
        return response()->success(new UserResource(Auth::user()));
    }


     public function update(EditUserRequest $request)
             {
                 $user = Auth::user();
                 foreach ($request->only(['name', 'new_password' , 'image' , 'delete_image']) as $key => $value) {

                  if ($key=='new_password')  {
                     $user->password = Hash::make($request->new_password);
                 }
                 elseif($key=='image'){
                    $user->image = $this->uploadImage($request->file('image'));
                } elseif ($key=="delete_image" && $value==true){
                      Storage::delete('uploads/'.$user->image);
                      $user->image = null;
                }
                 else{
                 $user->$key = $value;}

                 $user->save();
                return response()->success(new UserResource($user));
             }}

             
    public function changeLanguage(Request $request)
    {
        $request->validate([
            'language' => 'required|in:ar,en',
        ]);

        $user = Auth::user();
        $user->language = $request->language;
        $user->save();

        return response()->success(new UserResource($user));
    }


    public function getCoursesInvitations()
    {
        $tafakkusInvits = Auth::user()->CoursesInvitations;
        return response()->success(CourseInvitationResource::collection($tafakkusInvits)->resource);
    }


}

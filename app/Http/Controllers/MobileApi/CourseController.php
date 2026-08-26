<?php

namespace App\Http\Controllers\MobileApi;

use App\Http\Controllers\Controller;
use App\Http\Requests\MobileApi\AddCourseRequest;
use App\Http\Requests\MobileApi\CourseAddUserRequest;
use App\Http\Resources\MobileApi\CourseResource;
use App\Http\Resources\MobileApi\CourseUserResource;
use App\Models\Notification;
use App\Models\Course;
use App\Models\User;
use App\Traits\NotificationTrait;
use App\Traits\UploadImageTrait;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    use NotificationTrait, UploadImageTrait;

    public function getCourses()
    {
        $Courses = Auth::user()->Courses;
        return response()->success(CourseResource::collection($Courses)->resource);
    }

    public function create(AddCourseRequest $request)
    {
        $user = Auth::user();
        if ($user->canAddCourse) {
            if ($request->image) {
                $imageName = $this->uploadImage($request->file('image'));
            }
            $Course = Course::create([
                'name' => $request->name,
                'owner_id' => $user->id,
                'description' => $request->description,
                'image' => $imageName ?? null
            ]);
            $Course->users()->attach($user->id, ['admin' => true]);

            return response()->success(new CourseResource($Course));
        } else {
            return response()->error('You exceeded the allowed limit for Courses count', 111, 400);
        }
    }

    public function getCourse($course_id,)
    {
        $Course = Course::findorFail($course_id);
        if (!$Course->isEditable) {
            return response()->error('you can not edit this Course', 102, 400);
        } else {
            return response()->success(new CourseResource($Course));
        }
    }

    public function edit($course_id, AddCourseRequest $request)
    {
        $Course = Course::findorFail($course_id);
        if (!$Course->isEditable) {
            return response()->error('you can not edit this Course', 102, 400);
        } else {
            foreach ($request->only(['name', 'description', 'image', 'delete_image']) as $key => $value) {

                if ($key == 'image') {
                    $imageName = $this->uploadImage($request->file('image'));
                    $Course->image = $imageName;
                } elseif ($key == "delete_image" && $value == true) {
                    Storage::delete('uploads/' . $Course->image);
                    $Course->image = null;
                } else {
                    $Course->$key = $value;
                }
                $Course->save();
            }
            return response()->success(new CourseResource($Course));
        }
    }


    public function delete($id)
    {
        $Course = Course::FindOrFail($id);
        if (!$Course->isAdmin) {
            return response()->error('you can not delete this Course', 102, 400);
        } else {
            $users = $Course->users;
            $users->shift();

            foreach ($users as $user) {
                $this->sendNotifications( $user, $Course->id, 'drop_user', [
                    'name' => Auth::user()->name,
                    'Course' => $Course->name,
                ]);
            }

            $Course->delete();
            $Course->invitations()->detach();
            Notification::where('course_id', $Course->id)->delete();
            return response()->success(["message" => "Course  deleted successfully"]);
        }
    }


    public function answerInvitation($id, $approve)
    {
        $user_id = Auth::user()->id;
        $Course = Auth::user()->CoursesInvitations->where('id', $id)->first();
        $owner = User::FindOrFail($Course->owner_id);

        if ($Course) {
            if ($approve == 1) {
                if (Auth::user()->canAddCourse) {
                    $Course->invitations()->detach($user_id);
                    $Course->users()->attach($user_id);



                    Notification::where('user_id', Auth::user()->id)->where('course_id', $Course->id)->where('type', 'invitation')->delete();

                    $this->sendNotifications( $owner, $Course->id, 'answer_invitation', [
                        'name' => Auth::user()->name,
                        'Course' => $Course->name,
                    ]);
                    return response()->success(["message" => "invitation approved successfully"]);
                } else {
                    return response()->error('You exceeded the allowed limit for Courses count', 111, 400);
                }
            } else {
                $Course->invitations()->detach($user_id);
                Notification::where('user_id', Auth::user()->id)->where('course_id', $Course->id)->where('type', 'invitation')->delete();


                $this->sendNotifications($owner, $Course->id, 'reject_invitation', [
                    'name' => Auth::user()->name,
                    'Course' => $Course->name,
                ]);

                return response()->success(["message" => "invitation disapproved successfully"]);
            }
        } else {
            return response()->error('There is no invitation with this id', 104, 400);
        }
    }


    public function dropCourse($id)
    {
        $Course = Auth::user()->Courses->where('id', $id)->where('owner_id', '!=', Auth::user()->id)->first();
        if ($Course) {
            $Course->users()->detach(Auth::user()->id);
            $owner = User::FindOrFail($Course->owner_id);




            $this->sendNotifications( $owner, $Course->id, 'withdrawal', [
                'name' => Auth::user()->name,
                'Course' => $Course->name,
            ]);


            return response()->success(["message" => "Course  deleted successfully"]);
        } else {
            return response()->error('There is no Course with this id', 104, 400);
        }
    }

    public function addUser(CourseAddUserRequest $request)
    {
        $Course = Course::FindOrFail($request->course_id);
        if (!$Course->isAdmin) {
            return response()->error('you can not edit this Course', 102, 400);
        } else {
            $user = User::where('email', '=', $request->email)->first();
            if (!$user) {
                return response()->error('user not exist', 108, 400);
            } else if ($Course->users->where('id', $user->id)->first()) {
                return response()->error('the users is alredy exist', 110, 400);
            } else if ($Course->invitations->where('id', $user->id)->first()) {

                return response()->error('the invitation is alredy exist', 109, 400);
            } else {
                        $Course->invitations()->attach($user->id , ['invitor_id' => Auth::user()->id]);

                $this->sendNotifications( $user, $Course->id, 'invitation', [
                    'name' => Auth::user()->name,
                    'Course' => $Course->name,
                ]);
                return response()->success(["message" => "invitation sent successfully"]);
            }
        }
    }


    public function getUsers($id)
    {
        $Course = Course::findorFail($id);
        if ($Course->isEditable) {
            $users = $Course->users;
            foreach ($users as $user) {
                $user['invited'] = false;
            }
            $invitedUsers = $Course->invitations;
            foreach ($invitedUsers as $user) {
                $user['invited'] = true;
            }
            $allUsers = $users->merge($invitedUsers);
            return response()->success(CourseUserResource::collection($allUsers)->resource);
        } else {
            return response()->error('You can not browse this Course', 102, 400);
        }
    }

    /*
  public function getInvitedUsers($id){
    $Course = Course::findorFail($id);
    if($Course->isEditable){
        $users =$Course->invitations;
        return response()->success(CourseUserResource::collection($users)->resource);
    }
    else {
        return response()->error('You can not browse this Course', 102, 400);
    }
  }
*/

    public function deleteUser($course_id, $user_id)
    {
        $Course = Course::findorFail($course_id);
        $user = User::findorFail($user_id);
        if ($Course->isAdmin) {
            $Course->users()->detach($user_id);

            $this->sendNotifications( $user, $Course->id, 'drop_user', [
                'name' => Auth::user()->name,
                'Course' => $Course->name,
            ]);
            return response()->success(["message" => "user  deleted successfully"]);
        } else {
            return response()->error('You can not browse this Course', 102, 400);
        }
    }

    public function deleteInvitation($course_id, $user_id)
    {
        $Course = Course::findorFail($course_id);
        if ($Course->isAdmin) {
            $Course->invitations()->detach($user_id);
            Notification::where('user_id', $user_id)->where('course_id', $course_id)->where('type', 'invitation')->delete();
            return response()->success(["message" => "invitation  deleted successfully"]);
        } else {
            return response()->error('You can not browse this Course', 102, 400);
        }
    }


    public function pin($course_id, $pin)
    {
        $Course = Course::findorFail($course_id);
        $Course->users()->updateExistingPivot(Auth::user()->id, ['pinned' => $pin]);
        return response()->success(["message" => $pin != 0 ? "Course pinned successfully" : "Course unpinned successfully"]);
    }
}

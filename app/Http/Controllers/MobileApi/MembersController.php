<?php

namespace App\Http\Controllers\MobileApi;

use App\Http\Controllers\Controller;
use App\Http\Requests\MobileApi\AddMembersRequest;
use App\Http\Requests\MobileApi\AddMemberRequest;
use App\Http\Requests\MobileApi\EditMembersRequest;
use App\Http\Resources\MobileApi\MemberResource;
use App\Models\Attendance;
use App\Models\Member;
use App\Models\Course;

class MembersController extends Controller
{

    public function getMembers($id){
        $Course =Course::findorFail($id);
        if($Course->isEditable){
            return response()->success(MemberResource::collection($Course->members)->resource);
        }
    }

    public function addMember(AddMemberRequest $request){
            $course_id = $request->course_id;
            $Course = Course::findorFail($course_id);
            $CourseMembers = $Course->members;

       if($Course->canAddMembers(1) && $Course->isEditable){
            $existname = $Course->members->where('name' , $request->name)->first();
            if(!$existname){
            $member= Member::create([
                'name' => $request->name,
                'note' => $request->note,
                'course_id' => $course_id
            ]);
            $CourseMembers->push($member);
            $Sessions = $Course->Sessions;
        foreach ($Sessions as $Session) {
            Attendance::create([
                'member_id' => $member->id,
                'course_id' => $course_id,
                'session_id' => $Session->id,
                'attendance'=> $Session->id==$request->session_id?1:0
            ]);
        }

        $CourseMembers = $CourseMembers->sortBy('name')->values()->all();;
        return response()->success(MemberResource::collection($CourseMembers)->resource);
    }
    else {
        return response()->error('name alredy exist', 101, 400);
    }
       }
       else if(!$Course->canAddMembers(1)){
        return response()->error('You exceeded the allowed limit for members count', 112, 400);
       }
       else {
        return response()->error('you can not add members to this Course', 102, 400);

       }
    }


    public function addMembers(AddMembersRequest $request){
        $course_id = $request->course_id;
        $Course = Course::findorFail($course_id);
        $CourseMembers = $Course->members;
        $members = $request->members;
        $membersCount =  count($members);

   if($Course->canAddMembers($membersCount) && $Course->isEditable){
    foreach ($members as $member) {
        $existname = $Course->members->where('name' , $member['name'])->first();
        if(!$existname){
        $member= Member::create([
            'name' => $member['name'],
            'note' => $member['note'],
            'course_id' => $course_id
        ]);
        $CourseMembers->push($member);
        $Sessions = $Course->Sessions;
    foreach ($Sessions as $Session) {
        Attendance::create([
            'member_id' => $member->id,
            'course_id' => $course_id,
            'session_id' => $Session->id,
            'attendance'=> $Session->id==$request->session_id?1:0
        ]);
    }

    }}
    $CourseMembers = $CourseMembers->sortBy('name')->values()->all();;
    return response()->success(MemberResource::collection($CourseMembers)->resource);
   }
   else if(!$Course->canAddMembers($membersCount)){
    return response()->error('You exceeded the allowed limit for members count', 112, 400);
   }
   else {
    return response()->error('you can not add members to this Course', 102, 400);

   }
}


       public function editMember($id , EditMembersRequest $request)
    {
        $member = Member::findorFail($id);
        $Course = $member->Course;
        if (!$Course->isEditable) {
            return response()->error('you can not edit this Course', 102, 400);
        }
        else{
            foreach ($request->only(['name', 'note']) as $key => $value) {
                $member->$key = $value;
            }
            $existname = $Course->members->where('name' , $member['name'])->where('id' , '<>' , $id)->first();
            if(!$existname){
            $member->save();
                return response()->success(new MemberResource($member));
            }
            else {
                return response()->error('name alredy exist', 101, 400);
            }
    }
}

public function deleteMember($id)
{
    $member = Member::findorFail($id);
    if (!$member->Course->isEditable) {
        return response()->error('you can not edit this Course', 102, 400);
    }
    else{
    $member->delete();
    return response()->success(["message" => "member deleted successfully"]);
}
}
}

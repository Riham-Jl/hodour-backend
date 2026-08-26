<?php

namespace App\Http\Controllers\MobileApi;

use App\Http\Controllers\Controller;
use App\Http\Requests\MobileApi\AddSessionRequest;
use App\Http\Requests\MobileApi\EditSessionRequest;
use App\Http\Resources\MobileApi\SessionResource;
use App\Models\Attendance;
use App\Models\Session;
use App\Models\Course;


class SessionsController extends Controller
{

    public function getSessions($id){
        $Course =Course::findorFail($id);
        if($Course->isEditable){
            return response()->success(SessionResource::collection($Course->Sessions)->resource);
        }
    }

    public function addSession(AddSessionRequest $request){
        $Course = Course::findorFail($request->course_id);
        if( $Course->isEditable ){
           $Session= Session::create([
                'session' => $request->session,
                'course_id' => $request->course_id,
                'note' => $request->note
            ]);
        $members = $Course->members;
        foreach ($members as $member) {
            Attendance::create([
                'member_id' => $member->id,
                'course_id' => $request->course_id,
                'session_id' => $Session->id
            ]);
        }
        
        return response()->success(new SessionResource($Session));
        }
        else {
            return response()->error('you can not edit this Course', 102, 400);
        }
       
       }

       public function editSession($id , EditSessionRequest $request)
    {
        $Session = Session::findorFail($id);
        if (!$Session->Course->isEditable) {
            return response()->error('you can not edit this Course', 102, 400);
        }
        else{
            foreach ($request->only(['session', 'note']) as $key => $value) {
                $Session->$key = $value;
            }
            $Session->save();
        
            return response()->success(new SessionResource($Session));
        }
}

public function deleteSession($id)
{
    $Session = Session::findorFail($id);
    if (!$Session->Course->isEditable) {
        return response()->error('you can not edit this Course', 102, 400);
    }
    else{
    $Session->delete();
    return response()->success(["message" => "Session deleted successfully"]);
}
}

}

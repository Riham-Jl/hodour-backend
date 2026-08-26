<?php

namespace App\Http\Controllers\MobileApi;

use App\Exports\SessionResultsExport;
use App\Exports\ResultsExport;
use App\Exports\MemberResultsExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\MobileApi\AddAttendanceRequest;
use App\Http\Resources\MobileApi\SessionAttendanceResource;
use App\Http\Resources\MobileApi\MemberAttendanceResource;
use App\Models\Attendance;
use App\Models\Course;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class AttendanceController extends Controller
{

    public function addAttendance(AddAttendanceRequest $request)
    {
        $course = Course::FindOrFail($request->course_id);
        if (!$course->isEditable) {
            return response()->error('You can not edit this Course', 102, 400);
        } else {
            foreach ($request->sessionAttendance as $sessionAttendance) {
                $Attendance = Attendance::where('id', $sessionAttendance['id'])->first();
                if ($Attendance) {
                    $Attendance->update([
                        'attendance' => $sessionAttendance['attendance'],
                        'note' => $sessionAttendance['note']
                    ]);
                }
            }
            return response()->success(["message" => "data added successfully"]);
        }
    }


    public function getSessionAttendance(Request $request)
    {
        $course = Course::FindOrFail($request->course_id);
        if (!$course->isEditable) {
            return response()->error('you can not browse this Course', 102, 400);
        } else {
            $results = Attendance::select('Attendances.id', 'Attendances.member_id', 'members.name as member_name', 'Attendances.attendance', 'Attendances.note')
                ->where('Attendances.course_id', $request->course_id)
                ->where('Attendances.session_id', $request->session_id)
                ->Join('members', 'members.id', '=', 'Attendances.member_id')
                ->orderBy('member_name')
                ->get();
            if ($request->excel) {
                $export = new SessionResultsExport(
                    SessionAttendanceResource::collection($results)->resource,
                    auth()->user()->language ?? 'ar'
                );
                return Excel::download($export, 'results.xlsx');
            } else {
                return response()->success($results);
            }
        }
    }


    public function getMemberAttendance(Request $request)
    {
        $course = Course::FindOrFail($request->course_id);
        if (!$course->isEditable) {
            return response()->error('you can not browse this Course', 102, 400);
        } else {
            if ($request->start_Session && $request->end_Session) {
                $session_ids = $course->getSessionRangeIds(
                    Carbon::parse($request->start_Session)->format('Y-m-d'),
                    Carbon::parse($request->end_Session)->format('Y-m-d')
                );
            } else {
                $session_ids = $course->getSessionRangeIds(null, null);
            }
            $results = Attendance::Attendancemember($request->course_id, $request->member_id, $session_ids)->get();
            if ($request->excel) {
                $export = new MemberResultsExport(
                    MemberAttendanceResource::collection($results)->resource,
                    auth()->user()->language ?? 'ar'
                );
                return Excel::download($export, 'results.xlsx');
            } else {
                return response()->success($results);
            }
        }
    }


    public function getAttendanceResult(Request $request)
    {

        $course = Course::FindOrFail($request->course_id);
        if (!$course->isEditable) {
            return response()->error('you can not browse this Course', 102, 400);
        } else {
            if ($request->start_Session && $request->end_Session) {
                $session_ids = $course->getSessionRangeIds(
                    Carbon::parse($request->start_Session)->format('Y-m-d'),
                    Carbon::parse($request->end_Session)->format('Y-m-d')
                );
            } else {
                $session_ids = $course->getSessionRangeIds(null, null);
            }


            $results = Attendance::Results($request->course_id, $session_ids)
                ->get();

            if ($request->excel) {
                $export = new ResultsExport($results, auth()->user()->language ?? 'ar');
                return Excel::download($export, 'results.xlsx');
            } else {
                return response()->success($results);
            }
        }
    }


    public function getRecurrentAbsences($course_id)
    {
        $course = Course::FindOrFail($course_id);
        if (!$course->isEditable) {
            return response()->error('you can not browse this Course', 102, 400);
        } else {
            $lastSessionsId = $course->getLastSessionsId;
            $absentMembers = array();
            foreach ($lastSessionsId as  $key => $last) {
                $results = Attendance::Results($course_id, $last)
                    ->get();

                $ab['key'] = $key;
                $ab['members'] =  $results->where('attendance', 0)->select('id', 'name')->values();;

                array_push($absentMembers, $ab);
            }

            return response()->success($absentMembers);
        }
    }
}

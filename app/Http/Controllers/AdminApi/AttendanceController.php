<?php

namespace App\Http\Controllers\AdminApi;

use App\Exports\SessionResultsExport;
use App\Exports\ResultsExport;
use App\Exports\MemberResultsExport;
use App\Http\Controllers\Controller;
use App\Http\Resources\AdminApi\SessionAttendanceResource;
use App\Http\Resources\AdminApi\MemberAttendanceResource;
use App\Models\Attendance;
use App\Models\Course;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AttendanceController extends Controller
{


    public function getSessionAttendance(Request $request)
    {

        $query = Attendance::select('Attendances.id', 'Attendances.member_id', 'members.name as member_name', 'Attendances.attendance', 'Attendances.note')
            ->where('Attendances.course_id', $request->course_id)
            ->Join('members', 'members.id', '=', 'Attendances.member_id');
        if (!empty($request->session_id)) {
            $query->where('Attendances.session_id', $request->session_id);
        }
        $results = $query->get();

        if ($request->excel) {
            $export = new SessionResultsExport(SessionAttendanceResource::collection($results)->resource);
            return Excel::download($export, 'results.xlsx');
        } else {
            return response()->success($results);
        }
    }


    public function getMemberAttendance(Request $request)
    {
        $Course = Course::FindOrFail($request->course_id);
        if (!$Course->isEditable) {
            return response()->error('you can not browse this Course', 102, 400);
        } else {
            $session_ids = $Course->getSessionRangeIds($request->start_Session, $request->end_Session);
            $results = Attendance::Attendancemember($request->course_id, $request->member_id, $session_ids)->get();
            if ($request->excel) {
                $export = new MemberResultsExport(MemberAttendanceResource::collection($results)->resource);
                return Excel::download($export, 'results.xlsx');
            } else {
                return response()->success($results);
            }
        }
    }
    public function getMembersAttendance(Request $request)
    {
        $Course = Course::FindOrFail($request->course_id);
        $session_ids = $Course->getSessionRangeIds($request->start_Session, $request->end_Session);
        $results = Attendance::Results($request->course_id, $session_ids)->get();
        if ($request->excel) {
            $export = new MemberResultsExport(MemberAttendanceResource::collection($results)->resource);
            return Excel::download($export, 'results.xlsx');
        } else {
            return response()->success($results);
        }
    }


    public function getAttendanceResult(Request $request)
    {

        $Course = Course::FindOrFail($request->course_id);
        $session_ids = $Course->getSessionRangeIds($request->start_Session, $request->end_Session);
        $results = Attendance::Results($request->course_id, $session_ids)
            ->get();

        if ($request->excel) {
            $export = new ResultsExport($results);
            return Excel::download($export, 'results.xlsx');
        } else {
            return response()->success($results);
        }
    }


    public function getRecurrentAbsences($course_id)
    {
        $Course = Course::FindOrFail($course_id);
        if (!$Course->isEditable) {
            return response()->error('you can not browse this Course', 102, 400);
        } else {
            $lastSessionsId = $Course->getLastSessionsId;
            foreach ($lastSessionsId as  $key => $last) {
                $results = Attendance::Results($course_id, $last)
                    ->get();
                $absentMembers[$key] = $results->select('member_id', 'name')->where('attendance', '=', 0);
            }
            return response()->success($absentMembers);
        }
    }
}

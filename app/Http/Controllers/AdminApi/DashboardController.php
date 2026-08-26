<?php

namespace App\Http\Controllers\AdminApi;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Course;
use App\Models\Session;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(){
        $results["users_count"] = User::count();
        $results["Courses_count"] = Course::count();
        $results["members_count"] = Member::count();
        $results["sessions_count"] = Session::count();
        return response()->success($results);
    }
}

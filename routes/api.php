<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MobileApi\AuthController as MobileAuthController;
use App\Http\Controllers\MobileApi\AttendanceController as MobileAttendanceController;
use App\Http\Controllers\MobileApi\SessionsController;
use App\Http\Controllers\MobileApi\GoogleLoginController;
use App\Http\Controllers\MobileApi\MediaController;
use App\Http\Controllers\MobileApi\MembersController;
use App\Http\Controllers\MobileApi\NamesController;
use App\Http\Controllers\MobileApi\NotificationController;
use App\Http\Controllers\MobileApi\CourseController as MobileCourseController;
use App\Http\Controllers\MobileApi\UserController as MobileUserController;

use App\Http\Controllers\AdminApi\AuthController as AdminAuthController;
use App\Http\Controllers\AdminApi\AttendanceController as AdminAttendanceController;
use App\Http\Controllers\AdminApi\CourseController as AdminCourseController;
use App\Http\Controllers\AdminApi\DashboardController;
use App\Http\Controllers\AdminApi\MobileApplicationController;
use App\Http\Controllers\AdminApi\UserController as AdminUserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| Mobile API
|--------------------------------------------------------------------------
*/

Route::post('auth/login', [MobileAuthController::class, 'login']);
Route::post('auth/signup', [MobileAuthController::class, 'signup']);
Route::post('auth/login/google', [GoogleLoginController::class, 'handleGoogleLogin']);

Route::middleware(['auth:sanctum' , 'validateApplicationVersion'])->group(function () {

    // ---------- Auth ----------
    Route::get('auth/logout', [MobileAuthController::class, 'logout']);
    Route::get('auth/delete', [MobileAuthController::class, 'deleteAccount']);

    // ---------- Courses ----------
    Route::controller(MobileCourseController::class)->group(function () {
        Route::get('courses/get_courses', 'getCourses');
        Route::get('courses/get_course/{course_id}', 'getCourse');
        Route::post('courses/create', 'create');
        Route::put('courses/edit/{course_id}', 'edit');
        Route::delete('courses/delete/{course_id}', 'delete');
        Route::get('courses/answer_invitation/{course_id}/{approve}', 'answerInvitation');
        Route::get('courses/drop_course/{course_id}', 'dropCourse');
        Route::post('courses/add_user', 'addUser');
        Route::get('courses/get_users/{course_id}', 'getUsers');
        Route::get('courses/delete_user/{course_id}/{user_id}', 'deleteUser');
        Route::get('courses/delete_invitation/{course_id}/{user_id}', 'deleteInvitation');
        Route::get('courses/pin/{course_id}/{pin}', 'pin');
    });

    // ---------- Members ----------
    Route::controller(MembersController::class)->group(function () {
        Route::get('members/get/{course_id}', 'getMembers');
        Route::post('members/add', 'addMember');
        Route::post('members/import', 'addMembers');
        Route::put('members/edit/{id}', 'editMember');
        Route::delete('members/delete/{id}', 'deleteMember');
    });

    // ---------- Sessions ----------
    Route::controller(SessionsController::class)->group(function () {
        Route::get('sessions/get/{id}', 'getSessions');
        Route::post('sessions/add', 'addSession');
        Route::put('sessions/edit/{id}', 'editSession');
        Route::delete('sessions/delete/{id}', 'deleteSession');
    });

    // ---------- Attendance ----------
    Route::controller(MobileAttendanceController::class)->group(function () {
        Route::post('attendance/add', 'addAttendance');
        Route::get('attendance/get_session_attendance', 'getSessionAttendance');
        Route::get('attendance/get_member_attendance', 'getMemberAttendance');
        Route::get('attendance/get_result', 'getAttendanceResult');
        Route::get('attendance/get_recurrent_absences/{course_id}', 'getRecurrentAbsences');
    });

    // ---------- User ----------
    Route::controller(MobileUserController::class)->group(function () {
        Route::get('user/profile', 'profile');
        Route::post('user/update', 'update');
        Route::get('user/get_invitations', 'getCoursesInvitations');
        Route::post('user/change_language', 'changeLanguage');
    });

    // ---------- Notifications ----------
    Route::controller(NotificationController::class)->group(function () {
        Route::get('notifications', 'myNotifications');
        Route::post('notifications/send', 'sendNotification');
        Route::get('notifications/read/{notification_id}', 'markAsRead');
    });
});

Route::get('media', [MediaController::class, 'getImage'])->name('getImage');


/*
|--------------------------------------------------------------------------
| Admin API
|--------------------------------------------------------------------------
| All admin routes start with /api/admin
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {

    // ---------- Auth ----------
    Route::post('login', [AdminAuthController::class, 'login']);

    Route::middleware(['auth:sanctum', 'allowAdminsOnly'])->group(function () {

        Route::get('logout', [AdminAuthController::class, 'logout']);

        // ---------- Dashboard ----------
        Route::get('dashboard', [DashboardController::class, 'index']);

        // ---------- Users ----------
        Route::apiResource('users', AdminUserController::class);
        Route::get('users/user_info/{id}', [AdminUserController::class, 'userInfo']);

        Route::controller(AdminUserController::class)->group(function () {
            Route::get('trashed_users', 'trashedIndex');
            Route::delete('users/bulk_delete/{ids}', 'bulkDestroy');
            Route::get('trashed_users/bulk_restore/{ids}', 'bulkRestore');
            Route::get('trashed_users/{id}', 'restore');
        });

        // ---------- Courses ----------
        Route::controller(AdminCourseController::class)->group(function () {
            Route::get('Courses', 'index');
            Route::get('Courses/get_users/{id}', 'getUsers');
            Route::get('Courses/get_members/{id}', 'getMembers');
            Route::get('Courses/get_Sessions/{id}', 'getSessions');
            Route::delete('Courses/{id}', 'destroy');
            Route::get('trashed_Courses', 'trashedIndex');
            Route::delete('Courses/bulk_delete/{ids}', 'bulkDestroy');
            Route::get('trashed_Courses/bulk_restore/{ids}', 'bulkRestore');
            Route::get('trashed_Courses/{id}', 'restore');
        });

        // ---------- Attendance ----------
        Route::controller(AdminAttendanceController::class)->group(function () {
            Route::get('Attendance/get_Session_Attendance', 'getSessionAttendance');
            Route::get('Attendance/get_members_Attendance', 'getMembersAttendance');
        });

        // ---------- Mobile Applications ----------
        Route::apiResource('mobile_applications', MobileApplicationController::class);
        Route::delete(
            'mobile_applications/bulk_delete/{ids}',
            [MobileApplicationController::class, 'bulkDestroy']
        );
    });
});
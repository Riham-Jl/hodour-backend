<?php

namespace App\Http\Controllers\AdminApi;

use App\Exports\UserExport;
use App\Http\Controllers\MainApiController;
use App\Http\Requests\AdminApi\AddUserRequest;
use App\Http\Requests\AdminApi\EditUserRequest;
use App\Http\Requests\AdminApi\IndexRequest;
use App\Http\Resources\AdminApi\UserExportResource;
use App\Http\Resources\AdminApi\UserResource;
use App\Http\Resources\AdminApi\UserCourseResource;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends MainApiController
{
    public function index(IndexRequest $request)
    {
        // الأدمن الحالي أولًا دائمًا
        $query = User::select()
            ->orderByRaw(
                'CASE WHEN users.id = ? THEN 0 ELSE 1 END ASC',
                [Auth::id()]
            );

        // يضيف البحث والفلترة والترتيب
        $query = $this->generateQueryFilters(
            $query,
            User::class,
            $request
        );

        if ($request->export) {
            $users = $query->get();

            $export = new UserExport(
                UserExportResource::collection($users)->resource,
                auth()->user()->language ?? 'ar'
            );

            return Excel::download($export, 'users.xlsx');
        }

        $users = $query->paginate($request->per_page);

        return response()->success(
            UserResource::collection($users)->resource
        );
    }
    // public function getUsers (){
    //     $users = User::NormalUser()->get();
    //     return response()->success($users);
    // }

    // public function getAdmins (){
    //     $users = User::Admin()->get();
    //     return response()->success($users);
    // }

    public function store(AddUserRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'admin' => $request->admin,
            'Courses_count' => $request->Courses_count,
            'members_count' => $request->members_count
        ]);
        return response()->success(new UserResource($user));
    }

    public function update(EditUserRequest $request, $id)
    {
        $user = User::findOrFail($id);

        foreach ($request->only(['admin', 'Courses_count', 'members_count']) as $key => $value) {
            $user->$key = $value;
        }

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return response()->success(new UserResource($user));
    }


    public function destroy($id)
    {
        if (Auth::user()->id != $id) {
            $user = User::withTrashed()->findOrFail($id); //->delete();
            if ($user->deleted_at != null) {
                $user->forceDelete();
                return response()->success(['message' => 'deleted successfully']);
            } else {
                $user->delete();
                return response()->success(['message' => 'deleted successfully']);
            }
        } else {
            return response()->error('you cant delete yourself', 103, 400);
        }
    }


    public function bulkDestroy($ids)
    {
        $ids = collect(explode(',', $ids));

        $users = User::withTrashed()->whereIn('id', $ids)->get();

        $users->each(function ($user) {
            if ($user->deleted_at != null) {
                $user->forceDelete();
            } else {
                $user->delete();
            }
        });

        return response()->success(['message' => 'deleted successfully']);
    }



    public function bulkRestore($ids)
    {
        $ids = collect(explode(',', $ids));

        $users = User::onlyTrashed()->whereIn('id', $ids)->get();

        $users->each(function ($user) {
            $user->restore();
        });

        return response()->success(['message' => 'restored  successfully']);
    }

    public function restore($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);

        $user->restore();
        return response()->success(['message' => 'restored  successfully']);
    }



    public function trashedIndex(IndexRequest $request)
    {
        $query = User::onlyTrashed()->select();

        $query = $this->generateQueryFilters($query, User::class, $request);


        if ($request->export) {
            $users = $query->get();
            $export = new UserExport(
                UserExportResource::collection($users)->resource,
                auth()->user()->language ?? 'ar'
            );
            return Excel::download($export, 'users.xlsx');
        } else {
            $users = $query->paginate($request->per_page);
            return response()->success(UserResource::collection($users)->resource);
        }
    }

    public function show($id)
    {
        $user = User::findorFail($id);
        $Courses = $user->Courses;

        return response()->success(UserCourseResource::collection($Courses)->resource);
    }
    public function userInfo($id)
    {
        $user = User::findorFail($id);
        return response()->success(new UserResource($user));
    }
}

<?php

namespace App\Http\Controllers\AdminApi;

use App\Exports\CourseExport;
use App\Http\Controllers\MainApiController;
use App\Http\Requests\AdminApi\IndexRequest;
use App\Http\Resources\AdminApi\CourseExportResource;
use App\Http\Resources\AdminApi\CourseResource;
use App\Http\Resources\AdminApi\CourseUserResource;
use App\Models\Course;
use Maatwebsite\Excel\Facades\Excel;

class CourseController extends MainApiController
{
    public function index(IndexRequest $request)
    {

        $query = Course::select();

        // filters
        $query = $this->generateQueryFilters($query, Course::class, $request);
        if ($request->export) {
            $Courses = $query->get();
            $export = new CourseExport(
                CourseExportResource::collection($Courses)->resource,
                auth()->user()->language ?? 'ar'
            );
            return Excel::download($export, 'Courses.xlsx');
        } else {
            $Courses = $query->paginate($request->per_page);
            return response()->success(CourseResource::collection($Courses)->resource);
        }
    }

    public function getUsers($id)
    {
        $Course = Course::findorFail($id);
        $users = $Course->users;
        return response()->success(CourseUserResource::collection($users)->resource);
    }

    public function getMembers($id)
    {
        $Course = Course::findorFail($id);
        return response()->success($Course->members);
    }

    public function getSessions($id)
    {
        $Course = Course::findorFail($id);
        return response()->success($Course->Sessions);
    }

    public function destroy($id)
    {

        $Course = Course::withTrashed()->findOrFail($id); //->delete();
        if ($Course->deleted_at != null) {
            $Course->forceDelete();
            return response()->success(['message' => 'deleted successfully']);
        } else {
            $Course->delete();
            return response()->success(['message' => 'deleted successfully']);
        }
    }




    public function bulkDestroy($ids)
    {
        $ids = collect(explode(',', $ids));

        $Courses = Course::withTrashed()->whereIn('id', $ids)->get();

        $Courses->each(function ($Course) {
            if ($Course->deleted_at != null) {
                $Course->forceDelete();
            } else {
                $Course->delete();
            }
        });

        return response()->success(['message' => 'deleted successfully']);
    }



    public function bulkRestore($ids)
    {
        $ids = collect(explode(',', $ids));

        $Courses = Course::onlyTrashed()->whereIn('id', $ids)->get();

        $Courses->each(function ($Course) {
            $Course->restore();
        });

        return response()->success(['message' => 'restored  successfully']);
    }

    public function restore($id)
    {
        $Course = Course::onlyTrashed()->findOrFail($id);

        $Course->restore();
        return response()->success(['message' => 'restored  successfully']);
    }



    public function trashedIndex(IndexRequest $request)
    {
        $query = Course::onlyTrashed()->select();

        $query = $this->generateQueryFilters($query, Course::class, $request);


        if ($request->export) {
            $Courses = $query->get();
            $export = new CourseExport(
                CourseExportResource::collection($Courses)->resource,
                auth()->user()->language ?? 'ar'
            );
            return Excel::download($export, 'Courses.xlsx');
        } else {
            $Courses = $query->paginate($request->per_page);
            return response()->success(CourseResource::collection($Courses)->resource);
        }
    }
}

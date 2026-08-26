<?php

namespace App\Http\Controllers\AdminApi;

use App\Http\Controllers\MainApiController;
use App\Http\Requests\AdminApi\IndexRequest;
use App\Http\Requests\AdminApi\StoreMobileApplicationRequest;
use App\Http\Requests\AdminApi\UpdateMobileApplicationRequest;
use App\Models\MobileApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class MobileApplicationController extends MainApiController
{



    public function index(IndexRequest $request)
    {
        $query = MobileApplication::select();

        // filters
        $query = $this->generateQueryFilters($query, MobileApplication::class, $request);


        if ($request->export) {
            $mobileApplications = $query->get();
            $mobileApplications = $mobileApplications->map(function ($mobileApplication) {
                return [
                    __('platform') => $mobileApplication->platform,
                    __('version') => $mobileApplication->version,
                    __('status') => __($mobileApplication->status)
                ];
            });
            return response()->excel($mobileApplications, 'mobileApplications.xlsx');
        } else {
            $mobileApplications = $query->paginate($request->per_page);
            return response()->success( $mobileApplications);
        }
    }



    public function store(StoreMobileApplicationRequest $request)
    {
        $mobileApplication = MobileApplication::create($request->only(['platform', 'version', 'status']));
        $this->updateCache();
        return response()->success(['mobileApplication' => $mobileApplication]);
    }



    public function show($id)
    {
        $mobileApplication = MobileApplication::findOrFail($id);
        $this->updateCache();
        return response()->success(['mobileApplication' => $mobileApplication]);
    }



    public function update(UpdateMobileApplicationRequest $request, $id)
    {
        $mobileApplication = MobileApplication::findOrFail($id);
        foreach ($request->only(['platform', 'version', 'status']) as $key => $value) {
            $mobileApplication->$key = $value;
        }
        $mobileApplication->save();
        $this->updateCache();
        return response()->success(['mobileApplication' =>$mobileApplication]);
    }


    public function destroy(Request $request, $id)
    {
        $mobileApplication = MobileApplication::findOrFail($id);
        $mobileApplication->forceDelete();
        $this->updateCache();
        return response()->success(['message' => 'deleted successfully']);
    }

    public function bulkDestroy(Request $request, $ids)
    {
        $ids = collect(explode(',', $ids));
        $mobileApplications = MobileApplication::whereIn('id', $ids)->get();

        $mobileApplications->each(function ($a) {
            $a->forceDelete();
        });
        $this->updateCache();
        return response()->success(['message' => 'deleted successfully']);
    }


    private function updateCache()
    {
        Cache::forever('mobile_apps_supported_ios', MobileApplication::where('status', 'supported')->where('platform', 'ios')->pluck('version')->toArray());
        Cache::forever('mobile_apps_optional-update_ios', MobileApplication::where('status', 'optional-update')->where('platform', 'ios')->pluck('version')->toArray());
        Cache::forever('mobile_apps_forced-update_ios', MobileApplication::where('status', 'forced-update')->where('platform', 'ios')->pluck('version')->toArray());

        Cache::forever('mobile_apps_supported_android', MobileApplication::where('status', 'supported')->where('platform', 'android')->pluck('version')->toArray());
        Cache::forever('mobile_apps_optional-update_android', MobileApplication::where('status', 'optional-update')->where('platform', 'android')->pluck('version')->toArray());
        Cache::forever('mobile_apps_forced-update_android', MobileApplication::where('status', 'forced-update')->where('platform', 'android')->pluck('version')->toArray());
    }
}

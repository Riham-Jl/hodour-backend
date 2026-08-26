<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ValidateApplicationVersion
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
{
    if ($request->route()->getName() == 'getMediaMobile' || $request->route()->getName() == 'getImage') {
        return $next($request);
    }

    $version = $request->header('App-Version');
    $platform = $request->header('App-Platform');

    if (!$version || !$platform) {
        $response = $next($request);
        $response->headers->set('App-Version', 'missing');
        return $response;
    }

    if (in_array($version, Cache::get('mobile_apps_supported_' . $platform, []))) {
        $response = $next($request);
        $response->headers->set('App-Version', 'supported');
        return $response;
    }

    if (in_array($version, Cache::get('mobile_apps_optional-update_' . $platform, []))) {
        $response = $next($request);
        $response->headers->set('App-Version', 'optional-update');
        return $response;
    }

    if (in_array($version, Cache::get('mobile_apps_forced-update_' . $platform, []))) {
        return response()->error('The application version is not supported', 106, 400);
    }

    return response()->error('The application version is not registered', 107, 400);
}
}

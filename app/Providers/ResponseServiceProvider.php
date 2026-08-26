<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Response;

class ResponseServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        Response::macro('success', function ($data) {
            return Response::json([
                'status' => 'Success',
                'error' => null,
                'data' => $data
            ], 200);
        });
        Response::macro('error', function ($errorMessage, $errorCode, $responseCode, $errorData = null) {
            return response()->json([
                'status' => 'Failed',
                'error' => [
                    'code' => $errorCode,
                    'message' => $errorMessage,
                    'data' => $errorData,
                ],
                'data' => null
            ], $responseCode);
        });

        Response::macro('excel', function ($data, $fileName = 'data.xlsx') {
            $fileName = str_contains($fileName, '.xlsx') ? $fileName : $fileName . '.xlsx';
            return $data->downloadExcel($fileName, null, true);
        });
    }
}

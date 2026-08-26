<?php

namespace App\Http\Controllers\MobileApi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function getImage(Request $request)
    {
        return Storage::disk('local')->download('uploads/'.$request->file);
    }
}

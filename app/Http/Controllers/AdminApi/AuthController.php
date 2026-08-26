<?php

namespace App\Http\Controllers\AdminApi;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\MobileApi\LoginRequest;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{

    public function login(LoginRequest $request)
    {
        Log::info("Login................");
            if (auth()->attempt(['email' => $request->email , 'password'=>$request->password])) {
                $user = Auth::user();
                if($user->admin==true){
                $user->tokens()->where('name', 'web user token')->delete();
                $tokenResult = $user->createToken('web user token');
                $token = $tokenResult->plainTextToken;
                $userData['id'] = $user->id;
                $userData['name'] = $user->name;
                $userData['accessToken'] = $token;
                $userData['type'] = $user->admin? "admin":"normal_user";
                return response()->success($userData);}
                else {
                    return response()->error('You are not allowed to access dashboard', 102, 402);
                }
            }
            
        else {
            return response()->error('credentials are incorrect', 100, 401);
        } 
    }


    public function logout(Request $request)
    {
        $user = $request->user();
        $user->tokens()->where('name', 'web user token')->delete();
        return response()->success(['message' => 'logged out successfully']);

    }
  
}

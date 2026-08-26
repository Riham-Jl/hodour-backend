<?php

namespace App\Http\Controllers\MobileApi;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\MobileApi\LoginRequest;
use App\Http\Requests\MobileApi\SignupRequest;
use App\Http\Resources\MobileApi\UserResource;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{


    public function signup(SignupRequest $request)
    {
        if($request->fcm_token){
            User::where("fcmtoken", "=", $request->fcm_token)->update(["fcmtoken" => null]);
        }
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'fcmtoken' =>$request->fcm_token,
            'language' => $request->language ?? 'ar',
        ]);
        if($user){
        $user = User::findorFail($user->id);
        $user['access_token']=$user->createToken('mobile user token')->plainTextToken;
        return response()->success(new UserResource($user));
        }
    }

    public function login(LoginRequest $request)
    {
            if (auth()->attempt(['email' => $request->email , 'password'=>$request->password])) {
                $user = Auth::user();
                $user->tokens()->where('name', 'mobile user token')->delete();
                $tokenResult = $user->createToken('mobile user token');
                $token = $tokenResult->plainTextToken;

                if($request->fcm_token){
                    User::where("id", "!=", $user->id)->where("fcmtoken", "=", $request->fcm_token)->update(["fcmtoken" => null]);
                    $user['fcmtoken']= $request->fcm_token;
                    $user->save();
                }
                $user['access_token'] = $token;
                
                return response()->success(new UserResource($user));
            }
        else {
            return response()->error('credentials are incorrect', 100, 401);
        }
    }

  

    public function logout(Request $request)
    {
        $user = $request->user();
        $user->fcmtoken = null;
        $user->save();
        $user->tokens()->where('name', 'mobile user token')->delete();
        return response()->success(['message' => 'logged out successfully']);

    }

    public function deleteAccount(Request $request)
    {
        $user = $request->user();
        $user->forceDelete();
        return response()->success(['message' => 'deleted successfully']);

}

}
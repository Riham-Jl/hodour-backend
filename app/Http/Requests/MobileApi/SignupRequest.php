<?php

namespace App\Http\Requests\MobileApi;

use App\Http\Requests\MainApiRequest;

class SignupRequest extends MainApiRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' =>[ 'required' , 'string' , 'between:2,50'],
            'email' => ['required' , 'string' , 'email' , 'max:100' , 'unique:users'],
            'password' => ['required'  , 'min:6'],
            'language' => 'nullable|in:ar,en',
        ];
    }
}

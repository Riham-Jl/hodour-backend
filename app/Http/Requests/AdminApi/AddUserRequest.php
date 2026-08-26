<?php

namespace App\Http\Requests\AdminApi;

use App\Http\Requests\MainApiRequest;

class AddUserRequest extends MainApiRequest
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
            'name' =>[ 'required' , 'string' , 'between:2,100'],
            'email' => ['required' , 'string' , 'email' , 'max:100' , 'unique:users'],
            'password' => ['required' , 'min:6'],
            'admin' => ['required' ,'boolean'],
            'Courses_count' => ['required' ,'integer'],
            'members_count' => ['required' ,'integer']
        ];
    }
}

<?php

namespace App\Http\Requests\MobileApi;

use App\Http\Requests\MainApiRequest;

class EditUserRequest extends MainApiRequest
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
            'old_password' => ['exclude_without:new_password', 'current_password'],
            'new_password' => ['min:6'],
            'name' =>[  'string' , 'between:2,50'],
            'image' => ['image', 'max:2048'],
        ];
    }
}

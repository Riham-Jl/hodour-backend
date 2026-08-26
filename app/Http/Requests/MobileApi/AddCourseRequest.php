<?php

namespace App\Http\Requests\MobileApi;

use App\Http\Requests\MainApiRequest;

class AddCourseRequest extends MainApiRequest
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
            'name' => ['required' , 'string' , 'between:2,15'],
            'description' => ['string' ,'between:0,25' ,'nullable' ],
            'image' => ['image', 'max:2048'],
        ];
    }
}

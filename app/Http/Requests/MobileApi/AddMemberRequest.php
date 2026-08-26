<?php

namespace App\Http\Requests\MobileApi;

use App\Http\Requests\MainApiRequest;

class AddMemberRequest extends MainApiRequest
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
            'course_id' => ['required' , 'integer'],
            'name' => ['string' , 'max:30'],
            'note' =>['string' , 'max:30' , 'nullable'],
            'session_id' => ['integer' , 'nullable']
        ];
    }
}

<?php

namespace App\Http\Requests\MobileApi;

use App\Http\Requests\MainApiRequest;

class AddAttendanceRequest extends MainApiRequest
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
            'course_id' =>['required', 'integer'],
            'sessionAttendance' => ['required', 'array'],
            'sessionAttendance.*.id' => ['required' , 'integer'],
            'sessionAttendance.*.attendance' => ['required' , 'boolean'],
            'sessionAttendance.*.note' => [ 'string', 'max:30' , 'nullable'],
            
        ];
    }
}

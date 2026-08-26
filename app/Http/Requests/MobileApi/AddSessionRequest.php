<?php

namespace App\Http\Requests\MobileApi;

use App\Http\Requests\MainApiRequest;
use Illuminate\Validation\Rule;

class AddSessionRequest extends MainApiRequest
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
            'session' => ['required' , 'date' , Rule::unique('Sessions')
            ->where('course_id', $this->course_id)
       ],
            'note' => ['string' , 'max:25' , 'nullable']
        ];
    }
}

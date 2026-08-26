<?php

namespace App\Http\Requests\MobileApi;

use App\Http\Requests\MainApiRequest;
use App\Models\Member;
use Illuminate\Validation\Rule;

class EditMembersRequest extends MainApiRequest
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
            'name' => ['string' , 'max:30'],
            'note' =>['string' , 'max:30' , 'nullable']
        ];
    }
}

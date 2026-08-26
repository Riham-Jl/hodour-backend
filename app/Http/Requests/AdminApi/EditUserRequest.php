<?php

namespace App\Http\Requests\AdminApi;

use App\Http\Requests\MainApiRequest;
use App\Models\User;
use Illuminate\Validation\Rule;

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
        $id = User::findOrFail($this->route('user'))->id;

        return [
            'name' =>[  'string' , 'between:2,100'],
            'email' => ['string' , 'email' , 'max:100' ,  Rule::unique(User::class)->ignore($id)],
            'password' => [ 'min:6'],
            'admin' => ['boolean'],
            'Courses_count' => ['integer'],
            'members_count' => ['integer']
        ];
    }
}

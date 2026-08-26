<?php

namespace App\Http\Requests\MobileApi;

use App\Http\Requests\MainApiRequest;

class GoogleLoginRequest extends MainApiRequest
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
        'id_token'  => ['required', 'string'],
        'platform'  => ['required', 'in:android,ios'],
        'fcm_token' => ['nullable', 'string'],
        'language' => 'nullable|in:ar,en',
        
        ];
    }
}

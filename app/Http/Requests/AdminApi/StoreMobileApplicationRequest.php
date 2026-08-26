<?php

namespace App\Http\Requests\AdminApi;

use App\Http\Requests\MainApiRequest;
use Illuminate\Validation\Rule;


class StoreMobileApplicationRequest extends MainApiRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'platform' => ['required', 'in:android,ios'],
            'version' => ['required', Rule::unique('mobile_applications')->where(fn ($query) => $query->where('platform', $this->platform))],
            'status' => ['required', 'in:supported,optional-update,forced-update'],
        ];
    }
}

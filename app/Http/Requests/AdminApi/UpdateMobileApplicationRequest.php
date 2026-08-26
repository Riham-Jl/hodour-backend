<?php

namespace App\Http\Requests\AdminApi;

use App\Http\Requests\MainApiRequest;
use App\Models\MobileApplication;
use Illuminate\Validation\Rule;


class UpdateMobileApplicationRequest extends MainApiRequest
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
        $id = MobileApplication::findOrFail($this->route('mobile_application'))->id;

        return [
            'platform' => ['sometimes', 'required', 'in:android,ios'],
            'version' => ['sometimes', 'required', Rule::unique('mobile_applications')->ignore($id)->where(fn ($query) => $query->where('platform', $this->platform))],
            'status' => ['sometimes', 'required', 'in:supported,optional-update,forced-update'],
        ];
    }
}

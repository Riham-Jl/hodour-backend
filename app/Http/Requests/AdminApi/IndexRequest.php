<?php

namespace App\Http\Requests\AdminApi;

use App\Http\Requests\MainApiRequest;
use Illuminate\Validation\Rule;

class IndexRequest extends MainApiRequest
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
            'order' => Rule::in(['asc', 'desc']),
        ];
    }

    protected function prepareForValidation()
    {
        $this->mergeIfMissing(['search_query' => false]);
        $this->mergeIfMissing(['per_page' => 25]);
        $this->mergeIfMissing(['order_by' => 'id']);
        $this->mergeIfMissing(['order' => 'desc']);
        $this->mergeIfMissing(['export' => false]);
        $this->mergeIfMissing(['filters' => []]);
        if ($this->export == 'true') {
            $this->merge(['export' => true]);
        }
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class ShowAllRequest extends FormRequest
{
    protected function prepareForValidation():void
    {
       $this->merge([
            'sort_by' => $this->input('sort_by', 'created_at'),
            'order' => $this->input('order', 'desc'),
            'limit' => $this->input('limit', 10),
            'offset' => $this->input('offset', 0),
        ]);
    }
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules()
    {
        return [
            'sort_by' => 'nullable|string',
            'order' => 'nullable|in:asc,desc',
            'limit' => 'nullable|integer|min:1|max:100',
            'offset' => 'nullable|integer|min:0',
            'startdate' => 'nullable|date_format:Y-m-d',
            'enddate' => 'nullable|date_format:Y-m-d',
        ];
    }

    public function messages()
    {
        return [
            'sort_by.string' => 'The sort_by must be a string.',
            'order.in' => 'The order must be either "asc" or "desc".',
            'limit.integer' => 'The limit must be an integer.',
            'limit.min' => 'The limit cannot be less than 1.',
            'limit.max' => 'The limit cannot exceed 100.',
            'offset.integer' => 'The offset must be an integer.',
            'offset.min' => 'The offset cannot be negative.',
            'startdate.date_format' => 'The startdate has incorrect format. Use Y-m-d format.',
            'enddate.date_format' => 'The enddate has incorrect format. Use Y-m-d format.',
        ];
    }
}

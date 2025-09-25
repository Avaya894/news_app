<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateNewsRequest extends FormRequest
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
        if ($this->routeIs('news.updatePublishstatus')) {
            return [
                'status' => 'nullable',
            ];
        }

        return [
            'title' => [
                'required',
                'string',
                'max:5000',
                Rule::unique('news', 'title')->ignore($this->route('news'), 'news_id')
            ],
            'description' => 'required|string|max:5000',
            'publish' => 'required|string|max:255'
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'The title field is required.',
            'title.unique' => 'The title has already been taken.',
            'description.required' => 'The description field is required.',
            'description.max' => 'The description may not be greater than 255 characters.',
        ];
    }
}

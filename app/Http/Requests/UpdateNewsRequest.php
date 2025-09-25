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
        if ($this->routeIs('news.updatePublishStatus')) {
            return [
                'Status' => 'nullable',
            ];
        }

        return [
            'Title' => [
                'required',
                'string',
                'max:5000',
                Rule::unique('news', 'Title')->ignore($this->route('news'), 'NewsUUID')
            ],
            'Description' => 'required|string|max:5000',
            'Publish' => 'required|string|max:255'
        ];
    }

    public function messages()
    {
        return [
            'Title.required' => 'The title field is required.',
            'Title.unique' => 'The title has already been taken.',
            'Description.required' => 'The description field is required.',
            'Description.max' => 'The description may not be greater than 255 characters.',
        ];
    }
}

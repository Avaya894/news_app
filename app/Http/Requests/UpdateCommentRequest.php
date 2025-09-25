<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCommentRequest extends FormRequest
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
            'news_id' => [
                'required',
                'string',
                Rule::exists('news', 'news_id')
            ],
            'description' => [
                'required',
                'string',
                'max:255'
            ]
        ];
    }

    public function messages() {
        return [
            'news_id.required' => 'The news_id field is required',
            'description.required' => 'The description field is required.',
        ];
    }
}

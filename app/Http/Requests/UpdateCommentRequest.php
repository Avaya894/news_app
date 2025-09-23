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
            // 'NewsUUID' => 'required|exists:news,NewsUUID',
            'NewsUUID' => [
                'required',
                'string',
                Rule::exists('news', 'NewsUUID')
            ],
            'Description' => [
                'required',
                'string',
                'max:255'
            ]
        ];
    }

    public function messages() {
        return [
            'NewsUUID.required' => 'The NewsUUID field is required',
            'Description.required' => 'The description field is required.',
        ];
    }
}

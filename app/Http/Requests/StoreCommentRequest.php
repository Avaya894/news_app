<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCommentRequest extends FormRequest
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

    // Validates if POST Request contains (news_id, username, description)
    public function rules(): array
    {
        return [
            'news_id' => 'required|exists:news,news_id',
            'description' => [
                'required',
                'string',
                'max:5000'
            ]
        ];
    }

    public function messages()
    {
        return [
            'description.required' => 'The description field is required.',
            'description.max' => 'The description may not be greater than 255 characters.',
        ];
    }
}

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

    // Validates if POST Request contains (NewsUUID, UserName, Description)
    public function rules(): array
    {
        return [
            'NewsUUID' => 'required|exists:news,NewsUUID',
            'UserName' => 'required|string|exists:users,UserName',
            'Description' => [
                'required',
                'string',
                'max:5000'
            ]
        ];
    }

    public function messages()
    {
        return [
            'UserName.exists' => "The username doesn't exists",
            'Description.required' => 'The description field is required.',
            'Description.max' => 'The description may not be greater than 255 characters.',
        ];
    }
}

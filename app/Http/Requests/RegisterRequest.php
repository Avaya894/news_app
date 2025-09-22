<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'UserName' => 'required|string|max:255|unique:users,UserName',
            'Password' => 'required|string|max:255'
        ];
    }

    public function messages()
    {
        return [
            'UserName.unique' => 'The username has already been taken'
        ];
    }



}

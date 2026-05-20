<?php

namespace App\Http\Requests\Store\User;

use Illuminate\Foundation\Http\FormRequest;

class StoreAuthUserRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email:rfc,dns', 'exists:users,email'],
            'password' => ['required', 'string'],
        ];
    }
}

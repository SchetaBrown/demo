<?php

namespace App\Http\Requests\Store\Application;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserApplicationRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'date' => ['required', 'date'],
            'payment_method_id' => ['required', 'exists:payment_methods,id'],
        ];
    }
}

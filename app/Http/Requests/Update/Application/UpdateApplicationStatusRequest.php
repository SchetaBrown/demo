<?php

namespace App\Http\Requests\Update\Application;

use Illuminate\Foundation\Http\FormRequest;

class UpdateApplicationStatusRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'status' => ['required', 'in:pending,processing,completed,rejected']
        ];
    }
}

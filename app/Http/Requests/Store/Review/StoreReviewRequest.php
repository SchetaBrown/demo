<?php

namespace App\Http\Requests\Store\Review;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'text' => ['min:10', 'max:200']
        ];
    }
}

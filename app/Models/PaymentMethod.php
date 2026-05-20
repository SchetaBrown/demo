<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name'])]
class PaymentMethod extends Model
{
    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}

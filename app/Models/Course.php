<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'slug', 'description', 'price', 'duration', 'start_date'])]
class Course extends Model
{
    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}

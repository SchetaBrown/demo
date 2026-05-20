<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['date', 'reject_message', 'status', 'user_id', 'course_id', 'payment_method_id'])]
class Application extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    protected function date(): Attribute
    {
        return Attribute::make(
            get: function ($value) {
                $carbon = new Carbon($value);

                return $carbon->format('d.m.Y');
            }
        );
    }

    public static function getStatuses()
    {
        return [
            'pending' => 'На рассмотрении',
            'processing' => 'В процессе',
            'completed' => 'Завершен',
            'rejected' => 'Отклонен',
        ];
    }
}

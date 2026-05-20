<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    public function run(): void
    {
        $methods = [
            'карта',
            'наличные',
        ];

        foreach ($methods as $method) {
            PaymentMethod::create([
                'name' => $method
            ]);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\PaymentMethod;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paymentMethods = [
            [
                'name' => 'Cash',
                'code' => 'CASH',
                'description' => 'Cash payment',
                'is_active' => true,
                'sort_order' => 1
            ],
            [
                'name' => 'Credit Card',
                'code' => 'CREDIT_CARD',
                'description' => 'Credit card payment',
                'is_active' => true,
                'sort_order' => 2
            ],
            [
                'name' => 'Debit Card',
                'code' => 'DEBIT_CARD',
                'description' => 'Debit card payment',
                'is_active' => true,
                'sort_order' => 3
            ],
            [
                'name' => 'Mobile Payment',
                'code' => 'MOBILE_PAY',
                'description' => 'Mobile payment (Apple Pay, Google Pay, etc.)',
                'is_active' => true,
                'sort_order' => 4
            ],
            [
                'name' => 'Gift Card',
                'code' => 'GIFT_CARD',
                'description' => 'Gift card payment',
                'is_active' => true,
                'sort_order' => 5
            ]
        ];

        foreach ($paymentMethods as $method) {
            PaymentMethod::create($method);
        }

        $this->command->info('Payment methods seeded successfully!');
    }
}

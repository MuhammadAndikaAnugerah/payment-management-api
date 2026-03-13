<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PaymentMethod::create([
            'name' => 'Credit Card',
            'image' => 'credit-card.png',
        ]);

        PaymentMethod::create([
            'name' => 'Debit Card',
            'image' => 'debit-card.png',
        ]);

        PaymentMethod::create([
            'name' => 'Bank Transfer',
            'image' => 'bank-transfer.png',
        ]);

        PaymentMethod::create([
            'name' => 'E-Wallet',
            'image' => 'ewallet.png',
        ]);

        PaymentMethod::create([
            'name' => 'Cash',
            'image' => 'cash.png',
        ]);
    }
}

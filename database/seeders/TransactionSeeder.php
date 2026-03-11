<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Payment;
use App\Models\CustomerNote;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {

        $transaction = Transaction::create([
            'user_id' => 1,
            'customer_name' => 'Meja 1',
            'total_price' => 20000,
            'payment_method' => 'cash',
            'status' => 'paid'
        ]);

        TransactionDetail::create([
            'transaction_id' => $transaction->id,
            'product_id' => 3,
            'quantity' => 2,
            'price' => 5000,
            'subtotal' => 10000
        ]);

        TransactionDetail::create([
            'transaction_id' => $transaction->id,
            'product_id' => 5,
            'quantity' => 1,
            'price' => 10000,
            'subtotal' => 10000
        ]);

        CustomerNote::create([
            'transaction_id' => $transaction->id,
            'note' => 'Es teh jangan terlalu manis'
        ]);

        Payment::create([
            'transaction_id' => $transaction->id,
            'payment_method' => 'cash',
            'amount_paid' => 50000,
            'change_amount' => 30000,
            'paid_at' => now()
        ]);
    }
}

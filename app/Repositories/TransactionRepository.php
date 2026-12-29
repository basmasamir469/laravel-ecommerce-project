<?php

namespace App\Repositories;

use App\Models\Transaction;

class TransactionRepository
{
    public function create(array $data)
    {
        $transaction = new Transaction();
        foreach ($data as $attribute => $value) {
            $transaction->{$attribute} = $value;
        }
        $transaction->save();

        return $transaction;
    }
}

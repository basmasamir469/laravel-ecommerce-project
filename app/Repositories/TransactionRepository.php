<?php

namespace App\Repositories;

use App\Models\Transaction;

class TransactionRepository
{
    public function create(array $data)
    {
        $transaction = new Transaction();
        $transaction->TXNID = $data['TXNID'];
        $transaction->Oder_No = $data['Oder_No'];
        $transaction->email = $data['email'];
        $transaction->amount = $data['amount'];
        $transaction->status = $data['status'];
        $transaction->save();

        return $transaction;
    }
}

<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TransactionCreated extends Mailable
{
    use Queueable, SerializesModels;

    public $transaction;
    public $customer;

    public function __construct($transaction, $customer)
    {
        $this->transaction = $transaction;
        $this->customer = $customer;
    }

    public function build()
    {
        return $this->subject('Your transaction details')
                    ->view('emails.transaction_created')
                    ->with([
                        'transaction' => $this->transaction,
                        'customer' => $this->customer,
                    ]);
    }
}
<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Account;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\TransactionCreated;

class ManagementController extends Controller
{
    public function soaGeneration()
    {
        $accounts = $this->getAccountsForSOA();

        return view('soa.index',[
            'accounts' => $accounts
        ]);
    }

    /**
     * Generate receipts for accounts (queues a receipt email for each account's latest transaction)
     */
    public function generateAllSOAs()
    {
        $accounts = $this->getAccountsForSOA();

        foreach ($accounts as $account) {
            Log::info("Preparing receipt for Account ID: {$account->id}, Account Number: {$account->account_number}");

            // get the latest transaction for the account
            $transaction = $account->transactions()->latest()->first();

            if (! $transaction) {
                Log::info("No transactions found for Account ID: {$account->id}, skipping.");
                continue;
            }

            $customer = $account->customer;
            if (! $customer || empty($customer->email) || ! filter_var($customer->email, FILTER_VALIDATE_EMAIL)) {
                Log::warning("Invalid or missing customer email for Account ID: {$account->id}");
                continue;
            }

            try {
                // queue the receipt email using your TransactionCreated mailable
                Mail::to($customer->email)->queue(new TransactionCreated($transaction, $customer));
                Log::info("Queued receipt email for Account ID: {$account->id}, Transaction ID: {$transaction->id}");
            } catch (\Throwable $e) {
                Log::error('Failed to queue receipt email', [
                    'account_id' => $account->id,
                    'transaction_id' => $transaction->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return redirect()->route('soa.index')->with('status', 'All receipts have been queued (check logs for details).');
    }

    private function getAccountsForSOA()
    {
        // return Account::whereDay('start_date', 23)->get();
        return Account::whereDay('start_date', \Carbon\Carbon::now()->addDays(10)->day)->get();
    }
}
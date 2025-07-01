<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Stripe\Stripe;

class StripeClientRemainingBalanceReset extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stripe:reset-balance {customer_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset the balance of the stripe client';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            $customerId = $this->argument('customer_id');
            if(!$customerId){
                $this->error('Customer ID is required to reset balance.');
                return;
            }
            Stripe::setApiKey(env('STRIPE_SECRET'));
            $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
            $customer = \Stripe\Customer::retrieve($customerId);
            if(!$customer){
                $this->error('Customer not found. Please check the customer ID.');
                return;
            }
            $balance = abs($customer->balance);
            if($balance > 0){
                $stripe->customers->update($customerId, [
                    'balance' => 0
                ]);
                $this->info('Balance reset successfully');
                $this->info($customer->balance);
            }else{
                $this->info('Balance is already 0');
            }
        } catch (\Exception $e) {
            $this->error($e->getMessage());
        }
    }
}

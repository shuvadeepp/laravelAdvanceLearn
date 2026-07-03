<?php

namespace App\Services;

class StripePaymentService implements PaymentService
{
    /**
     * Create a new class instance.
     */
    public function pay(int $amount)
    {
        return "Paid $amount using Stripe."; 
    }
}

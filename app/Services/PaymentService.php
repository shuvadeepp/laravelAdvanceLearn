<?php

namespace App\Services;

interface PaymentService
{
    public function pay(int $amount);
}

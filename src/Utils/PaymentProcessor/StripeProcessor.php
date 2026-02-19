<?php

namespace App\Utils\PaymentProcessor;

class StripeProcessor implements Processor
{
    public function processPayment(): mixed
    {
        return 1;
        // return StripePaymentProcessor::processPayment();
    }
}

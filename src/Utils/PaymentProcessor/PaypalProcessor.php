<?php

namespace App\Utils\PaymentProcessor;

class PaypalProcessor implements Processor
{
    public function processPayment(): mixed
    {
        return 1;
        // return StripePaymentProcessor::processPayment();
    }
}

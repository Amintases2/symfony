<?php

namespace App\Utils\PaymentProcessor;

use Systemeio\TestForCandidates\PaymentProcessor\PaypalPaymentProcessor;
use Systemeio\TestForCandidates\PaymentProcessor\StripePaymentProcessor;

class PaypalProcessor implements Processor
{
    public function processPayment(float $price): bool
    {
        try {
            (new PaypalPaymentProcessor())->pay($price);
        } catch (\Exception $e) {
            throw new \Exception('Payment failed');
        }
        return true;
    }
}

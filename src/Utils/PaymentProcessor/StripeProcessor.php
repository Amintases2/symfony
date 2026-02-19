<?php

namespace App\Utils\PaymentProcessor;

use Systemeio\TestForCandidates\PaymentProcessor\StripePaymentProcessor;

class StripeProcessor implements Processor
{
    public function processPayment(float $price): bool
    {
        $res = (new StripePaymentProcessor())->processPayment($price);
        if (!$res) {
            throw new \Exception('Payment failed');
        }
        return $res;
    }
}

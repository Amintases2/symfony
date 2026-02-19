<?php

namespace App\Utils\PaymentProcessor;

interface Processor
{
    public function processPayment(float $price): bool;
}

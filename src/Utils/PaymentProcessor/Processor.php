<?php

namespace App\Utils\PaymentProcessor;

interface Processor
{
    public function processPayment(): mixed;
}

<?php

namespace App\Utils\PaymentProcessor;

class PaymentFactory
{
    public function create(string $processor): Processor
    {
        $processor = ucfirst(strtolower($processor));
        $class = __NAMESPACE__ . '\\' . $processor . 'Processor';
        return new $class();
    }
}

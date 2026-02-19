<?php

namespace App\Utils\ProductCalculator;

class BasePriceCalculator implements PriceCalculatorInterface
{
    public function calculate(float $basePrice): float
    {
        return $basePrice;
    }
}

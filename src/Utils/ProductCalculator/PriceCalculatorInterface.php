<?php

namespace App\Utils\ProductCalculator;

interface PriceCalculatorInterface
{
    public function calculate(float $basePrice): float;
}

<?php

namespace App\Utils\ProductCalculator;

use App\Entity\CountryTaxRate;

class TaxDecorator implements PriceCalculatorInterface
{
    public function __construct(
        private PriceCalculatorInterface $calculator,
        private CountryTaxRate $tax
    ) {
    }

    public function calculate(float $basePrice): float
    {
        $price = $this->calculator->calculate($basePrice);

        return $price * (100 + $this->tax->getRate()) / 100;
    }
}

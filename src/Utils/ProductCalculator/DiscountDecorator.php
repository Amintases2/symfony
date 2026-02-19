<?php

namespace App\Utils\ProductCalculator;

use App\Entity\Coupon;

class DiscountDecorator implements PriceCalculatorInterface
{
    public function __construct(
        private PriceCalculatorInterface $calculator,
        private Coupon $coupon
    ) {
    }

    public function calculate(float $basePrice): float
    {
        $price = $this->calculator->calculate($basePrice);

        if ($this->coupon->isFixed()) {
            return $price - $this->coupon->getDiscount();
        } else {
            return $price * (100 - $this->coupon->getDiscount());
        }
    }
}

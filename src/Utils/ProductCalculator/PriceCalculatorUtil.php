<?php

namespace App\Utils\ProductCalculator;

use App\Repository\CouponRepository;
use App\Repository\ProductRepository;
use App\Repository\CountryTaxRateRepository;

class PriceCalculatorUtil
{
    public function __construct(
        private ProductRepository $productRepository,
        private CountryTaxRateRepository $countryTaxRateRepository,
        private CouponRepository $couponRepository
    ) {
    }

    public function calculatePrice(
        int $productId,
        string $taxNumber,
        ?string $couponCode = null
    ): float {
        $coupon = $this->couponRepository->findOneBy(['code' => $couponCode]);
        $product = $this->productRepository->find($productId);
        $taxRate = $this->countryTaxRateRepository->findByTaxNumber($taxNumber);

        $calculator = new BasePriceCalculator();
        if ($coupon) {
            $calculator = new DiscountDecorator($calculator, $coupon);
        }
        if ($taxRate) {
            $calculator = new TaxDecorator($calculator, $taxRate);
        }

        $price = $calculator->calculate($product->getPrice());

        return $price;
    }
}

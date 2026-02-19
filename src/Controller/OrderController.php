<?php

namespace App\Controller;

use App\Repository\CouponRepository;
use App\Repository\ProductRepository;
use App\Repository\CountryTaxRateRepository;
use App\Utils\ProductCalculator\TaxDecorator;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use App\Utils\ProductCalculator\DiscountDecorator;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Utils\ProductCalculator\BasePriceCalculator;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class OrderController extends AbstractController
{
    #[Route('/calculate-price', name: 'app_calculate_price', methods: ['POST'])]
    public function calculatePrice(
        Request $request,
        ProductRepository $productRepository,
        CountryTaxRateRepository $countryTaxRateRepository,
        CouponRepository $couponRepository
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        $productId = $data['product'];
        $product = $productRepository->find($productId);

        $taxNumber = $data['taxNumber'];
        $taxRate = $countryTaxRateRepository->findByTaxNumber($taxNumber);

        $couponCode = $data['couponCode'];
        $coupon = $couponRepository->findOneBy(['code' => $couponCode]);

        $calculator = new BasePriceCalculator();
        if ($coupon) {
            $calculator = new DiscountDecorator($calculator, $coupon);
        }
        $calculator = new TaxDecorator($calculator, $taxRate);

        $price = $calculator->calculate($product->getPrice());

        return new JsonResponse([
            'price' => $price
        ]);
    }

    // #[Route('/calculate-price', name: 'app_purchase', methods: ['POST'])]
    // public function purchase(): Response
    // {
    // }
}

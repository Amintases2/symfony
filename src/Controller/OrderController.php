<?php

namespace App\Controller;

use App\Repository\CouponRepository;
use App\Repository\ProductRepository;
use App\Repository\CountryTaxRateRepository;
use App\Utils\ProductCalculator\TaxDecorator;
use Symfony\Component\HttpFoundation\Request;
use App\Utils\PaymentProcessor\PaymentFactory;
use Symfony\Component\Routing\Attribute\Route;
use App\Utils\ProductCalculator\DiscountDecorator;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Utils\ProductCalculator\BasePriceCalculator;
use App\Utils\ProductCalculator\PriceCalculatorUtil;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class OrderController extends AbstractController
{
    public function __construct(
        private PriceCalculatorUtil $priceCalculator,
        private PaymentFactory $paymentFactory
    ) {
    }

    #[Route('/calculate-price', name: 'app_calculate_price', methods: ['POST'])]
    public function calculatePrice(
        Request $request,
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        $productId = $data['product'];
        $taxNumber = $data['taxNumber'];
        $couponCode = $data['couponCode'];

        $price = $this->priceCalculator->calculatePrice($productId, $taxNumber, $couponCode);

        return new JsonResponse([
            'price' => $price
        ]);
    }

    #[Route('/calculate-price', name: 'app_purchase', methods: ['POST', 'GET'])]
    public function purchase(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $productId = $data['product'];
        $taxNumber = $data['taxNumber'];
        $couponCode = $data['couponCode'];
        $paymentProcessor = $data['paymentProcessor'];

        $response = $this->paymentFactory->create('stripe')->processPayment();

        return new JsonResponse(['status' => true]);
    }
}

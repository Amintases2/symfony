<?php

namespace App\Controller;

use Symfony\Component\Validator\Validation;
use Symfony\Component\HttpFoundation\Request;
use App\Utils\PaymentProcessor\PaymentFactory;
use App\Validator\Constraints\PurchaseRequest;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Utils\ProductCalculator\PriceCalculatorUtil;
use App\Validator\Constraints\CalculatePriceRequest;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

final class OrderController extends AbstractController
{
    public function __construct(
        private PriceCalculatorUtil $priceCalculator
    ) {
    }

    #[Route('/calculate-price', name: 'app_calculate_price', methods: ['POST'])]
    public function calculatePrice(Request $request, CalculatePriceRequest $calculatePriceRequest): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        $validator = Validation::createValidator();
        $errors = $validator->validate($data, $calculatePriceRequest->getConstraints());
        if (count($errors) > 0) {
            return new JsonResponse([
                'errors' => $this->getValidationErrorMessages($errors)
            ], JsonResponse::HTTP_BAD_REQUEST);
        }

        $productId = $data['product'];
        $taxNumber = $data['taxNumber'];
        $couponCode = $data['couponCode'] ?? null;

        $price = $this->priceCalculator->calculatePrice($productId, $taxNumber, $couponCode);

        return new JsonResponse([
            'price' => $price
        ]);
    }

    #[Route('/purchase', name: 'app_purchase', methods: ['POST', 'GET'])]
    public function purchase(
        Request $request,
        PaymentFactory $paymentFactory,
        PurchaseRequest $purchaseRequest
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        $validator = Validation::createValidator();
        $errors = $validator->validate($data, $purchaseRequest->getConstraints());
        if (count($errors) > 0) {
            return new JsonResponse([
                'errors' => $this->getValidationErrorMessages($errors)
            ], JsonResponse::HTTP_BAD_REQUEST);
        }

        $productId = $data['product'];
        $taxNumber = $data['taxNumber'];
        $couponCode = $data['couponCode'] ?? null;
        $paymentProcessor = $data['paymentProcessor'];

        try {
            $price = $this->priceCalculator->calculatePrice($productId, $taxNumber, $couponCode);
            $response = $paymentFactory->create($paymentProcessor)->processPayment($price);
        } catch (\Exception $e) {
            return new JsonResponse(
                ['status' => false, 'message' => $e->getMessage()],
                JsonResponse::HTTP_INTERNAL_SERVER_ERROR
            );
        }
        return new JsonResponse(['status' => true]);
    }

    private function getValidationErrorMessages($errors): array
    {
        $messages = [];
        foreach ($errors as $error) {
            $messages[$error->getPropertyPath()] = $error->getMessage();
        }
        return $messages;
    }
}

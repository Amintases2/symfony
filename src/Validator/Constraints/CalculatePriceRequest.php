<?php

namespace App\Validator\Constraints;

use App\Repository\ProductRepository;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Constraints\Collection;

class CalculatePriceRequest
{
    public function __construct(
        private ProductRepository $productRepository
    ) {
    }

    public function getConstraints(): Collection
    {
        $productRepository = $this->productRepository;
        return new Assert\Collection([
            'product' => [
                new Assert\NotBlank(['message' => 'Product ID is required']),
                new Assert\Type(['type' => 'integer', 'message' => 'Product ID must be an integer']),
                new Assert\Positive(['message' => 'Product ID must be positive']),
                $this->getProductExistsConstraint()
            ],
            'taxNumber' => [
                new Assert\NotBlank(['message' => 'Tax number is required']),
                new Assert\Type(['type' => 'string', 'message' => 'Tax number must be a string']),
                new Assert\Regex([
                    'pattern' => '/^[A-Z]{2}[0-9]{9,11}$/',
                    'message' => 'Invalid tax number format. Examples: DE123456789, IT12345678901',
                ]),
            ],
            'couponCode' => new Assert\Optional([
                new Assert\Type(['type' => 'string', 'message' => 'Coupon code must be a string'])
            ])
        ]);
    }

    public function getProductExistsConstraint(): Assert\Callback
    {
        return new Assert\Callback(
            function ($productId, $context) {
                if (!$this->productRepository->find($productId)) {
                    $context->buildViolation('Product with ID {{ value }} does not exist')
                    ->atPath('product')
                    ->setParameter('{{ value }}', $productId)
                    ->addViolation();
                }
            }
        );
    }
}

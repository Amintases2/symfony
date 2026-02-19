<?php

namespace App\Validator\Constraints;

use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Validator\Constraints\Collection;

class PurchaseRequest extends CalculatePriceRequest
{
    public function getConstraints(): Collection
    {
        $arr = parent::getConstraints()->fields;
        $arr['paymentProcessor'] = [
            new Assert\NotBlank(['message' => 'Payment processor is required']),
            new Assert\Choice([
                'choices' => ['stripe', 'paypal'],
                'message' => 'Invalid payment processor. Choose one of: stripe, paypal',
            ]),
        ];

        return new Assert\Collection($arr);
    }
}

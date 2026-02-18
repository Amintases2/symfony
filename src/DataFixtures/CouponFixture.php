<?php

namespace App\DataFixtures;

use App\Entity\Coupon;
use App\Entity\CouponType;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class CouponFixture extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $fixedType = $this->getReference(
            CouponTypeFixture::COUPON_TYPE_FIXED_REF,
            CouponType::class
        );

        $percentType = $this->getReference(
            CouponTypeFixture::COUPON_TYPE_PERCENT_REF,
            CouponType::class
        );

        $fixedDiscounts = [0.1, 0.2, 0.3, 0.4, 0.5];
        foreach ($fixedDiscounts as $index => $discount) {
            $coupon = new Coupon();
            $coupon->setCode('FIXED_' . ($index + 1));
            $coupon->setDiscount($discount);
            $coupon->setCouponType($fixedType);
            $manager->persist($coupon);
        }

        $percentDiscounts = [5, 10, 15, 20, 25];
        foreach ($percentDiscounts as $index => $discount) {
            $coupon = new Coupon();
            $coupon->setCode('PERCENT_' . ($index + 1));
            $coupon->setDiscount($discount);
            $coupon->setCouponType($percentType);
            $manager->persist($coupon);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            CouponTypeFixture::class,
        ];
    }
}
